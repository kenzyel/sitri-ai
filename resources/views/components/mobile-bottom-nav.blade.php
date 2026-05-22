@php
    $currentRoute = Route::currentRouteName();
@endphp

<div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-purple-900/30 px-4 py-2 z-30 mobile-nav-slide shadow-lg dark:shadow-xl">
    <div class="flex justify-around items-center">
        <!-- Chat (Free) -->
        <a href="{{ route('dashboard') }}" 
           class="flex flex-col items-center gap-1 transition py-1 px-3 rounded-lg relative
           {{ $currentRoute == 'dashboard' ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30' : 'text-gray-500 dark:text-gray-400' }}">
            <i class="fas fa-comment-dots text-xl"></i>
            <span class="text-xs">Chat</span>
        </a>
        
        <!-- Design Studio (Premium - icon crown) -->
        <a href="{{ route('design.studio') }}" 
           class="flex flex-col items-center gap-1 transition py-1 px-3 rounded-lg relative
           {{ $currentRoute == 'design.studio' ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30' : 'text-gray-500 dark:text-gray-400' }}">
            <i class="fas fa-palette text-xl"></i>
            <span class="text-xs">Design</span>
            <i class="fas fa-crown text-yellow-500 text-[10px] absolute -top-1 -right-1"></i>
        </a>
        
        <!-- Code Sandbox (Premium - icon crown) -->
        <a href="{{ route('code.sandbox') }}" 
           class="flex flex-col items-center gap-1 transition py-1 px-3 rounded-lg relative
           {{ $currentRoute == 'code.sandbox' ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30' : 'text-gray-500 dark:text-gray-400' }}">
            <i class="fas fa-code text-xl"></i>
            <span class="text-xs">Code</span>
            <i class="fas fa-crown text-yellow-500 text-[10px] absolute -top-1 -right-1"></i>
        </a>
        
        <!-- AI Image Gen (Premium - icon crown) -->
        <a href="{{ route('image.generator') }}" 
           class="flex flex-col items-center gap-1 transition py-1 px-3 rounded-lg relative
           {{ $currentRoute == 'image.generator' ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30' : 'text-gray-500 dark:text-gray-400' }}">
            <i class="fas fa-magic text-xl"></i>
            <span class="text-xs">AI Image</span>
            <i class="fas fa-crown text-yellow-500 text-[10px] absolute -top-1 -right-1"></i>
        </a>

        <!-- AI Video Gen (PRO - icon crown) -->
        <a href="{{ route('video.generator') }}" 
        class="flex flex-col items-center gap-1 transition py-1 px-3 rounded-lg relative
        {{ $currentRoute == 'video.generator' ? 'text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/30' : 'text-gray-500 dark:text-gray-400' }}">
            <i class="fas fa-video text-xl"></i>
            <span class="text-xs">AI Video</span>
            <i class="fas fa-crown text-orange-500 text-[10px] absolute -top-1 -right-1"></i>
        </a>
        
        <!-- Profile (Free) -->
        <a href="#" class="flex flex-col items-center gap-1 transition py-1 px-3 rounded-lg text-gray-500 dark:text-gray-400">
            <i class="fas fa-user text-xl"></i>
            <span class="text-xs">Profile</span>
        </a>
    </div>
</div>