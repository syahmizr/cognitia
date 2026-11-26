<?php

namespace App\Livewire\Settings;

use App\Concerns\PasswordValidationRules;
use App\Models\AuditLog;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Laravel\Fortify\Features;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Security settings')]
class Security extends Component
{
    use PasswordValidationRules;

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * The code from the authenticator app, typed to confirm two-factor set-up.
     */
    public string $code = '';

    public bool $showingRecoveryCodes = false;

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => $this->currentPasswordRules(),
                'password' => $this->passwordRules(),
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => $validated['password'],
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        Flux::toast(variant: 'success', text: __('Password updated.'));
    }

    /**
     * Start turning on two-factor authentication: create a secret and recovery codes. It only
     * takes effect once the user confirms a code from their authenticator app.
     */
    public function enableTwoFactor(EnableTwoFactorAuthentication $enable): void
    {
        $enable(Auth::user());

        $this->showingRecoveryCodes = false;
        $this->reset('code');
    }

    /**
     * Confirm the authenticator app with a current code, which switches two-factor on.
     */
    public function confirmTwoFactor(ConfirmTwoFactorAuthentication $confirm): void
    {
        $this->validate(['code' => ['required', 'string', 'digits:6']]);

        try {
            $confirm(Auth::user(), $this->code);
        } catch (ValidationException) {
            $this->reset('code');

            throw ValidationException::withMessages(['code' => __('That code is not correct. Check the time on your phone and try the newest code.')]);
        }

        $this->reset('code');
        $this->showingRecoveryCodes = true;

        AuditLog::record('account.two_factor_enabled', Auth::user());

        Flux::toast(variant: 'success', text: __('Two-factor authentication is on.'));
    }

    /**
     * Show or hide the recovery codes.
     */
    public function toggleRecoveryCodes(): void
    {
        $this->showingRecoveryCodes = ! $this->showingRecoveryCodes;
    }

    /**
     * Replace the recovery codes; the old ones stop working.
     */
    public function regenerateRecoveryCodes(GenerateNewRecoveryCodes $generate): void
    {
        $generate(Auth::user());

        $this->showingRecoveryCodes = true;

        Flux::toast(variant: 'success', text: __('New recovery codes created. The old ones no longer work.'));
    }

    /**
     * Turn two-factor authentication off, or cancel an unfinished set-up.
     */
    public function disableTwoFactor(DisableTwoFactorAuthentication $disable): void
    {
        $wasOn = Auth::user()->hasEnabledTwoFactorAuthentication();

        $disable(Auth::user());

        $this->reset('code', 'showingRecoveryCodes');

        if ($wasOn) {
            AuditLog::record('account.two_factor_disabled', Auth::user());
        }

        Flux::modal('disable-two-factor')->close();
        Flux::toast(text: $wasOn ? __('Two-factor authentication is off.') : __('Two-factor set-up cancelled.'));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $user = Auth::user()->fresh();
        $pending = Features::canManageTwoFactorAuthentication() && $user->two_factor_secret !== null && $user->two_factor_confirmed_at === null;

        return view('livewire.settings.security', [
            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
            'twoFactorPending' => $pending,
            'qrCodeSvg' => $pending ? $user->twoFactorQrCodeSvg() : null,
            'setupKey' => $pending ? decrypt($user->two_factor_secret) : null,
            'recoveryCodes' => $user->two_factor_recovery_codes !== null && $this->showingRecoveryCodes ? $user->recoveryCodes() : [],
        ]);
    }
}
