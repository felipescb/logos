<x-layouts.public-auth :title="__('errors.session_expired_title')">
    <div class="mx-auto w-full max-w-2xl space-y-6 text-left">
        <flux:callout variant="warning" icon="exclamation-triangle">
            <flux:callout.heading>{{ __('errors.session_expired_title') }}</flux:callout.heading>
            <flux:callout.text>{{ $message ?? __('errors.session_expired_feedback') }}</flux:callout.text>
        </flux:callout>

        <flux:callout id="session-expired-guidance" variant="info" icon="information-circle" class="hidden">
            <flux:callout.heading>{{ __('errors.session_expired_guidance_title') }}</flux:callout.heading>
            <flux:callout.text>{{ __('errors.session_expired_guidance_text') }}</flux:callout.text>
        </flux:callout>

        <div class="flex flex-wrap gap-3">
            <flux:button type="button" variant="primary" onclick="window.location.reload()">
                {{ __('errors.try_again') }}
            </flux:button>
            <flux:button type="button" variant="ghost" onclick="window.location.href='{{ route('login') }}'">
                {{ __('auth.login') }}
            </flux:button>
        </div>
    </div>

    <script>
        (function () {
            var key = 'logos:419:autoreload-once';

            try {
                if (!window.sessionStorage.getItem(key)) {
                    window.sessionStorage.setItem(key, '1');
                    window.location.reload();
                    return;
                }

                window.sessionStorage.removeItem(key);
            } catch (error) {
                // Ignore storage errors and continue to guidance.
            }

            var guidance = document.getElementById('session-expired-guidance');
            if (guidance) {
                guidance.classList.remove('hidden');
            }
        })();
    </script>
</x-layouts.public-auth>
