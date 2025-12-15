<title>Edit Profile</title>

<x-app-layout>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                Edit Profile
            </h2>
            <a href="javascript:history.back()" 
               class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-900 transition">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Update Profile Information --}}
            <div class="bg-white shadow-lg rounded-2xl p-6 sm:p-8 transition hover:shadow-xl">
                <div class="mb-6 border-b pb-3">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-user text-emerald-500"></i>
                        Profile Information
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Update your account’s profile details and email address.
                    </p>
                </div>
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password --}}
            <div class="bg-white shadow-lg rounded-2xl p-6 sm:p-8 transition hover:shadow-xl">
                <div class="mb-6 border-b pb-3">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-lock text-emerald-500"></i>
                        Update Password
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Ensure your account is using a strong, unique password.
                    </p>
                </div>
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Delete User Account --}}
            <div class="bg-white shadow-lg rounded-2xl p-6 sm:p-8 border-t-4 border-red-500 transition hover:shadow-xl">
                <div class="mb-6 border-b pb-3">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-user-slash text-red-500"></i>
                        Delete Account
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Once your account is deleted, all of its resources and data will be permanently removed.
                    </p>
                </div>
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
