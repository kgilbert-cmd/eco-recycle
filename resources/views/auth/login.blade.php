<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#1E3F35] font-semibold" />
            <x-text-input id="email"
                          class="block mt-1 w-full rounded-xl border-gray-300 focus:border-[#1E3F35] focus:ring-[#1E3F35]"
                          type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[#1E3F35] font-semibold" />
            <x-text-input id="password"
                          class="block mt-1 w-full rounded-xl border-gray-300 focus:border-[#1E3F35] focus:ring-[#1E3F35]"
                          type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="rounded border-gray-300 text-[#1E3F35] shadow-sm focus:ring-[#1E3F35]" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-[#1E3F35] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1E3F35]"
                   href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <!-- Tombol Masuk (Menggantikan x-primary-button) -->
        <div class="mt-6">
            <button type="submit"
                    class="w-full justify-center py-2.5 px-4 rounded-xl bg-[#1E3F35] hover:bg-[#162f28] text-white text-sm font-semibold transition">
                Masuk
            </button>
        </div>
    </form>
</x-guest-layout>