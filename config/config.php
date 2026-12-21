<?php

return [
    'name' => 'SaasPanel',

    /*
     | Connection to the Microweber Manager (Virtualmin plugin) HTTP API that
     | actually provisions the Virtualmin domain + Microweber install.
     | Secrets come from the environment (never committed).
     */
    'api' => [
        'base' => rtrim((string) env('SAAS_VIRTUALMIN_API_BASE', 'https://sites.microweber.page:8443'), '/'),
        'key' => env('SAAS_VIRTUALMIN_API_KEY'),
        'secret' => env('SAAS_VIRTUALMIN_API_SECRET'),
        'verify_tls' => filter_var(env('SAAS_VIRTUALMIN_VERIFY_TLS', false), FILTER_VALIDATE_BOOLEAN),
        'timeout' => (int) env('SAAS_VIRTUALMIN_API_TIMEOUT', 90),
    ],

    // Base domain new free subdomains are created under (e.g. mysite.sites.microweber.page).
    'base_domain' => env('SAAS_WEBSITE_BASE_DOMAIN', 'sites.microweber.page'),

    'defaults' => [
        'template' => env('SAAS_DEFAULT_TEMPLATE', 'Default'),
        'db_driver' => env('SAAS_DEFAULT_DB_DRIVER', 'mysql'),       // mysql | sqlite
        'install_type' => env('SAAS_DEFAULT_INSTALL_TYPE', 'symlink'), // symlink | standalone
        'language' => env('SAAS_DEFAULT_LANGUAGE', 'en'),
        'plan' => env('SAAS_DEFAULT_VIRTUALMIN_PLAN'),               // optional Virtualmin server-template/plan name
    ],

    // Billing entitlement group SKU (matches Modules\Billing hardcoded 'hosting' group).
    'plan_group_sku' => env('SAAS_PLAN_GROUP_SKU', 'hosting'),

    // Max seconds to wait (synchronously) for a create to flip to active before
    // leaving it in "building" for a later status sync.
    'provision_poll_seconds' => (int) env('SAAS_PROVISION_POLL_SECONDS', 90),
    'provision_poll_interval' => (int) env('SAAS_PROVISION_POLL_INTERVAL', 6),
];
