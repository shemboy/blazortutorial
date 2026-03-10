<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Blazor Tutorial - Learn Blazor</title>
    <style>
        :root { --primary: #1e3a8a; --secondary: #f59e0b; --text: #334155; --bg: #f8fafc; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; display: flex; flex-direction: column; height: 100vh; color: var(--text); background: var(--bg); }
        
        header { 
            background: var(--primary); color: white; padding: 10px 20px; 
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; 
            position: sticky; top: 0; z-index: 1000; border-bottom: 4px solid var(--secondary);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .header-left { display: flex; align-items: center; gap: 10px; }
        header h1 { margin: 0; font-size: 1.25rem; white-space: nowrap; }
        
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: color 0.2s; white-space: nowrap; }
        .nav-links a:hover { color: var(--secondary); }

        .main-container { display: flex; flex: 1; overflow: hidden; position: relative; }
        
        .sidebar { 
            width: 260px; background: white; padding: 20px; overflow-y: auto; 
            border-right: 1px solid #e2e8f0; transition: transform 0.3s ease;
        }
        .sidebar h2 { font-size: 1rem; color: var(--primary); margin-bottom: 15px; border-left: 4px solid var(--secondary); padding-left: 10px; }
        .sidebar a { display: block; padding: 10px; color: #475569; text-decoration: none; border-radius: 6px; margin-bottom: 4px; font-size: 0.9rem; }
        .sidebar a:hover { background: #f1f5f9; color: var(--primary); }
        .sidebar a.active { background: var(--secondary); color: white; font-weight: bold; }
        
        .content { flex: 1; padding: 20px 30px; overflow-y: auto; background: var(--bg); }
        .content-inner { max-width: 900px; margin: 0 auto; }
        .content h1 { color: var(--primary); border-bottom: 2px solid var(--secondary); padding-bottom: 10px; font-size: 1.75rem; }
        
        pre { 
            background: #1e1e1e; color: #d4d4d4; padding: 15px; border-radius: 8px; 
            overflow-x: auto; font-size: 0.85rem; line-height: 1.5; margin: 20px 0;
            border: 1px solid #333; box-shadow: inset 0 2px 8px rgba(0,0,0,0.5);
        }
        code { font-family: 'Consolas', monospace; }
        p code { background: #e2e8f0; color: #be123c; padding: 2px 5px; border-radius: 4px; font-size: 0.9em; }

        .btn { 
            padding: 12px 24px; background: var(--secondary); color: white; border: none; 
            border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block; 
            font-weight: 600; text-align: center; transition: transform 0.1s, background 0.2s;
        }
        .btn:active { transform: scale(0.98); }
        .btn:hover { background: #d97706; }

        .quiz-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px; }

        #menu-toggle { display: none; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; padding: 0; }

        @media (max-width: 768px) {
            #menu-toggle { display: block; }
            header { padding: 10px 15px; }
            header h1 { font-size: 1rem; }
            
            .nav-links { gap: 10px; }
            .nav-links a { font-size: 0.8rem; }

            .main-container { flex-direction: column; }
            .sidebar { 
                position: absolute; left: 0; top: 0; bottom: 0; z-index: 999;
                transform: translateX(-100%); width: 280px; box-shadow: 10px 0 15px rgba(0,0,0,0.1);
            }
            .sidebar.open { transform: translateX(0); }
            .content { padding: 20px 15px; }
            .content h1 { font-size: 1.5rem; }
        }

        @media (max-width: 480px) {
            header { justify-content: center; gap: 10px; }
            .header-left { width: 100%; justify-content: center; margin-bottom: 5px; }
            .nav-links { width: 100%; justify-content: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 5px; }
        }

        footer { background: var(--primary); color: white; text-align: center; padding: 15px; font-size: 0.8rem; border-top: 4px solid var(--secondary); }
    </style>
</head>
<body>

<header>
    <div class="header-left">
        <button id="menu-toggle" onclick="toggleSidebar()">☰</button>
        <h1>Blazor Tutorial</h1>
    </div>
    <div class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        @if(Session::has('user'))
            <a href="{{ route('exercises') }}">Exercises</a>
            @if(($settings['quiz_enabled'] ?? false) || Session::get('user')['role'] == 'admin')
                <a href="{{ route('quizzes') }}">Quizzes</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <a href="#" onclick="this.closest('form').submit(); return false;">Logout</a>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endif
    </div>
</header>

<div class="main-container">
    @yield('layout_content')
</div>

<footer>
    &copy; {{ date('Y') }} Blazor Tutorial by Prof: Shem. Optimized for all devices.
</footer>

<script>
    function toggleSidebar() {
        const sb = document.querySelector('.sidebar');
        if(sb) sb.classList.toggle('open');
    }
    document.addEventListener('click', function(event) {
        const sb = document.querySelector('.sidebar');
        const toggle = document.getElementById('menu-toggle');
        if (sb && sb.classList.contains('open') && !sb.contains(event.target) && event.target !== toggle) {
            sb.classList.remove('open');
        }
    });

    // --- ACTIVITY TRACKING AND AUTO LOGOUT ---
    @if(Session::has('user'))
    (function() {
        const user = @json(Session::get('user'));
        const isAdmin = user && user.role === 'admin';
        let isLoggingOut = false; // Flag to prevent multiple logs
        
        const INACTIVITY_TIME = 10 * 60 * 1000; // 10 minutes
        let timeout;

        function getDeviceType() {
            const ua = navigator.userAgent;
            if (/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i.test(ua)) return "tablet";
            if (/Mobile|iP(hone|od|ad)|Android|BlackBerry|IEMobile|Kindle|NetFront|Silk-Accelerated|(hpw|web)OS|Fennec|Minimo|Opera M(obi|ini)|Blazer|Dolfin|Dolphin|Skyfire|Zune/i.test(ua)) return "mobile";
            return "desktop";
        }

        const device = getDeviceType();

        function logActivity(event) {
            if (isAdmin) return; // Don't log for admin
            
            fetch("{{ route('log_activity') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ event: event, device: device })
            });
        }

        function resetTimer() {
            clearTimeout(timeout);
            timeout = setTimeout(() => logout("Auto Logout (Inactivity)"), INACTIVITY_TIME);
        }

        function logout(reason = null) {
            if (isAdmin || isLoggingOut) return; // Don't auto-logout admin or if already logging out
            isLoggingOut = true;
            
            if (reason) {
                logActivity(reason);
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('logout') }}";
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrf);
            document.body.appendChild(form);
            
            // Give a small delay for the fetch request to be initiated before page unload
            setTimeout(() => {
                form.submit();
            }, 100);
        }

        // Tracking Visibility
        document.addEventListener('visibilitychange', function() {
            if (document.hidden && !isLoggingOut) {
                logout("Auto Logout (Tab/App Switched)"); 
            }
        });

        // Window Focus/Blur (More sensitive than visibilitychange)
        window.addEventListener('blur', function() {
            if (!isLoggingOut) {
                logout("Auto Logout (Lost Focus/Alt-Tab)");
            }
        });

        // Inactivity listeners
        window.onload = () => {
            resetTimer();
            checkHourlyQuiz();
        };
        document.onmousemove = resetTimer;
        document.onkeypress = resetTimer;
        document.onclick = resetTimer;
        document.onscroll = resetTimer;

        // --- HOURLY QUIZ MONITORING ---
        function checkHourlyQuiz() {
            if (isAdmin) return;
            
            fetch("{{ route('quiz.check_hourly') }}")
                .then(r => r.json())
                .then(data => {
                    if (data.show_quiz) {
                        window.location.href = data.redirect_url;
                    }
                });
        }
        // Check every 5 minutes
        setInterval(checkHourlyQuiz, 5 * 60 * 1000);
    })();
    @endif
</script>

</body>
</html>
