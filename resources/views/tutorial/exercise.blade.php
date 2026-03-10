@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Exercise #{{ $exercise['id'] ?? '?' }}</h2>
        <a href="{{ route('exercises') }}">Back to Exercises</a>
        <hr>
        <p style="font-size: 0.9rem; color: #64748b; padding: 10px;">{{ $exercise['description'] ?? '' }}</p>
    </div>

    <div class="content">
        <h1>{{ $exercise['title'] ?? 'Exercise' }}</h1>
        <p>{{ $exercise['description'] ?? '' }}</p>

        <div class="quiz-card" style="background: #1e1e1e; padding: 30px; border-radius: 8px;">
            <pre style="margin: 0; background: transparent; border: none; box-shadow: none; white-space: pre-wrap; word-break: break-all;"><code>{!! e($exercise['code_before'] ?? '') !!}<input type="text" id="user-answer" style="background: #333; color: #f59e0b; border: 1px dashed #f59e0b; font-family: inherit; font-size: inherit; padding: 2px 5px; width: 250px; outline: none;" autocomplete="off" placeholder="Type here...">{!! e($exercise['code_after'] ?? '') !!}</code></pre>
        </div>

        {{-- Hidden element to store the correct answer safely --}}
        <div id="correct-answer-data" data-answer="{{ $exercise['answer'] ?? '' }}" style="display: none;"></div>

        <div style="margin-top: 20px; display: flex; gap: 10px; align-items: center;">
            <button onclick="checkExercise()" class="btn">Submit Answer</button>
            <button onclick="showHint()" class="btn" style="background: #1e3a8a;">Show Hint</button>
        </div>

        <div id="exercise-result" style="margin-top: 30px; display: none; padding: 20px; border-radius: 8px;">
            <h3 id="ex-status"></h3>
            <p id="ex-feedback"></p>
            <div style="margin-top: 20px;">
                <a id="next-ex-btn" href="#" class="btn" style="display: none;">Next Exercise &raquo;</a>
            </div>
        </div>
        
        <div id="hint-box" style="margin-top: 20px; display: none; padding: 15px; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px; color: #92400e;">
            <strong>Hint:</strong> {{ $exercise['hint'] ?? 'Try to remember the Blazor syntax.' }}
        </div>
    </div>

    <script>
        function checkExercise() {
            // Trim and normalize multiple spaces to a single space
            const userAnswer = document.getElementById('user-answer').value.trim().replace(/\s+/g, ' ');
            
            // Get answer from data attribute to avoid script parsing issues
            const correctAnswer = document.getElementById('correct-answer-data').getAttribute('data-answer').trim().replace(/\s+/g, ' ');
            
            const resultDiv = document.getElementById('exercise-result');
            const statusText = document.getElementById('ex-status');
            const feedbackText = document.getElementById('ex-feedback');
            const nextBtn = document.getElementById('next-ex-btn');
            
            resultDiv.style.display = 'block';
            
            if (userAnswer === correctAnswer) {
                statusText.innerText = 'Correct! Excellent! ✅';
                statusText.style.color = '#04AA6D';
                resultDiv.style.background = '#e8f5e9';
                feedbackText.innerText = 'You correctly completed the Blazor code snippet.';
                
                const currentId = parseInt("{{ $exercise['id'] ?? 0 }}");
                const nextId = currentId + 1;
                
                // Show next button if not at the end
                if (nextId <= 5) {
                    nextBtn.href = "/exercise/" + nextId;
                    nextBtn.style.display = 'inline-block';
                }
            } else {
                statusText.innerText = 'Not quite... ❌';
                statusText.style.color = '#f44336';
                resultDiv.style.background = '#ffebee';
                feedbackText.innerText = 'Check your syntax and try again. Correct answer was: ' + correctAnswer;
            }

            // Save score to server
            fetch("{{ route('quiz.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    quiz_id: "{{ $exercise['id'] }}",
                    type: "exercise",
                    question: "{{ $exercise['title'] }}",
                    answer: userAnswer,
                    correct_answer: correctAnswer,
                    is_correct: (userAnswer === correctAnswer)
                })
            });
        }

        function showHint() {
            document.getElementById('hint-box').style.display = 'block';
        }

        document.getElementById('user-answer').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                checkExercise();
            }
        });
    </script>
@endsection
