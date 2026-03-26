<?php

return [

    'monthly_fixed_gel' => (float) env('HUB_MONTHLY_FIXED_GEL', 800),

    /*
    | Optional Sanctum personal access token (plain text) for API calls from the browser.
    | Leave empty to use session cookies + CSRF only (recommended).
    */
    'frontend_bearer_token' => env('HUB_FRONTEND_BEARER_TOKEN'),

    /*
    | super_admin / moderator without users.company_id: billing/search context (optional).
    */
    'platform_search_company_id' => env('HUB_PLATFORM_SEARCH_COMPANY_ID'),

    /*
    | Placeholder ingest URL for newly self-registered companies (replace when peer is configured).
    */
    'default_company_api_endpoint' => env('HUB_DEFAULT_COMPANY_API_ENDPOINT', 'https://pending.local/hub/ingest'),

    /*
    | Support / activation contact (shown after registration). Mailto link if valid email.
    */
    'support_email' => env('HUB_SUPPORT_EMAIL'),

];
