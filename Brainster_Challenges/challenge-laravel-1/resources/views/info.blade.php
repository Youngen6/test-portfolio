@extends('layout')

@section('title', 'Your Information')

@section('content')
<div class="card">
    <h1>Your Information</h1>
    <p class="subtitle">Here's the information you provided</p>

    @if(Session::has('user_data'))
        @php
            $userData = Session::get('user_data');
        @endphp

        <div class="info-item">
            <div class="info-label">First Name</div>
            <div class="info-value">{{ $userData['name'] }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Last Name</div>
            <div class="info-value">{{ $userData['surname'] }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Email</div>
            <div class="info-value">{{ $userData['email'] ?? 'Not provided' }}</div>
        </div>

        <a href="{{ route('home') }}" class="btn">Back to Home</a>

        <form action="{{ route('clear.session') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary">Clear Session Data</button>
        </form>
    @else
        <p class="subtitle" style="color: #e74c3c;">No information found in session. Please fill in the form first.</p>
        <a href="{{ route('form') }}" class="btn">Go to Form</a>
    @endif
</div>
@endsection