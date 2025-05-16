<x-app-layout>
    <div class="max-w-4xl mx-auto px-6 py-12 bg-white shadow-lg rounded-lg">
        <!-- Breadcrumb-->
<div class="container-fluid">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item text-success">Privacy </li>
    </ul>
</div>
        <button class="btn btn-success" onclick="history.back();" >
            <i class="fas fa-arrow-left" ></i> Go Back
        </button>
        <br><br>
        
        <h1 class="text-3xl font-bold text-gray-900 text-center mb-6">Privacy Policy</h1>

        <p class="text-gray-700 mb-4">
            Your privacy is important to us. This Privacy Policy outlines how we collect, use, and protect your information
            when you use <span class="font-semibold">wacontacts.com</span>.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">1. Information We Collect</h2>
        <p class="text-gray-700 mb-4">
            We may collect the following types of information:
        </p>
        <ul class="list-disc pl-6 text-gray-700 mb-4">
            <li><strong>Account Information:</strong> Username, email, phone, and social media links (if provided by you).</li>
            <li><strong>Usage Data:</strong> Interactions within the Platform.</li>
            <li><strong>Cookies & Tracking:</strong> Used to improve your experience on the website.</li>
        </ul>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">2. How We Use Your Information</h2>
        <p class="text-gray-700 mb-4">
            We use your information for the following purposes:
        </p>
        <ul class="list-disc pl-6 text-gray-700 mb-4">
            <li>To provide and improve our services.</li>
            <li>To communicate updates or support messages.</li>
            <li>To enhance user experience through personalization.</li>
        </ul>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">3. Data Protection & Security</h2>
        <p class="text-gray-700 mb-4">
            We do not sell or share your personal information with third parties. We implement security measures to protect
            user data but cannot guarantee complete security.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">4. User Responsibility</h2>
        <p class="text-gray-700 mb-4">
            Users should be cautious when sharing personal information with others.
            <span class="font-semibold">wacontacts.com</span> is not responsible for data shared outside the Platform.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">5. Updates to this Privacy Policy</h2>
        <p class="text-gray-700 mb-4">
            We may update this Privacy Policy at any time. Continued use of the Platform after changes indicates acceptance.
        </p>
    </div>
</x-app-layout>
