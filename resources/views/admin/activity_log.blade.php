@extends('layouts.app')

@section('layout_content')
<div class="sidebar">
    <h2>Admin Menu</h2>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.user_scores') }}">User Scores</a>
    <a href="{{ route('admin.database') }}">Database Viewer</a>
    <a href="{{ route('admin.answer_key') }}">Answer Key</a>
    <a href="{{ route('admin.activity_log') }}" class="active">Activity Log</a>
    <hr>
    <a href="{{ route('home') }}">Back to Tutorial</a>
</div>

<div class="content">
    <div class="content-inner">
        <h1>User Tab Switch Counts</h1>
        <p>This counts how many times a student has switched tabs, minimized the browser, or lost window focus.</p>
        
        <div class="quiz-card">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--primary); color: white; text-align: left;">
                        <th style="padding: 12px;">User Name</th>
                        <th style="padding: 12px;">Email</th>
                        <th style="padding: 12px; text-align: center;">Total Switches</th>
                        <th style="padding: 12px;">Last Recorded Switch</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activityCounts as $user)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">{{ $user['name'] }}</td>
                            <td style="padding: 12px;">{{ $user['email'] }}</td>
                            <td style="padding: 12px; text-align: center;">
                                <span style="background: {{ $user['count'] > 5 ? '#f44336' : '#04AA6D' }}; color: white; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                                    {{ $user['count'] }}
                                </span>
                            </td>
                            <td style="padding: 12px; font-size: 0.85rem; color: #666;">{{ $user['last_switch'] ?? 'Never' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 20px; text-align: center; color: #888;">No activity recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
