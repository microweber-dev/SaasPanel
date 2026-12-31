<?php

namespace Modules\SaasPanel\Support;

/**
 * Single source of truth for the templates a customer may start a website from.
 *
 * Keys are the template folder names passed to the Virtualmin install API
 * (`template_name`). Only templates that actually exist on the provisioning
 * cluster belong here — offering one that isn't installed yields a broken /
 * fallback site. Both the Filament CreateWebsite picker and the public template
 * gallery read from this list so they can never drift apart.
 *
 * The set is built DYNAMICALLY: a curated list of distinct, flagship templates
 * is intersected with the templates actually installed in the shared tree
 * (`Templates/` core + `ExtraTemplates/` add-ons). A curated template that is
 * not physically present is silently dropped, so we never invent a key that the
 * provisioning cluster can't satisfy. Per-template display copy (label,
 * description) is read from the template's own package metadata (composer.json)
 * when that metadata is meaningful, falling back to the curated copy otherwise —
 * most templates ship only boilerplate ("thin child of Base" / "imported design
 * template"), which is useless to show a customer.
 */
class TemplateCatalog
{
    /**
     * Curated, ordered set of distinct flagship templates. Each is a real folder
     * under Templates/ with its own default content; each also has a matching
     * `<folder>.sites.microweber.page` preview subdomain, which is the signal
     * that it is deployed on the provisioning cluster. Screenshot-bearing
     * templates are listed first so the gallery leads with real previews.
     *
     * folder => [tagline, description]
     *
     * @var array<string, array{0:string, 1:string}>
     */
    private const FEATURED = [
        'Big' => ['Business & landing', 'Bold, modern pages for companies, agencies and products. A great all-rounder to launch fast.'],
        'Bootstrap' => ['Flexible starter', 'A versatile Bootstrap-based foundation with clean, adaptable layouts for any kind of site.'],
        'School' => ['Education & courses', 'A friendly, structured layout for schools, academies and course providers.'],
        'Pricing' => ['SaaS & pricing', 'Conversion-focused pages for software and services, built around clear pricing tiers.'],
        'HumanResources' => ['HR & recruiting', 'A polished corporate template for HR teams, agencies and recruiters.'],
        'Biolinks' => ['Link in bio', 'A single-page link hub for creators — put every link behind one clean, shareable page.'],
        'Photographer' => ['Photography', 'An image-first portfolio that lets your photography fill the screen.'],
        'Portfolio' => ['Creative portfolio', 'A refined showcase for designers, studios and creative work.'],
        'Resume' => ['Personal resume', 'A crisp one-page personal site to present your experience and get hired.'],
        'Shopmag' => ['Online store', 'A commerce-ready layout for selling products with style.'],
        'Coffeeshop' => ['Cafe & restaurant', 'A warm, appetising template for cafes, restaurants and food brands.'],
        'Barbershop' => ['Barber & salon', 'A sharp, masculine template for barbers, salons and grooming studios.'],
        'Beauty' => ['Beauty & spa', 'An elegant template for beauty salons, spas and wellness studios.'],
        'Yoga' => ['Fitness & wellness', 'A calm, airy template for yoga studios, coaches and wellness brands.'],
        'Events' => ['Events & conference', 'A punchy template for events, conferences and meetups with schedules and speakers.'],
        'Office' => ['Business & corporate', 'A professional template for companies, consultancies and service businesses.'],
        'Freelancer' => ['Freelancer', 'A personal, confident template to present you and your services as a freelancer.'],
        'MobileApp' => ['App landing', 'A sleek product landing page to launch and promote your mobile app.'],
        'Tattoo' => ['Tattoo studio', 'A bold, high-contrast template for tattoo and piercing studios.'],
        'Burger' => ['Burger & fast food', 'A juicy, appetising template for burger joints, diners and fast-food brands.'],
        'CarServices' => ['Auto & garage', 'A rugged template for garages, mechanics and car-service businesses.'],
        'Conference' => ['Conference & summit', 'A bold template for conferences and summits with agendas, speakers and tickets.'],
        'Fitpower' => ['Gym & fitness', 'A high-energy template for gyms, trainers and fitness studios.'],
        'Hospital' => ['Medical & clinic', 'A clean, reassuring template for clinics, hospitals and healthcare providers.'],
        'OnlineLearning' => ['E-learning', 'A structured template for online courses, academies and e-learning platforms.'],
        'ProteinStore' => ['Supplements store', 'A commerce-ready template for supplements, nutrition and fitness products.'],
        'WebDesigner' => ['Web design studio', 'A sharp portfolio template for web designers, studios and digital agencies.'],
        'Yummy' => ['Restaurant & food', 'A warm, tasteful template for restaurants, bistros and food brands.'],
        'Art' => ['Art & gallery', 'An elegant template for artists, galleries and exhibitions.'],
        'Bookstore' => ['Bookstore & library', 'A cozy template for bookshops, libraries and publishers.'],
        'Business' => ['Business & company', 'A versatile corporate template for companies and service businesses.'],
        'Crypto' => ['Crypto & Web3', 'A modern template for crypto projects, tokens and Web3 products.'],
        'Floristry' => ['Florist & flowers', 'A delicate template for florists, flower shops and botanical brands.'],
        'Green' => ['Eco & nature', 'A fresh, natural template for eco, sustainability and green brands.'],
        'Guesthouse' => ['Guesthouse & B&B', 'A welcoming template for guesthouses, B&Bs and small hotels.'],
        'HomeRestoration' => ['Home services', 'A dependable template for home-restoration, repair and renovation services.'],
        'Hostel' => ['Hostel & backpacking', 'A friendly template for hostels, backpackers and budget stays.'],
        'NetworkingSpace' => ['Coworking & spaces', 'A smart template for coworking spaces, hubs and communities.'],
        'Nomad' => ['Travel & nomad', 'A wanderlust template for travel blogs, nomads and digital nomads.'],
        'NotaryServices' => ['Legal & notary', 'A trustworthy template for notaries, lawyers and legal services.'],
        'OfflineCash' => ['Finance & fintech', 'A confident template for finance, fintech and money services.'],
        'PrivateSchool' => ['Private school', 'A polished template for private schools, colleges and academies.'],
        'Simple' => ['Simple & minimal', 'A pared-back, minimal template that gets out of the way of your content.'],
        'Theplace' => ['Venue & place', 'A stylish template for venues, places and local destinations.'],
        'Tourism' => ['Tourism & travel', 'An inviting template for tourism boards, tours and destinations.'],
        'Trading' => ['Trading & finance', 'A sharp template for trading, investing and financial services.'],
        'Urban' => ['Urban & lifestyle', 'A contemporary template for urban, street and lifestyle brands.'],
        'YogaStudio' => ['Yoga studio', 'A serene template for yoga studios, retreats and wellness coaches.'],
        'Machine' => ['Industrial & machinery', 'A strong template for industry, manufacturing and machinery businesses.'],
        'Mgviolinmaker' => ['Artisan & craft', 'A refined template for artisans, makers and craft workshops.'],
        'Services' => ['Services & agency', 'A clean template for service businesses and agencies of any kind.'],
        'Travel' => ['Travel agency', 'A vibrant template for travel agencies, tours and holiday packages.'],
        'Veterinary' => ['Veterinary & pets', 'A caring template for vets, pet clinics and animal services.'],
    ];

