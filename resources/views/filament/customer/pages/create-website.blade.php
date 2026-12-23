<x-filament-panels::page>
    <form wire:submit="create">
        {{ $this->form }}

        <div class="mt-6 flex items-center gap-3">
            <x-filament::button type="submit" icon="heroicon-o-rocket-launch">
                {{ __('Create website') }}
            </x-filament::button>

            <x-filament::button
                tag="a"
                color="gray"
                :href="\Modules\SaasPanel\Filament\Customer\Pages\MyWebsites::getUrl()"
            >
                {{ __('Cancel') }}
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
