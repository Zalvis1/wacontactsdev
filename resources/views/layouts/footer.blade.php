<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <!-- 🔹 Main Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 border-b border-gray-800 pb-10">

            <!-- 🌿 Brand -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <img src="{{ asset('assets/images/logo_mow.webp') }}" alt="WaContacts" class="h-8 w-auto">
                    <span class="font-semibold text-white text-lg">WaContacts</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Discover and promote WhatsApp groups, communities, and services — all in one place.
                </p>

                <div class="flex space-x-4 mt-5">
                    <a href="#" class="hover:text-emerald-500 transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-emerald-500 transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-emerald-500 transition-colors"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <!-- 🔹 Explore -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-4">Explore</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-500 transition-colors">Home</a></li>
                    <li><a href="{{ route('explore') }}" class="hover:text-emerald-500 transition-colors">Explore Groups</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-emerald-500 transition-colors">Pricing</a></li>
                    <li><a href="{{ route('promotion.index') }}" class="hover:text-emerald-500 transition-colors">Create Promotion</a></li>
                </ul>
            </div>

            <!-- 🔹 Support -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-4">Support</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center space-x-2">
                        <i class="far fa-envelope text-emerald-500"></i>
                        <a href="mailto:hello@wacontacts.com" class="hover:text-emerald-500 transition-colors">
                            hello@wacontacts.com
                        </a>
                    </li>
                </ul>

                <a href="{{ route('promotion.index') }}"
                   class="inline-block mt-6 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    Start Promoting
                </a>
            </div>
        </div>

        <!-- 🔹 Bottom Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-center mt-10 text-sm text-gray-500 space-y-4 sm:space-y-0">
            <p>© {{ date('Y') }} WaContacts. All rights reserved.</p>

            <div class="flex space-x-6">
                <a href="{{ route('privacy') }}" class="hover:text-emerald-500 transition-colors">Privacy</a>
                <a href="{{ route('terms') }}" class="hover:text-emerald-500 transition-colors">Terms</a>
                <a href="mailto:hello@wacontacts.com" class="hover:text-emerald-500 transition-colors">Contact</a>
            </div>
        </div>
    </div>
</footer>

<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
