<x-app-layout>

@section('title', 'Pricing - WaContacts')

<section class="min-h-screen bg-gradient-to-b from-white via-emerald-50 to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-20 px-6">
    <div class="max-w-6xl mx-auto text-center">
        <!-- 🌟 Hero Section -->
        <div class="mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4">Choose the Perfect Plan for You</h1>
        <p class="text-gray-600 dark:text-gray-400 mb-12 max-w-2xl mx-auto">
            Whether you’re promoting your WhatsApp group or a premium product, WaContacts gives you flexible options to grow and get noticed.
        </p>
        </div>

        <!-- 💰 Pricing Cards -->
        <div class="grid md:grid-cols-3 gap-8">
            <!-- 🟢 Basic -->
            <div class="border border-emerald-200 bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-8 flex flex-col hover:shadow-xl hover:-translate-y-1 transition">
                <h2 class="text-2xl font-bold text-emerald-600 mb-2">Basic</h2>
                <p class="text-gray-500 mb-6">Start small. Pay only for how long you want your ad live.</p>
                <p class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">₦0</p>
                <p class="text-sm text-gray-500 mb-6">+ pay per duration (₦1,000–₦12,000)</p>

                <ul class="text-left space-y-3 text-gray-700 dark:text-gray-300 mb-8">
                    <li>✅ Standard listing</li>
                    <li>✅ Appears in category searches</li>
                    <li>🚫 No homepage visibility</li>
                    <li>🚫 No analytics or badges</li>
                </ul>

                <a href="{{ route('promotion.index', ['plan' => 'basic']) }}"
                   class="mt-auto bg-emerald-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-emerald-700 transition">
                    Get Started
                </a>
            </div>

            <!-- 🟩 Featured -->
            <div class="border-2 border-emerald-500 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 flex flex-col relative hover:shadow-2xl hover:-translate-y-1 transition">
                <div class="absolute -top-3 right-6 bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    Popular
                </div>
                <h2 class="text-2xl font-bold text-emerald-600 mb-2">Featured</h2>
                <p class="text-gray-500 mb-6">Boost visibility and appear prominently on the homepage.</p>
                <p class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">₦19,999</p>
                <p class="text-sm text-gray-500 mb-6">30 days validity</p>

                <ul class="text-left space-y-3 text-gray-700 dark:text-gray-300 mb-8">
                    <li>✅ Homepage exposure</li>
                    <li>✅ Highlighted with badge</li>
                    <li>✅ Featured in category searches</li>
                    <li>🚫 Limited analytics</li>
                </ul>

                <a href="{{ route('promotion.index', ['plan' => 'featured']) }}"
                   class="mt-auto bg-emerald-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-emerald-700 transition">
                    Upgrade to Featured
                </a>
            </div>

            <!-- 💎 Premium -->
            <div class="border border-emerald-200 bg-gradient-to-b from-emerald-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-md p-8 flex flex-col hover:shadow-xl hover:-translate-y-1 transition">
                <h2 class="text-2xl font-bold text-emerald-600 mb-2">Premium</h2>
                <p class="text-gray-500 mb-6">Maximum exposure, credibility, and insights — the full package.</p>
                <p class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">₦39,999</p>
                <p class="text-sm text-gray-500 mb-6">30 days validity</p>

                <ul class="text-left space-y-3 text-gray-700 dark:text-gray-300 mb-8">
                    <li>✅ Top homepage placement</li>
                    <li>✅ Full analytics access</li>
                    <li>✅ Premium verification badge</li>
                    <li>✅ Priority customer support</li>
                </ul>

                <a href="{{ route('promotion.index', ['plan' => 'premium']) }}"
                   class="mt-auto bg-emerald-700 text-white font-semibold py-2 px-6 rounded-lg hover:bg-emerald-800 transition">
                    Go Premium
                </a>
            </div>
        </div>

        <!-- 📊 Comparison Table -->
        <div class="mt-20 overflow-x-auto">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Compare Features</h2>

            <table class="w-full border-collapse bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
                <thead class="bg-emerald-600 text-white">
                    <tr>
                        <th class="py-4 px-6 text-left text-sm font-semibold">Feature</th>
                        <th class="py-4 px-6 text-center font-semibold">Basic</th>
                        <th class="py-4 px-6 text-center font-semibold">Featured</th>
                        <th class="py-4 px-6 text-center font-semibold">Premium</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @php
                        $rows = [
                            ['Standard Listing', '✅', '✅', '✅'],
                            ['Homepage Placement', '❌', '✅', '✅'],
                            ['Category Boosting', '✅', '✅', '✅'],
                            ['Custom Banner', '❌', '✅', '✅'],
                            ['Analytics Insights', '❌', '⚠️ Limited', '✅ Full'],
                            ['Verified Badge', '❌', '✅', '✅ Premium'],
                            ['Priority Support', '❌', '❌', '✅'],
                            ['Plan Duration', 'Up to 120 hrs', '30 days', '30 days'],
                            ['Price', '₦0 + duration cost', '₦19,999', '₦39,999'],
                        ];
                    @endphp
                    @foreach ($rows as $row)
                        <tr class="hover:bg-emerald-50 dark:hover:bg-gray-700/40 transition">
                            <td class="py-4 px-6 font-medium text-gray-700 dark:text-gray-300">{{ $row[0] }}</td>
                            <td class="py-4 px-6 text-center text-gray-700 dark:text-gray-300">{{ $row[1] }}</td>
                            <td class="py-4 px-6 text-center text-gray-700 dark:text-gray-300">{{ $row[2] }}</td>
                            <td class="py-4 px-6 text-center text-gray-700 dark:text-gray-300">{{ $row[3] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="mt-10 text-sm text-gray-500 dark:text-gray-400">
            💡 All plans include secure payment, instant listing approval, and 24/7 uptime for your promotions.
        </p>
    </div>
</section>

</x-app-layout>
