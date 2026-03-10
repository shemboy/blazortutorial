@extends('layouts.app')

@section('layout_content')
    <div class="content" style="max-width: 400px; margin: 50px auto;">
        <h1>Register</h1>
        
        @if($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="quiz-card">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label>Full Name</label>
                    <input type="text" name="name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" value="{{ old('name') }}" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Email</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" value="{{ old('email') }}" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Section</label>
                    <select name="section" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                        <option value="" disabled selected>Select your section</option>
                        <option value="A" {{ old('section') == 'A' ? 'selected' : '' }}>Section A</option>
                        <option value="B" {{ old('section') == 'B' ? 'selected' : '' }}>Section B</option>
                        <option value="C" {{ old('section') == 'C' ? 'selected' : '' }}>Section C</option>
                    </select>
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Password</label>
                    <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                <div style="margin-bottom: 20px;">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Create Account</button>
            </form>
            <p style="text-align: center; margin-top: 15px; color: #64748b; font-size: 0.9rem;">
                Already have an account? <a href="{{ route('login') }}" style="color: var(--primary); font-weight: bold;">Login here</a>
            </p>
        </div>
    </div>
@endsection
