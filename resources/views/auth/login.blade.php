@extends('layouts.app')

@section('layout_content')
    <div class="content" style="max-width: 400px; margin: 50px auto;">
        <h1>Login</h1>
        
        @if(session('status'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="quiz-card">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label>Email</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                <div style="margin-bottom: 20px;">
                    <label>Password</label>
                    <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 15px; color: #64748b; font-size: 0.9rem;">
                Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: bold;">Register here</a>
            </p>
        </div>
    </div>
@endsection
