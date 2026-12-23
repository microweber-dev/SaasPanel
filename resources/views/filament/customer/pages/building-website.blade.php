<x-filament-panels::page>
    <div
        @if (! $this->isReady() && ! $this->isSlow()) wire:poll.5s="poll" @endif
        class="mx-auto flex w-full max-w-xl flex-col items-center gap-6 py-6 text-center"
    >
        {{-- Status medallion --}}
        <div @class([
            'relative flex h-24 w-24 items-center justify-center rounded-full',
            'bg-primary-50 dark:bg-primary-500/10' => ! $this->isReady(),
            'bg-success-50 dark:bg-success-500/10' => $this->isReady(),
        ])>
            @if ($this->isReady())
                <x-filament::icon icon="heroicon-o-check-circle" class="h-14 w-14 text-success-500" />
            @else
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary-400/30"></span>
                <x-filament::icon icon="heroicon-o-rocket-launch" class="h-12 w-12 text-primary-500 animate-pulse" />
            @endif
        </div>

        {{-- Headline --}}
        <div class="space-y-2">
            <h2 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
                @if ($this->isReady())
                    {{ __('Your website is ready!') }}
                @elseif ($this->isSlow())
                    {{ __('Almost there…') }}
                @else
                    {{ __('Building your website…') }}
                @endif
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                @if ($this->isReady())
                    {{ __('Everything is set up. Open your site or jump into the admin to start editing.') }}
                @elseif ($this->isSlow())
                    {{ __('This is taking a little longer than usual. We will keep it in your dashboard — it will be ready any moment.') }}
                @else
                    {{ __('We are provisioning your hosting, installing Microweber and applying your template. This usually takes under a minute.') }}
                @endif
            </p>
        </div>

        {{-- Site identity --}}
        <div class="w-full rounded-xl border border-gray-200 bg-white p-4 text-left shadow-sm dark:border-white/10 dark:bg-white/5">
            <div class="flex items-center gap-3">
                <x-filament::icon icon="heroicon-o-globe-alt" class="h-6 w-6 shrink-0 text-gray-400" />
                <div class="min-w-0">
                    <p class="truncate font-semibold text-gray-950 dark:text-white">{{ $siteName }}</p>
                    <p class="truncate text-sm text-primary-600 dark:text-primary-400">{{ $domain }}</p>
                </div>
                <div class="ml-auto">
                    <x-filament::badge :color="$this->isReady() ? 'success' : 'warning'">
                        {{ $this->isReady() ? __('Active') : __('Building') }}
                    </x-filament::badge>
                </div>
            </div>
        </div>

        {{-- Progress / steps --}}
        @if (! $this->isReady())
            <div class="w-full space-y-3">
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-white/10">
                    <div class="h-full w-2/3 animate-pulse rounded-full bg-primary-500"></div>
                </div>
                <p class="text-xs text-gray-400">
                    {{ __('Creating hosting account → installing Microweber → finishing touches') }}
                </p>
            </div>
        @endif

        {{-- Actions --}}
        <div class="flex w-full flex-col items-center gap-3 pt-2">
            @if ($this->isReady())
                <x-filament::button tag="a" :href="$publicUrl" target="_blank" size="lg" icon="heroicon-o-arrow-top-right-on-square" color="primary" class="w-full justify-center sm:w-auto">
                    {{ __('Open your site') }}
                </x-filament::button>

                @if ($loginUrl)
                    <x-filament::button tag="a" :href="$loginUrl" target="_blank" size="lg" icon="heroicon-o-key" color="gray" class="w-full justify-center sm:w-auto">
                        {{ __('Log in to admin') }}
                    </x-filament::button>
                @endif

                <x-filament::link :href="$this->myWebsitesUrl()" class="text-sm">
                    {{ __('Go to My Websites') }}
                </x-filament::link>
            @else
                <x-filament::button wire:click="poll" size="sm" color="gray" icon="heroicon-o-arrow-path" outlined>
                    {{ __('Check now') }}
                </x-filament::button>

                @if ($this->isSlow())
                    <x-filament::link :href="$this->myWebsitesUrl()" class="text-sm">
                        {{ __('Go to My Websites') }}
                    </x-filament::link>
                @endif
            @endif
        </div>
    </div>
</x-filament-panels::page>
