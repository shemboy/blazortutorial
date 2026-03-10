@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Blazor Tutorial</h2>
        @foreach($chapters as $ch)
            <a href="{{ route('chapter', $ch['slug']) }}" class="{{ ($chapter['slug'] == $ch['slug']) ? 'active' : '' }}">
                {{ $ch['title'] }}
            </a>
        @endforeach
        <hr>
        <h2>Test Yourself</h2>
        @if(($settings['quiz_enabled'] ?? false) || Session::get('user')['role'] == 'admin')
            <a href="{{ route('quizzes') }}">Blazor Quizzes</a>
        @endif
    </div>

    <div class="content">
        {!! $chapter['content'] !!}
        
        <div style="margin-top: 50px; display: flex; justify-content: space-between;">
            @php
                $currentIndex = collect($chapters)->search(fn($c) => $c['slug'] == $chapter['slug']);
                $prev = $chapters[$currentIndex - 1] ?? null;
                $next = $chapters[$currentIndex + 1] ?? null;
            @endphp
            
            @if($prev)
                <a href="{{ route('chapter', $prev['slug']) }}" class="btn" style="background: #E7E9EB; color: black;">&laquo; Previous</a>
            @else
                <div></div>
            @endif
            
            @if($next)
                <a href="{{ route('chapter', $next['slug']) }}" class="btn">Next &raquo;</a>
            @endif
        </div>
    </div>
@endsection
