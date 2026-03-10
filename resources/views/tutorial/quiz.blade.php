@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        @if(isset($isHourly) && $isHourly)
            <h2 style="color: #f59e0b;">MANDATORY QUIZ</h2>
            <p style="font-size: 0.85rem; padding: 10px; background: #fffbeb; border-radius: 6px; border: 1px solid #fef3c7;">
                This is a required monitoring quiz. You must complete it to continue.
            </p>
        @else
            @if($settings['hide_quiz_ids'] ?? false)
                <h2>Blazor Quiz</h2>
            @else
                <h2>Blazor Quiz #{{ $quiz['id'] ?? '?' }}</h2>
            @endif
            <hr>
            <p style="font-size: 0.9rem; color: #64748b; padding: 10px;">Select an option to check if you are correct!</p>
        @endif
    </div>

    <div class="content">
        <div class="content-inner">
            <h1>
                @if(isset($isHourly) && $isHourly)
                    Monitoring Quiz
                @else
                    @if($settings['hide_quiz_ids'] ?? false)
                        Quiz Assessment
                    @else
                        Quiz #{{ $quiz['id'] ?? '?' }}
                    @endif
                @endif
            </h1>
            <div class="quiz-card" id="quiz-container">
                <h2 style="font-size: 1.2rem; margin-bottom: 20px;">{{ $quiz['question'] ?? 'Question not found' }}</h2>
                
                <div id="options-container" style="display: flex; flex-direction: column; gap: 10px;">
                    @php
                        $options = [
                            'a' => $quiz['option_a'] ?? $quiz['a'] ?? 'Option A missing',
                            'b' => $quiz['option_b'] ?? $quiz['b'] ?? 'Option B missing',
                            'c' => $quiz['option_c'] ?? $quiz['c'] ?? 'Option C missing',
                            'd' => $quiz['option_d'] ?? $quiz['d'] ?? 'Option D missing',
                        ];
                        
                        $keys = array_keys($options);
                        if (isset($quiz['randomize']) && $quiz['randomize']) {
                            shuffle($keys);
                        }
                    @endphp

                    @foreach($keys as $key)
                        <button onclick="checkAnswer('{{ $key }}', this)" class="btn quiz-option" data-key="{{ $key }}" style="background: white; color: black; border: 1px solid #ddd; text-align: left;">
                            {{ strtoupper($key) }}: {{ $options[$key] }}
                        </button>
                    @endforeach
                </div>
                
                <div id="result" style="margin-top: 30px; display: none; padding: 20px; border-radius: 8px;">
                    <h3 id="status-text"></h3>
                    <p id="explanation-text" style="line-height: 1.6;"></p>
                    <div style="margin-top: 20px; display: flex; gap: 10px;">
                        @if(isset($isHourly) && $isHourly)
                             <a href="{{ route('home') }}" class="btn" style="background: var(--primary);">Finish & Continue Tutorial</a>
                        @else
                            @if(isset($next_id))
                                @if($next_id === 'finish')
                                    <a href="{{ route('quiz.results') }}" class="btn" style="background: #04AA6D;">Finish Quiz & See Results &raquo;</a>
                                @else
                                    <a href="{{ route('quiz', $next_id) }}" class="btn">Next Question &raquo;</a>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let answered = false;

        function checkAnswer(selected, btnElement) {
            if (answered) return; // Prevent multiple clicks
            answered = true;

            const correctAnswer = "{{ $quiz['answer'] ?? 'a' }}";
            const explanation = "{{ $quiz['explanation'] ?? 'No explanation available.' }}";
            const resultDiv = document.getElementById('result');
            const statusText = document.getElementById('status-text');
            const explanationText = document.getElementById('explanation-text');
            const options = document.querySelectorAll('.quiz-option');
            
            // Disable all buttons
            options.forEach(opt => {
                opt.disabled = true;
                opt.style.cursor = 'not-allowed';
                opt.style.opacity = '0.7';
            });

            const isCorrect = (selected === correctAnswer);
            
            resultDiv.style.display = 'block';
            
            if (isCorrect) {
                statusText.innerText = 'Correct! ✅';
                statusText.style.color = '#04AA6D';
                resultDiv.style.background = '#e8f5e9';
                btnElement.style.background = '#04AA6D';
                btnElement.style.color = 'white';
                btnElement.style.opacity = '1';
            } else {
                statusText.innerText = 'Incorrect! ❌';
                statusText.style.color = '#f44336';
                resultDiv.style.background = '#ffebee';
                btnElement.style.background = '#f44336';
                btnElement.style.color = 'white';
                btnElement.style.opacity = '1';
                
                // Highlight the correct one too
                options.forEach(opt => {
                    const letter = opt.getAttribute('data-key');
                    if (letter === correctAnswer) {
                        opt.style.border = '2px solid #04AA6D';
                        opt.style.color = '#04AA6D';
                        opt.style.fontWeight = 'bold';
                        opt.style.opacity = '1';
                    }
                });
            }
            
            explanationText.innerText = explanation;

            // Save score to server
            fetch("{{ route('quiz.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    quiz_id: "{{ $quiz['id'] }}",
                    type: "{{ (isset($isHourly) && $isHourly) ? 'hourly_quiz' : 'quiz' }}",
                    question: "{{ $quiz['question'] }}",
                    answer: selected,
                    correct_answer: correctAnswer,
                    is_correct: isCorrect
                })
            });
        }
    </script>
@endsection
