<x-guest-layout>
    
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window,document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
 fbq('init', '1615388542423962'); 
fbq('track', 'PageView');
</script>
<noscript>
 <img height="1" width="1" 
src="https://www.facebook.com/tr?id=1615388542423962&ev=PageView
&noscript=1"/>
</noscript>
<!-- End Meta Pixel Code -->


    
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.2.1/build/css/intlTelInput.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.2.1/build/js/intlTelInput.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger">
                {{ $error }}
            </div>
        @endforeach
    @endif

    <!-- Welcome Text -->
    <div class="text-center mb-6">
        <h2 class="text-3xl font-semibold text-gray-800">{{ __('Welcome! Create your account') }}</h2>
        <p class="text-gray-600 mt-2">{{ __('Please fill in the details below to get started.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')"
                required autocomplete="username" placeholder="Enter your desired username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autocomplete="email" placeholder="youremail@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Phone Number -->
        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" required
                autocomplete="phone" placeholder="+2347089834455" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Gender -->
        <div>
            <x-input-label for="gender" :value="__('Gender')" />
            <x-select-gender-input id="gender" class="block mt-1 w-full" name="gender" :value="old('gender')" required />
            <x-input-error :messages="$errors->get('gender')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- State -->
        <div>
            <x-input-label for="state" :value="__('State')" />
            <x-select-state-input id="state" class="block mt-1 w-full" name="state" :value="old('state')" required />
            <x-input-error :messages="$errors->get('state')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" placeholder="Create a strong password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
            <small class="text-gray-500">Password should be at least 8 characters long, include numbers and special
                characters.</small>
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password"
                placeholder="Re-enter your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
        </div>
        
              <!-- Random Number Verification Section -->
        <div class="mt-4 flex items-center">
            <x-text-input type="text" id="random_number" name="random_number" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                placeholder="Verification Code" style="width: 50%; margin-right: 10px;" />
            <label for="random_number" class="block font-medium text-gray-700 mr-2"
                style="background-color: #e0f7fa; text-align: center; padding: 5px; border-radius: 5px; color: red; font-weight: bold; width: 50%;">{{ session('random_numbers') }}</label>
        </div>
        <div>
            <x-input-error :messages="$errors->get('captcha')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="flex justify-between items-center mt-6">
            <div class="flex items-center space-x-2">
                <x-primary-button class="w-full sm:w-auto">
                    {{ __('Register') }}
                </x-primary-button>
            </div>

            <a class="text-sm text-blue-600 hover:text-blue-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
        </div>
    </form>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const phoneInputField = document.querySelector("#phone");
            const phoneInput = window.intlTelInput(phoneInputField, {
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.2.1/build/js/utils.min.js",
            });
        });
    </script>
</x-guest-layout>
