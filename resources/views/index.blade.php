<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="mobile-web-app-status-bar" content="#01d679">
    <meta name="mobile-web-app-capable" content="yes">
    <!-- PWA  -->
    {{-- <meta name="theme-color" content="#6777ef" /> --}}
    {{-- <link rel="apple-touch-icon" href="{{ asset('logo.png') }}"> --}}
    <link rel="manifest" href="{{ asset('/manifest.json') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Wacontacts - Your Gateway to Effective Contact Promotions</title>
    <meta name="description"
        content="Wacontacts helps you gain viewers, followers and boost your contacts on WhatsApp through effective marketing strategies.">
    <meta name="keywords"
        content="contact gain, WhatsApp boost, marketing strategies, Wacontacts, Gain Contacts WhatsApp, Boost Followers, WhatsApp Promotion, Advert WhatsApp,">


    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_mow.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_main.css') }}">

    <link rel="apple-touch-icon" sizes="16x16" href="{{ asset('pwa/icons/ios/16.png') }}">
    <link rel="apple-touch-icon" sizes="20x20" href="{{ asset('pwa/icons/ios/20.png') }}">
    <link rel="apple-touch-icon" sizes="29x29" href="{{ asset('pwa/icons/ios/29.png') }}">
    <link rel="apple-touch-icon" sizes="32x32" href="{{ asset('pwa/icons/ios/32.png') }}">
    <link rel="apple-touch-icon" sizes="40x40" href="{{ asset('pwa/icons/ios/40.png') }}">
    <link rel="apple-touch-icon" sizes="50x50" href="{{ asset('pwa/icons/ios/50.png') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('pwa/icons/ios/57.png') }}">
    <link rel="apple-touch-icon" sizes="58x58" href="{{ asset('pwa/icons/ios/58.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('pwa/icons/ios/60.png') }}">
    <link rel="apple-touch-icon" sizes="64x64" href="{{ asset('pwa/icons/ios/64.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('pwa/icons/ios/72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('pwa/icons/ios/76.png') }}">
    <link rel="apple-touch-icon" sizes="80x80" href="{{ asset('pwa/icons/ios/80.png') }}">
    <link rel="apple-touch-icon" sizes="87x87" href="{{ asset('pwa/icons/ios/87.png') }}">
    <link rel="apple-touch-icon" sizes="100x100" href="{{ asset('pwa/icons/ios/100.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('pwa/icons/ios/114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('pwa/icons/ios/120.png') }}">
    <link rel="apple-touch-icon" sizes="128x128" href="{{ asset('pwa/icons/ios/128.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('pwa/icons/ios/144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('pwa/icons/ios/152.png') }}">
    <link rel="apple-touch-icon" sizes="167x167" href="{{ asset('pwa/icons/ios/167.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('pwa/icons/ios/180.png') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('pwa/icons/ios/192.png') }}">
    <link rel="apple-touch-icon" sizes="256x256" href="{{ asset('pwa/icons/ios/256.png') }}">
    <link rel="apple-touch-icon" sizes="512x512" href="{{ asset('pwa/icons/ios/512.png') }}">
    <link rel="apple-touch-icon" sizes="1024x1024" href="{{ asset('pwa/icons/ios/1024.png') }}">

    <link href="{{ asset('pwa/icons/ios/1024.png') }}" sizes="1024x1024" rel="apple-touch-startup-image">
    <link href="{{ asset('pwa/icons/ios/512.png') }}" sizes="512x512" rel="apple-touch-startup-image">
    <link href="{{ asset('pwa/icons/ios/256.png') }}" sizes="256x256" rel="apple-touch-startup-image">
    <link href="{{ asset('pwa/icons/ios/192.png') }}" sizes="192x192" rel="apple-touch-startup-image">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    /* Centered Container */
    .emoji-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    /* Emoji Styling */
    .emoji {
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        font-weight: bold;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .emoji:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    /* /* Gradient Backgrounds */
    .emoji:nth-child(1) {
        background: linear-gradient(to bottom, #C94F4F, #E2B640);
        color: white;
    }

    /* Blue-Purple */
    .emoji:nth-child(2) {
        background: linear-gradient(to right, #92FE9D, lightgreen);
        color: white;
    }

    /* Red-Orange */
    .emoji:nth-child(3) {
        background: linear-gradient(to bottom, #B7AFC6, #041534);
        color: white;
    }

    /* Yellow */
    .emoji:nth-child(4) {
        background: linear-gradient(to bottom, gray, #1E1E1E);
        color: white;
    }

    /* Green */
    .emoji:nth-child(5) {
        background: linear-gradient(to bottom, #00C9FF, #92FE9D, #F5E9D9);
        color: white;
    }

    /* Aqua */
    */
    /* Responsive: Smaller Emojis on Small Screens */
    @media (max-width: 600px) {
        .emoji {
            width: 60px;
            height: 60px;
            font-size: 30px;
        }
    }

    /* Call-to-Action Buttons */
    .cta-button {
        display: inline-block;
        padding: 12px 24px;
        font-size: 18px;
        font-weight: bold;
        border-radius: 8px;
        text-align: center;
        transition: transform 0.2s ease-in-out, background-color 0.3s;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }

    .cta-button:hover {
        transform: scale(1.05);
    }

    /* Get Started Button */
    .get-started {
        background-color: #2563EB;
        color: white;
    }

    .get-started:hover {
        background-color: #1E40AF;
    }

    /* Sign In Button */
    .sign-in {
        background-color: transparent;
        color: #2563EB;
        border: 2px solid #2563EB;
    }

    .sign-in:hover {
        background-color: rgba(59, 130, 246, 0.2);
    }

    .sign-in:active {
        background-color: rgba(59, 130, 246, 0.4);
    }

    .brand-name {
        font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
        font-size: 60px;
        font-weight: 500;
        text-transform: uppercase;
        background: linear-gradient(to right, green, black);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 7px;
    }

    @media (max-width: 600px) {
        .brand-name {
            font-size: 24px;
            letter-spacing: 1px;
        }
    }
</style>

<body class="font-sans text-gray-900 bg-gray-100">

    <header class="container mx-auto text-center py-12 px-6">

        <!-- Logo Section -->
        <div class="flex justify-center mb-6">
            {{-- <x-application-logo class="w-20 h-20 fill-current text-black-500" alt="Wacontacts Logo" /> --}}
            <span class="brand-name">WACONTACTS</span>
        </div>


        <!-- Emoji Section -->
        <div class="emoji-container">
            <div class="emoji"> <img src="{{ asset('assets/images/Smile FF.webp') }}" alt="Smile Logo" style="width: 70px; height:70px;"></div>
            <div class="emoji">
                <x-application-logo class="w-30 h-30 fill-current text-white" />
            </div>
            <div class="emoji"><img src="{{ asset('assets/images/Couple FF.webp') }}" alt="Couple Logo" style="width: 70px; height:70px;"></div>
            <div class="emoji"><img src="{{ asset('assets/images/Glass Fa.webp') }}" alt="Glass Logo" style=" width: 70px; height:70px;"></div>
            <div class="emoji"><img src="{{ asset('assets/images/Angel FF.webp') }}" alt="Angel Logo" style="width: 70px; height:70px;height:;"></div>
        </div>

        <!-- Call-to-Action Buttons -->
        <div class="flex justify-center gap-4 mb-4">
            <a class="cta-button get-started" href="{{ route('register') }}">
                Get Started
            </a>
            <a class="cta-button sign-in" href="{{ route('login') }}">
                Sign In
            </a>
        </div>

        <!-- Headline & Subtext -->
        <div class="text-3xl font-bold text-gray-800 leading-tight mt-6">
            Need More <span class="text-green-600">WhatsApp</span> Contacts or Viewers? We've Got You!
        </div>

        <p class="text-gray-600 text-lg mt-4 max-w-2xl mx-auto">
            Join us today to effortlessly add new friends, earn points, and elevate your profile visibility.
            Let’s grow together and make meaningful connections!
        </p>

    </header>

</body>


<script src="{{ asset('/sw.js') }}"></script>
<script>
    if ("serviceWorker" in navigator) {
        // Register a service worker hosted at the root of the
        // site using the default scope.
        navigator.serviceWorker.register("/sw.js").then(
            (registration) => {
                console.log("Service worker registration succeeded:", registration);
            },
            (error) => {
                console.error(`Service worker registration failed: ${error}`);
            },
        );
    } else {
        console.error("Service workers are not supported.");
    }
</script>

</body>

</html>
