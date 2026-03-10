<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class TutorialController extends Controller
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
            'hide_quiz_ids' => false
        ];
        if (!file_exists($path)) return $default;
        $settings = json_decode(file_get_contents($path), true) ?: $default;
        return array_merge($default, $settings);
    }

    public function index()
    {
        $chapters = $this->getData('chapters');
        $settings = $this->getSettings();
        return view('tutorial.index', compact('chapters', 'settings'));
    }

    public function chapter($slug)
    {
        $chapters = $this->getData('chapters');
        $chapter = collect($chapters)->firstWhere('slug', $slug);
        if (!$chapter) abort(404);
        $settings = $this->getSettings();
        return view('tutorial.chapter', compact('chapters', 'chapter', 'settings'));
    }

    public function quizzes(Request $request)
    {
        $settings = $this->getSettings();
        $user = Session::get('user');
        
        if (!$settings['quiz_enabled'] && $user['role'] !== 'admin') {
            return redirect()->route('home')->withErrors(['error' => 'Quizzes are currently disabled.']);
        }

        if ($request->has('start')) {
            $start = $settings['quiz_start'] ?? 1;
            $end = $settings['quiz_end'] ?? 10;
            $ids = range($start, $end);
            
            if ($settings['quiz_random']) {
                shuffle($ids);
            }

            Session::put('quiz_sequence', $ids);
            Session::put('quiz_current_index', 0);
            Session::put('quiz_session_scores', []);
            Session::put('quiz_session_id', 'SES_' . uniqid()); // Unique ID for this specific run

            return redirect()->route('quiz', $ids[0]);
        }
        
        return view('tutorial.quizzes', compact('settings'));
    }

    public function quiz($id)
    {
        $settings = $this->getSettings();
        $user = Session::get('user');

        if (!$settings['quiz_enabled'] && $user['role'] !== 'admin') {
            return redirect()->route('home')->withErrors(['error' => 'Quizzes are currently disabled.']);
        }

        $allQuizzes = $this->getData('quizzes');
        $quiz = collect($allQuizzes)->firstWhere('id', (int)$id);
        if (!$quiz) abort(404);

        $sequence = Session::get('quiz_sequence');
        $currentIndex = Session::get('quiz_current_index', 0);
        $next_id = null;

        if ($sequence && isset($sequence[$currentIndex])) {
            if ($sequence[$currentIndex] == $id) {
                if (isset($sequence[$currentIndex + 1])) {
                    $next_id = $sequence[$currentIndex + 1];
                } else {
                    $next_id = 'finish';
                }
            }
        }

        return view('tutorial.quiz', compact('quiz', 'settings', 'next_id'));
    }

    public function quizResults()
    {
        $sessionScores = Session::get('quiz_session_scores', []);
        if (empty($sessionScores)) {
            return redirect()->route('quizzes');
        }

        $total = count($sessionScores);
        $correct = collect($sessionScores)->where('is_correct', true)->count();
        $scorePercent = $total > 0 ? round(($correct / $total) * 100) : 0;

        Session::forget('quiz_sequence');
        Session::forget('quiz_current_index');
        Session::forget('quiz_session_scores');
        Session::forget('quiz_session_id');

        return view('tutorial.quiz_results', compact('total', 'correct', 'scorePercent', 'sessionScores'));
    }

    public function checkHourlyQuiz()
    {
        $settings = $this->getSettings();
        $user = Session::get('user');

        if (!$settings['hourly_quiz_enabled'] || !$settings['hourly_quiz_triggered_at'] || $user['role'] === 'admin') {
            return response()->json(['show_quiz' => false]);
        }

        $triggeredAt = \Illuminate\Support\Carbon::parse($settings['hourly_quiz_triggered_at']);
        
        $scores = $this->getData('scores');
        $alreadyDone = collect($scores)->where('user_email', $user['email'])
            ->where('type', 'hourly_quiz')
            ->filter(function($s) use ($triggeredAt) {
                return \Illuminate\Support\Carbon::parse($s['timestamp'])->gte($triggeredAt);
            })->isNotEmpty();

        if ($alreadyDone) {
            return response()->json(['show_quiz' => false]);
        }

        $allQuizzes = $this->getData('quizzes');
        $start = $settings['quiz_start'] ?? 1;
        $end = $settings['quiz_end'] ?? 10;
        $availableQuizzes = array_filter($allQuizzes, function($q) use ($start, $end) {
            return (int)$q['id'] >= $start && (int)$q['id'] <= $end;
        });

        if (empty($availableQuizzes)) return response()->json(['show_quiz' => false]);
        
        $randomQuiz = $availableQuizzes[array_rand($availableQuizzes)];

        return response()->json([
            'show_quiz' => true,
            'redirect_url' => route('quiz.hourly', $randomQuiz['id'])
        ]);
    }

    public function hourlyQuiz($id)
    {
        $allQuizzes = $this->getData('quizzes');
        $quiz = collect($allQuizzes)->firstWhere('id', (int)$id);
        if (!$quiz) abort(404);
        
        $isHourly = true;
        $settings = $this->getSettings();
        
        // Use a special session ID for hourly quizzes too
        Session::put('quiz_session_id', 'HRY_' . now()->format('YmdHi'));
        
        return view('tutorial.quiz', compact('quiz', 'isHourly', 'settings'));
    }

    public function submitAnswer(Request $request)
    {
        $user = Session::get('user');
        if (!$user) return response()->json(['error' => 'Unauthorized'], 401);

        $scores = $this->getData('scores');
        $newId = count($scores) > 0 ? max(array_column($scores, 'id')) + 1 : 1;

        $scoreEntry = [
            'id' => $newId,
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'section' => $user['section'] ?? 'N/A',
            'quiz_id' => $request->quiz_id,
            'type' => $request->type ?? 'quiz',
            'session_id' => Session::get('quiz_session_id', 'LEGACY'), // Track the attempt session
            'question' => $request->question,
            'user_answer' => $request->answer,
            'correct_answer' => $request->correct_answer,
            'is_correct' => $request->is_correct,
            'timestamp' => now()->toDateTimeString()
        ];

        $scores[] = $scoreEntry;
        $this->saveData('scores', $scores);

        if (($request->type ?? 'quiz') == 'quiz') {
            $sequence = Session::get('quiz_sequence');
            $currentIndex = Session::get('quiz_current_index', 0);

            if ($sequence && isset($sequence[$currentIndex]) && $sequence[$currentIndex] == $request->quiz_id) {
                $sessionScores = Session::get('quiz_session_scores', []);
                $sessionScores[] = $scoreEntry;
                Session::put('quiz_session_scores', $sessionScores);
                Session::put('quiz_current_index', $currentIndex + 1);
            }
        }

        return response()->json(['success' => true]);
    }

    public function exercises()
    {
        $exercises = $this->getData('exercises');
        return view('tutorial.exercises', compact('exercises'));
    }

    public function exercise($id)
    {
        $exercises = $this->getData('exercises');
        $exercise = collect($exercises)->firstWhere('id', (int)$id);
        if (!$exercise) abort(404);
        return view('tutorial.exercise', compact('exercise'));
    }
}
