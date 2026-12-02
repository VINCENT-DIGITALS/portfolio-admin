<?php

return [
    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
        'anon_key' => env('SUPABASE_ANON_KEY'),
        'bucket' => env('SUPABASE_STORAGE_BUCKET', 'portfolio'),
    ],
    'publish' => [
        'export_token' => env('PUBLISH_EXPORT_TOKEN'),
        'deploy_hook_url' => env('PUBLISH_DEPLOY_HOOK_URL'),
    ],
];
