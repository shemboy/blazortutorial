@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Blazor Tutorial</h2>
        @foreach($chapters as $ch)
            <a href="{{ route('chapter', $ch['slug']) }}" class="{{ (isset($chapter) && $chapter['slug'] == $ch['slug']) ? 'active' : '' }}">
                {{ $ch['title'] }}
            </a>
        @endforeach
        <hr>
        <h2>Test Yourself</h2>
        <a href="{{ route('exercises') }}">Blazor Exercises</a>
        @if(($settings['quiz_enabled'] ?? false) || Session::get('user')['role'] == 'admin')
            <a href="{{ route('quizzes') }}">Blazor Quizzes</a>
        @endif
        
        @if(Session::get('user')['role'] == 'admin')
            <hr>
            <h2>Administration</h2>
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
        @endif
    </div>

    <div class="content">
        <div class="content-inner">
            @if(isset($chapter))
                {!! $chapter['content'] !!}
            @else
                <h1>Learn Blazor</h1>
                <p>Welcome to the ultimate Blazor tutorial for beginners.</p>
                <p>Blazor is a revolutionary framework that lets you build modern web applications using C# instead of JavaScript.</p>
                
                <div style="margin-top: 30px;">
                    <a href="{{ route('chapter', $chapters[0]['slug']) }}" class="btn">Get Started Now</a>
                </div>
                
                <div style="margin-top: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                    <div class="quiz-card">
                        <h2>Coding Exercises</h2>
                        <p>Complete the Blazor code snippets!</p>
                        <a href="{{ route('exercises') }}" class="btn" style="background: var(--primary); width: 100%; box-sizing: border-box;">Start Exercises</a>
                    </div>
                    @if(($settings['quiz_enabled'] ?? false) || Session::get('user')['role'] == 'admin')
                        <div class="quiz-card">
                            <h2>Blazor Quiz</h2>
                            <p>Test your knowledge with 200 quizzes!</p>
                            <a href="{{ route('quizzes') }}" class="btn" style="width: 100%; box-sizing: border-box;">Start Quiz</a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
