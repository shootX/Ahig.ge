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

];
