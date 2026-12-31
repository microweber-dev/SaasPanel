{{--
    Funnel progress indicator. $current = 1 (choose template), 2 (name your
    site) or 3 (start editing). Pass 4 to render every step as done.
--}}
@php
    $current = (int) ($current ?? 1);
    $flowSteps = [
        1 => __('Choose a template'),
        2 => __('Name your site'),
        3 => __('Start editing'),
    ];
@endphp
<ol class="mwc-steps" aria-label="{{ __('Progress') }}">
    @foreach ($flowSteps as $n => $label)
        @php $state = $n < $current ? 'is-done' : ($n === $current ? 'is-current' : ''); @endphp
        @if ($n > 1)
            <li class="mwc-step-line {{ $n <= $current ? 'is-done' : '' }}" aria-hidden="true"></li>
        @endif
        <li class="mwc-step {{ $state }} {{ $current > 3 && $n === 3 ? 'is-labelled' : '' }}" @if ($n === $current) aria-current="step" @endif>
            <span class="mwc-step-num">
                @if ($n < $current)
                    <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3.5 8.5l3 3 6-6.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @else
                    {{ $n }}
                @endif
            </span>
            <span class="mwc-step-label">{{ $label }}</span>
        </li>
    @endforeach
</ol>
