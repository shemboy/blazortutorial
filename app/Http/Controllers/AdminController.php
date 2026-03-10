<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function getData($file)
    {
        $path = storage_path("app/data/{$file}.txt");
        if (!file_exists($path)) return [];
        return json_decode(file_get_contents($path), true) ?: [];
    }

    private function saveData($file, $data)
    {
        $path = storage_path("app/data/{$file}.txt");
        file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT));
    }

    private function getSettings()
    {
        $path = storage_path('app/data/settings.txt');
        $default = [
            'quiz_start' => 1, 
            'quiz_end' => 200, 
            'quiz_enabled' => false,
            'quiz_random' => false,
            'hide_quiz_ids' => false,
            'hourly_quiz_enabled' => false,
            'hourly_quiz_triggered_at' => null
        ];
        if (!file_exists($path)) return $default;
        $settings = json_decode(file_get_contents($path), true) ?: $default;
        return array_merge($default, $settings);
    }

    private function saveSettings($settings)
    {
        $path = storage_path('app/data/settings.txt');
        file_put_contents($path, json_encode($settings, JSON_PRETTY_PRINT));
    }

    public function dashboard()
    {
        $chapters = $this->getData('chapters');
        $users = $this->getData('users');
        $settings = $this->getSettings();
        return view('admin.dashboard', compact('chapters', 'users', 'settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'quiz_start' => 'required|integer|min:1|max:200',
            'quiz_end' => 'required|integer|min:1|max:200|gte:quiz_start'
        ]);

        $settings = $this->getSettings();
        $settings['quiz_start'] = (int)$request->quiz_start;
        $settings['quiz_end'] = (int)$request->quiz_end;
        $settings['quiz_enabled'] = $request->has('quiz_enabled');
        $settings['quiz_random'] = $request->has('quiz_random');
        $settings['hide_quiz_ids'] = $request->has('hide_quiz_ids');
        $settings['hourly_quiz_enabled'] = $request->has('hourly_quiz_enabled');

        $this->saveSettings($settings);

        return back()->with('status', 'Settings updated successfully!');
    }

    public function triggerHourlyQuiz()
    {
        $settings = $this->getSettings();
        $settings['hourly_quiz_triggered_at'] = now()->toDateTimeString();
        $this->saveSettings($settings);

        return back()->with('status', 'Hourly Quiz triggered for all users!');
    }

    public function userScores()
    {
        $scores = $this->getData('scores');
        $users = $this->getData('users');
        $settings = $this->getSettings();
        
        $start = $settings['quiz_start'] ?? 1;
        $end = $settings['quiz_end'] ?? 10;

        $userPerformance = [];

        foreach ($scores as $s) {
            $email = $s['user_email'];
            $sessionId = $s['session_id'] ?? 'LEGACY';
            
            if (!isset($userPerformance[$email])) {
                $userData = collect($users)->firstWhere('email', $email);
                $userPerformance[$email] = [
                    'name' => $s['user_name'],
                    'email' => $email,
                    'section' => $userData['section'] ?? ($s['section'] ?? 'N/A'),
                    'total_correct' => 0,
                    'attempts' => [] // Grouped by session
                ];
            }
            
            if (!isset($userPerformance[$email]['attempts'][$sessionId])) {
                $userPerformance[$email]['attempts'][$sessionId] = [
                    'id' => $sessionId,
                    'type' => $s['type'] ?? 'quiz',
                    'timestamp' => $s['timestamp'] ?? '',
                    'formatted_time' => $s['timestamp'] ? \Illuminate\Support\Carbon::parse($s['timestamp'])->format('M d, Y h:i A') : '',
                    'correct' => 0,
                    'total' => 0,
                    'details' => []
                ];
            }

            $userPerformance[$email]['attempts'][$sessionId]['total']++;
            if ($s['is_correct']) {
                $userPerformance[$email]['attempts'][$sessionId]['correct']++;
                $userPerformance[$email]['total_correct']++;
            }
            
            $userPerformance[$email]['attempts'][$sessionId]['details'][] = $s;
        }

        // Sort attempts for each user by time (newest first)
        foreach ($userPerformance as &$user) {
            uasort($user['attempts'], function($a, $b) {
                return strcmp($b['timestamp'], $a['timestamp']);
            });
        }

        // Group by section
        $groupedPerformance = [];
        foreach ($userPerformance as $email => $data) {
            $section = $data['section'];
            if (!isset($groupedPerformance[$section])) {
                $groupedPerformance[$section] = [];
            }
            $groupedPerformance[$section][$email] = $data;
        }

        // Sort sections alphabetically
        ksort($groupedPerformance);

        // Sort users within each section by name
        foreach ($groupedPerformance as $section => &$students) {
            uasort($students, function($a, $b) {
                return strcmp($a['name'], $b['name']);
            });
        }

        return view('admin.user_scores', compact('groupedPerformance', 'start', 'end'));
    }

    public function quizzes()
    {
        $allQuizzes = $this->getData('quizzes');
        $quizzes = array_filter($allQuizzes, function($q) {
            return (int)$q['id'] >= 1 && (int)$q['id'] <= 200;
        });
        
        usort($quizzes, function($a, $b) {
            return (int)$a['id'] <=> (int)$b['id'];
        });

        return view('admin.quizzes', compact('quizzes'));
    }

    public function answerKey()
    {
        $quizzes = $this->getData('quizzes');
        $exercises = $this->getData('exercises');
        return view('admin.answer_key', compact('quizzes', 'exercises'));
    }

    public function databaseViewer(Request $request)
    {
        $table = $request->query('table', 'users');
        $data = $this->getData($table);
        $tables = ['users', 'chapters', 'quizzes', 'exercises', 'scores'];
        return view('admin.database', compact('data', 'table', 'tables'));
    }

    public function deleteData($table, $id)
    {
        $data = $this->getData($table);
        $data = array_filter($data, function($item) use ($id) {
            return isset($item['id']) ? $item['id'] != $id : true;
        });
        $this->saveData($table, $data);
        return back()->with('status', "Record deleted from $table!");
    }

    public function updateUserSection(Request $request, $id)
    {
        $request->validate([
            'section' => 'required|string|in:A,B,C'
        ]);

        $users = $this->getData('users');
        $index = collect($users)->search(fn($u) => $u['id'] == $id);
        
        if ($index === false) return back()->withErrors(['user' => 'User not found.']);

        $users[$index]['section'] = $request->section;

        $this->saveData('users', $users);
        return back()->with('status', 'User section updated successfully!');
    }

    public function storeChapter(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);
        $chapters = $this->getData('chapters');
        $id = count($chapters) > 0 ? max(array_column($chapters, 'id')) + 1 : 1;

        $chapters[] = [
            'id' => $id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content
        ];

        $this->saveData('chapters', $chapters);
        return back()->with('status', 'New chapter published!');
    }

    public function updateQuiz(Request $request, $id)
    {
        $request->validate([
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'answer' => 'required|in:a,b,c,d'
        ]);

        $quizzes = $this->getData('quizzes');
        $index = collect($quizzes)->search(fn($q) => $q['id'] == $id);
        
        if ($index === false) return back()->withErrors(['quiz' => 'Quiz not found.']);

        $quizzes[$index]['question'] = $request->question;
        $quizzes[$index]['option_a'] = $request->option_a;
        $quizzes[$index]['option_b'] = $request->option_b;
        $quizzes[$index]['option_c'] = $request->option_c;
        $quizzes[$index]['option_d'] = $request->option_d;
        $quizzes[$index]['answer'] = $request->answer;
        $quizzes[$index]['explanation'] = $request->explanation ?? '';
        $quizzes[$index]['randomize'] = $request->has('randomize');

        $this->saveData('quizzes', $quizzes);
        return back()->with('status', 'Quiz updated successfully!');
    }

    public function toggleAllRandomization(Request $request)
    {
        $status = $request->status == 'enable';
        $quizzes = $this->getData('quizzes');
        
        foreach($quizzes as &$quiz) {
            $quiz['randomize'] = $status;
        }

        $this->saveData('quizzes', $quizzes);
        $message = $status ? 'Randomization enabled for all quizzes!' : 'Randomization disabled for all quizzes!';
        return back()->with('status', $message);
    }

    public function activityLog()
    {
        $path = storage_path('app/data/activity_counts.txt');
        $activityCounts = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
        
        foreach ($activityCounts as &$user) {
            if (isset($user['last_switch'])) {
                $user['last_switch'] = \Illuminate\Support\Carbon::parse($user['last_switch'])->format('M d, Y h:i A');
            }
        }

        return view('admin.activity_log', compact('activityCounts'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:user,admin',
            'section' => 'required'
        ]);

        $users = $this->getData('users');
        
        if (collect($users)->firstWhere('email', $request->email)) {
            return back()->withErrors(['email' => 'Email already registered.']);
        }

        $id = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;

        $users[] = [
            'id' => $id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'section' => $request->section
        ];

        $this->saveData('users', $users);
        return back()->with('status', 'New user account created!');
    }
}
