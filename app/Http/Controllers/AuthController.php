<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    private function getUsers()
    {
        $path = storage_path('app/data/users.txt');
        return file_exists($path) ? json_decode(file_get_contents($path), true) : [];
    }

    public function showLogin() 
    { 
        if (Session::has('user')) return redirect()->route('home');
        return view('auth.login'); 
    }

    public function showRegister()
    {
        if (Session::has('user')) return redirect()->route('home');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'section' => 'required|string|in:A,B,C',
            'password' => 'required|min:6|confirmed'
        ]);

        $users = $this->getUsers();
        if (collect($users)->firstWhere('email', $request->email)) {
            return back()->withErrors(['email' => 'Email already registered.']);
        }

        $id = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;
        $newUser = [
            'id' => $id,
            'name' => $request->name,
            'email' => $request->email,
            'section' => $request->section,
            'password' => Hash::make($request->password),
            'role' => 'user' // Default to user only
        ];

        $users[] = $newUser;
        file_put_contents(storage_path('app/data/users.txt'), json_encode(array_values($users), JSON_PRETTY_PRINT));

        Session::put('user', $newUser);
        return redirect()->route('home')->with('status', 'Account created successfully!');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $users = $this->getUsers();
        $user = collect($users)->firstWhere('email', $request->email);

        if ($user && Hash::check($request->password, $user['password'])) {
            Session::put('user', $user);
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout()
    {
        Session::forget('user');
        return redirect()->route('home');
    }

    public function logActivity(Request $request)
    {
        $user = Session::get('user');
        if (!$user) return response()->json(['status' => 'ignored']);

        $event = $request->input('event', 'unknown');
        
        // Only count switch/minimize events
        if (strpos($event, 'Switched') === false && strpos($event, 'Lost Focus') === false) {
            return response()->json(['status' => 'ignored']);
        }

        $path = storage_path('app/data/activity_counts.txt');
        $counts = file_exists($path) ? json_decode(file_get_contents($path), true) : [];
        
        $email = $user['email'];
        $now = now();
        
        if (!isset($counts[$email])) {
            $counts[$email] = [
                'name' => $user['name'],
                'email' => $email,
                'count' => 0,
                'last_switch' => null
            ];
        }

        // Prevent double counting within 5 seconds
        if ($counts[$email]['last_switch']) {
            $lastSwitch = \Illuminate\Support\Carbon::parse($counts[$email]['last_switch']);
            if ($now->diffInSeconds($lastSwitch) < 5) {
                return response()->json(['status' => 'too_soon']);
            }
        }

        $counts[$email]['count']++;
        $counts[$email]['last_switch'] = $now->toDateTimeString();

        file_put_contents($path, json_encode($counts, JSON_PRETTY_PRINT));

        return response()->json(['status' => 'success']);
    }
}
