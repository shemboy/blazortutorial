@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Database UI</h2>
        <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
        <a href="{{ route('admin.quizzes') }}">Manage Quizzes</a>
        <hr>
        <p style="padding: 10px; font-weight: bold; color: #1e3a8a;">Tables:</p>
        @foreach($tables as $t)
            <a href="{{ route('admin.database', ['table' => $t]) }}" class="{{ $table == $t ? 'active' : '' }}">
                <span style="text-transform: capitalize;">{{ $t }}</span>
            </a>
        @endforeach
    </div>

    <div class="content">
        <h1>Database Manager: <span style="text-transform: capitalize;">{{ $table }}</span></h1>
        
        @if($table == 'quizzes')
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h3 style="margin: 0; font-size: 1rem; color: var(--primary);">Global Randomization Control</h3>
                    <p style="margin: 5px 0 0 0; font-size: 0.8rem; color: #64748b;">Enable/Disable option shuffling for ALL quizzes at once.</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <form action="{{ route('admin.quizzes.toggle_random') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="enable">
                        <button type="submit" style="background: #04AA6D; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: bold;">ENABLE ALL RANDOM</button>
                    </form>
                    <form action="{{ route('admin.quizzes.toggle_random') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="disable">
                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: bold;">DISABLE ALL RANDOM</button>
                    </form>
                </div>
            </div>
        @endif

        <p style="color: #64748b;">Showing raw data from <code>storage/app/data/{{ $table }}.txt</code></p>

        @if(session('status'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        <div style="overflow-x: auto; margin-top: 20px;">
            <table style="width: 100%; border-collapse: collapse; background: white;">
                <thead>
                    <tr style="background: #1e3a8a; color: white;">
                        @if(count($data) > 0)
                            @foreach(array_keys($data[0]) as $key)
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">{{ strtoupper($key) }}</th>
                            @endforeach
                            <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">ACTIONS</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                        <tr style="border-bottom: 1px solid #eee;">
                            @foreach($row as $key => $value)
                                <td style="padding: 10px; border: 1px solid #ddd; font-size: 0.85rem; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    @if($key == 'password')
                                        <span style="color: #94a3b8;">[HASHED]</span>
                                    @elseif($key == 'section')
                                        <span style="background: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-weight: bold; color: #1e3a8a;">{{ $value }}</span>
                                    @else
                                        {{ is_array($value) ? json_encode($value) : Str::limit($value, 50) }}
                                    @endif
                                </td>
                            @endforeach
                            <td style="padding: 10px; border: 1px solid #ddd; display: flex; gap: 5px;">
                                @if(isset($row['id']))
                                    @if($table == 'quizzes')
                                        <button onclick="editQuiz({{ json_encode($row) }})" style="background: #3b82f6; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.75rem; font-weight: bold;">EDIT</button>
                                    @elseif($table == 'users')
                                        <button onclick="editUser({{ json_encode($row) }})" style="background: #f59e0b; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.75rem; font-weight: bold;">SECTION</button>
                                    @endif
                                    <form action="{{ route('admin.database.delete', ['table' => $table, 'id' => $row['id']]) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.75rem; font-weight: bold;">DEL</button>
                                    </form>
                                @else
                                    <span style="color: #94a3b8; font-size: 0.7rem;">NO ID</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%" style="padding: 20px; text-align: center; color: #94a3b8;">No data found in this table.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 2000; padding: 20px; overflow-y: auto; backdrop-filter: blur(2px);">
        <div style="background: white; max-width: 450px; margin: 80px auto; padding: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
            <div style="background: #f59e0b; color: white; padding: 20px; display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5rem;">👤</span>
                <h2 id="editUserTitle" style="margin: 0; font-size: 1.25rem;">Change User Section</h2>
            </div>
            <div style="padding: 25px;">
                <p id="editUserSub" style="margin: 0 0 20px 0; color: #64748b; font-size: 0.9rem; line-height: 1.5;">Updating section for user...</p>
                <form id="editUserForm" method="POST">
                    @csrf
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 10px;">Select New Section Assignment</label>
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                            @foreach(['A', 'B', 'C'] as $sec)
                                <label style="cursor: pointer;">
                                    <input type="radio" name="section" value="{{ $sec }}" id="radioSection{{ $sec }}" style="display: none;" onchange="updateRadioStyles()">
                                    <div id="divSection{{ $sec }}" style="text-align: center; padding: 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-weight: bold; transition: all 0.2s;">
                                        Section {{ $sec }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #f1f5f9; pt: 20px; margin-top: 10px; padding-top: 20px;">
                        <button type="button" onclick="closeUserModal()" style="padding: 10px 20px; border: 1px solid #e2e8f0; background: white; border-radius: 8px; cursor: pointer; font-weight: 600; color: #64748b; transition: background 0.2s;">Cancel</button>
                        <button type="submit" style="padding: 10px 25px; background: #f59e0b; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.4);">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Quiz Modal -->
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
        function editUser(user) {
            document.getElementById('editUserTitle').innerText = user.name;
            document.getElementById('editUserSub').innerText = 'Update section assignment for ' + user.email;
            document.getElementById('editUserForm').action = "{{ url('admin/users') }}/" + user.id + "/section";
            
            const section = user.section || 'A';
            document.getElementById('radioSection' + section).checked = true;
            updateRadioStyles();
            
            document.getElementById('editUserModal').style.display = 'block';
        }

        function updateRadioStyles() {
            ['A', 'B', 'C'].forEach(sec => {
                const radio = document.getElementById('radioSection' + sec);
                const div = document.getElementById('divSection' + sec);
                if (radio.checked) {
                    div.style.background = '#fffbeb';
                    div.style.borderColor = '#f59e0b';
                    div.style.color = '#f59e0b';
                    div.style.boxShadow = '0 0 0 1px #f59e0b';
                } else {
                    div.style.background = 'white';
                    div.style.borderColor = '#e2e8f0';
                    div.style.color = '#64748b';
                    div.style.boxShadow = 'none';
                }
            });
        }

        function closeUserModal() {
            document.getElementById('editUserModal').style.display = 'none';
        }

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

        // Close modal if clicking outside content
        window.onclick = function(event) {
            const quizModal = document.getElementById('editQuizModal');
            const userModal = document.getElementById('editUserModal');
            if (event.target == quizModal) {
                closeEditModal();
            }
            if (event.target == userModal) {
                closeUserModal();
            }
        }
    </script>
@endsection
