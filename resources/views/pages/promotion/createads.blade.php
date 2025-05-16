<x-defult-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Promotion') }}
        </h2>
    </x-slot>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.2.1/build/css/intlTelInput.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.2.1/build/js/intlTelInput.min.js"></script>

    <section class=" ">
        <div class=" ">

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">
                        {{ $error }}
                    </div>
                @endforeach
            @endif

            <x-success-message :message="session('success')" />
             <!-- Breadcrumb-->
            <div class="container-fluid">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-success">Promotion </li>
                </ul>
            </div>

            <div class="card mt-5">
                <div class="card-header d-flex justify-content-between align-items-center ">
                    <h5>Make Promotion</h5>
                    <a href="{{ route('home') }}" class="btn btn-success"><i class="fas fa-arrow-left"></i> Go Back</a>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <x-input-label class="mb-2 mt-2" :value="__('Choose Promotion Type')" />
                        <x-select-input name="promotion_type" id="promotion_type">
                            <option value="direct">Direct WhatsApp Chat</option>
                            <option value="group">Group Promotion</option>
                        </x-select-input>
                    </div>

                    {{-- WhatsApp Promotion --}}
                    <form action="{{ route('promotion.store') }}" method="post" enctype="multipart/form-data"
                        id="DM">
                        @csrf

                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Display Name')" />
                            <x-text-input type="text" class="form-control" name="name" required>
                            </x-text-input>
                        </div>
                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('WhatsApp Number')" />
                            <x-text-input type="tel" class="form-control" name="phone" id="phone"
                                :value="old('phone')" placeholder="Number" required maxlength="14" > </x-text-input>
                        </div>

                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Short Promotion Description')" />
                            <textarea name="description" class="form-control" id="" cols="30" rows="10"
                                :value="old('description')"
                                placeholder="E.g Hey there! I'm MOW, fun to chat with, and love making new friends. Let's connect on WhatsApp!" required></textarea>
                        </div>

                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Display Image Max-3MB')" />
                            <input type="file" class="form-control border border-success btn btn-success" name="image" required> </input>
                        </div>

                        {{-- Gender --}}
                        <div class="mt-4">
                            <x-input-label class="mb-2 mt-2" :value="__('Prefered Gender For Contacts')" />
                            <x-select-genders-input id="gender" class="block mt-1 w-full" name="gender" required />
                        </div>

                        {{-- State --}}
                        <div class="mt-4">
                            <x-input-label class="mb-2 mt-2" :value="__('Prefered State For Contacts')" />
                            <x-select-states-input id="state" class="block mt-1 w-full" name="state" required />
                        </div>

                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Duration')" />
                            
                            <!-- START: Custom Promotion Duration Dropdown -->
                            <div x-data="{ open: false, selected: '', value: '' }" class="relative w-full">
                                <div @click="open = !open" class="w-full bg-white border border-gray-300 rounded-lg shadow-sm px-4 py-2 text-left cursor-pointer flex justify-between items-center">
                                    <div class="flex items-center space-x-2">
                                        <template x-if="selected">
                                            <span class="flex items-center">
                                                <span x-text="selected"></span>
                                                <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" class="h-5 w-5 ml-2">
                                                </span>
                                                </template>
                                                <template x-if="!selected">
                                                    <span>Select Promotion Duration</span>
                                                    </template>
                                                    </div>
                                                    <svg class="w-5 h-5 ml-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                        </svg>
                                                        </div>
    <ul x-show="open" @click.away="open = false" class="absolute z-10 mt-2 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
        @php
            $options = [
                ['label' => '6 Hours – 1000 WaPoints', 'value' => '6 hours'],
                ['label' => '12 Hours – 1500 WaPoints', 'value' => '12 hours'],
                ['label' => '24 Hours – 3000 WaPoints', 'value' => '24 hours'],
                ['label' => '48 Hours – 6000 WaPoints', 'value' => '48 hours'],
                ['label' => '72 Hours – 9000 WaPoints', 'value' => '72 hours'],
                ['label' => '120 Hours – 12000 WaPoints', 'value' => '120 hours'],
            ];
        @endphp

        @foreach ($options as $option)
    <li @click.prevent="
            selected = '{{ $option['label'] }}';
            value = '{{ $option['value'] }}';
            open = false
        "
        class="px-4 py-2 hover:bg-gray-100 cursor-pointer flex items-center justify-between">
        <span>{{ $option['label'] }}</span>
        <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoint" class="h-5 w-5">
    </li>
