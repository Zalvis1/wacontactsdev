
@if ($errors->any())
    <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-4">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

