@extends('layouts.app')

@section('title', 'Code Sandbox - Sitri')

@section('content')
<style>
    /* VS Code Style Overrides */
    .monaco-editor-container {
        width: 100%;
        height: 100%;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb {
        background: #c4b5fd;
        border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #a78bfa;
    }
    
    .dark ::-webkit-scrollbar-track {
        background: #1a1a2e;
    }
    .dark ::-webkit-scrollbar-thumb {
        background: #8b5cf6;
    }
    
    /* File tree styles */
    .file-tree-item {
        transition: all 0.1s ease;
    }
    
    /* Tab styles */
    .editor-tab {
        transition: all 0.1s ease;
        position: relative;
    }
    .editor-tab.dirty::before {
        content: '●';
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        color: #dc2626;
    }
    
    /* Terminal styles */
    .terminal-line {
        font-family: 'Consolas', 'Monaco', monospace;
        font-size: 12px;
        line-height: 1.5;
        white-space: pre-wrap;
    }
    
    /* Activity bar styles */
    .activity-bar-item {
        transition: all 0.1s ease;
        position: relative;
    }
    
    /* Badge notifications */
    .badge-notification {
        position: absolute;
        top: 4px;
        right: 8px;
        background-color: #dc2626;
        color: white;
        font-size: 9px;
        padding: 0px 4px;
        border-radius: 10px;
        min-width: 16px;
        text-align: center;
    }
    
    /* Sidebar collapse animation */
    .sidebar-panel {
        transition: width 0.3s ease, min-width 0.3s ease;
        overflow-x: hidden;
        overflow-y: auto;
    }
    
    /* Sidebar collapsed state */
    .sidebar-collapsed {
        width: 0 !important;
        min-width: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        border-right: none !important;
    }
    
    /* Premium badge */
    .premium-badge {
        background: linear-gradient(135deg, #8b5cf6, #d946ef);
    }
    
    /* Animation */
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-in {
        animation: slideIn 0.2s ease;
    }
    
    /* Notification */
    .notification-toast {
        position: fixed;
        bottom: 60px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideIn 0.3s ease;
    }
    
    /* Hide scrollbar when collapsed */
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    
    /* Premium Upsell Banner */
    .upsell-banner {
        background: linear-gradient(135deg, #1e1e2e, #2d2d4a);
        border: 1px solid #8b5cf6;
    }
    .dark .upsell-banner {
        background: linear-gradient(135deg, #0f0f1a, #1a1a2e);
    }
</style>

<div class="h-screen flex flex-col bg-gray-50 dark:bg-gray-950 overflow-hidden">
    
    <!-- Header -->
    <div class="bg-white dark:bg-gray-950 border-b border-gray-200 dark:border-purple-900/30 px-3 py-1 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-1">
                <div class="w-6 h-6 gradient-sitri rounded-lg flex items-center justify-center">
                    <i class="fas fa-code text-white text-xs"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 ml-1">Sitri Code</span>
                <span class="text-xs premium-badge text-white px-1.5 py-0.5 rounded-full ml-2">Premium</span>
            </div>
            <div class="h-4 w-px bg-gray-200 dark:border-purple-900/30 mx-2"></div>
            <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">File</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">Edit</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">Selection</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">View</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">Go</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">Run</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">Terminal</span>
                <span class="hover:text-purple-600 dark:hover:text-purple-400 cursor-pointer px-1">Help</span>
            </div>
        </div>
        <div class="flex items-center gap-1">
            <!-- Credits Display -->
            <div class="flex items-center gap-2 bg-gray-100 dark:bg-gray-800 rounded-lg px-2 py-0.5 mr-2">
                <i class="fas fa-coins text-yellow-500 text-xs"></i>
                <span class="text-xs font-semibold text-gray-800 dark:text-white" id="codeCreditsDisplay">10</span>
                <span class="text-xs text-gray-500">credits</span>
                <button id="buyCreditsBtn" class="text-xs premium-badge text-white px-1.5 py-0.5 rounded ml-1 hover:opacity-90">+ Buy</button>
            </div>
            <div class="text-xs text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30 px-2 py-0.5 rounded border border-purple-200 dark:border-purple-500/30">Sitri Cloud</div>
            <div class="w-6 h-6 bg-gray-100 dark:bg-gray-800 rounded flex items-center justify-center cursor-pointer hover:bg-gray-200 dark:hover:bg-purple-900/30 transition">
                <i class="fas fa-window-minimize text-gray-600 dark:text-gray-400 text-xs"></i>
            </div>
            <div class="w-6 h-6 bg-gray-100 dark:bg-gray-800 rounded flex items-center justify-center cursor-pointer hover:bg-gray-200 dark:hover:bg-purple-900/30 transition">
                <i class="fas fa-window-maximize text-gray-600 dark:text-gray-400 text-xs"></i>
            </div>
            <div class="w-6 h-6 bg-gray-100 dark:bg-gray-800 rounded flex items-center justify-center cursor-pointer hover:bg-red-100 dark:hover:bg-red-900/30 transition">
                <i class="fas fa-times text-gray-600 dark:text-gray-400 text-xs"></i>
            </div>
        </div>
    </div>
    
    <!-- Main VS Code Layout -->
    <div class="flex flex-1 overflow-hidden">
        
        <!-- Activity Bar -->
        <div class="activity-bar w-12 bg-gray-50 dark:bg-gray-900 flex flex-col items-center py-2 gap-1 border-r border-gray-200 dark:border-purple-900/30">
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer active mb-2 hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="explorer">
                <i class="fas fa-folder-open text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="search-global">
                <i class="fas fa-search text-gray-500 dark:text-gray-500 text-xl"></i>
            </div>
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="source-control">
                <i class="fas fa-code-branch text-gray-500 dark:text-gray-500 text-xl"></i>
                <span class="badge-notification">3</span>
            </div>
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="debug">
                <i class="fas fa-bug text-gray-500 dark:text-gray-500 text-xl"></i>
            </div>
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="extensions">
                <i class="fas fa-puzzle-piece text-gray-500 dark:text-gray-500 text-xl"></i>
            </div>
            <div class="flex-1"></div>
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="settings">
                <i class="fas fa-cog text-gray-500 dark:text-gray-500 text-xl"></i>
            </div>
            <div class="activity-bar-item w-10 h-10 rounded-lg flex items-center justify-center cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/20" data-view="account">
                <i class="fas fa-user-circle text-gray-500 dark:text-gray-500 text-xl"></i>
            </div>
        </div>
        
        <!-- Sidebar Panel -->
        <div id="sidebarPanel" class="sidebar-panel w-80 bg-white dark:bg-gray-950 border-r border-gray-200 dark:border-purple-900/30 flex flex-col transition-all duration-300">
            
            <!-- Header Sidebar dengan tombol collapse -->
            <div class="flex items-center justify-between px-3 py-2 border-b border-gray-200 dark:border-purple-900/30 flex-shrink-0">
                <div class="flex items-center gap-2">
                    <button id="collapseSidebarBtn" class="text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 transition">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                    <span class="text-xs font-semibold text-purple-600 dark:text-purple-400">EXPLORER</span>
                </div>
                <div class="flex gap-1">
                    <button id="newFileBtn" class="text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 text-xs w-5 h-5 flex items-center justify-center rounded" title="New File">
                        <i class="fas fa-file"></i>
                    </button>
                    <button id="refreshExplorerBtn" class="text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 text-xs w-5 h-5 flex items-center justify-center rounded" title="Refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
            
            <!-- EXPLORER VIEW (File Tree) -->
            <div id="explorerView" class="flex-1 overflow-y-auto custom-scroll">
                <div class="px-2 py-2">
                    <div class="file-tree-item flex items-center gap-1 px-2 py-1 text-gray-600 dark:text-gray-400 text-xs cursor-pointer rounded hover:bg-gray-100 dark:hover:bg-purple-900/20">
                        <i class="fas fa-folder-open text-purple-500 dark:text-purple-400 w-4"></i>
                        <span class="flex-1 font-medium">WORKSPACE</span>
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </div>
                    <div id="workspaceFiles" class="pl-4 mt-1"></div>
                </div>
                
                <!-- Outline Section -->
                <div class="mt-4 px-3 py-2 border-t border-gray-200 dark:border-purple-900/30">
                    <div class="text-xs font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wider mb-2">OUTLINE</div>
                    <div id="outlineContent" class="text-xs space-y-1">
                        <div class="flex items-center gap-1 text-gray-500 dark:text-gray-500">
                            <i class="fas fa-cube w-4"></i>
                            <span>No symbols found</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Premium Upsell Banner -->
            <div class="m-3 p-3 upsell-banner rounded-lg border border-purple-500/30">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-crown text-yellow-500 text-sm"></i>
                    <span class="text-xs font-semibold text-purple-400">Premium Features</span>
                </div>
                <p class="text-xs text-gray-400 mb-2">✓ Unlimited code execution<br>✓ AI Code Assistant<br>✓ Cloud Storage<br>✓ Priority Support</p>
                <button id="upgradePremiumBtn" class="w-full premium-badge text-white text-xs py-1 rounded hover:opacity-90 transition">
                    Upgrade to Premium
                </button>
            </div>
        </div>
        
        <!-- Main Editor Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Tabs Bar -->
            <div id="tabsBar" class="tabs-bar bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-purple-900/30 flex items-center overflow-x-auto no-scrollbar"></div>
            
            <!-- Editor Container -->
            <div id="splitEditorContainer" class="flex-1 overflow-hidden">
                <div id="editorContainer1" class="editor-container w-full h-full"></div>
            </div>
            
            <!-- Panel Resizer -->
            <div id="panelResizer" class="h-1 bg-gray-200 dark:bg-purple-900/30 cursor-ns-resize hover:bg-purple-500 transition"></div>
            
            <!-- Terminal Panel -->
            <div id="terminalPanel" class="h-64 bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-purple-900/30 flex flex-col">
                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-1.5 flex items-center justify-between border-b border-gray-200 dark:border-purple-900/30">
                    <div class="flex items-center gap-1">
                        <button class="terminal-tab active text-xs text-purple-600 dark:text-purple-400 px-2 py-0.5 rounded" data-terminal="terminal">
                            <i class="fas fa-terminal mr-1"></i>TERMINAL
                        </button>
                        <button class="terminal-tab text-xs text-gray-500 dark:text-gray-500 px-2 py-0.5 rounded" data-terminal="output">
                            <i class="fas fa-window-maximize mr-1"></i>OUTPUT
                        </button>
                        <button class="terminal-tab text-xs text-gray-500 dark:text-gray-500 px-2 py-0.5 rounded" data-terminal="problems">
                            <i class="fas fa-exclamation-triangle mr-1"></i>PROBLEMS
                        </button>
                    </div>
                    <div class="flex gap-2">
                        <button id="clearTerminalBtn" class="text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 text-xs" title="Clear">
                            <i class="fas fa-eraser"></i>
                        </button>
                        <button id="closeTerminalBtn" class="text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 text-xs" title="Close Panel">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <div id="terminalContent" class="flex-1 overflow-y-auto p-2 font-mono text-xs custom-scroll bg-gray-50 dark:bg-gray-950">
                    <div class="terminal-line text-purple-600 dark:text-purple-400">$ Welcome to Sitri Code Sandbox (Premium)</div>
                    <div class="terminal-line text-gray-500 dark:text-gray-400">$ Each code execution costs 1 credit</div>
                    <div class="terminal-line text-gray-500 dark:text-gray-400">$ Type your code and click Run (F5)</div>
                    <div class="terminal-line text-gray-400 dark:text-gray-500 mt-2">➜ Ready</div>
                </div>
                
                <div id="outputTerminalContent" class="flex-1 overflow-y-auto p-2 font-mono text-xs hidden custom-scroll bg-gray-50 dark:bg-gray-950">
                    <div class="text-gray-500 dark:text-gray-400">Output will appear here after running code...</div>
                </div>
                
                <div id="problemsTerminalContent" class="flex-1 overflow-y-auto p-2 font-mono text-xs hidden custom-scroll bg-gray-50 dark:bg-gray-950">
                    <div class="text-green-600 dark:text-green-400">✓ No problems detected</div>
                </div>
            </div>
        </div>
        
        <!-- Right Panel -->
        <div class="right-panel w-12 bg-gray-50 dark:bg-gray-900 border-l border-gray-200 dark:border-purple-900/30 flex flex-col items-center py-2">
            <div class="w-8 h-8 rounded flex items-center justify-center cursor-pointer hover:bg-gray-200 dark:hover:bg-purple-900/30">
                <i class="fas fa-th-large text-gray-500 dark:text-gray-500 text-sm"></i>
            </div>
            <div class="w-8 h-8 rounded flex items-center justify-center cursor-pointer hover:bg-gray-200 dark:hover:bg-purple-900/30">
                <i class="fas fa-outdent text-gray-500 dark:text-gray-500 text-sm"></i>
            </div>
        </div>
    </div>
    
    <!-- Status Bar -->
    <div class="status-bar gradient-sitri text-white text-xs px-3 py-1 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <span id="statusLanguage" class="cursor-pointer hover:bg-white/20 px-1 py-0.5 rounded">🐍 Python</span>
            <span id="statusCursor" class="cursor-pointer hover:bg-white/20 px-1 py-0.5 rounded">Ln 1, Col 1</span>
            <span id="statusEncoding" class="cursor-pointer hover:bg-white/20 px-1 py-0.5 rounded">UTF-8</span>
            <span id="statusErrors" class="cursor-pointer hover:bg-white/20 px-1 py-0.5 rounded">
                <i class="fas fa-check-circle mr-1"></i>0
            </span>
        </div>
        <div class="flex items-center gap-4">
            <span id="statusGit" class="cursor-pointer hover:bg-white/20 px-1 py-0.5 rounded">
                <i class="fas fa-code-branch mr-1"></i>main
            </span>
        </div>
    </div>
</div>

<!-- Buy Credits Modal -->
<div id="buyCreditsModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-md mx-4 border border-gray-200 dark:border-purple-900/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Buy Credits</h3>
            <button id="closeBuyCreditsBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6 space-y-3">
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="20" data-price="2.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">20 Credits</p><p class="text-xs text-gray-500">~20 code executions</p></div>
                <div class="text-right"><p class="font-bold text-purple-600 dark:text-purple-400">$2.99</p><p class="text-xs text-gray-500">$0.15/credit</p></div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="50" data-price="5.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">50 Credits</p><p class="text-xs text-gray-500">~50 code executions</p></div>
                <div class="text-right"><p class="font-bold text-purple-600 dark:text-purple-400">$5.99</p><p class="text-xs text-gray-500">$0.12/credit</p></div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="100" data-price="9.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">100 Credits</p><p class="text-xs text-gray-500">~100 code executions</p></div>
                <div class="text-right"><p class="font-bold text-purple-600 dark:text-purple-400">$9.99</p><p class="text-xs text-gray-500">$0.10/credit</p></div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="250" data-price="19.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">250 Credits</p><p class="text-xs text-gray-500">~250 code executions</p></div>
                <div class="text-right"><p class="font-bold text-purple-600 dark:text-purple-400">$19.99</p><p class="text-xs text-gray-500">$0.08/credit</p></div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30">
            <button id="confirmBuyCreditsBtn" class="w-full gradient-sitri text-white py-2 rounded-lg font-medium hover:opacity-90 transition">Buy Now</button>
        </div>
    </div>
</div>

<!-- Command Palette -->
<div id="commandPalette" class="command-palette fixed top-20 left-1/2 transform -translate-x-1/2 w-[500px] bg-white dark:bg-gray-900 border border-gray-200 dark:border-purple-500/30 rounded-lg shadow-xl z-50 hidden">
    <input type="text" id="commandInput" placeholder="Type a command" class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-gray-200 border-b border-gray-200 dark:border-purple-900/30 rounded-t-lg focus:outline-none">
    <div id="commandList" class="max-h-80 overflow-y-auto">
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Save File (Ctrl+S)</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Run Code (F5) - 1 credit</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> New File</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Search in Files (Ctrl+Shift+F)</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Find in File (Ctrl+F)</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Toggle Terminal (Ctrl+`)</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Format Document</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Go to Line (Ctrl+G)</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Buy Credits</div>
        <div class="command-item px-4 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-purple-50 dark:hover:bg-purple-900/30">> Upgrade to Premium</div>
    </div>
</div>

<!-- Monaco Editor CDN -->
<link rel="stylesheet" data-name="vs/editor/editor.main" href="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/editor/editor.main.min.css">
<script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/loader.js"></script>

@push('scripts')
<script>
    // ==================== PREMIUM CREDIT SYSTEM ====================
    let codeCredits = 10; // Free credits for new user
    let selectedPackage = null;
    
    function loadCredits() {
        const saved = localStorage.getItem('sitri_code_credits');
        if (saved) codeCredits = parseInt(saved);
        updateCreditsDisplay();
    }
    
    function saveCredits() {
        localStorage.setItem('sitri_code_credits', codeCredits);
    }
    
    function updateCreditsDisplay() {
        document.getElementById('codeCreditsDisplay').textContent = codeCredits;
    }
    
    function useCredit() {
        if (codeCredits <= 0) {
            showNotification('Insufficient credits! Please buy more credits.', 'warning');
            showBuyCreditsModal();
            return false;
        }
        codeCredits--;
        saveCredits();
        updateCreditsDisplay();
        return true;
    }
    
    function showBuyCreditsModal() {
        const modal = document.getElementById('buyCreditsModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function buyCredits(credits, price) {
        if (confirm(`Purchase ${credits} credits for $${price}? (Demo - no actual charge)`)) {
            codeCredits += credits;
            saveCredits();
            updateCreditsDisplay();
            alert(`Successfully purchased ${credits} credits! Your total credits: ${codeCredits}`);
            closeBuyCreditsModal();
        }
    }
    
    function closeBuyCreditsModal() {
        const modal = document.getElementById('buyCreditsModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        selectedPackage = null;
        document.querySelectorAll('.credit-option').forEach(o => o.classList.remove('border-purple-500'));
    }
    
    // ==================== FILE SYSTEM ====================
    let files = [
        { id: '1', name: 'main.py', path: '/main.py', language: 'python', content: `# Welcome to Sitri Code Sandbox (Premium)
# Each code execution costs 1 credit

def greet(name: str) -> str:
    return f"Hello, {name}!"

def calculate_sum(numbers: list) -> int:
    return sum(numbers)

if __name__ == "__main__":
    print(greet("Sitri"))
    numbers = [1, 2, 3, 4, 5]
    print(f"Sum: {calculate_sum(numbers)}")` },
        { id: '2', name: 'utils.py', path: '/utils.py', language: 'python', content: `# Utility functions
import json

def format_json(data: dict) -> str:
    return json.dumps(data, indent=2)

def chunk_list(lst, chunk_size):
    return [lst[i:i + chunk_size] for i in range(0, len(lst), chunk_size)]` },
        { id: '3', name: 'data.json', path: '/data.json', language: 'json', content: `{
    "name": "Sitri",
    "version": "2.0.0",
    "features": ["Code Editor", "Multi-language", "Premium Features"]
}` }
    ];
    
    let openTabs = [{ id: '1', name: 'main.py', language: 'python', content: files[0].content, isDirty: false }];
    let activeTabId = '1';
    let editor = null;
    let currentTerminalTab = 'terminal';
    let isSidebarCollapsed = false;
    
    // DOM Elements
    const fileTreeEl = document.getElementById('workspaceFiles');
    const tabsBar = document.getElementById('tabsBar');
    const terminalContent = document.getElementById('terminalContent');
    const outputTerminalContent = document.getElementById('outputTerminalContent');
    const problemsTerminalContent = document.getElementById('problemsTerminalContent');
    const sidebarPanel = document.getElementById('sidebarPanel');
    const collapseSidebarBtn = document.getElementById('collapseSidebarBtn');
    const panelResizer = document.getElementById('panelResizer');
    const terminalPanel = document.getElementById('terminalPanel');
    const commandPalette = document.getElementById('commandPalette');
    const globalSearchInput = document.getElementById('globalSearchInput');
    const globalSearchResults = document.getElementById('globalSearchResults');
    const matchCaseCheckbox = document.getElementById('matchCase');
    const matchWholeWordCheckbox = document.getElementById('matchWholeWord');
    const useRegexCheckbox = document.getElementById('useRegex');
    
    // ==================== SIDEBAR COLLAPSE ====================
    function toggleSidebar() {
        isSidebarCollapsed = !isSidebarCollapsed;
        if (isSidebarCollapsed) {
            sidebarPanel.classList.add('sidebar-collapsed');
            if (collapseSidebarBtn) collapseSidebarBtn.innerHTML = '<i class="fas fa-chevron-right text-xs"></i>';
        } else {
            sidebarPanel.classList.remove('sidebar-collapsed');
            if (collapseSidebarBtn) collapseSidebarBtn.innerHTML = '<i class="fas fa-chevron-left text-xs"></i>';
        }
    }
    if (collapseSidebarBtn) collapseSidebarBtn.addEventListener('click', toggleSidebar);
    
    // ==================== MONACO EDITOR INIT ====================
    require.config({ paths: { vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs' } });
    
    require(['vs/editor/editor.main'], function() {
        const isDark = document.documentElement.classList.contains('dark');
        
        editor = monaco.editor.create(document.getElementById('editorContainer1'), {
            value: openTabs.find(t => t.id === activeTabId)?.content || '',
            language: openTabs.find(t => t.id === activeTabId)?.language || 'python',
            theme: isDark ? 'vs-dark' : 'vs',
            automaticLayout: true,
            fontSize: 13,
            fontFamily: 'Consolas, "Courier New", monospace',
            minimap: { enabled: true },
            scrollBeyondLastLine: false,
            tabSize: 4,
            lineNumbers: 'on',
            folding: true,
            bracketPairColorization: { enabled: true },
            suggestOnTriggerCharacters: true,
            quickSuggestions: true
        });
        
        editor.onDidChangeCursorPosition((e) => {
            document.getElementById('statusCursor').textContent = `Ln ${e.position.lineNumber}, Col ${e.position.column}`;
        });
        
        editor.onDidChangeModelContent(() => {
            const currentTab = openTabs.find(t => t.id === activeTabId);
            if (currentTab) {
                currentTab.content = editor.getValue();
                currentTab.isDirty = true;
                updateTabDirtyIndicator(activeTabId);
                updateStatusBar();
            }
        });
        
        editor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyF, () => editor.getAction('actions.find').run());
        editor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyH, () => editor.getAction('actions.replace').run());
        
        showNotification('Editor ready! Premium features activated.', 'success');
    });
    
    // Theme observer
    const themeObserver = new MutationObserver(() => {
        if (editor) monaco.editor.setTheme(document.documentElement.classList.contains('dark') ? 'vs-dark' : 'vs');
    });
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    
    // ==================== FILE TREE RENDER ====================
    function renderFileTree() {
        if (!fileTreeEl) return;
        fileTreeEl.innerHTML = files.map(file => `
            <div class="file-tree-item flex items-center justify-between px-2 py-1 rounded cursor-pointer group ${activeTabId === file.id ? 'active bg-purple-50 dark:bg-purple-900/30' : ''}" onclick="window.openFile('${file.id}')">
                <div class="flex items-center gap-1">
                    <i class="fas ${getFileIcon(file.language)} text-purple-500 dark:text-purple-400 text-xs w-4"></i>
                    <span class="text-xs ${activeTabId === file.id ? 'text-purple-600 dark:text-purple-400 font-medium' : 'text-gray-600 dark:text-gray-400'}">${escapeHtml(file.name)}</span>
                    ${file.isDirty ? '<span class="text-yellow-500 text-xs ml-1">●</span>' : ''}
                </div>
                <button onclick="window.deleteFile('${file.id}'); event.stopPropagation();" class="opacity-0 group-hover:opacity-100 text-gray-500 hover:text-red-500 text-xs w-4 h-4 flex items-center justify-center rounded"><i class="fas fa-times"></i></button>
            </div>
        `).join('');
    }
    
    function getFileIcon(language) {
        const icons = { python: 'fa-python', javascript: 'fa-js', php: 'fa-php', json: 'fa-code', html: 'fa-html5', css: 'fa-css3' };
        return icons[language] || 'fa-file-code';
    }
    
    // ==================== TABS RENDER ====================
    function renderTabs() {
        if (!tabsBar) return;
        tabsBar.innerHTML = openTabs.map(tab => `
            <div class="editor-tab flex items-center gap-1 px-3 py-1.5 text-xs border-r border-gray-200 dark:border-purple-900/30 cursor-pointer ${activeTabId === tab.id ? 'active bg-white dark:bg-gray-950 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'} ${tab.isDirty ? 'dirty' : ''}" onclick="window.switchTab('${tab.id}')">
                <i class="fas ${getFileIcon(tab.language)} text-purple-500 dark:text-purple-400 text-xs"></i>
                <span>${escapeHtml(tab.name)}</span>
                <button onclick="window.closeTab('${tab.id}'); event.stopPropagation();" class="ml-1 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 w-4 h-4 flex items-center justify-center"><i class="fas fa-times text-xs"></i></button>
            </div>
        `).join('');
        tabsBar.innerHTML += `<button onclick="createNewFile()" class="editor-tab flex items-center justify-center w-8 h-full text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-gray-100 dark:hover:bg-gray-800"><i class="fas fa-plus text-xs"></i></button>`;
    }
    
    function updateTabDirtyIndicator(tabId) { renderTabs(); renderFileTree(); }
    
    // ==================== FILE OPERATIONS ====================
    window.openFile = (fileId) => {
        const file = files.find(f => f.id === fileId);
        if (!file) return;
        const existingTab = openTabs.find(t => t.id === fileId);
        if (existingTab) {
            activeTabId = fileId;
            if (editor) { editor.setValue(existingTab.content); editor.updateOptions({ language: existingTab.language }); }
            renderTabs(); renderFileTree(); updateStatusBar();
            return;
        }
        openTabs.push({ id: file.id, name: file.name, language: file.language, content: file.content, isDirty: false });
        activeTabId = file.id;
        if (editor) { editor.setValue(file.content); editor.updateOptions({ language: file.language }); }
        renderTabs(); renderFileTree(); updateStatusBar();
        addTerminalMessage(`Opened ${file.name}`, 'text-green-600 dark:text-green-400');
    };
    
    window.switchTab = (tabId) => {
        const tab = openTabs.find(t => t.id === tabId);
        if (!tab) return;
        activeTabId = tabId;
        if (editor) { editor.setValue(tab.content); editor.updateOptions({ language: tab.language }); }
        renderTabs(); renderFileTree(); updateStatusBar();
    };
    
    window.closeTab = (tabId) => {
        const index = openTabs.findIndex(t => t.id === tabId);
        if (index === -1) return;
        const tab = openTabs[index];
        if (tab.isDirty && !confirm(`Save changes to ${tab.name}?`)) return;
        openTabs.splice(index, 1);
        if (openTabs.length === 0) {
            openTabs.push({ id: 'default', name: 'untitled.py', language: 'python', content: '# New file\n\nprint("Hello, World!")', isDirty: false });
            activeTabId = 'default';
        } else if (activeTabId === tabId) { activeTabId = openTabs[0].id; }
        const newActiveTab = openTabs.find(t => t.id === activeTabId);
        if (editor && newActiveTab) { editor.setValue(newActiveTab.content); editor.updateOptions({ language: newActiveTab.language }); }
        renderTabs(); renderFileTree(); updateStatusBar();
        addTerminalMessage(`Closed ${tab.name}`, 'text-yellow-600 dark:text-yellow-400');
    };
    
    function saveCurrentFile() {
        const currentTab = openTabs.find(t => t.id === activeTabId);
        if (!currentTab) return;
        currentTab.content = editor.getValue();
        currentTab.isDirty = false;
        const fileIndex = files.findIndex(f => f.id === currentTab.id);
        if (fileIndex !== -1) files[fileIndex].content = currentTab.content;
        renderTabs(); renderFileTree();
        addTerminalMessage(`✓ Saved ${currentTab.name}`, 'text-green-600 dark:text-green-400');
        updateStatusBar();
        showNotification(`Saved ${currentTab.name}`, 'success');
    }
    
    function createNewFile() {
        const fileName = prompt('File name (e.g., script.py):', 'new_file.py');
        if (!fileName) return;
        const extension = fileName.split('.').pop();
        let language = 'python', content = '# New file\n\nprint("Hello, World!")';
        const langMap = { py: 'python', js: 'javascript', php: 'php', json: 'json', html: 'html', css: 'css' };
        language = langMap[extension] || 'python';
        const newId = Date.now().toString();
        files.push({ id: newId, name: fileName, path: `/${fileName}`, language: language, content: content });
        openTabs.push({ id: newId, name: fileName, language: language, content: content, isDirty: false });
        activeTabId = newId;
        if (editor) { editor.setValue(content); editor.updateOptions({ language: language }); }
        renderFileTree(); renderTabs();
        addTerminalMessage(`✓ Created ${fileName}`, 'text-green-600 dark:text-green-400');
        showNotification(`Created ${fileName}`, 'success');
    }
    
    window.deleteFile = (fileId) => {
        if (files.length === 1) { showNotification('Cannot delete the last file', 'warning'); return; }
        if (confirm('Delete this file permanently?')) {
            const fileIndex = files.findIndex(f => f.id === fileId);
            if (fileIndex !== -1) {
                files.splice(fileIndex, 1);
                window.closeTab(fileId);
                renderFileTree();
                addTerminalMessage(`✓ Deleted file`, 'text-yellow-600 dark:text-yellow-400');
                showNotification('File deleted', 'info');
            }
        }
    };
    
    // ==================== TERMINAL ====================
    function addTerminalMessage(message, color = 'text-gray-600 dark:text-gray-300') {
        const terminal = document.getElementById('terminalContent');
        if (terminal) {
            const line = document.createElement('div');
            line.className = `terminal-line ${color}`;
            line.innerHTML = `$ ${message}`;
            terminal.appendChild(line);
            terminal.scrollTop = terminal.scrollHeight;
        }
    }
    
    function clearTerminal() {
        const terminal = document.getElementById('terminalContent');
        if (terminal) terminal.innerHTML = '<div class="terminal-line text-purple-600 dark:text-purple-400">$ Terminal cleared</div><div class="terminal-line text-gray-400 dark:text-gray-500">➜ Ready</div>';
    }
    
    function runCode() {
        const currentTab = openTabs.find(t => t.id === activeTabId);
        if (!currentTab) return;
        
        // Check credits
        if (!useCredit()) {
            addTerminalMessage('Insufficient credits! Please buy more credits to run code.', 'text-red-600 dark:text-red-400');
            showBuyCreditsModal();
            return;
        }
        
        addTerminalMessage(`Running ${currentTab.name}... (1 credit used)`, 'text-yellow-600 dark:text-yellow-400');
        addTerminalMessage(`Language: ${currentTab.language}`, 'text-purple-600 dark:text-purple-400');
        addTerminalMessage(`Remaining credits: ${codeCredits}`, 'text-blue-600 dark:text-blue-400');
        saveCurrentFile();
        
        setTimeout(() => {
            addTerminalMessage(`✓ Execution completed`, 'text-green-600 dark:text-green-400');
            addTerminalMessage('➜ Ready', 'text-gray-400 dark:text-gray-500');
            showNotification('Code executed successfully! -1 credit', 'success');
        }, 500);
    }
    
    function formatDocument() {
        let code = editor.getValue();
        code = code.replace(/\t/g, '    ');
        editor.setValue(code);
        showNotification('Document formatted', 'success');
    }
    
    function goToLine() {
        const line = prompt('Go to line number:', '1');
        if (line) { const lineNum = parseInt(line); editor.revealLineInCenter(lineNum); editor.setPosition({ lineNumber: lineNum, column: 1 }); editor.focus(); }
    }
    
    // ==================== UI FUNCTIONS ====================
    function switchTerminalTab(tab) {
        currentTerminalTab = tab;
        document.querySelectorAll('.terminal-tab').forEach(t => { t.classList.remove('active'); t.classList.add('text-gray-500'); });
        const activeBtn = document.querySelector(`.terminal-tab[data-terminal="${tab}"]`);
        if (activeBtn) { activeBtn.classList.add('active'); activeBtn.classList.remove('text-gray-500'); activeBtn.classList.add('text-purple-600', 'dark:text-purple-400'); }
        terminalContent.classList.add('hidden'); outputTerminalContent.classList.add('hidden'); problemsTerminalContent.classList.add('hidden');
        if (tab === 'terminal') terminalContent.classList.remove('hidden');
        else if (tab === 'output') outputTerminalContent.classList.remove('hidden');
        else if (tab === 'problems') problemsTerminalContent.classList.remove('hidden');
    }
    
    function updateStatusBar() {
        const currentTab = openTabs.find(t => t.id === activeTabId);
        if (currentTab) {
            const langMap = { python: '🐍 Python', javascript: '📜 JS', php: '🐘 PHP', json: '{} JSON' };
            document.getElementById('statusLanguage').innerHTML = langMap[currentTab.language] || '📝 Text';
        }
    }
    
    function showSearch() { editor.getAction('actions.find').run(); }
    function showReplace() { editor.getAction('actions.replace').run(); }
    
    function openCommandPalette() {
        commandPalette.classList.remove('hidden');
        document.getElementById('commandInput')?.focus();
    }
    
    function showNotification(message, type = 'info') {
        const colors = { info: '#8b5cf6', success: '#22c55e', warning: '#f59e0b', error: '#ef4444' };
        const toast = document.createElement('div');
        toast.className = `notification-toast bg-white dark:bg-gray-900 border-l-4 shadow-lg animate-slide-in`;
        toast.style.borderLeftColor = colors[type];
        toast.innerHTML = `<i class="fas ${type === 'info' ? 'fa-info-circle' : type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}" style="color: ${colors[type]}"></i><span class="text-sm text-gray-800 dark:text-gray-200">${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // ==================== EVENT LISTENERS ====================
    document.querySelectorAll('.activity-bar-item').forEach(item => {
        item.addEventListener('click', () => {
            const view = item.dataset.view;
            document.querySelectorAll('.activity-bar-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            const views = ['explorer', 'search-global', 'source-control', 'debug', 'extensions', 'docker', 'database', 'settings', 'account'];
            views.forEach(v => { const el = document.getElementById(`${v}View`); if (el) el.classList.add('hidden'); });
            const activeView = document.getElementById(`${view}View`);
            if (activeView) activeView.classList.remove('hidden');
            if (view === 'explorer' && isSidebarCollapsed) toggleSidebar();
            if (view === 'search-global') setTimeout(() => globalSearchInput?.focus(), 100);
        });
    });
    
    document.querySelectorAll('.terminal-tab').forEach(tab => { tab.addEventListener('click', () => switchTerminalTab(tab.dataset.terminal)); });
    document.getElementById('newFileBtn')?.addEventListener('click', createNewFile);
    document.getElementById('clearTerminalBtn')?.addEventListener('click', clearTerminal);
    document.getElementById('closeTerminalBtn')?.addEventListener('click', () => terminalPanel.style.height = '30px');
    document.getElementById('refreshExplorerBtn')?.addEventListener('click', () => renderFileTree());
    document.getElementById('applySettingsBtn')?.addEventListener('click', () => {
        const fontSize = document.getElementById('fontSizeSetting')?.value;
        if (fontSize && editor) editor.updateOptions({ fontSize: parseInt(fontSize) });
        showNotification('Settings applied', 'success');
    });
    
    // Premium buttons
    document.getElementById('buyCreditsBtn')?.addEventListener('click', showBuyCreditsModal);
    document.getElementById('upgradePremiumBtn')?.addEventListener('click', () => alert('Upgrade to Premium - Unlimited everything! (Demo)'));
    document.getElementById('closeBuyCreditsBtn')?.addEventListener('click', closeBuyCreditsModal);
    document.getElementById('confirmBuyCreditsBtn')?.addEventListener('click', () => {
        if (selectedPackage) buyCredits(selectedPackage.credits, selectedPackage.price);
        else alert('Please select a credit package');
    });
    
    // Credit package selection
    document.querySelectorAll('.credit-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.credit-option').forEach(o => o.classList.remove('border-purple-500'));
            option.classList.add('border-purple-500');
            selectedPackage = { credits: parseInt(option.dataset.credits), price: parseFloat(option.dataset.price) };
        });
    });
    
    // Panel resizer
    let isResizing = false;
    if (panelResizer) panelResizer.addEventListener('mousedown', () => { isResizing = true; document.body.style.cursor = 'ns-resize'; });
    document.addEventListener('mousemove', (e) => {
        if (isResizing) {
            const newHeight = window.innerHeight - e.clientY;
            if (newHeight > 100 && newHeight < window.innerHeight - 100) terminalPanel.style.height = newHeight + 'px';
        }
    });
    document.addEventListener('mouseup', () => { isResizing = false; document.body.style.cursor = ''; });
    
    // Command Palette
    document.getElementById('commandInput')?.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.command-item').forEach(cmd => { cmd.style.display = cmd.textContent.toLowerCase().includes(query) ? 'block' : 'none'; });
    });
    document.querySelectorAll('.command-item').forEach(cmd => {
        cmd.addEventListener('click', () => {
            const text = cmd.textContent;
            if (text.includes('Save File')) saveCurrentFile();
            else if (text.includes('Run Code')) runCode();
            else if (text.includes('New File')) createNewFile();
            else if (text.includes('Search in Files')) { document.querySelector('[data-view="search-global"]')?.click(); globalSearchInput?.focus(); }
            else if (text.includes('Find in File')) showSearch();
            else if (text.includes('Replace in File')) showReplace();
            else if (text.includes('Toggle Terminal')) terminalPanel.style.height = terminalPanel.style.height === '30px' ? '256px' : '30px';
            else if (text.includes('Format Document')) formatDocument();
            else if (text.includes('Go to Line')) goToLine();
            else if (text.includes('Toggle Sidebar')) toggleSidebar();
            else if (text.includes('Buy Credits')) showBuyCreditsModal();
            else if (text.includes('Upgrade to Premium')) alert('Upgrade to Premium - Unlimited everything! (Demo)');
            commandPalette.classList.add('hidden');
        });
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') commandPalette.classList.add('hidden');
        if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'P') { e.preventDefault(); openCommandPalette(); }
        if (e.key === 'F5') { e.preventDefault(); runCode(); }
        if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); saveCurrentFile(); }
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') { e.preventDefault(); showSearch(); }
        if ((e.ctrlKey || e.metaKey) && e.key === 'h') { e.preventDefault(); showReplace(); }
        if ((e.ctrlKey || e.metaKey) && e.key === 'g') { e.preventDefault(); goToLine(); }
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') { e.preventDefault(); toggleSidebar(); }
        if ((e.ctrlKey || e.metaKey) && e.key === '`') { e.preventDefault(); terminalPanel.style.height = terminalPanel.style.height === '30px' ? '256px' : '30px'; }
    });
    
    document.addEventListener('click', (e) => { if (!commandPalette.contains(e.target) && e.target !== document.getElementById('commandInput')) commandPalette.classList.add('hidden'); });
    
    // Initial render
    renderFileTree();
    renderTabs();
    updateStatusBar();
    loadCredits();
    
    // Expose globals
    window.openFile = window.openFile;
    window.switchTab = window.switchTab;
    window.closeTab = window.closeTab;
    window.deleteFile = window.deleteFile;
    window.runCode = runCode;
    window.saveCurrentFile = saveCurrentFile;
    window.getFileIcon = getFileIcon;
    window.escapeHtml = escapeHtml;
    window.toggleSidebar = toggleSidebar;
</script>
@endpush
@endsection