<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Security settings') }}</flux:heading>

    <x-settings.layout :heading="__('Update password')" :subheading="__('Ensure your account is using a long, random password to stay secure')">
        <form method="POST" wire:submit="updatePassword" class="mt-6 space-y-6">
            <flux:input
                wire:model="current_password"
                :label="__('Current password')"
                type="password"
                required
                autocomplete="current-password"
                viewable
            />
            <flux:input
                wire:model="password"
                :label="__('New password')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />
            <flux:input
                wire:model="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit" data-test="update-password-button">{{ __('Save') }}</flux:button>
            </div>
        </form>

        @if (\Laravel\Fortify\Features::canManageTwoFactorAuthentication())
        <section class="mt-12 border-t border-line pt-8" aria-labelledby="two-factor-heading">
            <div class="flex flex-wrap items-center gap-3">
                <flux:heading id="two-factor-heading" size="lg">{{ __('Two-factor authentication') }}</flux:heading>
                @if ($twoFactorEnabled)
                    <x-status tone="low" :label="__('On')" />
                @elseif ($twoFactorPending)
                    <x-status tone="med" :label="__('Set-up not finished')" />
                @else
                    <span class="text-sm text-ink-muted">{{ __('Off') }}</span>
                @endif
            </div>
            <flux:text class="mt-2">{{ __('Add a second step when you log in: after your password, you type a 6-digit code from an authenticator app on your phone, such as Google Authenticator or Microsoft Authenticator. This keeps your child\'s records safe even if someone learns your password.') }}</flux:text>

            @if ($twoFactorEnabled)
                <div class="mt-6 rounded-[1.5rem] bg-surface-muted p-5">
                    <p class="font-medium text-ink">{{ __('Recovery codes') }}</p>
                    <p class="mt-1 text-sm text-ink-soft">{{ __('If you lose your phone, each of these codes lets you log in once. Keep them somewhere safe, such as a password manager.') }}</p>

                    @if ($recoveryCodes !== [])
                        <ul class="mt-4 grid grid-cols-2 gap-2 font-mono text-sm" data-test="recovery-codes">
                            @foreach ($recoveryCodes as $recoveryCode)
                                <li class="rounded-lg bg-surface px-3 py-2 text-ink">{{ $recoveryCode }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-2">
                        <flux:button size="sm" wire:click="toggleRecoveryCodes" :icon="$recoveryCodes === [] ? 'eye' : 'eye-slash'">{{ $recoveryCodes === [] ? __('Show recovery codes') : __('Hide recovery codes') }}</flux:button>
                        <flux:button size="sm" variant="ghost" icon="arrow-path" wire:click="regenerateRecoveryCodes">{{ __('Create new codes') }}</flux:button>
                    </div>
                </div>

                <flux:modal.trigger name="disable-two-factor">
                    <flux:button variant="danger" class="mt-6">{{ __('Turn off two-factor authentication') }}</flux:button>
                </flux:modal.trigger>
            @elseif ($twoFactorPending)
                <ol class="mt-6 space-y-6">
                    <li>
                        <p class="font-medium text-ink">{{ __('1. Scan this QR code with your authenticator app') }}</p>
                        <div class="mt-3 inline-block rounded-2xl bg-white p-3 shadow-xs" data-test="two-factor-qr">{!! $qrCodeSvg !!}</div>
                        <p class="mt-3 text-sm text-ink-soft">{{ __('Cannot scan it? Enter this key in the app instead:') }}</p>
                        <p class="mt-1 font-mono text-sm tracking-wider text-ink select-all">{{ $setupKey }}</p>
                    </li>
                    <li>
                        <form wire:submit="confirmTwoFactor" class="space-y-4">
                            <flux:input wire:model="code" :label="__('2. Type the 6-digit code the app shows')" inputmode="numeric" autocomplete="one-time-code" maxlength="6" class="max-w-48" />
                            <div class="flex flex-wrap gap-2">
                                <flux:button type="submit" variant="primary" data-test="confirm-two-factor">{{ __('Confirm and turn on') }}</flux:button>
                                <flux:button type="button" variant="ghost" wire:click="disableTwoFactor">{{ __('Cancel') }}</flux:button>
                            </div>
                        </form>
                    </li>
                </ol>
            @else
                <flux:button variant="primary" icon="shield-check" class="mt-6" wire:click="enableTwoFactor" data-test="enable-two-factor">{{ __('Turn on two-factor authentication') }}</flux:button>
            @endif
        </section>

        <flux:modal name="disable-two-factor" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Turn off two-factor authentication?') }}</flux:heading>
                    <flux:text class="mt-2">{{ __('You will log in with your password only. Your recovery codes will stop working.') }}</flux:text>
                </div>
                <div class="flex justify-end gap-2">
                    <flux:modal.close><flux:button variant="ghost">{{ __('Keep it on') }}</flux:button></flux:modal.close>
                    <flux:button variant="danger" wire:click="disableTwoFactor">{{ __('Turn off') }}</flux:button>
                </div>
            </div>
        </flux:modal>
        @endif
    </x-settings.layout>

</section>
