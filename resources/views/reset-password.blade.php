@extends('layouts.app')

@section('content')

<div class="card p-4 mx-auto" style="max-width:500px;">
    <h4 class="text-center mb-4">🔒 Reset Password</h4>

 @if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

    <form method="POST" action="{{ route('reset.password.post') }}">
        @csrf

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-success w-100">Update Password</button>
    </form>
</div>

@endsection