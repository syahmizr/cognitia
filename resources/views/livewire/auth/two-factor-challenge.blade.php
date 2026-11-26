<x-layouts::auth :title="__('Two-factor authentication')">
    <div class="flex flex-col gap-6" x-data="{ recovery: @js($errors->has('recovery_code')) }">
        <x-auth-header :title="__('Two-factor authentication')"
            :description="__('Enter the 6-digit code from your authenticator app to finish logging in.')" />

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="flex flex-col gap-6">
            @csrf

            <div x-show="! recovery">
                <flux:input
                    name="code"
                    :label="__('Authentication code')"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    pattern="[0-9]*"
                    maxlength="6"
                    autofocus
                    x-bind:disabled="recovery"
                    placeholder="123456"
                />
            </div>

            <div x-show="recovery" x-cloak>
                <flux:input
                    name="recovery_code"
                    :label="__('Recovery code')"
                    autocomplete="off"
                    x-bind:disabled="! recovery"
                    :description="__('Use one of the recovery codes you saved when you turned on two-factor authentication. Each code works once.')"
                />
            </div>

            <flux:button variant="primary" type="submit" class="w-full" data-test="two-factor-submit">{{ __('Log in') }}</flux:button>
        </form>

        <button type="button" class="text-center text-sm font-medium text-ink underline underline-offset-4 hover:decoration-transparent"
            x-on:click="recovery = ! recovery">
            <span x-show="! recovery">{{ __('Use a recovery code instead') }}</span>
            <span x-show="recovery" x-cloak>{{ __('Use an authentication code instead') }}</span>
        </button>
    </div>
</x-layouts::auth>
