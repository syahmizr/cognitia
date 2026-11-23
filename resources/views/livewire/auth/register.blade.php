<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Create an account')"
            :description="__('Enter your details below to get started')"
        />

        <div class="grid gap-2 text-sm">
            <div class="flex gap-3 rounded-xl border border-line bg-surface p-3">
                <x-notice-icon tone="teal" icon="home" size="sm" />
                <p class="text-ink-soft"><strong class="text-ink">{{ __('Parents:') }}</strong> {{ __('after registering you can create your child\'s profile.') }}</p>
            </div>
            <div class="flex gap-3 rounded-xl border border-line bg-surface p-3">
                <x-notice-icon tone="lavender" icon="envelope" size="sm" />
                <p class="text-ink-soft"><strong class="text-ink">{{ __('Caregivers and educators:') }}</strong> {{ __('register with the email address your invitation was sent to.') }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Full Name -->
            <flux:input
                name="name"
                :label="__('Full name')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Your full name')"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                viewable
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="register-user-button">
                {{ __('Create account') }}
            </flux:button>
        </form>

        <div class="text-center text-sm text-ink-muted">
            {{ __('Already have an account?') }}

            <flux:link :href="route('login')" wire:navigate>
                {{ __('Log in') }}
            </flux:link>
        </div>
    </div>
</x-layouts::auth>
