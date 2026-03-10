<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MimiDesk - Project Management Platform</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --cyber-blue: #00F0FF;
            --electric-purple: #9D00FF;
            --neon-green: #00FF9F;
            --bg-primary: #0A0A0F;
            --bg-secondary: #0F0F1E;
            --bg-glass: rgba(15, 15, 30, 0.7);
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-primary);
            color: #ffffff;
            overflow-x: hidden;
            line-height: 1.6;
        }
        
        /* Background */
        .cyber-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(ellipse at top left, rgba(0, 240, 255, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at bottom right, rgba(157, 0, 255, 0.1) 0%, transparent 50%),
                var(--bg-primary);
            z-index: -1;
        }
        
        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1.25rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 240, 255, 0.1);
        }
        
        .logo {
            font-family: 'Poppins', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--cyber-blue), var(--electric-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
            align-items: center;
        }
        
        .nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .nav-links a:hover {
            color: var(--cyber-blue);
        }
        
        .btn {
            display: inline-block;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--cyber-blue), var(--electric-purple));
            color: white;
            box-shadow: 0 10px 30px rgba(0, 240, 255, 0.3);
        }
        
        .btn-primary:hover {
            box-shadow: 0 15px 40px rgba(0, 240, 255, 0.5);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: var(--bg-glass);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            backdrop-filter: blur(10px);
        }
        
        .btn-secondary:hover {
            border-color: var(--electric-purple);
            box-shadow: 0 0 30px rgba(157, 0, 255, 0.3);
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 5% 4rem;
        }
        
        .hero-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        
        .hero-text h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -2px;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ffffff, var(--cyber-blue), var(--electric-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }
        
        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-large {
            padding: 1rem 2.25rem;
            font-size: 1.05rem;
        }
        
        /* Hero Visual */
        .hero-visual {
            position: relative;
            height: 500px;
        }
        
        .project-visual {
            width: 100%;
            height: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .project-center {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, var(--cyber-blue), var(--electric-purple));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-center;
            box-shadow: 0 0 40px rgba(0, 240, 255, 0.5);
        }
        
        .project-center i {
            font-size: 3rem;
            color: white;
        }
        
        /* Footer */
        .footer {
            padding: 3rem 5%;
            border-top: 1px solid rgba(0, 240, 255, 0.1);
            background: rgba(10, 10, 15, 0.8);
            text-align: center;
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .footer-logo {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--cyber-blue), var(--electric-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        
        .footer-desc {
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.8;
            margin-bottom: 2rem;
        }
        
        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(0, 240, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            .hero-content {
                grid-template-columns: 1fr;
            }
            
            .hero-text h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Background -->
    <div class="cyber-bg"></div>
    
    <!-- Navigation -->
    <nav class="navbar">
        <a href="/" class="logo">🚀 MimiDesk</a>
        <ul class="nav-links">
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}" class="btn btn-primary">Get Started</a></li>
        </ul>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>
                    <span class="gradient-text">Modern Project</span><br>
                    Management Platform
                </h1>
                <p class="hero-subtitle">
                    Streamline your workflow, collaborate seamlessly, and deliver projects on time with our intuitive project management solution.
                </p>
                <div class="hero-cta">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-large">
                        <i class="bi bi-rocket-takeoff"></i> Start Free Trial
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-large">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </a>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="project-visual">
                    <div class="project-center">
                        <i class="bi bi-kanban"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">🚀 MimiDesk</div>
            <p class="footer-desc">
                The modern project management platform that helps teams collaborate, track progress, and deliver exceptional results.
            </p>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} MimiDesk. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
