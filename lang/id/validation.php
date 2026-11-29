<?php

/*
| Pesan validasi bahasa Indonesia untuk aturan yang dipakai di form publik.
| Aturan lain jatuh ke bahasa Inggris (fallback bawaan Laravel).
*/

return [
    'accepted' => ':attribute wajib dicentang.',
    'array' => ':attribute tidak valid.',
    'boolean' => ':attribute tidak valid.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'array' => ':attribute maksimal :max pilihan.',
    ],
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'url' => ':attribute harus berupa alamat web yang valid (diawali https://).',
    'regex' => 'Format :attribute tidak valid.',
];
