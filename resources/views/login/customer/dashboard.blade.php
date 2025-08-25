<!-- resources/views/auth/customer/dashboard.blade.php -->
@extends('app.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Customer Dashboard</div>
                <div class="card-body">
                    Welcome, {{ Auth::guard('customer')->user()->name }}!
                    <p>This is your customer dashboard where you can browse and order food.</p>
                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
