<header class="bg-white/90 dark:bg-gray-950/90 backdrop-blur-md border-b border-gray-200 dark:border-purple-900/30 px-4 md:px-6 py-3 flex items-center justify-between shadow-sm dark:shadow-lg sticky top-0 z-20">
    <div class="flex items-center gap-4">
        <button id="sidebarToggleBtn" class="hidden lg:flex text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-all duration-200 w-8 h-8 items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-purple-900/30">
            <i id="sidebarToggleIcon" class="fas fa-bars text-lg"></i>
        </button>
        
        <button id="mobileMenuBtn" class="lg:hidden text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition w-8 h-8 flex items-center justify-center rounded-lg">
            <i class="fas fa-bars text-xl"></i>
        </button>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
            <div class="w-9 h-9 gradient-sitri rounded-xl flex items-center justify-center shadow-md dark:shadow-lg">
                <i class="fas fa-robot text-white text-sm"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold gradient-sitri-text">Sitri</h1>
                <p class="text-xs text-gray-500 dark:text-gray-500 hidden md:block">Intelligent Assistant</p>
            </div>
        </a>
    </div>
    
    <div class="flex items-center gap-3">
        <!-- Fullscreen Toggle -->
        <button id="fullscreenBtn" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-purple-900/30">
            <i id="fullscreenIcon" class="fas fa-expand text-lg"></i>
        </button>
        
        <!-- Dark/Light Mode Toggle -->
        <button id="themeToggle" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-purple-900/30">
            <i id="themeIcon" class="fas fa-moon text-lg"></i>
        </button>
        
        <!-- Notification Bell -->
        <button class="relative text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-purple-900/30">
            <i class="fas fa-bell text-lg"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>
        
        <!-- Upgrade Button -->
        <button class="hidden md:block gradient-sitri text-white px-4 py-1.5 rounded-xl text-sm font-medium hover:opacity-90 transition-all duration-200 shadow-sm dark:shadow-lg">
            <i class="fas fa-crown text-xs mr-1"></i> Pro
        </button>
        
        <!-- User Avatar Dropdown dengan CSS + JS -->
        <div class="relative">
            <button id="avatarDropdownBtn" class="relative group cursor-pointer focus:outline-none">
                <div class="w-9 h-9 gradient-sitri rounded-xl flex items-center justify-center shadow-sm dark:shadow-lg hover:scale-105 transition">
                    <span class="text-white text-sm font-semibold">U</span>
                </div>
            </button>
            
            <div id="avatarDropdownMenu" class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-950 rounded-xl shadow-lg border border-gray-200 dark:border-purple-900/30 overflow-hidden z-50 hidden">
                <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-purple-900/20 transition">
                    <i class="fas fa-user-circle w-5 text-purple-500"></i>
                    <span>Profile</span>
                </a>
                <div class="border-t border-gray-200 dark:border-purple-900/30"></div>
                <button id="dropdownLogoutBtn" class="flex items-center gap-3 w-full text-left px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </div>
        </div>
    </div>
</header>

<script>
    // Dropdown toggle
    const avatarBtn = document.getElementById('avatarDropdownBtn');
    const avatarMenu = document.getElementById('avatarDropdownMenu');
    
    if (avatarBtn && avatarMenu) {
        avatarBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            avatarMenu.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!avatarBtn.contains(e.target) && !avatarMenu.contains(e.target)) {
                avatarMenu.classList.add('hidden');
            }
        });
    }
    
    // Logout function
    const dropdownLogoutBtn = document.getElementById('dropdownLogoutBtn');
    if (dropdownLogoutBtn) {
        dropdownLogoutBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to logout?')) {
                // Clear all user data from localStorage
                localStorage.removeItem('sitri_profile');
                localStorage.removeItem('sitri_settings');
                localStorage.removeItem('sitri_files');
                localStorage.removeItem('sitri_image_history');
                localStorage.removeItem('sitri_video_history');
                localStorage.removeItem('sitri_code_credits');
                localStorage.removeItem('sitri_video_credits');
                localStorage.removeItem('sitri_design');
                localStorage.removeItem('sitri_automations');
                localStorage.removeItem('sitri_automation_logs');
                
                // Redirect to landing page
                window.location.href = '/';
            }
        });
    }
</script>