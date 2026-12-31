<?php

namespace Modules\SaasPanel\Tests\Feature;

use App\Models\User;
use Livewire\Livewire;
use Modules\SaasPanel\Livewire\CreateSite;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;
use Modules\SaasPanel\Support\TemplateCatalog;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * One case PER curated template for the public create funnel's AI box.
 *
 * The funnel is /start-website/{template} (the CreateSite Livewire component).
 * Typing into the "Describe your website" box (bound to $ai_prompt) and pressing
 * create must hand off to the branded building screen carrying the prompt as
 * ai_build=<prompt>. BuildingSite then turns ai_build into the Live-Edit
 * auto-login URL with mw_ai_open=1 + ai_build, so the site's own AI agent opens
 * and builds from the description. Dropping the prompt (the "AI prompt dropped"
 * regression) silently lands the customer on an inert editor.
 *
 * Running it per template also pins a subtler failure: a catalog key the gallery
 * offers but that mount() cannot actually honour (it would silently fall back to
 * Bootstrap, so the customer gets a different template than the one they picked).
 *
 * Provisioning is FAKED (no Virtualmin API, no real site) so this is CI-safe and
 * does not touch the production cluster. The data provider reads only the static
 * curated key list (pre-boot safe); each case skips if that template is not
 * actually installed in the current environment.
 */
class CreateSiteAiBoxTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Return an active, persisted Website without any Virtualmin API call so
        // create() reaches finishImmediate() deterministically. Overriding the
        // constructor drops the real VirtualminApiClient dependency.
        $this->app->bind(WebsiteProvisioner::class, function () {
            return new class extends WebsiteProvisioner {
                public function __construct() {}

                public function provisionForCustomer(array $data): Website
                {
                    $subdomain = $data['subdomain'] ?? 'site';
                    $base = (string) (config('saaspanel.base_domain') ?: 'sites.microweber.page');

                    $w = new Website();
                    $w->forceFill([
                        'user_id' => $data['user_id'] ?? 1,
                        'name' => $data['name'] ?? $subdomain,
                        'domain' => $subdomain . '.' . $base,
                        'template' => $data['template'] ?? 'Bootstrap',
                        'status' => Website::STATUS_ACTIVE,
                    ])->save();

                    return $w;
                }
            };
        });
    }

    /**
     * Pre-boot safe: the curated key list is a static const, so this does not
     * need the app booted (PHPUnit evaluates data providers before boot).
     *
     * @return array<string, array{0:string}>
     */
    public static function templateProvider(): array
    {
        $out = [];
        foreach (TemplateCatalog::curatedKeys() as $key) {
            $out[$key] = [$key];
        }

        return $out;
    }

    #[Test]
    #[DataProvider('templateProvider')]
    public function ai_box_prompt_carries_to_building_handoff(string $template): void
    {
        if (! TemplateCatalog::has($template)) {
            $this->markTestSkipped("Template '{$template}' is not installed in this environment.");
        }

        $user = User::factory()->create([
            'is_admin' => 0,
            'is_active' => 1,
        ]);
        $this->actingAs($user);

        $prompt = "Build me a modern {$template} website for a small local business, "
            . 'with a home page, an about page and a contact page.';

        $component = Livewire::test(CreateSite::class, ['template' => $template])
            // The chosen catalog key must actually mount (no silent Bootstrap fallback).
            ->assertSet('template', $template)
            ->set('ai_prompt', $prompt)
            ->call('create');

        $website = Website::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($website, "create() did not provision a Website for template '{$template}'.");
        $this->assertSame(
            $template,
            $website->template,
            "Website was provisioned with template '{$website->template}' instead of the chosen '{$template}'."
        );

        // The AI prompt must survive the hand-off: redirect to the building screen
        // carrying ai_build=<prompt>. This is the exact contract BuildingSite reads
        // to open Live Edit with mw_ai_open=1 and start the AI build.
        $component->assertRedirect(route('saas.building', [
            'website' => $website->id,
            'ai_build' => $prompt,
        ]));
    }
}
