<x-guest-layout>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Complete Your Profile
        </h2>

        <p class="text-sm text-gray-600 text-center mb-6">
            Just one last step! We need a few more details before we can finish setting up your account.
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="text-sm list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/complete-profile" method="POST" class="space-y-5">
            @csrf

            <!-- State -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">State</label>
                <x-select-state-input
                    id="state"
                    name="state"
                    class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300"
                    :selected="old('state')"
                    required
                />
            </div>

            <!-- Phone -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Phone Number</label>
                <input
                    type="text"
                    name="phone"
                    placeholder="+2348012345678"
                    class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300"
                    required
                >
            </div>

            <!-- Gender -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Gender</label>
                <select
                    name="gender"
                    class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300"
                    required
                >
                    <option value="">Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition"
            >
                Save Profile
            </button>
        </form>

</x-guest-layout>
