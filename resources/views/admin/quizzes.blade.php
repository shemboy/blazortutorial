@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
        <a href="{{ route('admin.database') }}">Database UI</a>
        <a href="{{ route('admin.user_scores') }}">User Scores</a>
        <a href="{{ route('admin.answer_key') }}">Answer Key</a>
        <hr>
        <p style="padding: 10px; font-weight: bold; color: #1e3a8a;">Quick Nav:</p>
        <a href="#quiz-1">Quiz 1-50</a>
        <a href="#quiz-51">Quiz 51-100</a>
        <a href="#quiz-101">Quiz 101-150</a>
        <a href="#quiz-151">Quiz 151-200</a>
    </div>

    <div class="content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Quiz Management (1-200)</h1>
            <div style="background: #f8fafc; padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <span style="font-weight: bold; color: var(--primary);">{{ count($quizzes) }}</span>
                <span style="color: #64748b; font-size: 0.9rem;">Quizzes Loaded</span>
            </div>
        </div>

        @if(session('status'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #22c55e;">
                {{ session('status') }}
            </div>
        @endif

        <div style="display: flex; flex-direction: column; gap: 15px;">
            @foreach($quizzes as $quiz)
                <div id="quiz-{{ $quiz['id'] }}" class="quiz-card" style="margin-bottom: 10px; border-left: 5px solid {{ (int)$quiz['id'] <= 50 ? '#3b82f6' : ((int)$quiz['id'] <= 100 ? '#04AA6D' : ((int)$quiz['id'] <= 150 ? '#f59e0b' : '#ef4444')) }};">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: bold;">ID #{{ $quiz['id'] }}</span>
                                @if($quiz['randomize'] ?? false)
                                    <span style="background: #fffbeb; color: #b45309; padding: 2px 8px; border-radius: 12px; font-size: 0.65rem; font-weight: bold;">🔀 RANDOMIZED</span>
                                @endif
                            </div>
                            <h3 style="margin: 0 0 10px 0; font-size: 1.05rem; line-height: 1.4; color: #1e293b;">{{ $quiz['question'] }}</h3>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 0.85rem;">
                                <div style="color: {{ $quiz['answer'] == 'a' ? '#04AA6D' : '#64748b' }}; font-weight: {{ $quiz['answer'] == 'a' ? 'bold' : 'normal' }}">A: {{ $quiz['option_a'] ?? $quiz['a'] ?? 'N/A' }}</div>
                                <div style="color: {{ $quiz['answer'] == 'b' ? '#04AA6D' : '#64748b' }}; font-weight: {{ $quiz['answer'] == 'b' ? 'bold' : 'normal' }}">B: {{ $quiz['option_b'] ?? $quiz['b'] ?? 'N/A' }}</div>
                                <div style="color: {{ $quiz['answer'] == 'c' ? '#04AA6D' : '#64748b' }}; font-weight: {{ $quiz['answer'] == 'c' ? 'bold' : 'normal' }}">C: {{ $quiz['option_c'] ?? $quiz['c'] ?? 'N/A' }}</div>
                                <div style="color: {{ $quiz['answer'] == 'd' ? '#04AA6D' : '#64748b' }}; font-weight: {{ $quiz['answer'] == 'd' ? 'bold' : 'normal' }}">D: {{ $quiz['option_d'] ?? $quiz['d'] ?? 'N/A' }}</div>
                            </div>

                            @if(!empty($quiz['explanation']))
                                <div style="margin-top: 10px; padding: 8px; background: #f8fafc; border-radius: 6px; font-size: 0.8rem; color: #475569; border-left: 3px solid #cbd5e1;">
                                    <strong>Explanation:</strong> {{ Str::limit($quiz['explanation'], 150) }}
                                </div>
                            @endif
                        </div>
                        
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <button onclick="editQuiz({{ json_encode($quiz) }})" style="background: #3b82f6; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 0.8rem;">EDIT</button>
                            <form action="{{ route('admin.database.delete', ['table' => 'quizzes', 'id' => $quiz['id']]) }}" method="POST" onsubmit="return confirm('Delete this quiz forever?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 0.8rem; width: 100%;">DEL</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Edit Quiz Modal (Same as in database.blade.php) -->
    <div id="editQuizModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 2000; padding: 20px; overflow-y: auto; backdrop-filter: blur(2px);">
        <div style="background: white; max-width: 700px; margin: 40px auto; padding: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
            <div style="background: #1e3a8a; color: white; padding: 20px; display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5rem;">📝</span>
                <h2 id="editTitle" style="margin: 0; font-size: 1.25rem;">Edit Quiz Content</h2>
            </div>
            <div style="padding: 25px;">
                <form id="editQuizForm" method="POST">
                    @csrf
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 8px;">Question Statement</label>
                        <textarea name="question" id="editQuestion" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box; min-height: 80px; font-family: inherit;" required></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Option A</label>
                            <input type="text" name="option_a" id="editOptionA" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box;" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Option B</label>
                            <input type="text" name="option_b" id="editOptionB" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box;" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Option C</label>
                            <input type="text" name="option_c" id="editOptionC" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box;" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Option D</label>
                            <input type="text" name="option_d" id="editOptionD" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box;" required>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 15px; margin-bottom: 15px;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 8px;">Correct Answer</label>
                            <select name="answer" id="editAnswer" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box; background: #f8fafc;">
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>
                        <div style="display: flex; align-items: flex-end; padding-bottom: 10px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.9rem; font-weight: 600; color: #1e3a8a;">
                                <input type="checkbox" name="randomize" id="editRandomize" style="width: 18px; height: 18px;">
                                Randomize Options for Students
                            </label>
                        </div>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 8px;">Detailed Explanation</label>
                        <textarea name="explanation" id="editExplanation" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box; min-height: 80px; font-family: inherit;"></textarea>
                    </div>
                    <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                        <button type="button" onclick="closeEditModal()" style="padding: 10px 20px; border: 1px solid #e2e8f0; background: white; border-radius: 8px; cursor: pointer; font-weight: 600; color: #64748b;">Cancel</button>
                        <button type="submit" style="padding: 10px 25px; background: #1e3a8a; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(30, 58, 138, 0.4);">Update Quiz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editQuiz(quiz) {
            document.getElementById('editTitle').innerText = 'Edit Quiz #' + quiz.id;
            document.getElementById('editQuizForm').action = "{{ url('admin/quizzes') }}/" + quiz.id;
            document.getElementById('editQuestion').value = quiz.question;
            document.getElementById('editOptionA').value = quiz.option_a || quiz.a || '';
            document.getElementById('editOptionB').value = quiz.option_b || quiz.b || '';
            document.getElementById('editOptionC').value = quiz.option_c || quiz.c || '';
            document.getElementById('editOptionD').value = quiz.option_d || quiz.d || '';
            document.getElementById('editAnswer').value = quiz.answer;
            document.getElementById('editExplanation').value = quiz.explanation || '';
            document.getElementById('editRandomize').checked = !!quiz.randomize;
            document.getElementById('editQuizModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editQuizModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const quizModal = document.getElementById('editQuizModal');
            if (event.target == quizModal) {
                closeEditModal();
            }
        }
    </script>
@endsection
