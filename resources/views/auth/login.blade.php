<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-2xl">LMS</span>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
                <p class="mt-2 text-gray-600">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Login Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-gray-700" />
                        <x-text-input 
                            id="email" 
                            class="block mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition" 
                            type="email" 
                            name="email" 
                            :value="old('email')" 
                            placeholder="email@example.com"
                            required 
                            autofocus 
                            autocomplete="username" 
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-gray-700" />
                        <x-text-input 
                            id="password" 
                            class="block mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required 
                            autocomplete="current-password" 
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            class="w-4 h-4 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" 
                            name="remember"
                        >
                        <label for="remember_me" class="ms-2 text-sm text-gray-600">
                            {{ __('Remember me') }}
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow-md hover:shadow-lg">
                        {{ __('Log in') }}
                    </button>
                </form>

                <!-- Forgot Password & Register Links -->
                <div class="mt-6 space-y-4 text-center">
                    @if (Route::has('password.request'))
                        <div>
                            <a 
                                href="{{ route('password.request') }}" 
                                class="text-sm text-blue-600 hover:text-blue-700 font-medium transition"
                            >
                                {{ __('Forgot your password?') }}
                            </a>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-gray-200">
                        <span class="text-sm text-gray-600">Belum punya akun? </span>
                        <a 
                            href="{{ route('register') }}" 
                            class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition"
                        >
                            {{ __('Register') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <a href="/" class="text-sm text-gray-600 hover:text-gray-900 font-medium transition">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
