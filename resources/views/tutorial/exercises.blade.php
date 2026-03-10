@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Coding Exercises</h2>
        <a href="{{ route('home') }}">Back to Tutorial</a>
        <hr>
        @foreach($exercises as $ex)
            <a href="{{ route('exercise', $ex['id']) }}">Exercise #{{ $ex['id'] }}: {{ $ex['title'] }}</a>
        @endforeach
    </div>

    <div class="content">
        <h1>Blazor Coding Exercises</h1>
        <p>Test your coding skills by completing these Blazor snippets. It's like W3Schools exercises!</p>
        
        <div style="display: grid; grid-template-columns: 1fr; gap: 20px; margin-top: 30px;">
            @foreach($exercises as $ex)
                <div class="quiz-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="margin: 0; color: #1e3a8a;">Exercise #{{ $ex['id'] }}: {{ $ex['title'] }}</h3>
                        <p style="margin: 5px 0 0 0; color: #64748b;">{{ $ex['description'] }}</p>
                    </div>
                    <a href="{{ route('exercise', $ex['id']) }}" class="btn">Start Exercise</a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
