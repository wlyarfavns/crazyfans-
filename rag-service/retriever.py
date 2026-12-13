import json
import os
import numpy as np

INDEX_DIR = os.path.join(os.path.dirname(__file__), "index_data")
INDEX_FILE = os.path.join(INDEX_DIR, "faiss.index")
META_FILE = os.path.join(INDEX_DIR, "chunks.json")


class FaissRetriever:
    def __init__(self, model_name):
        self.model_name = model_name
        self._model = None
        self.index = None
        self.chunks = []

    def _get_model(self):
        if self._model is None:
            from sentence_transformers import SentenceTransformer
            self._model = SentenceTransformer(self.model_name)
        return self._model

    def load(self):
        if not os.path.exists(INDEX_FILE) or not os.path.exists(META_FILE):
            return False
        import faiss
        self.index = faiss.read_index(INDEX_FILE)
        with open(META_FILE, "r", encoding="utf-8") as fh:
            self.chunks = json.load(fh)
        return True

    def rebuild(self, chunks):
        import faiss
        os.makedirs(INDEX_DIR, exist_ok=True)
        model = self._get_model()
        passages = [f"passage: {item['text']}" for item in chunks]
        if not passages:
            self.index = None
            self.chunks = []
            with open(META_FILE, "w", encoding="utf-8") as fh:
                json.dump([], fh)
            return 0
        vectors = model.encode(passages, normalize_embeddings=True)
        vectors = np.asarray(vectors, dtype="float32")
        dim = vectors.shape[1]
        index = faiss.IndexFlatIP(dim)
        index.add(vectors)
        faiss.write_index(index, INDEX_FILE)
        with open(META_FILE, "w", encoding="utf-8") as fh:
            json.dump(chunks, fh, ensure_ascii=False, indent=2)
        self.index = index
        self.chunks = chunks
        return len(chunks)

    def search(self, question, top_k=3):
        if self.index is None or not self.chunks:
            if not self.load():
                return []
        model = self._get_model()
        query_vec = model.encode([f"query: {question}"], normalize_embeddings=True)
        query_vec = np.asarray(query_vec, dtype="float32")
        k = min(top_k, len(self.chunks))
        scores, indices = self.index.search(query_vec, k)
        results = []
        for score, idx in zip(scores[0], indices[0]):
            if idx < 0:
                continue
            item = dict(self.chunks[idx])
            item["score"] = float(score)
            results.append(item)
        return results
