<x-app-layout>

    <style>
        body {
            background-color: #f5f5f5;
        }
    </style>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                       <!-- Breadcrumb-->
                 <div class="container-fluid">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item text-success">Promotion </li>
                    </ul>
                </div>
                    <button class="btn btn-success" onclick="history.back();">
                        <i class="fas fa-arrow-left"></i> Go Back
                    </button>
                    <br><br>
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="text-success"><b>Promotions</b></h5>
                            <a href="{{ route('promotion.index') }}" class="btn btn-success">Create New</a>
                        </div>
                        <div class="card-body table-responsive-main">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Duration</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($active_promotions as $product)
                                        <tr class="">
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td><img style="width: 100px !important" src="{{ asset($product->image) }}"
                                                    alt=""></td>
                                            <td>{{ $product->name }}</td>
                                            <td class="countdown" data-end-date="{{ $product->expires_at }}"> </td>
                                            <td>
                                                <a href="{{ route('promotion.edit', $product->id) }}"
                                                    class="btn btn-primary">Edit</a>
                                                <form action="{{ route('promotion.destroy', $product->id) }}"
                                                    method="POST" style="display: inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                    @foreach ($group_promotions as $product)
                                        <tr class="">
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td><img style="width: 100px !important" src="{{ asset($product->image) }}"
                                                    alt=""></td>
                                            <td>{{ $product->name }}</td>
                                            <td class="countdown" data-end-date="{{ $product->expires_at }}"> </td>
                                            <td>
                                                <a href="{{ route('promotion.edit', $product->id) }}"
                                                    class="btn btn-primary">Edit</a>
                                                <form action="{{ route('promotion.destroy', $product->id) }}"
                                                    method="POST" style="display: inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Responsive layout for smaller screens -->
                        <div class="table-responsive card-body">
                            @foreach ($active_promotions as $user)
                                <div class="table-row">
                                    <td class=""><img style="width: 100px !important"
                                            src="{{ asset($user->image) }}" alt="">
                                    </td><br>
                                    <td>{{ $user->name }}</td><br>
                                    <div class="countdown" data-end-date="{{ $user->expires_at }}"></div>
                                    <div>
                                        <a href="{{ route('promotion.edit', $user->id) }}"
                                            class="btn btn-success">Edit</a>
                                        <form action="{{ route('promotion.destroy', $user->id) }}" method="POST"
                                            style="display: inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-dark">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach

                            @foreach ($group_promotions as $user)
                                <div class="table-row">
                                    <td class=""><img style="width: 100px !important"
                                            src="{{ asset($user->image) }}" alt="">
                                    </td><br>
                                    <td>{{ $user->name }}</td><br>
                                    <div class="countdown" data-end-date="{{ $user->expires_at }}"></div>
                                    <div>
                                        <a href="{{ route('promotion.edit', $user->id) }}"
                                            class="btn btn-success">Edit</a>
                                        <form action="{{ route('promotion.destroy', $user->id) }}" method="POST"
                                            style="display: inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-dark">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        function startCountdown() {
            // Get all elements with the class "countdown"
            const countdownElements = document.querySelectorAll('.countdown');

            // Loop through each element
            countdownElements.forEach((element) => {
                // Get the end date from the data attribute
                const endDate = new Date(element.getAttribute('data-end-date')).getTime();

                // Update the countdown every second
                const countdownInterval = setInterval(() => {
                    const now = new Date().getTime();
                    const timeRemaining = endDate - now;

                    // If the countdown is over, stop it
                    if (timeRemaining <= 0) {
                        clearInterval(countdownInterval);
                        element.style.color = "red"; // Change to green while active
                        element.innerHTML = "Promotion has ended!";
                        return;
                    }

                    // Calculate days, hours, minutes, and seconds
                    const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

                    // Display the countdown
                    element.style.color = "green"; // Change to green while active
                    element.innerHTML = `
                        ${days}d ${hours}h ${minutes}m ${seconds}s
                    `;
                }, 1000); // Update every second
            });
        }

        // Start the countdown when the page loads
        window.onload = startCountdown;
    </script>

</x-app-layout>
