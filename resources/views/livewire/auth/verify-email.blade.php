<x-layouts::auth :title="__('Verify email')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Verify your email address')"
            :description="__('Before continuing, please verify your email address by clicking the link we just emailed to you.')" />

        @if (session('status') === 'verification-link-sent')
            <flux:text class="text-center font-medium !text-green-600 !dark:text-green-400">
                {{ __('A new verification link has been sent to your email address.') }}
            </flux:text>
        @endif

        <flux:text class="text-center text-sm">
            {{ __('Email verification proves you own this address, which is required before you can accept an invitation to a child\'s profile.') }}
        </flux:text>

        <div class="flex flex-col items-center justify-between space-y-3">
            <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                @csrf
                <flux:button type="submit" variant="primary" class="w-full" data-test="resend-verification-button">
                    {{ __('Resend verification email') }}
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="text-sm cursor-pointer" data-test="logout-button">
                    {{ __('Log out') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
