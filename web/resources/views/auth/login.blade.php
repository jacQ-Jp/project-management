<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Project Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #1e3c72;
            --secondary-color: #2a5298;
            --accent-color: #7e8ba3;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --neon-blue: #00d4ff;
            --neon-purple: #b967db;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f1419;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            position: relative;
        }

        /* Animated Dark Background */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(125deg, #0f1419, #1a1f2e, #1e2530);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animated Particles */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            opacity: 0;
            animation: particleFloat 15s infinite linear;
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) translateX(0) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 0.6;
            }
            90% {
                opacity: 0.6;
            }
            100% {
                transform: translateY(-100vh) translateX(100px) scale(1);
                opacity: 0;
            }
        }

        /* Glowing orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: orbFloat 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes orbFloat {
            0%, 100% {
                transform: translate(0, 0);
            }
            25% {
                transform: translate(30vw, 15vh);
            }
            50% {
                transform: translate(20vw, 40vh);
            }
            75% {
                transform: translate(-15vw, 25vh);
            }
        }

        /* Grid Lines */
        .grid-lines {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(40px, 40px); }
        }

        /* Login Container - Smaller size */
        .login-container {
            background: rgba(26, 31, 46, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
            max-width: 700px;
            width: 100%;
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.8s ease-in-out;
            position: relative;
            z-index: 1;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Section */
        .login-header {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
            color: white;
            padding: 30px 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.1) 0%, rgba(0, 212, 255, 0) 70%);
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }

        .logo-container {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #3b82f6, #9333ea);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
            position: relative;
            z-index: 1;
            animation: floatLogo 6s ease-in-out infinite;
        }

        @keyframes floatLogo {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .logo-icon {
            font-size: 2.2rem;
            color: white;
            text-shadow: 0 0 15px rgba(0, 212, 255, 0.7);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { text-shadow: 0 0 10px rgba(0, 212, 255, 0.7); }
            to { text-shadow: 0 0 20px rgba(0, 212, 255, 0.9), 0 0 30px rgba(0, 212, 255, 0.5); }
        }

        .login-title {
            font-size: 1.6rem;
            font-weight: bold;
            margin-bottom: 8px;
            color: white;
            position: relative;
            z-index: 1;
        }

        .login-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .features-list {
            display: none;
            list-style: none;
            padding: 0;
            margin-top: 20px;
            text-align: left;
        }

        .features-list li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
        }

        .features-list li i {
            margin-right: 12px;
            font-size: 1.1rem;
            color: var(--neon-blue);
        }

        /* Body Section */
        .login-body {
            padding: 30px 25px;
            background: rgba(26, 31, 46, 0.8);
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 12px;
            color: white;
            text-align: center;
            position: relative;
        }

        .form-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 3px;
        }

        .login-description {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 18px;
            opacity: 0;
            animation: slideUp 0.5s ease forwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-label {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--neon-blue);
            box-shadow: 0 0 0 0.2rem rgba(0, 212, 255, 0.25);
            background: rgba(255, 255, 255, 0.15);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-right: none;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .btn-login {
            background: linear-gradient(135deg, #3b82f6 0%, #9333ea 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
            font-size: 0.95rem;
            width: 100%;
            position: relative;
            overflow: hidden;
            z-index: 1;
            margin-top: 8px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-login:hover::before {
            opacity: 1;
        }

        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check-input {
            width: 1.1rem;
            height: 1.1rem;
            background-color: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            margin-right: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-input:focus {
            border-color: var(--neon-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 212, 255, 0.25);
        }

        .form-check-label {
            color: rgba(255, 255, 255, 0.8);
            cursor: pointer;
            font-size: 0.9rem;
        }

        .register-link {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .register-link:hover {
            color: #9333ea;
            text-shadow: 0 0 8px rgba(147, 51, 234, 0.6);
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 15px;
            margin-bottom: 15px;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.2);
            color: #ff8a95;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .alert-success {
            background-color: rgba(40, 167, 69, 0.2);
            color: #8ce99a;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        /* Loading animation for button */
        .btn-login.loading {
            position: relative;
            color: transparent;
        }

        .btn-login.loading::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spinner 0.8s linear infinite;
        }

        @keyframes spinner {
            to { transform: rotate(360deg); }
        }

        /* Responsive adjustments */
        @media (min-width: 768px) {
            .login-container {
                flex-direction: row;
                max-width: 700px;
            }

            .login-header {
                flex: 0 0 40%;
                text-align: left;
                padding: 35px 25px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .login-body {
                flex: 0 0 60%;
                padding: 35px 25px;
            }

            .logo-container {
                margin: 0 0 15px 0;
            }

            .features-list {
                display: block;
            }

            .form-title {
                text-align: left;
            }

            .form-title::after {
                left: 0;
                transform: none;
            }

            .login-description {
                text-align: left;
            }
        }

        @media (max-width: 767px) {
            .login-container {
                margin: 10px;
                max-width: calc(100% - 20px);
            }

            .login-body {
                padding: 25px 20px;
            }

            .login-header {
                padding: 25px 20px;
            }

            .form-title {
                font-size: 1.3rem;
            }

            .logo-container {
                width: 60px;
                height: 60px;
            }

            .logo-icon {
                font-size: 2rem;
            }
            
            .login-title {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .login-container {
                margin: 0;
                max-width: 100%;
                border-radius: 12px;
            }

            .login-header {
                padding: 25px 20px 20px;
            }

            .login-body {
                padding: 25px 20px 30px;
            }

            .form-title {
                font-size: 1.2rem;
            }

            .login-title {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 320px) {
            .login-title {
                font-size: 1.2rem;
            }

            .form-title {
                font-size: 1.1rem;
            }

            .logo-container {
                width: 50px;
                height: 50px;
            }

            .logo-icon {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Dark Blue Background -->
    <div class="bg-animation"></div>
    <div class="grid-lines"></div>
    <div class="particles" id="particles"></div>
    
    <!-- Glowing Orbs -->
    <div class="orb" style="width: 300px; height: 300px; top: 10%; left: 5%; background: var(--primary-color); animation-duration: 25s;"></div>
    <div class="orb" style="width: 250px; height: 250px; top: 50%; right: 10%; background: var(--secondary-color); animation-duration: 30s; animation-delay: -5s;"></div>
    <div class="orb" style="width: 200px; height: 200px; bottom: 10%; left: 20%; background: var(--accent-color); animation-duration: 35s; animation-delay: -10s;"></div>

    <div class="login-container">
        <!-- Header Section -->
        <div class="login-header">
            <div class="logo-container">
                <i class="bi bi-kanban logo-icon"></i>
            </div>
            <h2 class="login-title">Hello! Welcome Back</h2>
            <p class="login-subtitle">Please sign in to continue</p>
            
            <ul class="features-list">
                <li>
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Manage projects easily</span>
                </li>
                <li>
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Effective team collaboration</span>
                </li>
                <li>
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Real-time tracking</span>
                </li>
                <li>
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Informative dashboard</span>
                </li>
            </ul>
        </div>

        <!-- Login Form Section -->
        <div class="login-body">
            <h2 class="form-title">Login</h2>
            <p class="login-description">Enter your email and password</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required value="{{ old('email') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Remember Me
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-login">Sign in</button>
                </div>
            </form>
            
            <div class="text-center mt-4">
                <p class="text-white">Don't have an account? <a href="{{ route('register') }}" class="register-link">Register</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create floating particles
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 40;
            const colors = ['rgba(0, 212, 255, 0.6)', 'rgba(185, 103, 219, 0.6)', 'rgba(30, 60, 114, 0.6)'];
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random size
                const size = Math.random() * 6 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                
                // Random color
                const color = colors[Math.floor(Math.random() * colors.length)];
                particle.style.background = color;
                particle.style.boxShadow = `0 0 ${size * 2}px ${color}`;
                
                // Random animation duration and delay
                const duration = Math.random() * 15 + 10;
                const delay = Math.random() * 5;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${delay}s`;
                
                particlesContainer.appendChild(particle);
            }
            
            const loginForm = document.querySelector('form');
            const loginButton = document.querySelector('.btn-login');
            
            loginForm.addEventListener('submit', function() {
                loginButton.classList.add('loading');
                loginButton.disabled = true;
            });
        });
    </script>
</body>
</html>