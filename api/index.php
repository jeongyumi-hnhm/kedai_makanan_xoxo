<?php

// Pastikan direktori sementara di /tmp tersedia untuk compiled views Laravel di Vercel
if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

// Teruskan semua request dari Vercel Serverless Function ke entrypoint Laravel
require __DIR__ . '/../public/index.php';
