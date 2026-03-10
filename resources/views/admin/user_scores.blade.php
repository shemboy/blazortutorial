@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
        <a href="{{ route('admin.quizzes') }}">Manage Quizzes</a>
        <a href="{{ route('admin.database') }}">Database UI</a>
        <hr>
        <p style="padding: 10px; font-weight: bold; color: #1e3a8a;">Quick Links:</p>
        @foreach($groupedPerformance as $section => $students)
            <div style="padding: 5px 10px; font-size: 0.8rem; background: #e2e8f0; font-weight: bold; color: #475569; margin: 5px 0;">SECTION {{ $section }}</div>
            @foreach($students as $user)
                <a href="#user-{{ Str::slug($user['email']) }}">{{ $user['name'] }}</a>
            @endforeach
        @endforeach
    </div>

    <div class="content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>User Performance & Tracking</h1>
            <div style="display: flex; gap: 10px; align-items: center;">
                <label style="font-size: 0.9rem; font-weight: bold; color: #1e3a8a;">Filter by Section:</label>
                <select id="sectionFilter" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" onchange="filterSection()">
                    <option value="all">All Sections</option>
                    @foreach(array_keys($groupedPerformance) as $section)
                        <option value="{{ $section }}">Section {{ $section }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @forelse($groupedPerformance as $section => $students)
            <div class="section-group" id="section-{{ Str::slug($section) }}" data-section="{{ $section }}">
                <div style="background: #1e3a8a; color: white; padding: 10px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 1.2rem;">🏢</span>
                    <h2 style="margin: 0; font-size: 1.2rem;">Section {{ $section }}</h2>
                    <span style="background: rgba(255,255,255,0.2); padding: 2px 10px; border-radius: 12px; font-size: 0.8rem;">{{ count($students) }} Students</span>
                </div>

                @foreach($students as $user)
                    <div id="user-{{ Str::slug($user['email']) }}" class="quiz-card user-detail-card" data-section="{{ $section }}" style="margin-bottom: 30px; border-top: 5px solid var(--primary); padding: 0; overflow: hidden;">
                        <!-- User Header -->
                        <div style="background: #f8fafc; padding: 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                            <div>
                                <h2 style="margin: 0; color: var(--primary);">{{ $user['name'] }}</h2>
                                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">{{ $user['email'] }}</p>
                            </div>
                            <div style="display: flex; gap: 20px; text-align: center;">
                                <div style="background: white; padding: 10px 15px; border-radius: 8px; border: 1px solid #e2e8f0; min-width: 100px;">
                                    <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--primary);">{{ count($user['attempts']) }}</span>
                                    <span style="font-size: 0.65rem; color: #94a3b8; text-transform: uppercase; font-weight: bold;">Quiz Attempts</span>
                                </div>
                                <div style="background: #ecfdf5; padding: 10px 15px; border-radius: 8px; border: 1px solid #bbf7d0; min-width: 100px;">
                                    <span style="display: block; font-size: 1.5rem; font-weight: bold; color: #04AA6D;">{{ $user['total_correct'] }}</span>
                                    <span style="font-size: 0.65rem; color: #059669; text-transform: uppercase; font-weight: bold;">Total Correct</span>
                                </div>
                            </div>
                        </div>

                        <!-- Attempts Grouped -->
                        <div style="padding: 20px;">
                            <h3 style="margin: 0 0 15px 0; font-size: 1rem; color: #475569; display: flex; align-items: center; gap: 8px;">
                                <span>📋</span> Recent Attempts History
                            </h3>
                            
                            <div style="display: flex; flex-direction: column; gap: 15px;">
                                @foreach($user['attempts'] as $session)
                                    @php
                                        $percent = $session['total'] > 0 ? round(($session['correct'] / $session['total']) * 100) : 0;
                                        $isHourly = strpos($session['id'], 'HRY_') === 0;
                                    @endphp
                                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                                        <!-- Attempt Header -->
                                        <div onclick="toggleSession('{{ $session['id'] }}')" style="cursor: pointer; background: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                                            <div style="display: flex; align-items: center; gap: 15px;">
                                                <div style="width: 45px; height: 45px; border-radius: 50%; background: {{ $isHourly ? '#fffbeb' : '#f0f9ff' }}; border: 1px solid {{ $isHourly ? '#fef3c7' : '#e0f2fe' }}; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                                    {{ $isHourly ? '⚡' : '📝' }}
                                                </div>
                                                <div>
                                                    <div style="font-weight: bold; color: #1e293b; font-size: 0.95rem;">
                                                        {{ $isHourly ? 'Mandatory Monitoring Quiz' : 'Full Quiz Assessment' }}
                                                        @if($isHourly) <span style="background: #f59e0b; color: white; padding: 1px 6px; border-radius: 4px; font-size: 0.65rem; margin-left: 5px;">HOURLY</span> @endif
                                                    </div>
                                                    <div style="font-size: 0.8rem; color: #64748b;">{{ $session['formatted_time'] }}</div>
                                                </div>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 20px;">
                                                <div style="text-align: right;">
                                                    <div style="font-weight: bold; color: {{ $percent >= 80 ? '#04AA6D' : ($percent >= 50 ? '#f59e0b' : '#ef4444') }}; font-size: 1.1rem;">
                                                        {{ $session['correct'] }} / {{ $session['total'] }}
                                                    </div>
                                                    <div style="font-size: 0.7rem; color: #94a3b8; font-weight: bold;">SCORE: {{ $percent }}%</div>
                                                </div>
                                                <div id="icon-{{ $session['id'] }}" style="font-size: 0.8rem; color: #94a3b8; transition: transform 0.2s;">▼</div>
                                            </div>
                                        </div>

                                        <!-- Attempt Details (Hidden by default) -->
                                        <div id="details-{{ $session['id'] }}" style="display: none; background: #fafafa; border-top: 1px solid #f1f5f9; padding: 15px;">
                                            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                                                <thead>
                                                    <tr style="text-align: left; color: #64748b;">
                                                        <th style="padding: 8px; border-bottom: 2px solid #e2e8f0;">Q#</th>
                                                        <th style="padding: 8px; border-bottom: 2px solid #e2e8f0;">Question</th>
                                                        <th style="padding: 8px; border-bottom: 2px solid #e2e8f0;">Student Answer</th>
                                                        <th style="padding: 8px; border-bottom: 2px solid #e2e8f0;">Correct Answer</th>
                                                        <th style="padding: 8px; border-bottom: 2px solid #e2e8f0; text-align: center;">Result</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($session['details'] as $detail)
                                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                                            <td style="padding: 8px; font-weight: bold; color: #94a3b8;">#{{ $detail['quiz_id'] }}</td>
                                                            <td style="padding: 8px; color: #1e293b;">{{ Str::limit($detail['question'], 60) }}</td>
                                                            <td style="padding: 8px; color: {{ $detail['is_correct'] ? '#04AA6D' : '#ef4444' }}; font-weight: bold;">{{ strtoupper($detail['user_answer']) }}</td>
                                                            <td style="padding: 8px; color: #04AA6D; font-weight: bold;">{{ strtoupper($detail['correct_answer']) }}</td>
                                                            <td style="padding: 8px; text-align: center; font-size: 1.1rem;">
                                                                {{ $detail['is_correct'] ? '✅' : '❌' }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="quiz-card" style="text-align: center; padding: 50px;">
                <div style="font-size: 3rem; margin-bottom: 15px;">📉</div>
                <p style="color: #94a3b8; font-size: 1.1rem;">No student quiz records found.</p>
            </div>
        @endforelse
    </div>

    <script>
        function toggleSession(sessionId) {
            const details = document.getElementById('details-' + sessionId);
            const icon = document.getElementById('icon-' + sessionId);
            if (details.style.display === 'none') {
                details.style.display = 'block';
                icon.style.transform = 'rotate(180deg)';
            } else {
                details.style.display = 'none';
                icon.style.transform = 'rotate(0deg)';
            }
        }

        function filterSection() {
            const section = document.getElementById('sectionFilter').value;
            const detailCards = document.querySelectorAll('.user-detail-card');
            const sectionGroups = document.querySelectorAll('.section-group');
            const sidebarLinks = document.querySelectorAll('.sidebar a[href^="#user-"]');
            const sidebarSectionHeaders = document.querySelectorAll('.sidebar div[style*="background: #e2e8f0"]');
            
            sectionGroups.forEach(group => {
                if (section === 'all' || group.dataset.section === section) {
                    group.style.display = '';
                } else {
                    group.style.display = 'none';
                }
            });

            detailCards.forEach(card => {
                const id = card.id;
                const link = document.querySelector(`.sidebar a[href="#${id}"]`);
                
                if (section === 'all' || card.dataset.section === section) {
                    card.style.display = '';
                    if (link) link.style.display = '';
                } else {
                    card.style.display = 'none';
                    if (link) link.style.display = 'none';
                }
            });

            // Handle sidebar section headers
            @foreach(array_keys($groupedPerformance) as $s)
                (function() {
                    const header = [...sidebarSectionHeaders].find(h => h.innerText === 'SECTION {{ $s }}');
                    if (header) {
                        if (section === 'all' || section === '{{ $s }}') {
                            header.style.display = '';
                        } else {
                            header.style.display = 'none';
                        }
                    }
                })();
            @endforeach
        }
    </script>
@endsection
