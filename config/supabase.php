<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supabase Project Configuration (Server-Side Only)
    |--------------------------------------------------------------------------
    |
    | Jangan pernah mengekspos SUPABASE_SECRET_KEY / service_role ke frontend
    | atau menyimpannya di dalam repository Git.
    |
    */
    'url' => env('SUPABASE_URL'),
    'publishable_key' => env('SUPABASE_PUBLISHABLE_KEY'),
    'secret_key' => env('SUPABASE_SECRET_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Storage Buckets
    |--------------------------------------------------------------------------
    */
    'buckets' => [
        // Private buckets — wajib diakses lewat Signed URL sementara & audit log
        'sacrament_documents' => env('SUPABASE_BUCKET_SACRAMENT', 'sacrament-documents'),
        'internal_archives' => env('SUPABASE_BUCKET_ARCHIVE', 'internal-archives'),
        'finance_proofs' => env('SUPABASE_BUCKET_FINANCE', 'finance-proofs'),

        // Public buckets — khusus aset publik yang sudah disetujui
        'public_media' => env('SUPABASE_BUCKET_PUBLIC', 'public-media'),
        'warta_pdf' => env('SUPABASE_BUCKET_WARTA', 'warta-pdf'),
    ],

    'signed_url_ttl_seconds' => (int) env('SUPABASE_SIGNED_URL_TTL', 300),

    /*
    |--------------------------------------------------------------------------
    | PostgreSQL RLS Integration Context
    |--------------------------------------------------------------------------
    */
    'rls' => [
        'enabled' => filter_var(env('SUPABASE_RLS_CONTEXT_ENABLED', true), FILTER_VALIDATE_BOOL),
        'user_id_setting' => 'app.current_user_id',
        'public_flag_setting' => 'app.is_public',
    ],
];
