@extends('layouts.app')

@section('title', 'Settings - Sitri')

@section('content')
<style>
    .setting-section {
        transition: all 0.2s ease;
    }
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }
    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.3s;
        border-radius: 24px;
    }
    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }
    input:checked + .toggle-slider {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }
    input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }
</style>

<div class="max-w-4xl mx-auto px-4 md:px-6 py-8">
    
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Settings</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Customize your application preferences</p>
    </div>
    
    <div class="space-y-6">
        
        <!-- Appearance Settings -->
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 bg-gray-50 dark:bg-gray-950/50">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    <i class="fas fa-palette mr-2 text-purple-500"></i> Appearance
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Dark Mode</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Switch between light and dark theme</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="darkModeToggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Compact Mode</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Reduce spacing between elements</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="compactModeToggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-800 dark:text-white mb-1">Accent Color</label>
                    <div class="flex gap-3 mt-2">
                        <button class="accent-color w-8 h-8 rounded-full bg-purple-600 ring-2 ring-offset-2 ring-purple-500" data-color="purple"></button>
                        <button class="accent-color w-8 h-8 rounded-full bg-blue-600" data-color="blue"></button>
                        <button class="accent-color w-8 h-8 rounded-full bg-green-600" data-color="green"></button>
                        <button class="accent-color w-8 h-8 rounded-full bg-pink-600" data-color="pink"></button>
                        <button class="accent-color w-8 h-8 rounded-full bg-orange-600" data-color="orange"></button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Notification Settings -->
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 bg-gray-50 dark:bg-gray-950/50">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    <i class="fas fa-bell mr-2 text-purple-500"></i> Notifications
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Email Notifications</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Receive updates and news via email</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="emailNotificationsToggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Push Notifications</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Get real-time alerts in browser</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="pushNotificationsToggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Generation Complete Alerts</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Notify when AI generation is done</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="genCompleteToggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Editor Settings -->
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 bg-gray-50 dark:bg-gray-950/50">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    <i class="fas fa-code mr-2 text-purple-500"></i> Code Editor
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-800 dark:text-white mb-1">Font Size</label>
                    <input type="range" id="editorFontSize" min="10" max="24" step="1" value="13" class="w-full">
                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                        <span>10px</span>
                        <span>13px</span>
                        <span>24px</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-800 dark:text-white mb-1">Tab Size</label>
                    <select id="editorTabSize" class="w-24 px-2 py-1 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900">
                        <option value="2">2 spaces</option>
                        <option value="4" selected>4 spaces</option>
                        <option value="8">8 spaces</option>
                    </select>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Word Wrap</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Wrap long lines in editor</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="wordWrapToggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">Show Minimap</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Display code minimap on the right</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="minimapToggle" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Privacy & Security -->
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 bg-gray-50 dark:bg-gray-950/50">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    <i class="fas fa-lock mr-2 text-purple-500"></i> Privacy & Security
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <button id="changePasswordBtn" class="w-full px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    <i class="fas fa-key mr-2"></i> Change Password
                </button>
                <button id="exportDataBtn" class="w-full px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    <i class="fas fa-download mr-2"></i> Export All Data
                </button>
            </div>
        </div>
        
        <!-- Save Button -->
        <div class="flex justify-end">
            <button id="saveSettingsBtn" class="gradient-sitri px-6 py-2 rounded-xl text-white font-medium hover:opacity-90 transition shadow-md">
                <i class="fas fa-save mr-2"></i> Save All Settings
            </button>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div id="passwordModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-md mx-4 border border-gray-200 dark:border-purple-900/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Change Password</h3>
            <button id="closePasswordModalBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Password</label>
                <input type="password" id="currentPassword" class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                <input type="password" id="newPassword" class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                <input type="password" id="confirmPassword" class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900">
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30 flex justify-end gap-3">
            <button id="cancelPasswordBtn" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
            <button id="confirmPasswordBtn" class="gradient-sitri px-4 py-2 rounded-lg text-sm text-white font-medium hover:opacity-90 transition">Update Password</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Load settings from localStorage
    function loadSettings() {
        const settings = JSON.parse(localStorage.getItem('sitri_settings') || '{}');
        document.getElementById('darkModeToggle').checked = document.documentElement.classList.contains('dark');
        document.getElementById('compactModeToggle').checked = settings.compactMode || false;
        document.getElementById('emailNotificationsToggle').checked = settings.emailNotifications !== false;
        document.getElementById('pushNotificationsToggle').checked = settings.pushNotifications || false;
        document.getElementById('genCompleteToggle').checked = settings.genComplete !== false;
        document.getElementById('editorFontSize').value = settings.editorFontSize || 13;
        document.getElementById('editorTabSize').value = settings.editorTabSize || 4;
        document.getElementById('wordWrapToggle').checked = settings.wordWrap || false;
        document.getElementById('minimapToggle').checked = settings.minimap !== false;
        
        // Apply compact mode
        if (settings.compactMode) {
            document.body.classList.add('compact-mode');
        } else {
            document.body.classList.remove('compact-mode');
        }
    }
    
    function saveSettings() {
        const settings = {
            compactMode: document.getElementById('compactModeToggle').checked,
            emailNotifications: document.getElementById('emailNotificationsToggle').checked,
            pushNotifications: document.getElementById('pushNotificationsToggle').checked,
            genComplete: document.getElementById('genCompleteToggle').checked,
            editorFontSize: parseInt(document.getElementById('editorFontSize').value),
            editorTabSize: parseInt(document.getElementById('editorTabSize').value),
            wordWrap: document.getElementById('wordWrapToggle').checked,
            minimap: document.getElementById('minimapToggle').checked
        };
        
        localStorage.setItem('sitri_settings', JSON.stringify(settings));
        
        // Apply compact mode
        if (settings.compactMode) {
            document.body.classList.add('compact-mode');
        } else {
            document.body.classList.remove('compact-mode');
        }
        
        alert('Settings saved successfully!');
    }
    
    // Dark mode toggle from settings
    document.getElementById('darkModeToggle')?.addEventListener('change', (e) => {
        if (e.target.checked) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    });
    
    // Accent color
    document.querySelectorAll('.accent-color').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.accent-color').forEach(b => b.classList.remove('ring-2', 'ring-offset-2', 'ring-purple-500'));
            btn.classList.add('ring-2', 'ring-offset-2', 'ring-purple-500');
            const color = btn.dataset.color;
            document.documentElement.style.setProperty('--sitri-accent', color);
            localStorage.setItem('accent_color', color);
        });
    });
    
    // Password modal
    document.getElementById('changePasswordBtn')?.addEventListener('click', () => {
        document.getElementById('passwordModal').classList.remove('hidden');
        document.getElementById('passwordModal').classList.add('flex');
    });
    
    document.getElementById('closePasswordModalBtn')?.addEventListener('click', () => {
        document.getElementById('passwordModal').classList.add('hidden');
        document.getElementById('passwordModal').classList.remove('flex');
    });
    
    document.getElementById('cancelPasswordBtn')?.addEventListener('click', () => {
        document.getElementById('passwordModal').classList.add('hidden');
        document.getElementById('passwordModal').classList.remove('flex');
    });
    
    document.getElementById('confirmPasswordBtn')?.addEventListener('click', () => {
        const newPass = document.getElementById('newPassword').value;
        const confirmPass = document.getElementById('confirmPassword').value;
        if (newPass !== confirmPass) {
            alert('Passwords do not match');
            return;
        }
        alert('Password changed successfully!');
        document.getElementById('passwordModal').classList.add('hidden');
        document.getElementById('passwordModal').classList.remove('flex');
    });
    
    // Export data
    document.getElementById('exportDataBtn')?.addEventListener('click', () => {
        const allData = {};
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            allData[key] = localStorage.getItem(key);
        }
        const dataStr = JSON.stringify(allData, null, 2);
        const blob = new Blob([dataStr], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'sitri_backup.json';
        a.click();
        URL.revokeObjectURL(url);
    });
    
    document.getElementById('saveSettingsBtn')?.addEventListener('click', saveSettings);
    
    // Initialize
    loadSettings();
</script>
@endpush
@endsection