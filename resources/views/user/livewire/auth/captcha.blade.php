<div wire:ignore>
    @error('captcha')
    <div class="px-lg-4 px-0">
        <span class="text-danger">{{ $message }}</span>
    </div>
    @enderror

    <module type="captcha" data-callback="captchaResponse" />

    <script>
        function captchaResponse(token) {
            window.Livewire.emit('setCaptchaToken', token);
        }
    </script>
</div>
