<x-guest-layout>
    <meta name="description" content="Wacontacts helps you gain viewers, followers and boost your contacts on WhatsApp through effective marketing strategies.">
    <meta name="keywords" content="contact gain, WhatsApp boost, marketing strategies, Wacontacts, Gain Contacts WhatsApp, Boost Followers, WhatsApp Promotion, Advert WhatsApp,">
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Welcome Text -->
    <div class="text-center mb-6">
        <h2 class="text-3xl font-semibold text-gray-800">{{ __('Welcome back! Please log in to your account.') }}</h2>
        <p class="text-gray-600 mt-2">{{ __('Enter your username or email address along with your password to access your account.') }}</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

                <!-- Username or Email Address -->
        <div>
            <x-input-label for="login" :value="__('Username or Email')" />
            <x-text-input id="login" class="block mt-1 w-full" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div> <br/>
        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative">
                <x-text-input id="password" name="password" type="password"
                    class="block mt-1 w-full"
                    required autocomplete="new-password" placeholder="Enter Password" />
                <!-- Toggle Icon Inside Input -->
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer"
                    onclick="togglePassword('password', this)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                      9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>


        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <a class="ms-3 text-sm text-blue-600 hover:text-blue-800" href="{{ route('register') }}">
                {{ __('Not registered?') }}
            </a>

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    
      <div class="flex items-center gap-3 my-6">
    <div class="flex-1 h-px bg-gray-300"></div>
    <span class="text-gray-500 text-sm">OR</span>
    <div class="flex-1 h-px bg-gray-300"></div>
</div>

<a href="{{ route('google.redirect') }}"
   class="w-full flex items-center justify-center gap-2 border border-gray-300 rounded-lg py-2 px-4 hover:bg-gray-100 transition">
    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5 h-5"/>
    <span>Sign in with Google</span>
</a>
    
</x-guest-layout>
