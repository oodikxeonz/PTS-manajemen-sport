<x-guest-layout>
    <!-- Card Register -->
    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-1 rounded-2xl shadow-2xl">
        <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl">
            
            <!-- Header -->
            <div class="text-center mb-6">
                    
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                   <a href="/">
                    <img src="/image/logo-SMK.jpg" alt="" srcset="" class="w-72 h-fith">
                </a>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Akun</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Buat akun untuk menggunakan sistem inventaris olahraga</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-between mt-6">
                    <a class="text-sm text-indigo-600 hover:underline dark:text-indigo-400" href="{{ route('login') }}">
                        {{ __('Sudah punya akun? Login') }}
                    </a>

                    <x-primary-button class="ms-3">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
