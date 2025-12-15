<x-app-layout>
    <div class="min-h-screen bg-gray-50">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 py-8 shadow">
            <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-white">
                <div class="flex items-center gap-4">
                    <img src="{{ auth()->user()->gender === 'Male' ? asset('assets/images/male-avatar.webp') : asset('assets/images/female-avatar.webp') }}" class="w-20 h-20 rounded-full border-4 border-white shadow-lg" alt="User Avatar">
                    <div>
                        <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
                        <p class="text-emerald-100">{{ Auth::user()->email }}</p>
                        <p class="text-sm text-emerald-200">Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                    </div>
                </div>

                <div class="flex gap-3 mt-6 md:mt-0">
                    <a href="{{ route('profile.edit') }}" class="bg-white text-emerald-600 font-medium px-5 py-2 rounded-lg shadow hover:bg-emerald-50 transition">
                        <i class="fa-solid fa-pen me-1"></i> Edit Profile
                    </a>
                    <a href="{{ route('pricing') }}" class="bg-yellow-400 text-gray-900 font-medium px-5 py-2 rounded-lg shadow hover:bg-yellow-500 transition">
                        <i class="fa-solid fa-crown me-1"></i> Upgrade Plan
                    </a>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <main class="max-w-6xl mx-auto py-10 px-6 space-y-10">

            {{-- Quick Navigation --}}
            <div class="grid md:grid-cols-3 gap-6">
                <a href="{{ route('ads') }}" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition text-center group">
                    <i class="fa-solid fa-bullhorn text-3xl text-emerald-500 group-hover:text-emerald-600 mb-3"></i>
                    <h3 class="font-semibold text-gray-800">My Promotions</h3>
                    <p class="text-gray-500 text-sm mt-1">View and manage all your ad promotions.</p>
                </a>

                <a href="{{ route('point') }}" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition text-center group">
                    <i class="fa-solid fa-coins text-3xl text-yellow-500 group-hover:text-yellow-600 mb-3"></i>
                    <h3 class="font-semibold text-gray-800">Transactions</h3>
                    <p class="text-gray-500 text-sm mt-1">Track your transactions and points.</p>
                </a>

                <a href="{{ route('pricing') }}" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition text-center group">
                    <i class="fa-solid fa-gem text-3xl text-purple-500 group-hover:text-purple-600 mb-3"></i>
                    <h3 class="font-semibold text-gray-800">Upgrade Plan</h3>
                    <p class="text-gray-500 text-sm mt-1">Explore premium features and plans.</p>
                </a>
            </div>

            {{-- Account Overview --}}
            <div class="grid md:grid-cols-2 gap-6">
                {{-- Account Info --}}
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Information</h3>
                    <div class="space-y-3 text-gray-600">
                        <p><span class="font-semibold">Email:</span> {{ Auth::user()->email }}</p>
                        <p><span class="font-semibold">Phone:</span> {{ Auth::user()->phone ?? 'Not provided' }}</p>
                        <p><span class="font-semibold">Contacts Saved:</span> {{ Auth::user()->contacts_count ?? 0 }}</p>
                        <p><span class="font-semibold">WhatsApp Sync:</span> 
                            <span class="{{ Auth::user()->whatsapp_linked ? 'text-green-600' : 'text-red-500' }}">
                                {{ Auth::user()->whatsapp_linked ? 'Connected' : 'Not connected' }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- Subscription Info --}}
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Subscription</h3>
                    <div class="text-gray-600 space-y-3">
                        <p><span class="font-semibold">Plan:</span> {{ Auth::user()->plan ?? 'Free' }}</p>
                        <p><span class="font-semibold">Renewal Date:</span> {{ Auth::user()->renewal_date ?? 'N/A' }}</p>
                        <p><span class="font-semibold">Status:</span> 
                            <span class="font-medium {{ Auth::user()->status === 'Active' ? 'text-green-600' : 'text-red-500' }}">
                                {{ Auth::user()->status ?? 'Active' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Future Integrations --}}
            <div class="grid md:grid-cols-2 gap-6">
                {{-- WhatsApp CRM --}}
                <div class="bg-white rounded-2xl shadow p-6 text-center relative">
                    <span class="absolute top-3 right-3 text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full">Coming Soon</span>
                    <i class="fa-brands fa-whatsapp text-4xl text-green-500 mb-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800">WhatsApp CRM</h3>
                    <p class="text-gray-500 mt-2">Manage leads and automate follow-ups directly from your WhatsApp dashboard.</p>
                </div>

                {{-- WaContacts Extension --}}
                <div class="bg-white rounded-2xl shadow p-6 text-center relative">
                    <span class="absolute top-3 right-3 text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full">Coming Soon</span>
                    <i class="fa-solid fa-plug text-4xl text-blue-500 mb-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800">WaContacts Extension</h3>
                    <p class="text-gray-500 mt-2">Save unknown WhatsApp contacts and sync your WaContacts data with Chrome.</p>
                </div>
            </div>

            {{-- Support --}}
            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Need Help?</h3>
                <p class="text-gray-600 mb-5">Visit our Help Center or contact support for assistance with your WaContacts account.</p>
                <div class="flex justify-center gap-4">
                    <a href="{{ route('how-it-works') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 transition">
                        <i class="fa-solid fa-circle-question me-1"></i> Help Center
                    </a>
                    <a href="mailto:support@wacontacts.com" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="fa-solid fa-envelope me-1"></i> Contact Support
                    </a>
                </div>
            </div>
        </main>

    </div>
</x-app-layout>
