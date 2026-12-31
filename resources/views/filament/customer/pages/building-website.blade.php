<x-filament-panels::page>
    @php
        $ready = $this->isReady();
        $error = $this->isError();
        $slow = $this->isSlow();
        $percent = $this->percent();
    @endphp
    <div
        @if (! $ready && ! $slow && ! $error) wire:poll.5s="poll" @endif
        class="mx-auto flex w-full flex-col items-center gap-6 py-6 text-center"
        style="max-width: 36rem; margin-left: auto; margin-right: auto;"
    >
        {{-- Status medallion --}}
        {{-- Sizes/colours are inline: several of these utilities (h-14, bg-success-50,
             bg-danger-50) are not in the compiled panel theme, which left the
             ready-state medallion as a tiny icon with no disc. --}}
        <div class="relative flex items-center justify-center rounded-full"
             style="width: 6rem; height: 6rem; background: {{ $ready ? 'rgba(18,128,90,.12)' : ($error ? 'rgba(192,26,59,.10)' : 'rgba(13,110,253,.10)') }};">
            @if ($ready)
                <x-filament::icon icon="heroicon-o-check-circle" style="width: 3.5rem; height: 3.5rem; color: #12805a;" />
            @elseif ($error)
                <x-filament::icon icon="heroicon-o-exclamation-triangle" style="width: 3rem; height: 3rem; color: #c01a3b;" />
            @else
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary-400/30"></span>
                <x-filament::icon icon="heroicon-o-rocket-launch" class="h-12 w-12 text-primary-500 animate-pulse" />
            @endif
        </div>

        {{-- Headline --}}
        <div class="space-y-2" role="status" aria-live="polite">
            <h2 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
                @if ($ready)
                    {{ __('Your website is ready!') }}
                @elseif ($error)
                    {{ __('We could not finish setting up your site') }}
                @elseif ($slow)
                    {{ __('Still working on it…') }}
                @else
                    {{ __('Creating your website') }}
                @endif
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                @if ($ready)
                    {{ __('Everything is set up. Open the editor and make it yours.') }}
                @elseif ($error)
                    {{ __('Nothing is lost — your web address is still reserved. Trying again usually fixes it.') }}
                @elseif ($slow)
                    {{ __('This is taking longer than usual, which can happen at busy times. Your site keeps building — it will be waiting in My Websites.') }}
                @else
                    {{ __('This usually takes about a minute. No need to wait here — your site keeps building if you leave.') }}
                @endif
            </p>
        </div>

        {{-- Site identity --}}
        <div class="w-full rounded-xl border border-gray-200 bg-white p-4 text-left shadow-sm dark:border-white/10 dark:bg-white/5">
            <div class="flex items-center gap-3">
                <x-filament::icon icon="heroicon-o-globe-alt" class="h-6 w-6 shrink-0 text-gray-400" />
                <div class="min-w-0">
                    <p class="truncate font-semibold text-gray-950 dark:text-white">{{ $siteName }}</p>
                    <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ $domain }}</p>
                </div>
                <div class="ml-auto shrink-0">
                    <x-filament::badge :color="$ready ? 'success' : ($error ? 'danger' : 'warning')">
                        {{ $ready ? __('Live') : ($error ? __('Failed') : __('Building')) }}
                    </x-filament::badge>
                </div>
            </div>
        </div>

        {{-- Progress + staged checklist --}}
        @if (! $ready && ! $error)
            <div class="w-full space-y-3 text-left">
                <div class="flex items-baseline justify-between text-sm font-semibold text-gray-950 dark:text-white">
                    <span>{{ collect($this->stages())->firstWhere('state', 'current')['label'] ?? __('Almost ready') }}</span>
                    <span class="text-primary-600 dark:text-primary-400" style="font-variant-numeric: tabular-nums;">{{ $percent }}%</span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-white/10"
                     role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}" aria-label="{{ __('Website setup progress') }}">
                    <div class="h-full rounded-full bg-primary-500" style="width: {{ $percent }}%; transition: width 4.8s linear;"></div>
                </div>
                <ol class="space-y-2 pt-2">
                    @foreach ($this->stages() as $stage)
                        <li @class([
                            'flex items-center gap-2 text-sm',
                            'text-gray-950 dark:text-white font-medium' => $stage['state'] !== 'todo',
                            'text-gray-400 dark:text-gray-500' => $stage['state'] === 'todo',
                        ])>
                            @if ($stage['state'] === 'done')
                                <x-filament::icon icon="heroicon-m-check-circle" class="h-5 w-5 shrink-0 text-success-500" />
                            @elseif ($stage['state'] === 'current')
                                <x-filament::loading-indicator class="h-5 w-5 shrink-0 text-primary-500" />
                            @else
                                <span class="inline-block h-5 w-5 shrink-0 rounded-full border border-gray-300 dark:border-white/20" style="transform: scale(.8);"></span>
                            @endif
                            {{ $stage['label'] }}
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if ($error && $errorMessage)
            <div class="w-full rounded-lg p-3 text-left text-sm font-medium" role="alert"
                 style="background: rgba(192,26,59,.10); color: #c01a3b; border: 1px solid rgba(192,26,59,.22);">
                {{ \Illuminate\Support\Str::limit($errorMessage, 180) }}
            </div>
        @endif

        {{-- Actions --}}
        <div class="flex w-full flex-col items-center gap-3 pt-2">
            @if ($ready)
                {{-- Green: the site already exists — post-success actions. --}}
                @if ($this->editUrl())
                    <x-filament::button tag="a" :href="$this->editUrl()" size="lg" icon="heroicon-o-pencil-square" color="success" class="w-full justify-center">
                        {{ __('Start editing my site') }}
                    </x-filament::button>
                @endif

                <div class="flex w-full flex-col gap-3 sm:flex-row">
                    <x-filament::button tag="a" :href="$publicUrl" target="_blank" size="lg" icon="heroicon-o-arrow-top-right-on-square" color="gray" class="w-full justify-center">
                        {{ __('View site') }}
                    </x-filament::button>

                    @if ($loginUrl)
                        <x-filament::button tag="a" :href="$loginUrl" target="_blank" size="lg" icon="heroicon-o-key" color="gray" class="w-full justify-center">
                            {{ __('Log in to admin') }}
                        </x-filament::button>
                    @endif
                </div>

                <x-filament::link :href="$this->myWebsitesUrl()" class="inline-flex items-center px-2 text-sm" style="min-height:44px;">
                    {{ __('Go to My Websites') }}
                </x-filament::link>
            @elseif ($error)
                @if ($this->retryUrl())
                    <x-filament::button tag="a" :href="$this->retryUrl()" size="lg" icon="heroicon-o-arrow-path" color="primary" class="w-full justify-center sm:w-auto">
                        {{ __('Review and try again') }}
                    </x-filament::button>
                @endif
                <x-filament::link :href="$this->myWebsitesUrl()" class="inline-flex items-center px-2 text-sm" style="min-height:44px;">
                    {{ __('Go to My Websites') }}
                </x-filament::link>
            @else
                @if ($slow)
                    <x-filament::button wire:click="poll" size="lg" color="gray" icon="heroicon-o-arrow-path" outlined>
                        {{ __('Check now') }}
                    </x-filament::button>
                @endif
                <x-filament::link :href="$this->myWebsitesUrl()" class="inline-flex items-center px-2 text-sm" style="min-height:44px;">
                    {{ __('Go to My Websites') }}
                </x-filament::link>
            @endif
        </div>
    </div>
</x-filament-panels::page>
