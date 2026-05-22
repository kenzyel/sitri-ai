@php
    $currentRoute = Route::currentRouteName();
@endphp

<aside id="desktopSidebar" class="hidden lg:flex sidebar-transition z-20 h-full bg-white dark:bg-gray-950 border-r border-gray-200 dark:border-purple-900/30 flex-col overflow-y-auto shadow-lg dark:shadow-xl w-64">
    <div class="p-5 space-y-6 flex-1">
        
        <!-- Main Navigation Menu -->
        <div class="space-y-1">
            <!-- Chat (Free) -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'dashboard' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-comment-dots w-5"></i>
                <span class="text-sm font-medium">Chat</span>
            </a>
            
            <!-- Design Studio - Premium (icon crown) -->
            <a href="{{ route('design.studio') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'design.studio' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-palette w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm font-medium">Design Studio</span>
                    <i class="fas fa-crown text-yellow-500 text-xs"></i>
                </div>
            </a>
            
            <!-- Code Sandbox - Premium (icon crown) -->
            <a href="{{ route('code.sandbox') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'code.sandbox' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-code w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm font-medium">Code Sandbox</span>
                    <i class="fas fa-crown text-yellow-500 text-xs"></i>
                </div>
            </a>
            
            <!-- AI Image Generator - Premium (icon crown) -->
            <a href="{{ route('image.generator') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'image.generator' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-magic w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm font-medium">AI Image Gen</span>
                    <i class="fas fa-crown text-yellow-500 text-xs"></i>
                </div>
            </a>
            
            <!-- AI Video Generator - PRO (level tertinggi) -->
            <a href="{{ route('video.generator') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'video.generator' ? 'bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-video w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm font-medium">AI Video Gen</span>
                    <div class="flex items-center gap-1">
                        <i class="fas fa-crown text-orange-500 text-xs"></i>
                        <span class="text-xs pro-badge px-1.5 py-0.5 rounded-full text-white" style="background: linear-gradient(135deg, #f59e0b, #ea580c);">PRO</span>
                    </div>
                </div>
            </a>

            <!-- Files (Free) -->
            <a href="{{ route('files') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'files' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-folder w-5"></i>
                <span class="text-sm font-medium">Files</span>
            </a>
            
            <!-- Profile -->
            <a href="{{ route('profile') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'profile' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-user-circle w-5"></i>
                <span class="text-sm font-medium">Profile</span>
            </a>
            
            <!-- Settings -->
            <a href="{{ route('settings') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group
               {{ $currentRoute == 'settings' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-cog w-5"></i>
                <span class="text-sm font-medium">Settings</span>
            </a>
        </div>

        <hr class="border-gray-200 dark:border-purple-900/30 my-4">

        <!-- Search Bar -->
        <div class="mb-4">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" id="sidebarMainSearch" placeholder="Search..." 
                       class="w-full pl-9 pr-3 py-2 text-sm bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-purple-900/30 rounded-xl focus:outline-none focus:border-purple-500 dark:focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20 text-gray-700 dark:text-gray-300 transition-all duration-200">
            </div>
            <div id="sidebarMainSearchResults" class="mt-2 text-sm hidden max-h-64 overflow-y-auto space-y-1"></div>
        </div>

        <!-- Recent Chats -->
        <div>
            <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3 flex items-center justify-between">
                <span>RECENT CHATS</span>
                <i class="fas fa-chevron-right text-gray-300 dark:text-gray-600 text-xs"></i>
            </h3>
            
            <div class="text-center py-8">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800/50 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-comment-slash text-gray-400 dark:text-gray-600 text-xl"></i>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-500">No recent chats yet</p>
                <p class="text-xs text-gray-400 dark:text-gray-600 mt-1">Start a conversation</p>
            </div>
        </div>
    </div>

    <!-- Bottom Sidebar Content - DIHAPUS (Settings dan Help) -->
    <!-- <div class="p-5 border-t border-gray-200 dark:border-purple-900/30">
        ...
    </div> -->
</aside>

<!-- Script untuk search -->
<script>
    const sidebarMainSearch = document.getElementById('sidebarMainSearch');
    const sidebarMainSearchResults = document.getElementById('sidebarMainSearchResults');
    
    if (sidebarMainSearch) {
        sidebarMainSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            
            if (!query) {
                sidebarMainSearchResults.classList.add('hidden');
                sidebarMainSearchResults.innerHTML = '';
                return;
            }
            
            const searchableItems = [
                { name: 'Chat', url: '/dash', icon: 'fa-comment-dots', premium: false, pro: false },
                { name: 'Design Studio', url: '/design-studio', icon: 'fa-palette', premium: true, pro: false },
                { name: 'Code Sandbox', url: '/code-sandbox', icon: 'fa-code', premium: true, pro: false },
                { name: 'AI Image Gen', url: '/image-generator', icon: 'fa-magic', premium: true, pro: false },
                { name: 'AI Video Gen', url: '/video-generator', icon: 'fa-video', premium: false, pro: true },
                { name: 'Files', url: '/files', icon: 'fa-folder', premium: false, pro: false },
                { name: 'Profile', url: '/profile', icon: 'fa-user-circle', premium: false, pro: false },
                { name: 'Settings', url: '/settings', icon: 'fa-cog', premium: false, pro: false },
                { name: 'Help', url: '#', icon: 'fa-question-circle', premium: false, pro: false },
            ];
            
            const results = searchableItems.filter(item => item.name.toLowerCase().includes(query));
            
            if (results.length === 0) {
                sidebarMainSearchResults.innerHTML = '<div class="text-center text-gray-500 text-xs py-4">No results found</div>';
                sidebarMainSearchResults.classList.remove('hidden');
            } else {
                sidebarMainSearchResults.innerHTML = results.map(item => `
                    <div class="flex items-center gap-3 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-purple-900/20 transition goto-route" data-url="${item.url}">
                        <i class="fas ${item.icon} ${item.pro ? 'text-orange-500' : 'text-purple-500 dark:text-purple-400'} w-5"></i>
                        <div class="flex items-center justify-between flex-1">
                            <span class="text-sm text-gray-700 dark:text-gray-300">${escapeHtml(item.name)}</span>
                            ${item.pro ? `
                                <div class="flex items-center gap-1">
                                    <i class="fas fa-crown text-orange-500 text-xs"></i>
                                    <span class="text-xs pro-badge px-1.5 py-0.5 rounded-full text-white" style="background: linear-gradient(135deg, #f59e0b, #ea580c);">PRO</span>
                                </div>
                            ` : (item.premium ? `<i class="fas fa-crown text-yellow-500 text-xs ml-2"></i>` : '')}
                        </div>
                    </div>
                `).join('');
                sidebarMainSearchResults.classList.remove('hidden');
                
                document.querySelectorAll('#sidebarMainSearchResults .goto-route').forEach(el => {
                    el.addEventListener('click', () => {
                        const url = el.dataset.url;
                        if (url && url !== '#') {
                            window.location.href = url;
                        }
                    });
                });
            }
        });
        
        document.addEventListener('click', (e) => {
            if (!sidebarMainSearch.contains(e.target) && !sidebarMainSearchResults.contains(e.target)) {
                sidebarMainSearchResults.classList.add('hidden');
            }
        });
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>