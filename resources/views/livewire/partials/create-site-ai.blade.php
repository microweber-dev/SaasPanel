{{-- "Describe your website" (AI build prompt). Shared by both positions of the
     create form: first when the visitor came via "Build with AI", last otherwise. --}}
<div class="mwc-field">
    <label class="mwc-label" for="mwc-ai">
        {{ __('Describe your website') }}
        @unless ($focusAi) <span class="mwc-opt">({{ __('optional') }})</span> @endunless
    </label>
    <textarea id="mwc-ai" class="mwc-textarea" wire:model="ai_prompt" rows="3" maxlength="1000"
              @if ($focusAi) autofocus @endif
              placeholder="{{ __('e.g. a cozy pizza restaurant in Chicago with a menu, gallery and contact page') }}"></textarea>
    <p class="mwc-help">
        @if ($focusAi)
            {{ __('One or two sentences is enough. You can keep chatting with the assistant inside the editor.') }}
        @else
            {{ __('Describe it and the AI assistant builds your pages when the editor opens. Leave empty to start from the template as it is.') }}
        @endif
    </p>
</div>
