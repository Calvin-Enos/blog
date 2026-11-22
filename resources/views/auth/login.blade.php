<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold tracking-tight">{{ __('Welcome back') }}</h1>
    <p class="mt-2 text-sm">{{ __('Sign in to keep reading and writing.') }}</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')"
                          required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs underline decoration-dotted underline-offset-4">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block mt-2 w-full" type="password" name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember me -->
        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
            <input id="remember_me" type="checkbox" name="remember" class="rounded focus:ring-[#7A6242]/30 focus:ring-offset-0">
            <span class="text-sm">{{ __('Remember me') }}</span>
        </label>

        <x-primary-button class="w-full justify-center py-3 text-sm normal-case tracking-wide">
            {{ __('Log in') }}
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <div class="mt-8 border-t border-dashed border-[#D6C7AE] pt-6 text-center text-sm text-[#8A7660]">
            {{ __('No account yet?') }}
            <a href="{{ route('register') }}" class="font-semibold text-[#3B2F25] underline underline-offset-4 hover:text-[#7A6242]">{{ __('Create one') }}</a>
        </div>
    @endif
</x-guest-layout>