    /**
     * Browsing categories for the public gallery's filter chips (key => label,
     * in display order). Purely presentational — never sent to provisioning.
     */
    private const CATEGORY_LABELS = [
        'business' => 'Business',
        'store' => 'Online store',
        'food' => 'Food & drink',
        'portfolio' => 'Portfolio & personal',
        'health' => 'Health & beauty',
        'education' => 'Education',
        'travel' => 'Travel & stays',
        'events' => 'Events',
    ];

    /** Template folder => category key. Unlisted folders fall under 'business'. */
    private const CATEGORY_OF = [
        'Shopmag' => 'store', 'ProteinStore' => 'store', 'Bookstore' => 'store', 'Floristry' => 'store',
        'Coffeeshop' => 'food', 'Burger' => 'food', 'Yummy' => 'food',
        'Photographer' => 'portfolio', 'Portfolio' => 'portfolio', 'Resume' => 'portfolio', 'Freelancer' => 'portfolio',
        'WebDesigner' => 'portfolio', 'Art' => 'portfolio', 'Biolinks' => 'portfolio', 'Mgviolinmaker' => 'portfolio',
        'Simple' => 'portfolio', 'Urban' => 'portfolio',
        'Barbershop' => 'health', 'Beauty' => 'health', 'Yoga' => 'health', 'Fitpower' => 'health', 'Hospital' => 'health',
        'YogaStudio' => 'health', 'Tattoo' => 'health', 'Veterinary' => 'health',
        'School' => 'education', 'OnlineLearning' => 'education', 'PrivateSchool' => 'education',
        'Guesthouse' => 'travel', 'Hostel' => 'travel', 'Nomad' => 'travel', 'Tourism' => 'travel', 'Travel' => 'travel',
        'Theplace' => 'travel',
        'Events' => 'events', 'Conference' => 'events',
    ];

