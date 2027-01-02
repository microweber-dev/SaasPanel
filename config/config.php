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
        'template' => env('SAAS_DEFAULT_TEMPLATE', 'Bootstrap'), // must be a real template folder (has composer.json); 'Default'/'default' has none and never resolves -> installer silently falls back to Big
        'db_driver' => env('SAAS_DEFAULT_DB_DRIVER', 'sqlite'),      // sqlite (fleet standard; mysql path is broken in the plugin) | mysql
        'install_type' => env('SAAS_DEFAULT_INSTALL_TYPE', 'symlink'), // symlink | standalone
        'language' => env('SAAS_DEFAULT_LANGUAGE', 'en'),
        'plan' => env('SAAS_DEFAULT_VIRTUALMIN_PLAN'),               // optional Virtualmin server-template/plan name
    ],

    /*
     | Prepared-accounts pool. Pre-provisioned blank sites owned by a dedicated
     | system user, handed out INSTANTLY on customer create so the create only
     | runs the (fast) template-content import — every other install step
     | (Virtualmin domain, composer, migrations, admin user) is already done.
     |
     | Without this section `pool_size` defaulted to [] → targetFor() returned 0
     | → the scheduled `saas:prepared-accounts:fill` built nothing → the pool sat
     | empty → every create fell through to the SLOW full provisionAsync path.
     | Keep a small ready buffer so creates claim instantly.
     */
    'prepared' => [
        'enabled' => filter_var(env('SAAS_PREPARED_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        // The pool is template-AGNOSTIC: sites are built blank and the chosen
        // template's content is applied at claim. So one wildcard target keeps a
        // single buffer that can serve any template.
        'pool_size' => [
            '*' => (int) env('SAAS_PREPARED_POOL_SIZE', 6),
        ],
        // Extra templates to keep a DEDICATED pool for (usually none — blank
        // sites serve every template). The default template is always tracked.
        'templates' => array_filter(array_map('trim', explode(',', (string) env('SAAS_PREPARED_TEMPLATES', '')))),
        // Max sites built per scheduled run (bounds host load; the 5-min cron
        // catches up to target over a few runs). Kept LOW on purpose: each
        // create-domain graceful-restarts Apache (recycling fcgid workers), so a
        // big burst of concurrent builds can kill a customer's in-flight editor
        // save/SSE. A small batch spread over cron runs keeps refills gentle.
        'fill_batch' => (int) env('SAAS_PREPARED_FILL_BATCH', 2),
        // Cooldown (seconds) after a customer CLAIMS a prepared site during which
        // the pool refill will NOT create a replacement. The claimer is editing
        // their new site live, and a replacement build's create-domain reloads
        // Apache (recycling fcgid workers) → it would drop their in-flight AI SSE
        // / editor save. Holding off ~10 min lets the editing session settle; the
        // next scheduled run after the window refills the pool.
        'claim_cooldown_seconds' => (int) env('SAAS_PREPARED_CLAIM_COOLDOWN', 600),
        // Seconds to wait BETWEEN consecutive create-domain builds in a refill so
        // a bulk top-up doesn't storm Apache with back-to-back graceful reloads
        // (each recycles fcgid workers). Builds are also serialized fleet-wide by
        // a cache lock so overlapping runs don't double the reload rate.
        'build_spacing_seconds' => (int) env('SAAS_PREPARED_BUILD_SPACING', 20),
        'subdomain_prefix' => env('SAAS_PREPARED_SUBDOMAIN_PREFIX', 'rdy'),
        'owner_username' => env('SAAS_PREPARED_OWNER_USERNAME', '__prepared_accounts_owner__'),
        'owner_email' => env('SAAS_PREPARED_OWNER_EMAIL', '__prepared_accounts_owner__@microweber.bg'),
    ],

    // Billing entitlement group SKU (matches Modules\Billing hardcoded 'hosting' group).
    'plan_group_sku' => env('SAAS_PLAN_GROUP_SKU', 'hosting'),

    // Max seconds to wait (synchronously) for a create to flip to active before
    // leaving it in "building" for a later status sync.
    'provision_poll_seconds' => (int) env('SAAS_PROVISION_POLL_SECONDS', 90),
    'provision_poll_interval' => (int) env('SAAS_PROVISION_POLL_INTERVAL', 6),

    // Interactive (provisionAsync) path: short in-request "quick peek" so an
    // install that is already reachable feels instant, otherwise we return and
    // let the client-side BuildingWebsite progress screen poll to completion.
    // Seconds the interactive create request waits on a just-fired live build
    // before returning "building" for the progress screen to finish. Kept short:
    // the branded build screen now streams the build to active over SSE, so the
    // create request must not block (especially under mod_fcgid, where it can't
    // truly defer work). The common path claims a ready prepared site instead.
    'provision_quick_peek_seconds' => (int) env('SAAS_PROVISION_QUICK_PEEK_SECONDS', 2),
];
