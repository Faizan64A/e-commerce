@if (\App\Support\Recaptcha::enabled())
    <input type="hidden" name="g-recaptcha-response" value="">
    @error('g-recaptcha-response')
        <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
    @pushOnce('scripts')
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
        <script>
            window.RECAPTCHA_SITE_KEY = @json(config('services.recaptcha.site_key'));
            window.executeRecaptcha = function (action) {
                const key = window.RECAPTCHA_SITE_KEY;
                if (! key) {
                    return Promise.resolve('');
                }

                return new Promise((resolve, reject) => {
                    if (typeof grecaptcha === 'undefined') {
                        reject(new Error('Security check is still loading. Please try again.'));
                        return;
                    }

                    grecaptcha.ready(() => {
                        grecaptcha.execute(key, { action: action || 'submit' }).then(resolve).catch(reject);
                    });
                });
            };

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (! (form instanceof HTMLFormElement)) {
                    return;
                }

                const action = form.getAttribute('data-recaptcha-action');
                if (! action || form.dataset.recaptchaComplete === '1') {
                    return;
                }

                event.preventDefault();
                window.executeRecaptcha(action).then((token) => {
                    const input = form.querySelector('input[name="g-recaptcha-response"]');
                    if (input) {
                        input.value = token;
                    }
                    form.dataset.recaptchaComplete = '1';
                    form.submit();
                }).catch((error) => {
                    alert(error.message || 'Security check failed. Please try again.');
                });
            });
        </script>
    @endPushOnce
@endif