    /** Brand-ish accents, cycled across the cards so the gallery stays on-palette. */
    private const ACCENTS = ['#740090', '#fd004c', '#0d6efd', '#8e24aa', '#c2185b', '#5e35b1'];

    /** Boilerplate composer descriptions that should NOT be shown to customers. */
    private const BOILERPLATE = [
        'imported design template',
        'thin child of the base template',
        'standalone child of the base template',
        'child of the base template',
        'master template for microweber cms',
        'base template for microweber cms',
    ];

    /** @var array<string, array{label:string, tagline:string, description:string, accent:string}>|null */
    private static ?array $cache = null;

    /**
     * @return array<string, array{label:string, tagline:string, description:string, accent:string}>
     */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $out = [];
        $i = 0;

        foreach (self::FEATURED as $folder => [$tagline, $description]) {
            $dir = self::resolveDir($folder);
            if ($dir === null) {
                // Not installed here → don't offer it (would yield a fallback site).
                continue;
            }

            $meta = self::readComposer($dir);

            $label = $meta['title'] !== '' ? $meta['title'] : self::prettify($folder);

            // Prefer the template's own description when it is meaningful; most
            // ship only boilerplate, so fall back to the curated copy.
            $desc = self::isMeaningful($meta['description']) ? $meta['description'] : $description;

            $out[$folder] = [
                'label' => $label,
                'tagline' => $tagline,
                'description' => $desc,
                'accent' => self::ACCENTS[$i % count(self::ACCENTS)],
                'category' => self::CATEGORY_OF[$folder] ?? 'business',
            ];
            $i++;
        }

        // The blank starter maps to the Base template — the shared-framework
        // foundation the other templates extend. The old 'Default'/'default'
        // folder has NO composer.json, so the installer's template resolver
        // never matches it and silently falls back to Big; Base is a real,
        // resolvable template that yields a genuinely minimal starting point.
        // Guard on presence so we never offer a key the cluster can't satisfy.
        if (self::resolveDir('Base') !== null) {
            $out['Base'] = [
                'label' => __('Blank'),
                'tagline' => __('Start from scratch'),
                'description' => __('A clean, minimal canvas on Microweber\'s core framework. Build exactly what you want, block by block.'),
                'accent' => '#141019',
                'category' => 'blank',
            ];
        }

