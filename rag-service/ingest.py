def chunk_text(text, chunk_words=200, overlap_words=20):
    words = text.split()
    if not words:
        return []
    chunks = []
    step = max(1, chunk_words - overlap_words)
    for start in range(0, len(words), step):
        part = words[start:start + chunk_words]
        if part:
            chunks.append(" ".join(part))
        if start + chunk_words >= len(words):
            break
    return chunks


def build_chunks(documents, chunk_words=200, overlap_words=20):
    items = []
    for doc in documents:
        title = str(doc.get("judul", "")).strip()
        category = str(doc.get("kategori", "")).strip()
        body = str(doc.get("isi", "")).strip()
        for part in chunk_text(body, chunk_words, overlap_words):
            items.append({
                "doc_id": doc.get("id"),
                "judul": title,
                "kategori": category,
                "text": f"{title} ({category}): {part}",
            })
    return items
