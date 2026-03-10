<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Modern Project Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow-x: hidden;
        }
        
        /* Animated Background Particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-20px) translateX(10px); }
            50% { transform: translateY(-40px) translateX(-10px); }
            75% { transform: translateY(-20px) translateX(5px); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fadeInDown {
            animation: fadeInDown 0.8s ease-out forwards;
        }
        
        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }
        
        .animate-slideInLeft {
            animation: slideInLeft 0.8s ease-out forwards;
        }
        
        .animate-slideInRight {
            animation: slideInRight 0.8s ease-out forwards;
        }
        
        .animate-pulse {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.5);
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a1a2e;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>
</head>
<body class="min-h-screen">
    
    <!-- Animated Background Particles -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="particle bg-white opacity-20 w-2 h-2 absolute" style="top: 10%; left: 10%; animation: float 6s ease-in-out infinite;"></div>
        <div class="particle bg-white opacity-20 w-3 h-3 absolute" style="top: 20%; left: 80%; animation: float 8s ease-in-out infinite 1s;"></div>
        <div class="particle bg-white opacity-20 w-2 h-2 absolute" style="top: 60%; left: 15%; animation: float 7s ease-in-out infinite 2s;"></div>
        <div class="particle bg-white opacity-20 w-4 h-4 absolute" style="top: 80%; left: 70%; animation: float 9s ease-in-out infinite 1.5s;"></div>
        <div class="particle bg-white opacity-20 w-2 h-2 absolute" style="top: 40%; left: 90%; animation: float 5s ease-in-out infinite 0.5s;"></div>
        <div class="particle bg-white opacity-20 w-3 h-3 absolute" style="top: 70%; left: 40%; animation: float 8s ease-in-out infinite 3s;"></div>
    </div>

    <!-- Navbar -->
    <nav class="relative z-10 glass-effect">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3 animate-fadeInDown">
                    <div class="bg-white rounded-lg p-2 shadow-lg">
                        <i class="fas fa-tasks text-purple-600 text-2xl"></i>
                    </div>
                    <span class="text-white text-2xl font-bold tracking-tight">TaskFlow</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-6 animate-fadeInDown delay-100">
                    <a href="#features" class="text-white hover:text-purple-200 transition-colors font-medium">Features</a>
                    <a href="#how-it-works" class="text-white hover:text-purple-200 transition-colors font-medium">How It Works</a>
                    <a href="{{ route('login') }}" class="text-white hover:text-purple-200 transition-colors font-medium">Login</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-white text-purple-600 rounded-full font-semibold hover:bg-purple-50 transition-all transform hover:scale-105 shadow-lg">
                        Get Started
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden glass-effect border-t border-white/20">
            <div class="px-4 py-4 space-y-3">
                <a href="#features" class="block text-white hover:text-purple-200 py-2">Features</a>
                <a href="#how-it-works" class="block text-white hover:text-purple-200 py-2">How It Works</a>
                <a href="{{ route('login') }}" class="block text-white hover:text-purple-200 py-2">Login</a>
                <a href="{{ route('register') }}" class="block text-center px-6 py-2.5 bg-white text-purple-600 rounded-full font-semibold">
                    Get Started
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative z-10 pt-20 pb-32 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center">
                <!-- Main Heading -->
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white mb-6 animate-fadeInUp leading-tight">
                    Manage Projects <br>
                    <span class="relative inline-block mt-2">
                        <span class="relative z-10">Like a Pro</span>
                        <div class="absolute bottom-2 left-0 w-full h-4 bg-white opacity-20 transform -skew-x-12"></div>
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xl sm:text-2xl text-white/90 mb-8 max-w-3xl mx-auto animate-fadeInUp delay-100 leading-relaxed">
                    Streamline your workflow, collaborate seamlessly, and deliver projects faster with our intuitive project management platform.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fadeInUp delay-200">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-purple-600 rounded-full font-bold text-lg hover:bg-purple-50 transition-all transform hover:scale-105 shadow-2xl inline-flex items-center gap-2">
                        Start Free Trial
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#how-it-works" class="px-8 py-4 glass-effect text-white rounded-full font-bold text-lg hover:bg-white/20 transition-all inline-flex items-center gap-2">
                        <i class="fas fa-play-circle"></i>
                        Watch Demo
                    </a>
                </div>

                <!-- Stats -->
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto animate-scaleIn delay-300">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">10K+</div>
                        <div class="text-white/80">Active Users</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">50K+</div>
                        <div class="text-white/80">Projects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">99.9%</div>
                        <div class="text-white/80">Uptime</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">4.9/5</div>
                        <div class="text-white/80">Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl sm:text-5xl font-bold text-white mb-4 animate-fadeInUp">
                    Powerful Features
                </h2>
                <p class="text-xl text-white/80 animate-fadeInUp delay-100">
                    Everything you need to manage projects efficiently
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card glass-effect rounded-2xl p-8 animate-fadeInUp delay-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-pink-400 rounded-2xl flex items-center justify-center mb-6 animate-pulse">
                        <i class="fas fa-tasks text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Task Management</h3>
                    <p class="text-white/80 leading-relaxed">
                        Create, assign, and track tasks with ease. Keep your team aligned and productive.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card glass-effect rounded-2xl p-8 animate-fadeInUp delay-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-2xl flex items-center justify-center mb-6 animate-pulse">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Team Collaboration</h3>
                    <p class="text-white/80 leading-relaxed">
                        Work together seamlessly with real-time updates and instant notifications.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card glass-effect rounded-2xl p-8 animate-fadeInUp delay-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-400 rounded-2xl flex items-center justify-center mb-6 animate-pulse">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Time Tracking</h3>
                    <p class="text-white/80 leading-relaxed">
                        Track time spent on tasks automatically. Generate detailed reports instantly.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card glass-effect rounded-2xl p-8 animate-fadeInUp delay-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-400 rounded-2xl flex items-center justify-center mb-6 animate-pulse">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Analytics & Reports</h3>
                    <p class="text-white/80 leading-relaxed">
                        Gain insights with powerful analytics and comprehensive reporting tools.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card glass-effect rounded-2xl p-8 animate-fadeInUp delay-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-400 to-pink-400 rounded-2xl flex items-center justify-center mb-6 animate-pulse">
                        <i class="fas fa-bell text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Smart Notifications</h3>
                    <p class="text-white/80 leading-relaxed">
                        Stay updated with intelligent notifications about what matters most.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card glass-effect rounded-2xl p-8 animate-fadeInUp delay-600">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-400 to-purple-400 rounded-2xl flex items-center justify-center mb-6 animate-pulse">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Secure & Reliable</h3>
                    <p class="text-white/80 leading-relaxed">
                        Enterprise-grade security to keep your data safe and protected.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl sm:text-5xl font-bold text-white mb-4 animate-fadeInUp">
                    How It Works
                </h2>
                <p class="text-xl text-white/80 animate-fadeInUp delay-100">
                    Get started in 3 simple steps
                </p>
            </div>

            <!-- Steps -->
            <div class="grid md:grid-cols-3 gap-12">
                <!-- Step 1 -->
                <div class="text-center animate-scaleIn delay-100">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                        <span class="text-5xl font-bold gradient-text">1</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Create Project</h3>
                    <p class="text-white/80 leading-relaxed">
                        Set up your project in seconds. Add team members and define goals.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center animate-scaleIn delay-200">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                        <span class="text-5xl font-bold gradient-text">2</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Assign Tasks</h3>
                    <p class="text-white/80 leading-relaxed">
                        Break down work into manageable tasks and assign to team members.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center animate-scaleIn delay-300">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                        <span class="text-5xl font-bold gradient-text">3</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Track Progress</h3>
                    <p class="text-white/80 leading-relaxed">
                        Monitor progress in real-time and celebrate milestones together.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="glass-effect rounded-3xl p-12 text-center animate-scaleIn">
                <h2 class="text-4xl sm:text-5xl font-bold text-white mb-6">
                    Ready to Get Started?
                </h2>
                <p class="text-xl text-white/80 mb-8">
                    Join thousands of teams already using TaskFlow to manage their projects.
                </p>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-white text-purple-600 rounded-full font-bold text-xl hover:bg-purple-50 transition-all transform hover:scale-105 shadow-2xl">
                    Start Your Free Trial
                    <i class="fas fa-arrow-right"></i>
                </a>
                <p class="text-white/60 mt-6 text-sm">
                    No credit card required • 14-day free trial
                </p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 py-12 px-4 sm:px-6 lg:px-8 border-t border-white/10">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-3 mb-4 md:mb-0">
                    <div class="bg-white rounded-lg p-2">
                        <i class="fas fa-tasks text-purple-600 text-xl"></i>
                    </div>
                    <span class="text-white text-xl font-bold">TaskFlow</span>
                </div>
                
                <div class="text-white/60 text-center md:text-left">
                    © 2025 TaskFlow. All rights reserved.
                </div>
                
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-white/60 hover:text-white transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-white/60 hover:text-white transition-colors">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="#" class="text-white/60 hover:text-white transition-colors">
                        <i class="fab fa-linkedin text-xl"></i>
                    </a>
                    <a href="#" class="text-white/60 hover:text-white transition-colors">
                        <i class="fab fa-github text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });

        // Add scroll animation trigger
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.querySelectorAll('.animate-fadeInUp, .animate-scaleIn, .animate-slideInLeft, .animate-slideInRight').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
