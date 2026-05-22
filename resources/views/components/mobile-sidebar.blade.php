@php
    $currentRoute = Route::currentRouteName();
@endphp

<aside id="mobileSidebar" class="fixed top-0 left-0 z-50 h-full w-64 bg-white dark:bg-gray-950 shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden border-r border-gray-200 dark:border-purple-900/30">
    <div class="p-5 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 gradient-sitri rounded-lg flex items-center justify-center">
                <i class="fas fa-robot text-white text-sm"></i>
            </div>
            <span class="font-bold text-gray-800 dark:text-white">Sitri</span>
        </div>
        <button id="closeMobileSidebar" class="text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>
    
    <div class="p-5 space-y-6 flex-1 overflow-y-auto h-full pb-32">
        <div class="space-y-1">
            <!-- Chat (Free) -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ $currentRoute == 'dashboard' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-comment-dots w-5"></i>
                <span class="text-sm font-medium">Chat</span>
            </a>
            
            <!-- Design Studio (Premium - dengan icon crown) -->
            <a href="{{ route('design.studio') }}" 
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ $currentRoute == 'design.studio' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-palette w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm">Design Studio</span>
                    <i class="fas fa-crown text-yellow-500 text-xs ml-2"></i>
                </div>
            </a>
            
            <!-- Code Sandbox (Premium - dengan icon crown) -->
            <a href="{{ route('code.sandbox') }}" 
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ $currentRoute == 'code.sandbox' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-code w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm">Code Sandbox</span>
                    <i class="fas fa-crown text-yellow-500 text-xs ml-2"></i>
                </div>
            </a>
            
            <!-- AI Image Generator (Premium - dengan icon crown) -->
            <a href="{{ route('image.generator') }}" 
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ $currentRoute == 'image.generator' ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300' }}">
                <i class="fas fa-magic w-5"></i>
                <div class="flex items-center justify-between flex-1">
                    <span class="text-sm">AI Image Gen</span>
                    <i class="fas fa-crown text-yellow-500 text-xs ml-2"></i>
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
            <a href="#" class="flex items-center gap-3 px-3 py-3 text-gray-600 dark:text-gray-400 rounded-xl hover:bg-gray-100 dark:hover:bg-purple-900/20 hover:text-purple-600 dark:hover:text-purple-300 transition">
                <i class="fas fa-folder w-5"></i>
                <span class="text-sm">Files</span>
            </a>
        </div>
        <hr class="border-gray-200 dark:border-purple-900/30">
        <div>
            <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">Recent Chats</h3>
            <div class="text-center py-8">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800/50 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-comment-slash text-gray-400 dark:text-gray-600 text-xl"></i>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-500">No recent chats</p>
            </div>
        </div>
    </div>
</aside>

