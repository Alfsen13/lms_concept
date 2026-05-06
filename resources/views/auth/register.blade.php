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
                <h2 class="text-3xl font-bold text-gray-900">Buat Akun</h2>
                <p class="mt-2 text-gray-600">Bergabunglah dengan platform pembelajaran kami</p>
            </div>

            <!-- Register Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Full Name')" class="text-sm font-semibold text-gray-700" />
                        <x-text-input 
                            id="name" 
                            class="block mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition" 
                            type="text" 
                            name="name" 
                            :value="old('name')" 
                            placeholder="Nama lengkap Anda"
                            required 
                            autofocus 
                            autocomplete="name" 
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600 text-sm" />
                    </div>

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
                            autocomplete="username" 
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Role Selection -->
                    <div>
                        <x-input-label for="role" :value="__('Select Role')" class="text-sm font-semibold text-gray-700" />
                        <select 
                            id="role" 
                            name="role" 
                            class="block mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition bg-white"
                            required
                        >
                            <option value="">-- Pilih Role --</option>
                            <option value="murid" {{ old('role') === 'murid' ? 'selected' : '' }}>
                                Siswa (Murid)
                            </option>
                            <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>
                                Guru (Pengajar)
                            </option>
                        </select>
                        <p class="mt-1 text-sm text-gray-500">
                            <span id="role-info" class="block mt-1"></span>
                        </p>
                        <x-input-error :messages="$errors->get('role')" class="mt-2 text-red-600 text-sm" />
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
                            autocomplete="new-password" 
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-gray-700" />
                        <x-text-input 
                            id="password_confirmation" 
                            class="block mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition"
                            type="password"
                            name="password_confirmation" 
                            placeholder="••••••••"
                            required 
                            autocomplete="new-password" 
                        />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start">
                        <input 
                            id="terms" 
                            type="checkbox" 
                            class="w-4 h-4 mt-1 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" 
                            name="terms"
                            required
                        >
                        <label for="terms" class="ms-2 text-sm text-gray-600">
                            Saya setuju dengan <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Kebijakan Privasi</a> dan <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Syarat Layanan</a>
                        </label>
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow-md hover:shadow-lg">
                        {{ __('Create Account') }}
                    </button>
                </form>

                <!-- Already Registered Link -->
                <div class="mt-6 text-center border-t border-gray-200 pt-6">
                    <span class="text-sm text-gray-600">Sudah punya akun? </span>
                    <a 
                        href="{{ route('login') }}" 
                        class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition"
                    >
                        {{ __('Login') }}
                    </a>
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

    <script>
        // Role info updater
        const roleSelect = document.getElementById('role');
        const roleInfo = document.getElementById('role-info');
        
        function updateRoleInfo() {
            const role = roleSelect.value;
            if (role === 'murid') {
                roleInfo.textContent = '✓ Akun siswa akan aktif segera setelah registrasi';
            } else if (role === 'guru') {
                roleInfo.textContent = '⚠ Akun guru memerlukan verifikasi admin sebelum dapat digunakan';
            } else {
                roleInfo.textContent = '';
            }
        }
        
        roleSelect.addEventListener('change', updateRoleInfo);
        updateRoleInfo(); // Initialize on load
    </script>
</x-guest-layout>
