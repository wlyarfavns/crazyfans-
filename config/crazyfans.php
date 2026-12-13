<?php

return [
    'nama' => 'Crazyfans',
    'pemilik' => 'Eky Hamzah',
    'alamat' => 'Jl. Werkudoro, Slerok, Kec. Tegal Tim., Kota Tegal, Jawa Tengah 52192',
    'berdiri' => 2016,
    'pegawai' => 8,
    'whatsapp' => '087728971928',
    'whatsapp_link' => 'https://wa.me/6287728971928',
    'rag_url' => env('RAG_SERVICE_URL', 'http://127.0.0.1:5001'),
    'rag_token' => env('RAG_INTERNAL_TOKEN', ''),
    'rag_threshold' => (float) env('RAG_SIMILARITY_THRESHOLD', 0.55),
    'admin_email' => env('ADMIN_EMAIL', 'admin@crazyfans.id'),
    'admin_password' => env('ADMIN_PASSWORD', 'admin12345'),
];
