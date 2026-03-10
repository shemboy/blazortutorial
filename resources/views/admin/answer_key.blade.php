@extends('layouts.app')

@section('layout_content')
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
        <a href="{{ route('admin.quizzes') }}">Manage Quizzes</a>
        <a href="{{ route('admin.database') }}">Database UI</a>
        <hr>
        <p style="padding: 10px; font-weight: bold; color: #1e3a8a;">Sections:</p>
        <a href="#quizzes">Quizzes Answers</a>
        <a href="#exercises">Exercises Answers</a>
    </div>

    <div class="content">
        <h1>Answer Key (Admin Only)</h1>
        <p style="color: #64748b;">This page shows the correct answers for all site tests.</p>

        <h2 id="quizzes" style="background: #1e3a8a; color: white; padding: 10px; border-radius: 4px;">Quizzes (200 Items)</h2>
        <div style="overflow-y: auto; max-height: 500px; border: 1px solid #ddd; padding: 10px; background: white;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="padding: 10px; text-align: left; width: 50px;">#</th>
                        <th style="padding: 10px; text-align: left;">Question</th>
                        <th style="padding: 10px; text-align: left; width: 100px;">Correct</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quizzes as $q)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 8px;">{{ $q['id'] }}</td>
                            <td style="padding: 8px; font-size: 0.9rem;">{{ $q['question'] }}</td>
                            <td style="padding: 8px;">
                                <span style="background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 4px; font-weight: bold;">
                                    {{ strtoupper($q['answer']) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h2 id="exercises" style="background: #f59e0b; color: white; padding: 10px; border-radius: 4px; margin-top: 40px;">Coding Exercises</h2>
        <div style="margin-top: 20px; border: 1px solid #ddd; padding: 10px; background: white;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="padding: 10px; text-align: left; width: 50px;">#</th>
                        <th style="padding: 10px; text-align: left;">Title</th>
                        <th style="padding: 10px; text-align: left;">Correct Code</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($exercises as $ex)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 8px;">{{ $ex['id'] }}</td>
                            <td style="padding: 8px; font-weight: bold;">{{ $ex['title'] }}</td>
                            <td style="padding: 8px;">
                                <code style="background: #1e1e1e; color: #fbbf24; padding: 4px 10px; border-radius: 4px;">{{ $ex['answer'] }}</code>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
