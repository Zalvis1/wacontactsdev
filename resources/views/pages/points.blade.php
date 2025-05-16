<x-app-layout>

    <style>
        body {
            background-color: #f5f5f5;
        }


    </style>
    </head>

    <body>

        <div class="content">
  <!-- Breadcrumb-->
            <div class="container-fluid">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-success">Transactions </li>
                </ul>
            </div>
            <button class="btn btn-success" onclick="history.back();" >
                <i class="fas fa-arrow-left" ></i> Go Back
            </button>
            <br><br>
            
            <p>Earn more Points By Adding New friends And joining Groups.</p><br>
            {{-- <div class="">
                <form action="{{ route('point') }}" method="GET">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="search"
                            placeholder="Search anything..." aria-describedby="button-addon2"
                            value="{{ request()->search }}">
                        <button class="btn btn-outline-secondary" type="submit"
                            id="button-addon2">Search</button>
                    </div>
                </form>
            </div> --}}
            <div class="accordion">
                <h3>Recent Transaction:</h3>
                {{-- <div class="">

                    <form action="{{ route('point') }}" method="GET" class="form-order">
                        <div class="input-group mb-3">
                            <select class="form-select" name="order" id=""
                                onchange="$('.form-order').submit()">
                                <option @selected(request()->order == 'desc') value="desc">Newest to Old</option>
                                <option @selected(request()->order == 'asc') value="asc">Old to Newest</option>
                            </select>
                        </div>
                    </form>
                </div> --}}
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
        <div class="transaction-list">
            @foreach ($transactions as $data)
                <div class="transaction-item">
                    <div>
                        <span>Transaction ID: {{ $data->id }}</span>
                        <span>Date: {{ $data->created_at }}</span>
                    </div>
                    <div>
                        <span>₦{{ number_format($data->amount, 2) }}</span>

                        <span
                            class="
              @if ($data->status == 'pending') status-pending
              @elseif($data->status == 'completed' || $data->status == 'successfull') status-completed
             @elseif($data->status == 'declined') status-failed @endif
            ">
                            {{ $data->status }} </span>
                        <span
                            class="
                    @if ($data->transaction_type == 'credit') status-completed
                   @elseif($data->transaction_type == 'debit') status-failed @endif
                  ">
                            {{ $data->transaction_type }}</span>
                    </div>
                </div>
            @endforeach
        </div>
</x-app-layout>
