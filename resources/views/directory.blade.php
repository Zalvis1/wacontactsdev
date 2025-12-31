<x-guest-explore>

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Primary SEO -->
        <title>Business Directory for WhatsApp | WaContacts</title>
        <meta name="description"
            content="WaContacts is an opt-in business directory that helps users discover WhatsApp-enabled businesses for direct, one-to-one inquiries. No scraping. No spam." />
        <meta name="robots" content="index, follow" />
        <link rel="canonical" href="https://wacontacts.com/business-directory" />

        <!-- Open Graph / Social -->
        <meta property="og:type" content="website" />
        <meta property="og:title" content="Business Directory for WhatsApp | WaContacts" />
        <meta property="og:description"
            content="Discover businesses that choose to be available on WhatsApp. Public listings. Opt-in only." />
        <meta property="og:url" content="https://wacontacts.com/business-directory" />
        <meta property="og:site_name" content="WaContacts" />

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Business Directory for WhatsApp | WaContacts" />
        <meta name="twitter:description" content="An opt-in directory for discovering WhatsApp-enabled businesses." />

        <!-- Structured Data -->
        <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "WaContacts",
    "url": "https://wacontacts.com",
    "description": "Public opt-in business directory for WhatsApp-enabled businesses",
    "publisher": {
      "@type": "Organization",
      "name": "WaContacts"
    }
  }
  </script>


    </head>

    <body class="bg-gray-50 text-gray-800 antialiased">

        <!-- Header -->
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
                <a href="{{ route('register') }}"
                    class="inline-block rounded-lg bg-green-600 px-5 py-2 text-sm font-medium text-white hover:bg-green-700">Get
                    Started</a>
            </div>
        </header>

        <!-- Hero -->
        <section class="max-w-7xl mx-auto px-4 py-16 grid gap-10 lg:grid-cols-2 items-center">
            <div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">
                    Be Discovered on WhatsApp by Customers Looking for You
                </h1>
                <p class="mt-5 text-lg text-gray-600 max-w-xl">
                    WaContacts helps businesses increase inbound WhatsApp inquiries by making them discoverable in a
                    public, opt-in directory. No automation. No spam. Just real conversations.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('register') }}"
                        class="rounded-xl bg-green-600 px-6 py-3 text-white font-medium text-center hover:bg-green-700">Get
                        Discovered</a>
                    <a href="{{ route('how-it-works') }}"
                        class="rounded-xl border border-gray-300 px-6 py-3 font-medium text-center hover:bg-gray-100">How
                        it Works</a>
                </div>
            </div>
            <div class="relative">
                <div class="rounded-2xl bg-white shadow-lg p-6">
                    <p class="text-sm text-gray-500 mb-3">Example Listing</p>

                    <div class="border rounded-xl overflow-hidden bg-white">
                        <!-- Business Image -->
                        <div class="h-36 w-full bg-gray-100">
                            <img src="{{ asset('assets/images/Saloon.png') }}" alt="Local Hair Salon"
                                class="h-full w-full object-cover" loading="lazy" />
                        </div>

                        <!-- Listing Content -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900">Local Hair Salon</h3>
                            <p class="text-sm text-gray-600 mt-1">
                                Available on WhatsApp for appointments and inquiries.
                            </p>

                            <!-- Meta -->
                            <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                                <span class="inline-flex items-center gap-1">
                                    📍 Local business
                                </span>
                                <span>•</span>
                                <span>Opt-in listing</span>
                            </div>

                            <!-- CTA -->
                            <button
                                class="mt-4 w-full rounded-lg bg-green-500 py-2 text-white text-sm font-medium hover:bg-green-600 transition">
                                Contact on WhatsApp
                            </button>
                        </div>
                    </div>

                </div>
        </section>

<!-- Trust / Safety -->
<section class="bg-white border-t border-b">
    <div class="max-w-7xl mx-auto px-4 py-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4 text-center">
        <div class="flex flex-col items-center">
            <h4 class="font-semibold text-lg sm:text-xl md:text-2xl">Inbound Only</h4>
            <p class="mt-2 text-sm sm:text-base text-gray-600">Customers choose to contact you — no unsolicited outreach.</p>
        </div>
        <div class="flex flex-col items-center">
            <h4 class="font-semibold text-lg sm:text-xl md:text-2xl">Opt-In Listings</h4>
            <p class="mt-2 text-sm sm:text-base text-gray-600">You decide what information to publish and when.</p>
        </div>
        <div class="flex flex-col items-center">
            <h4 class="font-semibold text-lg sm:text-xl md:text-2xl">Real Intent</h4>
            <p class="mt-2 text-sm sm:text-base text-gray-600">Be visible to users actively looking for businesses like yours.</p>
        </div>
        <div class="flex flex-col items-center">
            <h4 class="font-semibold text-lg sm:text-xl md:text-2xl">No Automation</h4>
            <p class="mt-2 text-sm sm:text-base text-gray-600">WaContacts never sends messages or contacts users on your behalf.</p>
        </div>
    </div>
