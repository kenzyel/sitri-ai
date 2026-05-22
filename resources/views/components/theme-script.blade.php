<script>
    // ==================== DARK MODE TOGGLE ====================
    function initTheme() {
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        
        if (!themeToggle) return;
        
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
        }
        
        themeToggle.addEventListener('click', () => {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                localStorage.setItem('theme', 'light');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
                localStorage.setItem('theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        });
    }
    
    // ==================== FULLSCREEN MODE ====================
    function initFullscreen() {
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        const fullscreenIcon = document.getElementById('fullscreenIcon');
        
        if (!fullscreenBtn) return;
        
        fullscreenBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.log(`Error: ${err.message}`);
                });
                fullscreenIcon.classList.remove('fa-expand');
                fullscreenIcon.classList.add('fa-compress');
            } else {
                document.exitFullscreen();
                fullscreenIcon.classList.remove('fa-compress');
                fullscreenIcon.classList.add('fa-expand');
            }
        });
        
        document.addEventListener('fullscreenchange', () => {
            if (document.fullscreenElement) {
                fullscreenIcon.classList.remove('fa-expand');
                fullscreenIcon.classList.add('fa-compress');
            } else {
                fullscreenIcon.classList.remove('fa-compress');
                fullscreenIcon.classList.add('fa-expand');
            }
        });
    }
    
    // ==================== DESKTOP SIDEBAR TOGGLE ====================
    function initDesktopSidebar() {
        const desktopSidebar = document.getElementById('desktopSidebar');
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const toggleIcon = document.getElementById('sidebarToggleIcon');
        const inputArea = document.getElementById('inputArea');
        
        if (!sidebarToggleBtn || !desktopSidebar) return;
        
        let isSidebarHidden = localStorage.getItem('sidebarHidden') === 'true';
        
        function setSidebarState(hidden) {
            if (hidden) {
                // Sembunyikan sidebar dengan width 0 dan overflow hidden
                desktopSidebar.style.width = '0';
                desktopSidebar.style.minWidth = '0';
                desktopSidebar.style.overflow = 'hidden';
                desktopSidebar.style.padding = '0';
                desktopSidebar.style.margin = '0';
                desktopSidebar.style.borderRight = 'none';
                toggleIcon.classList.remove('fa-bars');
                toggleIcon.classList.add('fa-arrow-right');
                localStorage.setItem('sidebarHidden', 'true');
                if (inputArea) {
                    inputArea.style.left = '0';
                }
            } else {
                // Tampilkan sidebar kembali
                desktopSidebar.style.width = '';
                desktopSidebar.style.minWidth = '';
                desktopSidebar.style.overflow = '';
                desktopSidebar.style.padding = '';
                desktopSidebar.style.margin = '';
                desktopSidebar.style.borderRight = '';
                toggleIcon.classList.remove('fa-arrow-right');
                toggleIcon.classList.add('fa-bars');
                localStorage.setItem('sidebarHidden', 'false');
                if (inputArea) {
                    inputArea.style.left = '';
                }
            }
            
            // Trigger custom event
            window.dispatchEvent(new CustomEvent('sidebarToggled', { detail: { hidden: hidden } }));
        }
        
        // Apply initial state
        setSidebarState(isSidebarHidden);
        
        sidebarToggleBtn.addEventListener('click', () => {
            isSidebarHidden = !isSidebarHidden;
            setSidebarState(isSidebarHidden);
        });
    }
    
    // ==================== MOBILE SIDEBAR DRAWER ====================
    function initMobileSidebar() {
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeMobileSidebar = document.getElementById('closeMobileSidebar');
        
        if (!mobileSidebar || !mobileMenuBtn) return;
        
        function openMobileSidebar() {
            mobileSidebar.classList.remove('-translate-x-full');
            mobileSidebarOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeMobileSidebarFunc() {
            mobileSidebar.classList.add('-translate-x-full');
            mobileSidebarOverlay.classList.add('hidden');
            document.body.style.overflow = '';
        }
        
        mobileMenuBtn.addEventListener('click', openMobileSidebar);
        if (closeMobileSidebar) closeMobileSidebar.addEventListener('click', closeMobileSidebarFunc);
        if (mobileSidebarOverlay) mobileSidebarOverlay.addEventListener('click', closeMobileSidebarFunc);
    }
    
    // ==================== RESIZE HANDLER ====================
    function initResizeHandler() {
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                const overlay = document.getElementById('mobileSidebarOverlay');
                const mobileSidebar = document.getElementById('mobileSidebar');
                if (overlay) overlay.classList.add('hidden');
                if (mobileSidebar) mobileSidebar.classList.add('-translate-x-full');
                document.body.style.overflow = '';
            }
        });
    }
    
    // Initialize all when DOM ready
    document.addEventListener('DOMContentLoaded', () => {
        initTheme();
        initFullscreen();
        initDesktopSidebar();
        initMobileSidebar();
        initResizeHandler();
    });
</script>