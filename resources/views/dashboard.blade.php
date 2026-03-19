@extends('layouts.app')

@section('content')

<!-- TOP CARDS -->
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h5>Total Amount</h5>
                <h3>₹ {{ $total }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h5>Successful Payments</h5>
                <h3>{{ $success }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h5>Failed Payments</h5>
                <h3>{{ $failed }}</h3>
            </div>
        </div>
    </div>

</div>



<!-- WELCOME CARD -->
<div class="card mb-4">
    <div class="card-body text-center">
        <h4>👋 Welcome to Dashboard</h4>
        <p class="text-muted">You are successfully logged in</p>
    </div>
</div>

<div class="card-body">

    <!-- 🔍 SEARCH + FILTER -->
    <form method="GET" action="{{ route('dashboard') }}" class="row mb-3">

        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by Transaction ID"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
             <select name="gateway" class="form-control">
    <option value="">All Gateway</option>
    <option value="stripe" {{ request('gateway') == 'stripe' ? 'selected' : '' }}>Stripe</option>
    <option value="razorpay" {{ request('gateway') == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
</select>
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Apply</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Reset</a>
        </div>

    </form>


<!-- PAYMENT TABLE -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">💳 Payment History</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Amount</th>
                        <th>Gateway</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($payments as $pay)
                    <tr>
                        <td>#{{ $pay->id }}</td>

                        <td>
                            <strong>₹ {{ $pay->amount }}</strong>
                        </td>

                        <th>{{ ucfirst($pay->gateway) }}</th>

                        <td>
                            @if($pay->status == 'success')
                                <span class="badge bg-success">Success</span>
                            @else
                                <span class="badge bg-danger">Failed</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-3">
            {{ $payments->links() }}
        </div>

    </div>
</div>

@endsection