</section>


        <!-- How it Works -->
        <section id="how-it-works" class="max-w-7xl mx-auto px-4 py-16">
            <h2 class="text-2xl sm:text-3xl font-bold text-center">How Businesses Get Inbound WhatsApp Inquiries</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <span class="text-green-600 font-bold">1</span>
                    <h3 class="mt-2 font-semibold">Businesses List Themselves</h3>
                    <p class="mt-2 text-sm text-gray-600">Business owners submit their WhatsApp contact and category for
                        public visibility.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <span class="text-green-600 font-bold">2</span>
                    <h3 class="mt-2 font-semibold">Users Browse</h3>
                    <p class="mt-2 text-sm text-gray-600">Customers explore listings relevant to their needs.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <span class="text-green-600 font-bold">3</span>
                    <h3 class="mt-2 font-semibold">Direct Contact</h3>
                    <p class="mt-2 text-sm text-gray-600">Users initiate individual WhatsApp conversations at their
                        discretion.</p>
                </div>
            </div>
        </section>

        <!-- Get Started -->
        <section id="get-started" class="bg-green-600">
            <div class="max-w-7xl mx-auto px-4 py-16 text-center text-white">
                <h2 class="text-2xl sm:text-3xl font-bold">Turn Visibility Into WhatsApp Conversations</h2>
                <p class="mt-4 max-w-2xl mx-auto text-green-100">
                    Create a listing so customers who are already interested can find and message you directly on
                    WhatsApp.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}"
                        class="rounded-xl bg-white px-6 py-3 text-green-700 font-medium hover:bg-green-50">Create Your
                        Listing</a>
                    <a href="{{ route('explore') }}"
                        class="rounded-xl border border-white px-6 py-3 font-medium hover:bg-green-700">View Example
                        Listings</a>
                </div>
            </div>
        </section>

<!-- Signup Flow -->
<section id="signup" class="max-w-md mx-auto px-4 py-16">
  <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center">
    <h3 class="text-xl font-semibold">Create Your Account</h3>
    <p class="mt-2 text-sm text-gray-600">
      Sign up to manage your business listing.

    <!-- Google Signup -->
    <div class="mt-6">
      <a
        href="{{ route('google.redirect') }}"
        class="flex items-center justify-center gap-3 w-full rounded-xl border border-gray-300 bg-white py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
      >
        <!-- Google Icon -->
        <svg class="h-5 w-5" viewBox="0 0 48 48">
          <path fill="#EA4335" d="M24 9.5c3.54 0 6.33 1.53 7.78 2.81l5.7-5.7C34.13 3.55 29.61 1.5 24 1.5 14.73 1.5 6.9 6.96 3.69 14.94l6.64 5.16C12.04 13.18 17.52 9.5 24 9.5z"/>
          <path fill="#4285F4" d="M46.5 24.5c0-1.63-.15-3.2-.43-4.73H24v9.02h12.7c-.55 2.97-2.2 5.49-4.68 7.18l7.27 5.64C43.69 37.36 46.5 31.48 46.5 24.5z"/>
          <path fill="#FBBC05" d="M10.33 28.1a14.4 14.4 0 010-8.2l-6.64-5.16a23.95 23.95 0 000 18.52l6.64-5.16z"/>
          <path fill="#34A853" d="M24 46.5c6.48 0 11.92-2.14 15.9-5.81l-7.27-5.64c-2.02 1.36-4.61 2.16-8.63 2.16-6.48 0-11.96-3.68-14.67-8.6l-6.64 5.16C6.9 41.04 14.73 46.5 24 46.5z"/>
        </svg>

        Continue with Google
      </a>
    </div>

    <!-- Trust / Compliance -->
    <p class="mt-4 text-xs text-gray-500">
      We only receive your name and email from Google.
    </p>

    <p class="mt-4 text-xs text-gray-500">
      By continuing, you agree to our
      <a href="{{ route('terms') }}" class="underline">Terms of Service</a> and
      <a href="{{ route('privacy') }}" class="underline">Privacy Policy</a>.
    </p>
  </div>
</section>

        @section('footer')
            <!-- Footer -->
            <footer class="bg-gray-900 text-gray-400">
                <div class="max-w-7xl mx-auto px-4 py-10 grid gap-6 sm:grid-cols-2 md:grid-cols-4">
                    <div>
                        <h4 class="text-white font-semibold">WaContacts</h4>
                        <p class="mt-2 text-sm">A public, opt‑in directory for WhatsApp‑enabled businesses.</p>
                    </div>
                    <div>
                        <h5 class="text-white font-semibold">Company</h5>
                        <ul class="mt-2 space-y-2 text-sm">
                            <li><a href="{{ route('how-it-works') }}" class="hover:underline">About</a></li>
                            <li><a href="mailto:hello@wacontacts.com" class="hover:underline">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-semibold">Legal</h5>
                        <ul class="mt-2 space-y-2 text-sm">
                            <li><a href="{{ route('privacy') }}" class="hover:underline">Privacy Policy</a></li>
                            <li><a href="{{ route('terms') }}" class="hover:underline">Terms of Service</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-semibold">Compliance</h5>
                        <p class="mt-2 text-sm">WaContacts does not scrape data, import contacts, or facilitate unsolicited
                            messaging.</p>
                    </div>
                </div>
                <div class="border-t border-gray-800 text-center py-4 text-sm">© 2025 WaContacts. All rights reserved.
                </div>
            </footer>
        @endsection

    </body>
</x-guest-explore>
