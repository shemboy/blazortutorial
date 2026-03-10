@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Blazor Quizzes</h2>
        <a href="{{ route('home') }}">Back to Tutorial</a>
        <hr>
        <p style="font-size: 0.8rem; color: #64748b; padding: 10px;">Complete the assigned quiz range to see your performance results.</p>
    </div>

    <div class="content">
        <div class="content-inner" style="text-align: center; padding-top: 50px;">
            <div style="font-size: 4rem; margin-bottom: 20px;">📝</div>
            <h1>Ready to start the Quiz?</h1>
            <p style="color: #64748b; font-size: 1.1rem; max-width: 600px; margin: 0 auto 30px auto;">
                You will be presented with a series of questions from <b>#{{ $settings['quiz_start'] }} to #{{ $settings['quiz_end'] }}</b>. 
                Once you finish all questions, your final score will be displayed.
            </p>
            
            <a href="{{ route('quizzes', ['start' => 1]) }}" class="btn" style="padding: 15px 40px; font-size: 1.2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                🚀 START QUIZ ASSESSMENT
            </a>

            @if($settings['quiz_random'])
                <p style="margin-top: 15px; font-size: 0.85rem; color: #f59e0b; font-weight: bold;">
                    ✨ Randomization is enabled. Questions will appear in a shuffled order.
                </p>
            @endif
        </div>
    </div>
@endsection