        return self::$cache = $out;
    }

    /**
     * Categories that actually have at least one installed template, in display
     * order (key => translated label) — drives the gallery filter chips.
     *
     * @return array<string, string>
     */
    public static function categories(): array
    {
        $present = array_unique(array_column(self::all(), 'category'));
        $out = [];
        foreach (self::CATEGORY_LABELS as $key => $label) {
            if (in_array($key, $present, true)) {
                $out[$key] = __($label);
            }
        }

        return $out;
    }

    /** Folder-name => label, for the Filament Select. */
    public static function options(): array
    {
        $out = [];
        foreach (self::all() as $key => $meta) {
            $out[$key] = $meta['label'] . ' — ' . $meta['tagline'];
        }

        return $out;
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, self::all());
    }

    /**
     * The curated template keys (FEATURED set plus the 'Base' blank starter),
     * WITHOUT touching the filesystem — safe to call pre-boot (e.g. from a
     * PHPUnit #[DataProvider], which runs before the app is booted). Use has()
     * per-test to skip a curated key that is not actually installed in the
     * current environment.
     *
     * @return array<int, string>
     */
    public static function curatedKeys(): array
    {
        return array_merge(array_keys(self::FEATURED), ['Base']);
    }

    /**
     * Web-served preview image for a template, or null when none exists so the
     * gallery can fall back to a generated gradient cover. Checks, in order:
     *   1. the published template screenshot at /templates/<lower>/screenshot.jpg
     *   2. a curated preview mirrored into /userfiles/template-previews/<lower>.jpg
     * Only ever returns a path whose file is actually present on disk.
     */
    public static function previewUrl(string $key): ?string
    {
        $lower = strtolower($key);

        foreach (['screenshot.jpg', 'screenshot.png'] as $file) {
            if (is_file(public_path('templates/' . $lower . '/' . $file))) {
                return '/templates/' . $lower . '/' . $file;
            }
        }

        foreach (['jpg', 'png'] as $ext) {
            if (is_file(public_path('userfiles/template-previews/' . $lower . '.' . $ext))) {
                return '/userfiles/template-previews/' . $lower . '.' . $ext;
            }
        }

        return null;
    }

    /** Public-relative folder holding generated gallery thumbnails. */
    public const THUMB_DIR = 'userfiles/template-previews/thumbs';

    /**
     * Lightweight card thumbnail for a template: the generated 640 px thumb
     * (php artisan saas:template-thumbs) when present, cache-busted by mtime,
     * otherwise the full-size preview. Use this anywhere the image is shown
     * small — the raw screenshots are full-page captures of up to ~1 MB.
     */
    public static function thumbUrl(string $key): ?string
    {
        $rel = self::THUMB_DIR . '/' . strtolower($key) . '.jpg';
        $path = public_path($rel);
        if (is_file($path)) {
            return '/' . $rel . '?v=' . filemtime($path);
        }

        return self::previewUrl($key);
    }

    /** Template source roots scanned for installed folders. */
    private static function baseDirs(): array
    {
        return [base_path('Templates'), base_path('ExtraTemplates')];
    }

    /**
     * Absolute path of an installed template folder, or null if it is not
     * present (or isn't a usable template). Never resolves a `*.real-*` dated
     * snapshot even if the caller asks for one.
     */
    private static function resolveDir(string $folder): ?string
    {
        if ($folder === '' || str_contains($folder, '.real-') || str_contains($folder, '/')) {
            return null;
        }

        foreach (self::baseDirs() as $base) {
            $dir = $base . '/' . $folder;
            if (is_dir($dir) && (is_dir($dir . '/resources/views') || is_file($dir . '/composer.json'))) {
                return $dir;
            }
        }

        return null;
    }

    /** @return array{title:string, description:string} */
    private static function readComposer(string $dir): array
    {
        $file = $dir . '/composer.json';
        $title = '';
        $description = '';

        if (is_file($file)) {
            $json = json_decode((string) file_get_contents($file), true);
            if (is_array($json)) {
                $title = (string) ($json['extra']['title'] ?? '');
                $description = (string) ($json['description'] ?? '');
            }
        }

        return ['title' => trim($title), 'description' => trim($description)];
    }

    private static function isMeaningful(string $description): bool
    {
        if ($description === '') {
            return false;
        }

        $needle = strtolower($description);
        foreach (self::BOILERPLATE as $boiler) {
            if (str_contains($needle, $boiler)) {
                return false;
            }
        }

        return true;
    }

    /** "HumanResources" => "Human Resources", "MobileApp" => "Mobile App". */
    private static function prettify(string $folder): string
    {
        return trim((string) preg_replace('/(?<=[a-z0-9])(?=[A-Z])/', ' ', $folder));
    }
}