@endforeach

    </ul>

    <input type="hidden" name="duration" x-model="value" required>
</div>
<p class="text-sm text-gray-500 mt-1">💡 Use WaPoints to promote </p>
<!-- END: Custom Promotion Duration Dropdown -->

                            
                            <!--<x-select-input name="duration" required>-->
                            <!--    <option value="">Promotion Duration</option>-->
                            <!--    <option value="6 hours">6 hours @ 1000 <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" style="height: 28px;"> </option>-->
                            <!--    <option value="12 hours">12 hours @ 1500 <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" style="height: 28px;"> </option>-->
                            <!--    <option value="24 hours">24 hours @ 3000 <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" style="height: 28px;"> </option>-->
                            <!--    <option value="48 hours">48 hours @ 6000 <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" style="height: 28px;"> </option>-->
                            <!--    <option value="72 hours">72 hours @ 9000<img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" style="height: 28px;"> </option>-->
                            <!--    <option value="120 hours">120 hours @ 12000 <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaCoin" style="height: 28px;"> </option>-->
                            <!--</x-select-input>-->
                        </div><br>
                        <x-primary-button class="btn btn-success mb-2 mt-2">Submit</x-primary-button>
                    </form>

                     {{-- Group Promotion --}}
                    <form action="{{ route('groupromotion.store') }}" method="post" enctype="multipart/form-data" style="display: none"
                        id="group">
                        @csrf

                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Display Name')" />
                            <x-text-input type="text" class="form-control" name="name" required>
                            </x-text-input>
                        </div>
                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Group Description')" />
                            <textarea name="description" class="form-control" id="" cols="30" rows="10"
                                :value="old('description')"
                                placeholder="E.g Hey there! I'm MOW, fun to chat with, and love making new friends. Let's connect on WhatsApp!" required></textarea>
                        </div>
                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Group Link')" />
                            <x-text-input type="text" class="form-control" name="link" required> </x-text-input>
                        </div>
                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Display Image Max-3MB')" />
                            <x-text-input type="file" class="form-control" name="image" required> </x-text-input>
                        </div>

                        {{-- Gender --}}
                        <div class="mt-4">
                            <x-input-label class="mb-2 mt-2" :value="__('Prefered Gender For Contacts')" />
                            <x-select-genders-input id="gender" class="block mt-1 w-full" name="gender" required />
                        </div>

                        {{-- State --}}
                        <div class="mt-4">
                            <x-input-label class="mb-2 mt-2" :value="__('Prefered State For Contacts')" />
                            <x-select-states-input id="state" class="block mt-1 w-full" name="state" required />
                        </div>

                        <div class="form-group">
                            <x-input-label class="mb-2 mt-2" :value="__('Duration')" />   
                            <x-promotion-duration-dropdown />   
                        </div>
                        <x-primary-button class="btn btn-success mb-2 mt-2">Submit</x-primary-button>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('promotion_type').addEventListener("change", function(e) {
            if (e.target.value === 'group') {
                document.getElementById('DM').style.display = 'none';
                document.getElementById('group').style.display = 'block';
            } else {
                document.getElementById('group').style.display = 'none';
                document.getElementById('DM').style.display = 'block'
            }
        });
    </script>

    {{-- <script>
        document.getElementById('promotion_type').addEventListener("change", function(e) {
            const groupFields = document.querySelectorAll('.group');
            const DMFields = document.querySelectorAll('.DM');

            if (e.target.value === 'links') {
                groupFields.forEach(field => {
                    field.style.display = 'none';
                    field.querySelector('input, textarea').removeAttribute('required');
                });
                DMFields.forEach(field => {
                    field.style.display = 'block';
                    field.querySelector('input, textarea').setAttribute('required', 'required');
                });
            } else {
                DMFields.forEach(field => {
                    field.style.display = 'none';
                    field.querySelector('input, textarea').removeAttribute('required');
                });
                groupFields.forEach(field => {
                    field.style.display = 'block';
                    field.querySelector('input, textarea').setAttribute('required', 'required');
                });
            }
        });
    </script> --}}

    <script>
        const phoneInputField = document.querySelector("#phone");
        const phoneInput = window.intlTelInput(phoneInputField, {
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.2.1/build/js/utils.min.js",
        });
    </script>
</x-defult-layout>
