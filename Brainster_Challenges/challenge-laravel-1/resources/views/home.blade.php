@extends('layout')

@section('title', 'Home')

@section('content')
<div class="card">
    <h1>Welcome to Our Platform</h1>
    
    <div class="welcome-message">
        @if(Session::has('user_data'))
            @php
                $userData = Session::get('user_data');
            @endphp
            <p class="subtitle">Hello, <span class="user-name">{{ $userData['name'] }} {{ $userData['surname'] }}</span>!</p>
        @else
            <p class="subtitle">Hello, <span class="user-name">YOU</span>!</p>
        @endif
    </div>

    <div class="home-content">
        <p>This is a Laravel challenge project demonstrating routing, controllers, validation, and session management.</p>
        
        @if(Session::has('user_data'))
            <p>Your information is already stored in the session. You can view it or clear it.</p>
            <a href="{{ route('info') }}" class="btn">View Your Information</a>
            
            <form action="{{ route('clear.session') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary">Clear Session Data</button>
            </form>
        @else
            <p>Please fill in your information to get started.</p>
            <a href="{{ route('form') }}" class="btn">Enter Your Information</a>
        @endif
    </div>
</div>
@endsection