<x-filament-panels::page>
    <style>
        .mw-saas-create-form { max-width: 56rem; }
        .mw-saas-create-cta:hover { filter: brightness(.92); }
    </style>
    <form wire:submit="create" class="mw-saas-create-form">
        {{ $this->form }}

        <div class="mt-6 flex flex-wrap items-center gap-3">
            {{-- Brand-blue primary: this is the one create/submit action on the page. --}}
            <x-filament::button type="submit" color="primary" size="lg" icon="heroicon-o-rocket-launch" wire:target="create" class="mw-saas-create-cta"
                {{-- The panel theme paints primary buttons navy from inside a CSS
                     layer with !important; only an inline !important outranks
                     that, so the brand blue for this one create action is set here. --}}
                style="background-color: #0d6efd !important; border-color: #0d6efd !important; color: #fff !important; min-height: 44px;">
                <span wire:loading.remove wire:target="create">{{ __('Create my website') }}</span>
                <span wire:loading wire:target="create">{{ __('Creating your website…') }}</span>
            </x-filament::button>

            <x-filament::button
                tag="a"
                color="gray"
                size="lg"
                :href="\Modules\SaasPanel\Filament\Customer\Pages\MyWebsites::getUrl()"
            >
                {{ __('Cancel') }}
            </x-filament::button>

            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('Free to create · ready in about a minute') }}</span>
        </div>
    </form>
</x-filament-panels::page>
