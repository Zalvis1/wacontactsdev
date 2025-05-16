<x-app-layout>
    <div class="max-w-4xl mx-auto px-6 py-12 bg-white shadow-lg rounded-lg">
                <!-- Breadcrumb-->
        <div class="container-fluid">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item text-success">Terms </li>
            </ul>
        </div>

        <button class="btn btn-success" onclick="history.back();" >
            <i class="fas fa-arrow-left" ></i> Go Back
        </button>
        <br><br>
        
        <h1 class="text-3xl font-bold text-gray-900 text-center mb-6">Terms of Service</h1>

        <p class="text-gray-700 mb-4">
            Welcome to <span class="font-semibold">wacontacts.com</span> ("the Platform"). By accessing or using our website,
            you agree to comply with these Terms of Service ("Terms"). If you do not agree, please do not use the Platform.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">1. Purpose of the Platform</h2>
        <p class="text-gray-700 mb-4">
            wacontacts.com is designed to help users make new friends, gain contacts, and grow their social media accounts.
            We do not verify, control, or manage the contacts or interactions facilitated through the Platform.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">2. User Responsibilities</h2>
        <p class="text-gray-700 mb-4">
            Users must be at least 18 years old or have parental consent to use the Platform. Users are solely responsible
            for their interactions and communications with others. Users must not engage in fraudulent, illegal, or harmful
            activities.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">3. Transactions and External Interactions</h2>
        <p class="text-gray-700 mb-4">
            Any transactions, exchanges, or agreements made outside the Platform are at the user’s own risk.
            <span class="font-semibold">wacontacts.com</span> is not responsible for any disputes, losses, or damages
            arising from user interactions beyond our website. Users are advised to exercise caution and make informed decisions when engaging with others.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">4. Limitation of Liability</h2>
        <p class="text-gray-700 mb-4">
            The Platform is provided "as is" without warranties. We are not responsible for any direct, indirect, or
            incidental damages resulting from the use of the Platform.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">5. Termination of Use</h2>
        <p class="text-gray-700 mb-4">
            We reserve the right to suspend or terminate access to the Platform for users who violate these Terms.
        </p>

        <h2 class="text-xl font-semibold text-gray-800 mt-6 mb-2">6. Updates to Terms</h2>
        <p class="text-gray-700 mb-4">
            We may update these Terms at any time. Continued use of the Platform constitutes acceptance of the updated Terms.
        </p>
    </div>
</x-app-layout>
