@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ route('home') }}">View Website</a>
        <a href="{{ route('admin.database') }}" style="background: #1e3a8a; color: white;">Database UI</a>
        <a href="{{ route('admin.quizzes') }}" style="background: #3b82f6; color: white; margin-top: 5px;">Manage Quizzes</a>
        <a href="{{ route('admin.user_scores') }}" style="background: #04AA6D; color: white; margin-top: 5px;">User Scores</a>
        <a href="{{ route('admin.answer_key') }}" style="background: #f59e0b; color: white; margin-top: 5px;">Answer Key</a>
        <a href="{{ route('admin.activity_log') }}" style="background: #64748b; color: white; margin-top: 5px;">Activity Log</a>
        <hr>
        <div style="padding: 15px; background: #f1f5f9; border-radius: 8px; margin: 10px;">
            <p style="margin: 0; font-size: 0.7rem; color: #64748b; text-transform: uppercase; font-weight: bold;">Logged in as</p>
            <p style="margin: 5px 0 0 0; font-size: 0.9rem; color: var(--primary); font-weight: bold;">{{ Session::get('user')['name'] }}</p>
        </div>
    </div>

    <div class="content">
        <div class="content-inner">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px;">
                <h1 style="margin: 0; border: none; padding: 0;">Admin Dashboard</h1>
                <div style="display: flex; gap: 10px;">
                    <span style="background: #dcfce7; color: #166534; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; border: 1px solid #bbf7d0;">System Online</span>
                </div>
            </div>
            
            @if(session('status'))
                <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #22c55e; display: flex; align-items: center; gap: 10px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <span style="font-size: 1.2rem;">✅</span>
                    <span style="font-weight: 500;">{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #ef4444; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <div style="font-weight: bold; margin-bottom: 5px; display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 1.2rem;">⚠️</span> Action Failed
                    </div>
                    @foreach($errors->all() as $error)
                        <div style="font-size: 0.9rem; margin-left: 30px;">• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; align-items: start;">
                
                <!-- QUIZ SETTINGS FORM -->
                <div class="quiz-card" style="border: none; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                    <div style="background: var(--primary); color: white; padding: 20px; margin: -20px -20px 20px -20px; border-radius: 12px 12px 0 0; display: flex; align-items: center; gap: 15px;">
                        <span style="font-size: 1.5rem;">⚙️</span>
                        <h2 style="margin: 0; color: white; font-size: 1.2rem;">Quiz Control</h2>
                    </div>
                    
                    <form action="{{ route('admin.settings.update') }}" method="POST" style="flex: 1;">
                        @csrf
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 10px;">Active Quiz Range</label>
                            <div style="display: flex; gap: 15px; align-items: center;">
                                <div style="flex: 1;">
                                    <input type="number" name="quiz_start" value="{{ $settings['quiz_start'] ?? 1 }}" min="1" max="200" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                                    <span style="font-size: 0.7rem; color: #94a3b8;">Start ID</span>
                                </div>
                                <div style="font-weight: bold; color: #94a3b8;">to</div>
                                <div style="flex: 1;">
                                    <input type="number" name="quiz_end" value="{{ $settings['quiz_end'] ?? 10 }}" min="1" max="200" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                                    <span style="font-size: 0.7rem; color: #94a3b8;">End ID</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 10px; padding: 0 5px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 8px; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="quiz_enabled" {{ ($settings['quiz_enabled'] ?? false) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                                <div>
                                    <span style="font-size: 0.95rem; font-weight: 600; color: var(--text);">Display Quizzes to Students</span>
                                    <p style="margin: 2px 0 0 0; font-size: 0.75rem; color: #64748b;">Controls visibility of the "Quiz" menu.</p>
                                </div>
                            </label>
                        </div>

                        <div style="margin-bottom: 10px; padding: 0 5px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 8px; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="quiz_random" {{ ($settings['quiz_random'] ?? false) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                                <div>
                                    <span style="font-size: 0.95rem; font-weight: 600; color: var(--text);">Randomize Quiz Order</span>
                                    <p style="margin: 2px 0 0 0; font-size: 0.75rem; color: #64748b;">Shuffle quizzes within the selected range.</p>
                                </div>
                            </label>
                        </div>

                        <hr style="border: none; border-top: 1px solid #eee; margin: 15px 0;">

                        <div style="margin-bottom: 15px; padding: 0 5px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 8px; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#fffbeb'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="hide_quiz_ids" {{ ($settings['hide_quiz_ids'] ?? false) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: #f59e0b;">
                                <div>
                                    <span style="font-size: 0.95rem; font-weight: 600; color: #b45309;">Hide Quiz Numbers</span>
                                    <p style="margin: 2px 0 0 0; font-size: 0.75rem; color: #64748b;">Students won't see "Quiz #ID" labels.</p>
                                </div>
                            </label>
                        </div>

                        <div style="margin-bottom: 25px; padding: 0 5px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 8px; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#fffbeb'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="hourly_quiz_enabled" {{ ($settings['hourly_quiz_enabled'] ?? false) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: #f59e0b;">
                                <div>
                                    <span style="font-size: 0.95rem; font-weight: 600; color: #b45309;">Enable Hourly Monitoring</span>
                                    <p style="margin: 2px 0 0 0; font-size: 0.75rem; color: #64748b;">Allows forcing mandatory quizzes.</p>
                                </div>
                            </label>
                        </div>

                        <button type="submit" class="btn" style="width: 100%; border-radius: 8px; padding: 14px; font-weight: bold; letter-spacing: 0.5px;">SAVE SETTINGS</button>
                    </form>

                    @if($settings['hourly_quiz_enabled'] ?? false)
                        <div style="margin-top: 20px; padding-top: 20px; border-top: 2px dashed #e2e8f0;">
                            <form action="{{ route('admin.hourly_quiz.trigger') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn" style="width: 100%; background: #f59e0b; border-radius: 8px; padding: 14px; font-weight: bold; box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.3);">
                                    ⚡ TRIGGER HOURLY QUIZ NOW
                                </button>
                                <div style="display: flex; justify-content: center; align-items: center; gap: 5px; margin-top: 10px;">
                                    <span style="font-size: 0.7rem; color: #94a3b8;">Last Action:</span>
                                    <span style="font-size: 0.7rem; color: #64748b; font-weight: bold;">{{ $settings['hourly_quiz_triggered_at'] ?? 'None' }}</span>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- CREATE USER FORM -->
                <div class="quiz-card" style="border: none; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                    <div style="background: #04AA6D; color: white; padding: 20px; margin: -20px -20px 20px -20px; border-radius: 12px 12px 0 0; display: flex; align-items: center; gap: 15px;">
                        <span style="font-size: 1.5rem;">👤</span>
                        <h2 style="margin: 0; color: white; font-size: 1.2rem;">User Management</h2>
                    </div>
                    
                    <form action="{{ route('admin.users.store') }}" method="POST" style="flex: 1;">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr; gap: 12px;">
                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Full Name</label>
                                <input type="text" name="name" placeholder="e.g. John Doe" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Email Address</label>
                                <input type="email" name="email" placeholder="john@example.com" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div>
                                    <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Password</label>
                                    <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Section</label>
                                    <select name="section" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                                        <option value="A">Section A</option>
                                        <option value="B">Section B</option>
                                        <option value="C">Section C</option>
                                    </select>
                                </div>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">System Role</label>
                                <select name="role" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; background: #f8fafc;">
                                    <option value="user">Regular Student</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn" style="width: 100%; background: #04AA6D; border-radius: 8px; padding: 14px; font-weight: bold; margin-top: 10px;">CREATE ACCOUNT</button>
                    </form>
                </div>

                <!-- CREATE CHAPTER FORM -->
                <div class="quiz-card" style="border: none; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                    <div style="background: #64748b; color: white; padding: 20px; margin: -20px -20px 20px -20px; border-radius: 12px 12px 0 0; display: flex; align-items: center; gap: 15px;">
                        <span style="font-size: 1.5rem;">📖</span>
                        <h2 style="margin: 0; color: white; font-size: 1.2rem;">Tutorial Content</h2>
                    </div>
                    
                    <form action="{{ route('admin.chapters.store') }}" method="POST" style="flex: 1; display: flex; flex-direction: column;">
                        @csrf
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Chapter Title</label>
                            <input type="text" name="title" placeholder="e.g. Introduction to Components" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;" required>
                        </div>
                        <div style="margin-bottom: 15px; flex: 1; min-height: 150px; display: flex; flex-direction: column;">
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Content (HTML Supported)</label>
                            <textarea name="content" placeholder="<h1>Hello World</h1>..." style="width: 100%; flex: 1; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: 'Consolas', monospace; font-size: 0.85rem;" required></textarea>
                        </div>
                        <button type="submit" class="btn" style="width: 100%; background: #64748b; border-radius: 8px; padding: 14px; font-weight: bold;">PUBLISH CHAPTER</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
