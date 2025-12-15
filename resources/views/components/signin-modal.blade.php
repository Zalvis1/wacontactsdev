<div 
    x-data="{ open: false }"
    @open-signin.window="open = true"
    @keydown.escape.window="open = false"
>
    <!-- Trigger Button -->
    <button 
        @click="open = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700"
    >
        Sign In
    </button>

    <!-- Modal Background -->
    <div
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 z-40"
    ></div>

    <!-- Modal Box -->
    <div
        x-show="open"
        x-transition
        class="fixed z-50 inset-0 flex items-center justify-center p-4"
    >
        <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-6 space-y-5">

            <!-- Close Button -->
            <button 
                @click="open = false"
                class="absolute right-5 top-5 text-gray-400 hover:text-gray-600 text-xl"
            >
                &times;
            </button>

            <div class="text-center space-y-2">
                <h2 class="text-2xl font-bold">Welcome Back</h2>
                <p class="text-gray-600 text-sm">Sign in to continue</p>
            </div>

            <!-- Google Login -->
            <a 
                href="{{ url('/auth/google') }}"
                class="flex items-center justify-center gap-3 bg-white border border-gray-300 hover:bg-gray-50 py-2 rounded-lg font-medium"
            >
                <img src="{{ asset('assets/images/google.svg') }}" class="w-5">
                Sign in with Google
            </a>

            <div class="flex items-center gap-4">
                <span class="flex-1 h-[1px] bg-gray-300"></span>
                <span class="text-gray-500 text-sm">OR</span>
                <span class="flex-1 h-[1px] bg-gray-300"></span>
            </div>

            <!-- Email Login -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Email</label>
                    <input 
                        type="email"
                        name="email"
                        required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Password</label>
                    <input 
                        type="password"
                        name="password"
                        required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700"
                >
                    Sign In
                </button>
            </form>

            <p class="text-center text-sm text-gray-600">
                Don’t have an account? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
                    Sign up
                </a>
            </p>

        </div>
    </div>
</div>
