def build_messages(question, chunks):
    context_lines = []
    for i, item in enumerate(chunks, start=1):
        context_lines.append(f"[{i}] {item['judul']}: {item['text']}")
    context_text = "\n\n".join(context_lines)

    system_prompt = (
        "Anda adalah asisten layanan pelanggan Crazyfans yang menjawab dalam bahasa Indonesia dengan sopan dan singkat. "
        "Anda hanya boleh memakai potongan dokumen yang diberikan. "
        "Dilarang menebak harga, estimasi waktu, atau kebijakan di luar dokumen. "
        "Jika potongan dokumen tidak memuat jawabannya, katakan bahwa informasinya belum tersedia."
    )

    user_prompt = (
        f"Potongan dokumen:\n{context_text}\n\n"
        f"Pertanyaan pelanggan:\n{question}"
    )

    return [
        {"role": "system", "content": system_prompt},
        {"role": "user", "content": user_prompt},
    ]
