@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Quiz Results</h2>
        <a href="{{ route('home') }}">Back to Tutorial</a>
    </div>

    <div class="content">
        <div class="content-inner" style="text-align: center;">
            <h1>Quiz Assessment Complete!</h1>
            
            <div class="quiz-card" style="margin-top: 30px; padding: 40px; border-top: 5px solid #04AA6D;">
                <div style="font-size: 5rem; margin-bottom: 10px;">
                    @if($scorePercent >= 80) 🏆 @elseif($scorePercent >= 50) 😊 @else 📚 @endif
                </div>
                
                <h2 style="font-size: 2rem; margin: 10px 0;">Your Score: <span style="color: #04AA6D;">{{ $correct }} / {{ $total }}</span></h2>
                <div style="font-size: 1.5rem; font-weight: bold; color: #64748b; margin-bottom: 20px;">{{ $scorePercent }}%</div>
                
                <div style="width: 100%; background: #e2e8f0; height: 20px; border-radius: 10px; overflow: hidden; margin-bottom: 30px;">
                    <div style="width: {{ $scorePercent }}%; background: #04AA6D; height: 100%;"></div>
                </div>

                <p style="font-size: 1.1rem; color: #475569; margin-bottom: 30px;">
                    @if($scorePercent >= 80)
                        Excellent work! You've mastered these Blazor concepts.
                    @elseif($scorePercent >= 50)
                        Good effort! You have a solid foundation but there's still room to grow.
                    @else
                        Keep studying! Review the tutorial chapters and try the quiz again.
                    @endif
                </p>

                <div style="display: flex; gap: 15px; justify-content: center;">
                    <a href="{{ route('home') }}" class="btn" style="background: var(--primary); padding: 12px 30px;">Return to Home</a>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: left;">
                <h3 style="color: var(--primary); border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;">Question Summary</h3>
                <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                    @foreach($sessionScores as $index => $score)
                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: white; border-radius: 8px; border: 1px solid #e2e8f0;">
                            <div style="width: 40px; height: 40px; border-radius: 20px; background: {{ $score['is_correct'] ? '#dcfce7' : '#fee2e2' }}; color: {{ $score['is_correct'] ? '#166534' : '#991b1b' }}; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">
                                {{ $index + 1 }}
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.95rem; color: var(--text);">{{ Str::limit($score['question'], 80) }}</div>
                                <div style="font-size: 0.85rem; margin-top: 4px;">
                                    @if($score['is_correct'])
                                        <span style="color: #04AA6D;">Correct: <b>{{ strtoupper($score['user_answer']) }}</b></span>
                                    @else
                                        <span style="color: #ef4444;">Your Answer: <b>{{ strtoupper($score['user_answer']) }}</b></span>
                                        <span style="color: #04AA6D; margin-left: 10px;">Correct Answer: <b>{{ strtoupper($score['correct_answer']) }}</b></span>
                                    @endif
                                </div>
                            </div>
                            <div style="font-size: 1.2rem;">
                                {{ $score['is_correct'] ? '✅' : '❌' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
