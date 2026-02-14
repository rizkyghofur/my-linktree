<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $user->meta_description ?? 'My Linktree - A simple way to share your links.' }}">
    <title>{{ $user->site_title ?? config('app.name', 'My Linktree') }}</title>
    @if($user->favicon_path)
    <link rel="icon" href="{{ asset('storage/' . $user->favicon_path) }}">
    @endif
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root {
            @switch($user->public_theme ?? 'default')
                @case('ocean')
                    --bg-gradient: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
                    --glass-bg: rgba(255, 255, 255, 0.1);
                    --glass-border: rgba(255, 255, 255, 0.2);
                    --text-color: #ffffff;
                    --btn-bg: rgba(255, 255, 255, 0.9);
                    --btn-text: #2b5876;
                    --btn-hover-bg: #ffffff;
                    @break
                @case('sunset')
                    --bg-gradient: linear-gradient(135deg, #ff9966 0%, #ff5e62 100%);
                    --glass-bg: rgba(255, 255, 255, 0.15);
                    --glass-border: rgba(255, 255, 255, 0.3);
                    --text-color: #ffffff;
                    --btn-bg: rgba(255, 255, 255, 0.9);
                    --btn-text: #c0392b;
                    --btn-hover-bg: #ffffff;
                    @break
                @case('dark')
                    --bg-gradient: linear-gradient(135deg, #232526 0%, #414345 100%);
                    --glass-bg: rgba(0, 0, 0, 0.5);
                    --glass-border: rgba(255, 255, 255, 0.1);
                    --text-color: #ffffff;
                    --btn-bg: rgba(255, 255, 255, 0.1);
                    --btn-text: #ffffff;
                    --btn-hover-bg: rgba(255, 255, 255, 0.2);
                    @break
                @case('minimal')
                    --bg-gradient: #f8f9fa;
                    --glass-bg: rgba(0, 0, 0, 0.05);
                    --glass-border: rgba(0, 0, 0, 0.1);
                    --text-color: #333333;
                    --btn-bg: #ffffff;
                    --btn-text: #333333;
                    --btn-hover-bg: #e9ecef;
                    @break
                @default
                    --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    --glass-bg: rgba(255, 255, 255, 0.1);
                    --glass-border: rgba(255, 255, 255, 0.2);
                    --text-color: #ffffff;
                    --btn-bg: rgba(255, 255, 255, 0.9);
                    --btn-text: #333333;
                    --btn-hover-bg: #ffffff;
            @endswitch
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: var(--text-color);
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 2rem;
            text-align: center;
        }

        .profile-section {
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease-out;
        }

        .profile-img {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background-color: var(--glass-bg);
            border: 2px solid var(--glass-border);
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--text-color);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }

        h3 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .bio {
            font-weight: 300;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .links-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            animation: fadeInUp 0.8s ease-out 0.2s backwards;
        }

        .link-btn {
            display: block;
            padding: 1rem 1.5rem;
            background-color: var(--btn-bg);
            color: var(--btn-text);
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .link-btn:hover {
            transform: translateY(-3px) scale(1.02);
            background-color: var(--btn-hover-bg);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            color: var(--btn-text);
        }

        .link-btn:active {
            transform: translateY(-1px);
        }

        .login-btn {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            color: var(--text-color);
            text-decoration: none;
            font-size: 1.5rem;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .login-btn:hover {
            opacity: 1;
            color: var(--text-color);
        }

        .social-btn {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .social-btn:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.3);
            color: white;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .footer {
            margin-top: 3rem;
            font-size: 0.9rem;
            opacity: 0.8;
            font-weight: 300;
        }
        .social-links {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>


    <div class="container">
        <div class="profile-section">
            <div class="profile-img">
                @if($user && $user->photo_path)
                    <img src="{{ asset('storage/' . $user->photo_path) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                @else
                    <i class="bi bi-person"></i>
                @endif
            </div>
            <h3>{{ $user->name ?? 'My Linktree' }}</h3>
            <div class="bio">{{ $user->description ?? 'Welcome to my personal links' }}</div>
        </div>

        <div class="links-container">
            @foreach($buttonLinks as $link)
                <a href="{{ $link->url }}" target="_blank" class="link-btn">
                    {{ $link->title }}
                </a>
            @endforeach
        </div>

        @if($socialLinks->count() > 0)
            <div class="social-links w-100 mt-5 mb-4 d-flex justify-content-center align-items-center gap-3 flex-wrap" style="display: flex !important; flex-direction: row !important; justify-content: center !important; gap: 20px;">
                @foreach($socialLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" class="social-btn" title="{{ $link->title }}">
                        <i class="bi bi-{{ $link->icon }}"></i>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="footer">
            &copy; {{ date('Y') }} | {{ $user->name ?? 'My Linktree' }}
        </div>
    </div>
</body>
</html>
