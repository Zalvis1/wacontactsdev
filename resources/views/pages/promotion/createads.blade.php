<x-app-layout>
    <x-flash-message />

    <section class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Create Promotion</h1>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <button class="flex items-center gap-2 text-green-700 font-semibold"
                    onclick="document.getElementById('video-guide').classList.toggle('hidden')">
                    <i class="fa-solid fa-circle-play"></i>
                    Watch 60-sec guide: How to create a listing
                </button>

                <div id="video-guide" class="hidden mt-4 aspect-video">
                    <iframe class="w-full h-full rounded-md"
                        src="https://www.youtube.com/embed/OaFcNNd05Wc?rel=0&modestbranding=1" loading="lazy"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>


            @if (auth()->check() && auth()->user()->hasActivePlan())
                @php
                    $user = auth()->user();
                    $remainingDays = now()->diffInDays($user->plan_expires_at, false);
                    $planName = ucfirst($user->plan_tier);
                @endphp

                <div x-data="{ show: true }" {{-- x-init="setTimeout(() => show = false, 8000)" --}} x-show="show" x-transition
                    class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 flex items-start gap-3 relative">
                    <div class="text-green-600">
                        🟢
                    </div>
                    <div>
                        <div class="font-semibold">
                            {{ $planName }} Plan Active
                        </div>
                        <p class="text-sm mt-1">
                            You currently have an active <strong>{{ $planName }}</strong> plan.
                            You can post new promotions <strong>without extra payment</strong> until
                            <strong>{{ $user->plan_expires_at->format('M d, Y') }}</strong>
                            ({{ $remainingDays > 0 ? $remainingDays . ' day' . ($remainingDays === 1 ? '' : 's') : 'expiring soon' }}
                            left).
                        </p>
                    </div>
                    <button @click="show = false"
                        class="absolute top-2 right-3 text-green-700 hover:text-green-900 transition">
                        ✖
                    </button>
                </div>
            @endif


            <form id="promotionForm" method="POST" action="{{ route('promotions.store') }}"
                enctype="multipart/form-data" class="space-y-10">

                @csrf

                <!-- 🔸 PLAN SELECTION -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-3">Choose a Plan (Duration)</h2>

                    <div id="planSlider"
                        class="flex gap-4 overflow-x-auto snap-x scroll-smooth md:grid md:grid-cols-3 md:gap-5 pb-3">
                        <!-- BASIC -->
                        <label
                            class="plan-card relative  snap-start border-2 border-gray-200 rounded-xl p-5 cursor-pointer hover:shadow-md transition bg-white min-w-[80%] md:min-w-0">
                            <input type="radio" name="plan" value="basic" class="hidden"
                                {{ request()->query('plan') === 'basic' ? 'checked' : '' }}>
                            <div class="absolute top-3 right-3 text-xs text-gray-500">Flexible</div>
                            <h3 class="text-lg font-bold text-green-600">Basic</h3>
                            <p class="text-sm text-gray-600 mt-2">Pay with WaPoints for custom durations.</p>
                            <ul class="text-xs text-gray-500 mt-2 space-y-1">
                                <li>✔️ Choose your duration</li>
                                <li>✔️ Pay per hours</li>
                                <li>⚙️ 1 promotion per payment</li>
                            </ul>
                        </label>

                        <!-- FEATURED -->
                        <label
                            class="plan-card relative  snap-start border-2 border-gray-200 rounded-xl p-5 cursor-pointer hover:shadow-md transition bg-white min-w-[80%] md:min-w-0">
                            <input type="radio" name="plan" value="featured" class="hidden"
                                {{ request()->query('plan') === 'featured' ? 'checked' : '' }}>
                            <div class="absolute top-3 right-3 text-xs text-yellow-600 font-semibold">₦19,999</div>
                            <h3 class="text-lg font-bold text-yellow-600">Featured</h3>
                            <p class="text-sm text-gray-600 mt-2">Fixed 30 days — Featured badge + top listing.</p>
                            <ul class="text-xs text-gray-500 mt-2 space-y-1">
                                <li>⭐ Featured badge</li>
                                <li>🚀 Priority visibility</li>
                                <li>🔓 Access WaContacts Extension</li>
                            </ul>
                        </label>

                        <!-- PREMIUM -->
                        <label
                            class="plan-card relative  snap-start border-2 border-gray-200 rounded-xl p-5 cursor-pointer hover:shadow-md transition bg-white min-w-[80%] md:min-w-0">
                            <input type="radio" name="plan" value="premium" class="hidden"
                                {{ request()->query('plan') === 'premium' ? 'checked' : '' }}>
                            <div class="absolute top-3 right-3 text-xs text-purple-600 font-semibold">₦39,999</div>
                            <h3 class="text-lg font-bold text-purple-600">Premium</h3>
                            <p class="text-sm text-gray-600 mt-2">Fixed 30 days — Homepage spotlight + CRM tools.</p>
                            <ul class="text-xs text-gray-500 mt-2 space-y-1">
                                <li>🏆 Homepage spotlight</li>
                                <li>💬 WhatsApp Official CRM +</li>
                                <li>⚡ Top ranking</li>
                            </ul>
                        </label>
                    </div>

                    <!-- DURATION + WALLET -->
                    <div class="mt-6 grid md:grid-cols-3 gap-4 items-center">
                        <div class="md:col-span-2" id="durationContainer">
                            <x-promotion-duration-dropdown />
                            <p class="text-xs text-gray-500 mt-1">Only editable for Basic plan</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border text-sm shadow-sm">
                            <div class="text-gray-500">Wallet Balance</div>
                            <div class="text-lg font-semibold text-gray-900">
                                ₦{{ number_format(auth()->user()->wallet->balance ?? 0) }}
                            </div>
                            <div class="mt-2 text-gray-500">Amount to Pay</div>
                            <div id="amountToPay" class="text-lg font-semibold text-green-600">₦0</div>
                        </div>
                    </div>
                </div>

                <!-- 🔹 PROMOTION TYPE -->
                <div>
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Promotion Type</h2>
                    <div class="flex gap-6 flex-wrap">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="promotion_type" value="normal" checked
                                class="text-green-600 focus:ring-green-500">
                            <span class="text-gray-700 font-medium">Normal Promotion</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="promotion_type" value="group"
                                class="text-green-600 focus:ring-green-500">
                            <span class="text-gray-700 font-medium">Group Promotion</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- LEFT FORM SECTION -->
                    <div class="lg:col-span-2 space-y-6 bg-white p-6 rounded-xl shadow-sm">
                        <div id="promotionFields" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="title" required
                                    class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                                    placeholder="What are you promoting?" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description <span class="text-red-500">*</span></label>
                                <textarea name="description" id="description" rows="4" required
                                    class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                                    placeholder="Describe your promotion..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- CATEGORY -->
                                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                                    <label
                                        class="block mb-2 text-sm font-semibold text-gray-700 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 4a1 1 0 011-1h4a1 1 0 01.894.553L10 6h10a1 1 0 011 1v11a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                                        </svg>
                                        Category <span class="text-red-500">*</span>
                                    </label>
                                    <select name="category_id" id="category"
                                        class="w-full border border-gray-300 rounded-lg bg-gray-50 focus:bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 transition text-sm py-2 px-3"
                                        required>
                                        <option value="">Select a category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- LOCATION -->
                                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                                    <label
                                        class="block mb-2 text-sm font-semibold text-gray-700 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 11c0 1.105-.895 2-2 2s-2-.895-2-2 .895-2 2-2 2 .895 2 2zM12 2a10 10 0 00-9.95 9H2a10 10 0 0110-10z" />
                                        </svg>
                                        State <span class="text-red-500">*</span>
                                    </label>
                                    <x-select-state-input name="location"
                                        class="w-full border border-gray-300 rounded-lg bg-gray-50 focus:bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 transition text-sm py-2 px-3" />
                                </div>
                            </div>


                            <div>
    <label class="block mb-2 text-sm font-medium text-gray-700">
        Images <span class="text-red-500">*</span>
    </label>

    <div id="dropzone"
        class="w-full p-6 border-2 border-dashed border-gray-300 rounded-lg text-center cursor-pointer hover:border-green-500 transition">
        <p class="text-gray-500">Drop images here or click to upload</p>

        <input
        type="file"
        name="images"
        id="images"
        accept="image/*"
        required
        class="block w-full text-sm text-gray-700
               file:mr-4 file:py-2 file:px-4
               file:rounded-md file:border-0
               file:text-sm file:font-medium
               file:bg-green-500 file:text-white
               hover:file:bg-green-600
               border border-gray-300 rounded-md
               cursor-pointer focus:outline-none focus:ring-2 focus:ring-green-500"
    >

    </div>

    <div id="previewImages" class="mt-4 grid grid-cols-2 gap-3"></div>
