<x-admin-layout>
    @include('layouts.adminheader')

    <div class="d-flex align-items-stretch">
        @include('layouts.adminnav')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <!-- Page Header-->
        <div class="page-header no-margin-bottom">
          <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Tables</h2>
          </div>
        </div>
        <!-- Breadcrumb-->
        <div class="container-fluid">
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
            <li class="breadcrumb-item active">Tables            </li>
          </ul>
        </div>
        <section class="py-4">
            <div class="container-fluid">
              <div class="row justify-content-center">
                <div class="col-lg-10">
                  <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">User Deposit Table</h5>
                      @if(request('search'))
                        <a href="{{ route('tables') }}" class="btn btn-sm btn-secondary">← Back</a>
                      @endif
                    </div>
                    <div class="card-body">
                      <form method="GET" action="{{ route('tables') }}" class="mb-4">
                        <input
                          type="text"
                          name="search"
                          class="form-control"
                          placeholder="Search by username, email, deposit, reference, etc."
                          value="{{ request('search') }}"
                        >
                      </form>

                      <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle">
                          <thead class="table-dark">
                            <tr>
                              <th>Username</th>
                              <th>Amount</th>
                              <th>Reference</th>
                              <th>Balance</th>
                              <th>Date</th>
                              <th>Status</th>
                              <th>Manage</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse ($users as $user)
                              @php
                                $latestDeposit = $user->deposits->first();
                              @endphp
                              <tr>
                                <td>{{ $user->username }}</td>
                                <td>{{ $latestDeposit ? number_format($latestDeposit->amount, 2) : '-' }}</td>
                                <td>{{ $latestDeposit->payment_id ?? '-' }}</td>
                                <td>{{ $user->wallet->balance ?? '0.00' }}</td>
                                <td>{{ $latestDeposit ? $latestDeposit->created_at->format('Y-m-d H:i') : '-' }}</td>
                                <td>{{ ucfirst($latestDeposit->payment_status ?? '-') }}</td>
                                <td>
                                  <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                      Manage
                                    </button>
                                    <div class="dropdown-menu p-3" style="min-width: 220px;">
                                      <form method="POST" action="{{ route('wallet.credit', $user->id) }}">
                                        @csrf
                                        <div class="mb-2">
                                          <input type="number" name="amount" step="0.01" class="form-control form-control-sm" placeholder="Amount" required>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-sm w-100">Credit</button>
                                      </form>
                                      <hr class="my-2">
                                      <form method="POST" action="{{ route('wallet.debit', $user->id) }}">
                                        @csrf
                                        <div class="mb-2">
                                          <input type="number" name="amount" step="0.01" class="form-control form-control-sm" placeholder="Amount" required>
                                        </div>
                                        <button type="submit" class="btn btn-danger btn-sm w-100">Debit</button>
                                      </form>
                                    </div>
                                  </div>
                                </td>
                              </tr>
                            @empty
                              <tr>
                                <td colspan="7" class="text-center">No users with deposits found.</td>
                              </tr>
                            @endforelse
                          </tbody>
                        </table>
                      </div>

                      {{-- Pagination if needed --}}
                      <div class="d-flex justify-content-center mt-3">
                        {{ $users->withQueryString()->links() }}
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

    </x-admin-layout>
