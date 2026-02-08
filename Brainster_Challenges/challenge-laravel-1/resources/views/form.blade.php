@extends('layout')

@section('title', 'Enter Your Information')

@section('content')
<div class="card">
    <h1>Enter Your Information</h1>
    <p class="subtitle">Please fill in the form below</p>

    <form action="{{ route('form.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">First Name *</label>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name') }}"
                class="@error('name') error-input @enderror"
                placeholder="Enter your first name"
            >
        </div>

        <div class="form-group">
            <label for="surname">Last Name *</label>
            @error('surname')
                <span class="error">{{ $message }}</span>
            @enderror
            <input 
                type="text" 
                id="surname" 
                name="surname" 
                value="{{ old('surname') }}"
                class="@error('surname') error-input @enderror"
                placeholder="Enter your last name"
            >
        </div>

        <div class="form-group">
            <label for="email">Email (Optional)</label>
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}"
                class="@error('email') error-input @enderror"
                placeholder="Enter your email address"
            >
        </div>

        <button type="submit" class="btn">Submit Information</button>
    </form>

    <a href="{{ route('home') }}" class="link-button">← Back to Home</a>

    @if(Session::has('user_data'))
        <form action="{{ route('clear.session') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary">Clear Session Data</button>
        </form>
    @endif
</div>
@endsection