</div>


                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block mb-2 text-sm text-gray-700">Product Price (optional)</label>
                                    <div class="flex items-center border rounded-lg">
                                        <select name="currency"
                                            class="border-r border-gray-300 p-2 text-gray-600 focus:outline-none">
                                            <option value="NGN">NGN</option>
                                        </select>
                                        <input type="number" step="0.01" name="price" placeholder="0.00"
                                            class="flex-1 border-none p-2 rounded-r-lg focus:ring-green-500 focus:border-green-500">
                                    </div>
                                </div>

                                <!-- Contact / Link field -->
                                <div id="contactField">
                                    <label class="block mb-2 text-sm text-gray-700 contact-label">WhatsApp Number
                                        <span class="text-red-500">*</span></label>
                                    <input type="text" name="phone" id="phone" required
                                        placeholder="+234..."
                                        class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                                    <p class="text-xs text-gray-500 mt-1 contact-hint">Include your country code.</p>
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm text-gray-700">Tags (comma-separated)</label>
                                <input type="text" name="tags" id="tags" placeholder="e.g. fashion, tech"
                                    class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>

                        <div class="flex justify-end mt-8">
                            <button type="submit" id="submitBtn"
                                class="flex items-center gap-2 bg-green-500 text-white px-6 py-2 rounded-lg shadow hover:bg-green-600">
                                <div id="loader" class="spinner hidden"></div>
                                <span id="btnText">🚀 Publish Promotion</span>
                            </button>
                        </div>


                        <style>
                            .spinner {
                                border: 3px solid #ffffff40;
                                border-top: 3px solid white;
                                border-radius: 50%;
                                width: 18px;
                                height: 18px;
                                animation: spin 0.6s linear infinite;
                            }

                            @keyframes spin {
                                100% {
                                    transform: rotate(360deg);
                                }
                            }
                        </style>

                    </div>

                    <!-- RIGHT SIDEBAR -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm p-6">
                            <h3 class="font-semibold text-gray-800 mb-3">💡 Tips for Success</h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li>✅ Use high-quality visuals.</li>
                                <li>✅ Write a clear title & description.</li>
                                <li>✅ Add relevant tags & pick the right category.</li>
                                <li>✅ Respond quickly on WhatsApp.</li>
                            </ul>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm p-6">
                            <h3 class="font-semibold text-gray-800 mb-3">🖼️ Live Preview</h3>
                            <div id="livePreview"
                                class="border border-gray-200 rounded-lg p-4 text-center text-gray-500">
                                Fill out the form to see a live preview.
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // === 1️⃣ Promotion Type Toggle (Normal / Group) ===
            const typeRadios = document.querySelectorAll('input[name="promotion_type"]');
            const contactField = document.getElementById('contactField');
            const groupBanner = document.getElementById('groupBanner');
            const preview = document.getElementById('livePreview');

            function toggleContactField() {
                const type = document.querySelector('input[name="promotion_type"]:checked')?.value;
                if (type === 'group') {
                    contactField.innerHTML = `
        <label class="block mb-2 text-sm text-gray-700">Group WhatsApp Link <span class="text-red-500">*</span></label>
        <input type="url" name="link" id="group_link" required placeholder="https://chat.whatsapp.com/..."
          class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
        <p class="text-xs text-gray-500 mt-1">Provide your WhatsApp group invite link.</p>`;
                    groupBanner?.classList.remove('hidden');
                } else {
                    contactField.innerHTML = `
        <label class="block mb-2 text-sm text-gray-700">WhatsApp Number <span class="text-red-500">*</span></label>
        <input type="text" name="phone" id="phone" required placeholder="+234..."
          class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
        <p class="text-xs text-gray-500 mt-1">Include your country code.</p>`;
                    groupBanner?.classList.add('hidden');
                }
                updatePreview();
            }

            typeRadios.forEach(r => r.addEventListener('change', toggleContactField));
            toggleContactField();

            // === 2️⃣ Live Preview Update ===
            function updatePreview() {
                const type = document.querySelector('input[name="promotion_type"]:checked')?.value;
                if (type === 'group') {
                    const title = document.getElementById('title')?.value || 'Group Title';
                    const desc = document.getElementById('description')?.value || 'Group details will appear here.';
                    const link = document.getElementById('group_link')?.value || 'https://chat.whatsapp.com/...';
                    preview.innerHTML = `
        <h3 class="text-lg font-semibold text-green-600">${title}</h3>
        <p class="text-gray-600 text-sm mt-1">${desc}</p>
        <a href="${link}" target="_blank" class="inline-block mt-3 text-sm text-green-500 underline">Join Group</a>`;
                } else {
                    const title = document.getElementById('title')?.value || 'Promotion Title';
                    const desc = document.getElementById('description')?.value ||
                        'Promotion details will appear here.';
                    const cat = document.getElementById('category');
                    const categoryText = cat ? cat.options[cat.selectedIndex]?.text : 'N/A';
                    preview.innerHTML = `
        <h3 class="text-lg font-semibold text-green-600">${title}</h3>
        <p class="text-gray-600 text-sm mt-1">${desc}</p>
        <p class="text-gray-500 text-xs mt-2">Category: ${categoryText}</p>`;
                }
            }

            ['title', 'description', 'category'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.addEventListener('input', updatePreview);
            });

            // === 3️⃣ Plan & Duration Logic ===
            const planCards = document.querySelectorAll('.plan-card');
            const amountEl = document.getElementById('amountToPay');
            const submitBtn = document.getElementById('submitBtn');
            const durationContainer = document.querySelector('#durationContainer');
            const walletBalance = {{ auth()->user()->wallet->balance ?? 0 }};
            const userHasPlan = {{ auth()->user()->hasActivePlan() ? 'true' : 'false' }};
            const userCurrentPlan = "{{ auth()->user()->plan_tier ?? 'basic' }}";

            const PRICES = {
                basic: 0,
                featured: 19999,
                premium: 39999
            };
            const DURATION_RATES = {
                '6 hours': 1000,
                '12 hours': 1500,
                '24 hours': 3000,
                '48 hours': 6000,
                '72 hours': 9000,
                '120 hours': 12000
            };

            function getDurationValue() {
                const input = document.querySelector('input[name="duration"]');
                return input?.value || '6 hours';
            }

            function highlightPlan(card, color) {
                planCards.forEach(c => c.classList.remove('ring-4', 'ring-green-500', 'ring-yellow-500',
                    'ring-purple-500'));
                card.classList.add('ring-4', color);
            }

            function updateAmount() {
                const selectedPlan = document.querySelector('input[name="plan"]:checked')?.value;
                const hiddenDuration = document.querySelector('input[name="duration"]');
                let amount = 0;


                if (!selectedPlan) return;

                // // 🧭 Determine duration & plan
                // if (selectedPlan === 'basic') {
                //     durationContainer.classList.remove('opacity-50');
                //     const dur = getDurationValue();
                //     amount = DURATION_RATES[dur] || 0;
                // } else {
                //     // For featured or premium
                //     durationContainer.classList.add('opacity-50');
                //     if (hiddenDuration) hiddenDuration.value = '30 days';
                //     amount = PRICES[selectedPlan] || 0;
                // }

                // 🧭 Determine duration & plan
                if (selectedPlan === 'basic') {
                    // ENABLE duration
                    durationContainer.classList.remove('opacity-50');
                    durationContainer.classList.remove('hidden');

                    if (hiddenDuration) {
                        hiddenDuration.type = 'text'; // enable validation
                        hiddenDuration.required = true;
                        hiddenDuration.value = '';
                    }

                    const dur = getDurationValue();
                    amount = DURATION_RATES[dur] || 0;

                } else {
                    // FEATURED / PREMIUM
                    durationContainer.classList.add('opacity-50');
                    durationContainer.classList.add('hidden');

                    if (hiddenDuration) {
                        hiddenDuration.type = 'hidden'; // disable validation
                        hiddenDuration.required = false;
                        hiddenDuration.value = '30 days'; // fallback
                    }

                    amount = PRICES[selectedPlan] || 0;
                }


                /**
                 * 🔁 Plan logic synced with backend:
                 * - If user already has an active plan of equal or higher tier → free (₦0)
                 * - If upgrading (e.g., Featured → Premium) → pay the difference
                 */
                if (userHasPlan && selectedPlan !== 'basic') {
                    const currentTier = userCurrentPlan; // e.g. 'featured', 'premium', 'basic'
                    const currentPrice = PRICES[currentTier] || 0;
                    const newPrice = PRICES[selectedPlan] || 0;

                    if (newPrice <= currentPrice) {
                        // same tier or downgrade → free
                        amount = 0;
                    } else {
                        // upgrade → pay only the difference
                        amount = newPrice - currentPrice;
                    }
                }

                // 💰 Update display
                amountEl.textContent = '₦' + amount.toLocaleString();

                // 🔒 Disable if wallet is insufficient
                // const insufficient = walletBalance < amount && amount > 0;
                // submitBtn.disabled = insufficient;
                // submitBtn.classList.toggle('opacity-50', insufficient);
            }

            // --- Plan Card Clicks ---
            planCards.forEach(card => {
                const input = card.querySelector('input[name="plan"]');
                card.addEventListener('click', () => {
                    input.checked = true;
                    if (input.value === 'basic') highlightPlan(card, 'ring-green-500');
                    if (input.value === 'featured') highlightPlan(card, 'ring-yellow-500');
                    if (input.value === 'premium') highlightPlan(card, 'ring-purple-500');
                    updateAmount();
                });
            });

            // --- Observe Alpine dropdown (for dynamic duration updates) ---
            const observer = new MutationObserver(updateAmount);
            observer.observe(durationContainer, {
                childList: true,
                subtree: true
            });
            document.addEventListener('change', e => {
                if (e.target.name === 'duration') updateAmount();
            });

            // --- Pre-select plan from query string ---
            const urlParams = new URLSearchParams(window.location.search);
            const planFromQuery = urlParams.get('plan'); // e.g., 'premium', 'featured', 'basic'

            if (planFromQuery) {
                const preSelectInput = document.querySelector(`input[name="plan"][value="${planFromQuery}"]`);
                if (preSelectInput) {
                    preSelectInput.checked = true;
                    const card = preSelectInput.closest('.plan-card');
                    if (card) {
                        if (planFromQuery === 'basic') highlightPlan(card, 'ring-green-500');
                        if (planFromQuery === 'featured') highlightPlan(card, 'ring-yellow-500');
                        if (planFromQuery === 'premium') highlightPlan(card, 'ring-purple-500');
                    }
                }
            }

            updateAmount(); // initial amount calculation


            const imageInput = document.getElementById('images');
            const previewContainer = document.getElementById('previewImages');
            const dropzone = document.getElementById('dropzone');

            const MAX_IMAGE_SIZE_MB = 2;

            function formatBytes(bytes) {
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                if (bytes === 0) return '0 Bytes';
                const i = Math.floor(Math.log(bytes) / Math.log(1024));
                return (bytes / Math.pow(1024, i)).toFixed(2) + ' ' + sizes[i];
            }

            if (imageInput && previewContainer) {
                imageInput.addEventListener('change', function() {
                    previewContainer.innerHTML = '';

                    Array.from(this.files).forEach(file => {
                        if (!file.type.startsWith('image/')) return;

                        // wrapper
                        const wrapper = document.createElement('div');
                        wrapper.className = 'border rounded-lg p-2';

                        // image
                        const img = document.createElement('img');
                        img.className = 'w-full h-32 object-cover rounded-lg border';

                        // details
                        const details = document.createElement('div');
                        details.className = 'text-xs text-gray-600 mt-1';
                        details.textContent =
                            `Name: ${file.name} • Size: ${formatBytes(file.size)}`;

                        // size warning
                        if (file.size / (1024 * 1024) > MAX_IMAGE_SIZE_MB) {
                            const warning = document.createElement('div');
                            warning.className = 'text-red-500 text-xs mt-1';
                            warning.textContent = `Warning: Image exceeds ${MAX_IMAGE_SIZE_MB} MB`;
                            wrapper.appendChild(warning);
                        }

                        const reader = new FileReader();
                        reader.onload = e => {
                            img.src = e.target.result;
                        };
                        reader.readAsDataURL(file);

                        wrapper.appendChild(img);
                        wrapper.appendChild(details);
                        previewContainer.appendChild(wrapper);
                    });
                });
            }

            if (dropzone) {
                dropzone.addEventListener('dragover', e => {
                    e.preventDefault();
                    dropzone.classList.add('border-green-500', 'bg-green-50');
                });

                dropzone.addEventListener('dragleave', () => {
                    dropzone.classList.remove('border-green-500', 'bg-green-50');
                });

                dropzone.addEventListener('drop', e => {
                    e.preventDefault();
                    dropzone.classList.remove('border-green-500', 'bg-green-50');
                    imageInput.files = e.dataTransfer.files;
                    imageInput.dispatchEvent(new Event('change'));
                });
            }
        });

        document.getElementById("promotionForm").addEventListener("submit", function() {
            const btn = document.getElementById("submitBtn");

            document.getElementById("loader").classList.remove("hidden"); // show spinner
            document.getElementById("btnText").textContent =
                "Publishing..."; // change only the text

            btn.disabled = true;
            btn.classList.add("opacity-50", "cursor-not-allowed");
        });
    </script>

</x-app-layout>
