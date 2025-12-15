<x-guest-layout>
    <!-- Registration Page -->
    <div class="max-w-xl mx-auto py-10 px-6 lg:px-0">

        <!-- Show All Validation Errors -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Page.header -->
        <header class="text-center mb-8">
            <h1 class="text-3xl font-semibold text-gray-800">{{ __('Create your account') }}</h1>
            <p class="mt-1 text-gray-600">{{ __('Fill in the details below to get started.') }}</p>
        </header>
        
        <a href="{{ route('google.redirect') }}"
   class="w-full flex items-center justify-center gap-2 border border-gray-300 rounded-lg py-2 px-4 hover:bg-gray-100 transition">
    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5 h-5"/>
    <span>Sign up with Google</span>
</a>

    <div class="flex items-center gap-3 my-6">
    <div class="flex-1 h-px bg-gray-300"></div>
    <span class="text-gray-500 text-sm">OR</span>
    <div class="flex-1 h-px bg-gray-300"></div>
</div>

        <!-- Registration.form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <!-- Username -->
            <div>
                <x-input-label for="username" :value="__('Username')" />
                <x-text-input
                    id="username"
                    name="username"
                    type="text"
                    class="mt-1 block w-full"
                    required
                    placeholder="{{ __('Enter your desired username') }}"
                    :value="old('username')"
                    autofocus
                />
                <x-input-error :messages="$errors->get('username')" class="mt-2" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    class="mt-1 block w-full"
                    required
                    placeholder="you@example.com"
                    :value="old('email')"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Phone -->
            <div>
                <x-input-label for="phone" :value="__('Phone Number')" />
                <x-text-input
                    id="phone"
                    name="phone"
                    type="tel"
                    class="mt-1 block w-full"
                    required
                    placeholder="+2347089834455"
                    :value="old('phone')"
                />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <!-- Gender -->
            <div>
                <x-input-label for="gender" :value="__('Gender')" />
                <x-select-gender-input
                    id="gender"
                    name="gender"
                    class="mt-1 block w-full"
                    :selected="old('gender')"
                    required
                />
                <x-input-error :messages="$errors->get('gender')" class="mt-2" />
            </div>

            <!-- State -->
            <div>
                <x-input-label for="state" :value="__('State')" />
                <x-select-state-input
                    id="state"
                    name="state"
                    class="mt-1 block w-full"
                    :selected="old('state')"
                    required
                />
                <x-input-error :messages="$errors->get('state')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-1 block w-full pr-10 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required
                        placeholder="{{ __('Create a strong password') }}"
                        autocomplete="new-password"
                    />
                    <button type="button" class="absolute inset-y-0 right-0 flex items-center pr-3" onclick="togglePassword('password', this)">
                        <x-heroicon-o-eye class="h-5 w-5 text-gray-500" />
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                <p class="text-sm text-gray-500 mt-1">{{ __('Minimum 8 characters, include numbers & symbols.') }}</p>
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <div class="relative">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="mt-1 block w-full pr-10 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required
                        placeholder="{{ __('Re‑enter your password') }}"
                        autocomplete="new-password"
                    />
                    <button type="button" class="absolute inset-y-0 right-0 flex items-center pr-3" onclick="togglePassword('password_confirmation', this)">
                        <x-heroicon-o-eye class="h-5 w-5 text-gray-500" />
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

<!-- CAPTCHA -->
<div class="mt-4">
    <label class="block font-medium text-sm text-gray-700">Security Check</label>
    <p class="text-sm text-gray-600 mb-1">Type the answer to the question shown below.</p>

    <div class="flex items-center space-x-2">
        <img id="captchaImg" src="{{ captcha_src('math') }}" 
             alt="Click to change the question" 
             title="Click to change the question"
             class="cursor-pointer"
             onclick="refreshCaptcha()" />
        
        <span class="text-xl font-semibold text-gray-800">=</span>

        <x-text-input name="captcha" placeholder="Your answer..." required />
    </div>

    <x-input-error :messages="$errors->get('captcha')" class="mt-2 text-sm text-red-600" />
</div>



<script>
    function refreshCaptcha() {
        fetch('{{ route('captcha.refresh') }}?type=math', { cache: 'no-store' })
            .then(r => r.text())
            .then(src => document.getElementById('captchaImg').src = src);
    }
</script>


            <!-- Submit -->
            <div class="flex items-center justify-between mt-8">
                <x-primary-button>{{ __('Register') }}</x-primary-button>
                <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">{{ __('Already registered?') }}</a>
            </div>

            <!-- Support link -->
            <p class="text-center text-sm text-gray-600 mt-6">
                {{ __('Having issues?') }}
                <a href="https://wa.me/+2347089837965" class="text-blue-600 hover:underline">{{ __('Contact Support') }}</a>
            </p>
        </form>
    </div>

    <!-- Scripts -->
    <script>
        // Password visibility toggle
        function togglePassword(id, el) {
            const input = document.getElementById(id);
            const type = input.type === 'password' ? 'text' : 'password';
            input.type = type;
            // Swap icon (Heroicons outline eye / eye-off)
            el.innerHTML = type === 'password'
                ? `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>`
                : `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.943-9.542-7a9.958 9.958 0 011.563-3.09m2.337-2.745A9.956 9.956 0 0112 5c4.478 0 8.269 2.943 9.542 7a9.97 9.97 0 01-1.307 2.99M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" /></svg>`;
        }

        // Force lowercase emails
        document.getElementById('email').addEventListener('input', e => {
            e.target.value = e.target.value.toLowerCase();
        });

        // Refresh CAPTCHA on click
        document.getElementById('captchaImg').addEventListener('click', refreshCaptcha);
        function refreshCaptcha() {
            fetch('{{ route('captcha.refresh') }}', { cache: 'no-store' })
                .then(r => r.text())
                .then(src => document.getElementById('captchaImg').src = src + '&rand=' + Date.now());
        }
    </script>


</x-guest-layout>
