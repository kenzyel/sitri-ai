<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitri - AI Intelligent Assistant</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Dark Mode Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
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
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px -10px rgba(139, 92, 246, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.4);
        }
        
        .fade-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        .dark .feature-card {
            background-color: #1a1a2e;
            border-color: #2d2d4a;
        }
        
        .dark .btn-outline {
            border-color: #4b4b6e;
            color: #a0a0b0;
        }
        
        .dark .btn-outline:hover {
            border-color: #8b5cf6;
            color: #c084fc;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 transition-colors duration-200">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 bg-white/80 dark:bg-gray-950/80 backdrop-blur-md border-b border-gray-200 dark:border-purple-900/30 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 gradient-bg rounded-lg flex items-center justify-center">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold gradient-text">Sitri</span>
                </div>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition">Features</a>
                    <a href="#pricing" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition">Pricing</a>
                    <a href="#testimonials" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition">Testimonials</a>
                </div>
                
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle -->
                    <button id="welcomeThemeToggle" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-purple-900/30">
                        <i id="welcomeThemeIcon" class="fas fa-moon text-lg"></i>
                    </button>
                    
                    <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 transition">Sign In</a>
                    <a href="{{ route('dashboard') }}" class="btn-primary px-5 py-2 rounded-lg text-white text-sm font-medium shadow-md hover:shadow-lg transition-all">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center fade-up">
                <div class="inline-flex items-center gap-2 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 px-3 py-1 rounded-full text-sm mb-6">
                    <i class="fas fa-magic text-xs"></i>
                    <span>AI-Powered Creative Suite</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-bold text-gray-900 dark:text-white mb-6">
                    Your Intelligent
                    <span class="gradient-text">AI Assistant</span>
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto mb-10">
                    Create, design, code, and generate stunning visuals with Sitri — the all-in-one AI platform that helps you work smarter.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('dashboard') }}" class="btn-primary px-8 py-3 rounded-xl text-white font-semibold shadow-lg flex items-center justify-center gap-2 hover:shadow-xl transition-all">
                        <i class="fas fa-rocket"></i>
                        Start Creating Free
                    </a>
                    <a href="#features" class="border border-gray-300 dark:border-gray-700 px-8 py-3 rounded-xl text-gray-700 dark:text-gray-300 font-semibold hover:border-purple-500 hover:text-purple-600 dark:hover:text-purple-400 transition flex items-center justify-center gap-2">
                        <i class="fas fa-play"></i>
                        Watch Demo
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-3xl mx-auto mt-16 pt-8 border-t border-gray-200 dark:border-gray-800">
                    <div>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">1M+</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Images Generated</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">50K+</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Active Users</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">10K+</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Designs Created</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">4.9</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">User Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section id="features" class="py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    Powerful Features at Your Fingertips
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Everything you need to bring your ideas to life, powered by advanced AI.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 - Chat -->
                <div class="feature-card bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 text-center hover:shadow-xl transition-all opacity-0 fade-up delay-100" style="animation-fill-mode: forwards;">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comment-dots text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">AI Chat</h3>
                    <p class="text-gray-600 dark:text-gray-400">Smart conversational AI that helps you brainstorm, answer questions, and assist with tasks.</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-green-600 dark:text-green-400 text-sm">
                        <i class="fas fa-check-circle"></i>
                        <span>Free</span>
                    </div>
                </div>
                
                <!-- Feature 2 - Design Studio -->
                <div class="feature-card bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 text-center hover:shadow-xl transition-all opacity-0 fade-up delay-200" style="animation-fill-mode: forwards;">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-palette text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">AI Design Studio</h3>
                    <p class="text-gray-600 dark:text-gray-400">Generate stunning designs, posters, and social media graphics from simple text prompts.</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-yellow-600 dark:text-yellow-400 text-sm">
                        <i class="fas fa-crown"></i>
                        <span>Premium</span>
                    </div>
                </div>
                
                <!-- Feature 3 - Code Sandbox -->
                <div class="feature-card bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 text-center hover:shadow-xl transition-all opacity-0 fade-up delay-300" style="animation-fill-mode: forwards;">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-code text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">AI Code Sandbox</h3>
                    <p class="text-gray-600 dark:text-gray-400">Write, test, and execute code with AI assistance. Supports multiple programming languages.</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-yellow-600 dark:text-yellow-400 text-sm">
                        <i class="fas fa-crown"></i>
                        <span>Premium</span>
                    </div>
                </div>
                
                <!-- Feature 4 - AI Image Gen -->
                <div class="feature-card bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 text-center hover:shadow-xl transition-all opacity-0 fade-up delay-400" style="animation-fill-mode: forwards;">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-magic text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">AI Image Generator</h3>
                    <p class="text-gray-600 dark:text-gray-400">Transform text descriptions into stunning, high-quality images in seconds.</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-yellow-600 dark:text-yellow-400 text-sm">
                        <i class="fas fa-crown"></i>
                        <span>Premium</span>
                    </div>
                </div>
                
                <!-- Feature 5 - AI Video Gen -->
                <div class="feature-card bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 text-center hover:shadow-xl transition-all opacity-0 fade-up delay-500" style="animation-fill-mode: forwards;">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-video text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">AI Video Generator</h3>
                    <p class="text-gray-600 dark:text-gray-400">Create engaging videos from text or images. Perfect for social media content.</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-orange-600 dark:text-orange-400 text-sm">
                        <i class="fas fa-crown"></i>
                        <span>PRO</span>
                    </div>
                </div>
                
                <!-- Feature 6 - File Manager -->
                <div class="feature-card bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 text-center hover:shadow-xl transition-all opacity-0 fade-up delay-500" style="animation-fill-mode: forwards;">
                    <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-folder-open text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Cloud Storage</h3>
                    <p class="text-gray-600 dark:text-gray-400">Store and organize all your generated content in one place with 100MB free storage.</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-green-600 dark:text-green-400 text-sm">
                        <i class="fas fa-check-circle"></i>
                        <span>Free</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Pricing Section -->
    <section id="pricing" class="py-20 bg-gray-50 dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    Simple, Transparent Pricing
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Choose the plan that works best for you. All plans include core features.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Free Plan -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-purple-900/30 p-6 hover:shadow-xl transition-all">
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Free</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Perfect for getting started</p>
                        <div class="mt-4">
                            <span class="text-4xl font-bold text-gray-900 dark:text-white">$0</span>
                            <span class="text-gray-500">/month</span>
                        </div>
                        <ul class="mt-6 space-y-3 text-left">
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Chat Unlimited</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> 100MB Storage</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-times text-gray-300 dark:text-gray-600 w-5"></i> <span class="text-gray-400 dark:text-gray-500">AI Design Studio</span></li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-times text-gray-300 dark:text-gray-600 w-5"></i> <span class="text-gray-400 dark:text-gray-500">AI Code Sandbox</span></li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-times text-gray-300 dark:text-gray-600 w-5"></i> <span class="text-gray-400 dark:text-gray-500">AI Image Generator</span></li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-times text-gray-300 dark:text-gray-600 w-5"></i> <span class="text-gray-400 dark:text-gray-500">AI Video Generator</span></li>
                        </ul>
                        <a href="{{ route('dashboard') }}" class="block mt-6 py-2 border border-purple-600 text-purple-600 dark:text-purple-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/30 transition text-center">Get Started</a>
                    </div>
                </div>
                
                <!-- Premium Plan -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border-2 border-purple-600 p-6 hover:shadow-xl transition-all relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-purple-600 text-white text-xs px-3 py-1 rounded-full">Most Popular</div>
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Premium</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">For professionals & creators</p>
                        <div class="mt-4">
                            <span class="text-4xl font-bold text-gray-900 dark:text-white">$9.99</span>
                            <span class="text-gray-500">/month</span>
                        </div>
                        <ul class="mt-6 space-y-3 text-left">
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Chat Unlimited</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> 5GB Storage</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Design Studio</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Code Sandbox</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Image Generator</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-times text-gray-300 dark:text-gray-600 w-5"></i> <span class="text-gray-400 dark:text-gray-500">AI Video Generator</span></li>
                        </ul>
                        <a href="{{ route('dashboard') }}" class="block mt-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-center">Choose Premium</a>
                    </div>
                </div>
                
                <!-- PRO Plan -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-purple-900/30 p-6 hover:shadow-xl transition-all">
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">PRO</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">For power users & teams</p>
                        <div class="mt-4">
                            <span class="text-4xl font-bold text-gray-900 dark:text-white">$19.99</span>
                            <span class="text-gray-500">/month</span>
                        </div>
                        <ul class="mt-6 space-y-3 text-left">
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Chat Unlimited</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> 50GB Storage</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Design Studio</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Code Sandbox</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Image Generator</li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><i class="fas fa-check text-green-500 w-5"></i> AI Video Generator</li>
                        </ul>
                        <a href="{{ route('dashboard') }}" class="block mt-6 py-2 border border-orange-600 text-orange-600 dark:text-orange-400 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/30 transition text-center">Choose PRO</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="py-20 gradient-bg">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Ready to Supercharge Your Creativity?
            </h2>
            <p class="text-lg text-purple-100 mb-8">
                Join thousands of creators who use Sitri to bring their ideas to life.
            </p>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-white text-purple-700 px-8 py-3 rounded-xl font-semibold hover:shadow-xl transition-all">
                <i class="fas fa-rocket"></i>
                Start Creating Now
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-gray-950 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <div class="w-8 h-8 gradient-bg rounded-lg flex items-center justify-center">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Sitri</span>
                </div>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-white transition"><i class="fab fa-github"></i></a>
                    <a href="#" class="hover:text-white transition"><i class="fab fa-discord"></i></a>
                </div>
            </div>
            <div class="border-t border-gray-800 dark:border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; 2025 Sitri. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Dark mode toggle untuk welcome page
        const welcomeThemeToggle = document.getElementById('welcomeThemeToggle');
        const welcomeThemeIcon = document.getElementById('welcomeThemeIcon');
        
        // Check local storage or system preference
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
            if (welcomeThemeIcon) {
                welcomeThemeIcon.classList.remove('fa-moon');
                welcomeThemeIcon.classList.add('fa-sun');
            }
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
            if (welcomeThemeIcon) {
                welcomeThemeIcon.classList.remove('fa-sun');
                welcomeThemeIcon.classList.add('fa-moon');
            }
        }
        
        if (welcomeThemeToggle) {
            welcomeThemeToggle.addEventListener('click', () => {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                    localStorage.setItem('theme', 'light');
                    welcomeThemeIcon.classList.remove('fa-sun');
                    welcomeThemeIcon.classList.add('fa-moon');
                } else {
                    document.documentElement.classList.add('dark');
                    document.documentElement.classList.remove('light');
                    localStorage.setItem('theme', 'dark');
                    welcomeThemeIcon.classList.remove('fa-moon');
                    welcomeThemeIcon.classList.add('fa-sun');
                }
            });
        }
    </script>
</body>
</html>