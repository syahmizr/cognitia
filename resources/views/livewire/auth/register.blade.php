
<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">

        <x-auth-header
            :title="__('Create an account')"
            :description="__('Enter your details below to get started')"
        />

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
                placeholder="Your full name"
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

            <!-- Register Button -->
            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
            >
                {{ __('Create account') }}
            </flux:button>

        </form>

        <!-- Login Link -->
        <div class="text-center text-sm text-zinc-600 dark:text-zinc-400">
            Already have an account?

            <flux:link :href="route('login')" wire:navigate>
                Log in
            </flux:link>
        </div>

    </div>
</x-layouts::auth>
