import os
import requests
from dotenv import load_dotenv
from flask import Flask, jsonify, request
from ingest import build_chunks
from prompt import build_messages
from retriever import FaissRetriever

load_dotenv()

app = Flask(__name__)

INTERNAL_TOKEN = os.getenv("RAG_INTERNAL_TOKEN", "")
THRESHOLD = float(os.getenv("RAG_SIMILARITY_THRESHOLD", "0.55"))
MODEL_NAME = os.getenv("EMBEDDING_MODEL", "intfloat/multilingual-e5-small")
LLM_API_URL = os.getenv("LLM_API_URL", "https://api.openai.com/v1/chat/completions")
LLM_API_KEY = os.getenv("LLM_API_KEY", "")
LLM_MODEL = os.getenv("LLM_MODEL", "gpt-4o-mini")
LLM_TEMPERATURE = float(os.getenv("LLM_TEMPERATURE", "0.2"))

retriever = FaissRetriever(MODEL_NAME)


def is_authorized():
    if not INTERNAL_TOKEN:
        return True
    return request.headers.get("X-Internal-Token", "") == INTERNAL_TOKEN


def call_llm(messages):
    if not LLM_API_KEY:
        return None
    resp = requests.post(
        LLM_API_URL,
        headers={
            "Authorization": f"Bearer {LLM_API_KEY}",
            "Content-Type": "application/json",
        },
        json={
            "model": LLM_MODEL,
            "temperature": LLM_TEMPERATURE,
            "messages": messages,
        },
        timeout=15,
    )
    resp.raise_for_status()
    data = resp.json()
    return data["choices"][0]["message"]["content"].strip()


@app.get("/health")
def health():
    return jsonify({"status": "ok", "model": MODEL_NAME})


@app.post("/reindex")
def reindex():
    if not is_authorized():
        return jsonify({"error": "unauthorized"}), 401
    payload = request.get_json(silent=True) or {}
    documents = payload.get("documents", [])
    chunks = build_chunks(documents)
    count = retriever.rebuild(chunks)
    return jsonify({"ok": True, "documents": len(documents), "chunks": count})


@app.post("/search-answer")
def search_answer():
    if not is_authorized():
        return jsonify({"error": "unauthorized"}), 401
    payload = request.get_json(silent=True) or {}
    question = str(payload.get("question", "")).strip()
    if not question:
        return jsonify({"error": "question required"}), 400

    results = retriever.search(question, top_k=3)
    if not results:
        return jsonify({"answer": "", "score": 0.0, "sources": []})

    top_score = results[0]["score"]
    sources = list(dict.fromkeys([r["judul"] for r in results if r.get("judul")]))

    if top_score < THRESHOLD:
        return jsonify({"answer": "", "score": top_score, "sources": sources})

    messages = build_messages(question, results)
    try:
        answer = call_llm(messages)
    except Exception:
        return jsonify({"answer": "", "score": top_score, "sources": sources}), 502

    if answer is None:
        return jsonify({"answer": "", "score": top_score, "sources": sources})

    return jsonify({
        "answer": answer,
        "score": top_score,
        "sources": sources,
    })


if __name__ == "__main__":
    port = int(os.getenv("PORT", "5001"))
    app.run(host="127.0.0.1", port=port, debug=False)
