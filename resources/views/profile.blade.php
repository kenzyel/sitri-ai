@extends('layouts.app')

@section('title', 'Profile - Sitri')

@section('content')
<style>
    .avatar-preview {
        transition: all 0.2s ease;
    }
    .avatar-preview:hover {
        transform: scale(1.05);
    }
    .info-card {
        transition: all 0.2s ease;
    }
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    }
</style>

<div class="max-w-4xl mx-auto px-4 md:px-6 py-8">
    
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Profile</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your personal information</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column - Avatar & Stats -->
        <div class="lg:col-span-1">
            <!-- Avatar Card -->
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6 text-center mb-6">
                <div class="relative inline-block">
                    <div class="w-32 h-32 mx-auto gradient-sitri rounded-full flex items-center justify-center shadow-lg avatar-preview cursor-pointer" id="avatarPreview">
                        <i class="fas fa-user text-white text-5xl"></i>
                    </div>
                    <button id="changeAvatarBtn" class="absolute bottom-0 right-0 bg-purple-600 text-white rounded-full p-2 shadow-lg hover:bg-purple-700 transition">
                        <i class="fas fa-camera text-xs"></i>
                    </button>
                    <input type="file" id="avatarUpload" class="hidden" accept="image/*">
                </div>
                <h3 id="profileName" class="text-xl font-semibold text-gray-800 dark:text-white mt-4">Sitri User</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Member since <span id="memberSince">January 2025</span></p>
                <div class="mt-3 inline-flex items-center gap-1 px-2 py-1 bg-green-100 dark:bg-green-900/30 rounded-full">
                    <i class="fas fa-circle text-green-500 text-[8px]"></i>
                    <span class="text-xs text-green-700 dark:text-green-400">Free Plan</span>
                </div>
            </div>
            
            <!-- Stats Card -->
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6">
                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Account Statistics</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Total Files</span>
                        <span id="totalFiles" class="text-sm font-semibold text-gray-800 dark:text-white">0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Storage Used</span>
                        <span id="storageUsed" class="text-sm font-semibold text-gray-800 dark:text-white">0 MB</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500 dark:text-gray-400">AI Images Generated</span>
                        <span id="totalImages" class="text-sm font-semibold text-gray-800 dark:text-white">0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Code Executions</span>
                        <span id="totalCodeRuns" class="text-sm font-semibold text-gray-800 dark:text-white">0</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Profile Form -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6">
                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Personal Information</h4>
                
                <form id="profileForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                            <input type="text" id="fullName" value="Sitri User" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                            <input type="email" id="email" value="user@sitri.ai" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                            <input type="text" id="username" value="sitri_user" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone Number</label>
                            <input type="tel" id="phone" placeholder="+62 812 3456 7890" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bio</label>
                        <textarea id="bio" rows="3" placeholder="Tell us about yourself..." 
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20"></textarea>
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" id="cancelProfileBtn" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition">Cancel</button>
                        <button type="submit" class="gradient-sitri px-4 py-2 rounded-lg text-sm text-white font-medium hover:opacity-90 transition shadow-md">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Danger Zone -->
            <div class="mt-6 bg-red-50 dark:bg-red-950/20 rounded-xl border border-red-200 dark:border-red-900/30 p-6">
                <h4 class="text-sm font-semibold text-red-700 dark:text-red-400 mb-2">Danger Zone</h4>
                <p class="text-xs text-red-600 dark:text-red-400 mb-4">Once you delete your account, there is no going back.</p>
                <button id="deleteAccountBtn" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash-alt mr-1"></i> Delete Account
                </button>
            </div>
            
            <!-- Logout Section -->
            <div class="mt-6 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-1">Logout</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Sign out from your account</p>
                    </div>
                    <button id="logoutBtn" class="px-4 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Load profile data from localStorage
    function loadProfile() {
        const saved = localStorage.getItem('sitri_profile');
        if (saved) {
            const profile = JSON.parse(saved);
            document.getElementById('fullName').value = profile.fullName || 'Sitri User';
            document.getElementById('email').value = profile.email || 'user@sitri.ai';
            document.getElementById('username').value = profile.username || 'sitri_user';
            document.getElementById('phone').value = profile.phone || '';
            document.getElementById('bio').value = profile.bio || '';
            document.getElementById('profileName').textContent = profile.fullName || 'Sitri User';
            if (profile.avatar) {
                document.getElementById('avatarPreview').innerHTML = `<img src="${profile.avatar}" class="w-full h-full object-cover rounded-full">`;
            }
        }
        
        // Load stats
        const files = JSON.parse(localStorage.getItem('sitri_files') || '[]');
        const images = JSON.parse(localStorage.getItem('sitri_image_history') || '[]');
        const codeCredits = parseInt(localStorage.getItem('sitri_code_credits') || '10');
        
        document.getElementById('totalFiles').textContent = files.length;
        document.getElementById('totalImages').textContent = images.length;
        document.getElementById('totalCodeRuns').textContent = 50 - codeCredits;
        
        const storageUsed = files.reduce((sum, f) => sum + (f.size || 0), 0).toFixed(1);
        document.getElementById('storageUsed').textContent = storageUsed + ' MB';
    }
    
    function saveProfile() {
        const profile = {
            fullName: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            username: document.getElementById('username').value,
            phone: document.getElementById('phone').value,
            bio: document.getElementById('bio').value,
            updatedAt: new Date().toLocaleString()
        };
        
        const existing = JSON.parse(localStorage.getItem('sitri_profile') || '{}');
        profile.avatar = existing.avatar || null;
        
        localStorage.setItem('sitri_profile', JSON.stringify(profile));
        document.getElementById('profileName').textContent = profile.fullName;
        
        alert('Profile saved successfully!');
    }
    
    // Logout function
    function logout() {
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
    }
    
    // Avatar upload
    document.getElementById('changeAvatarBtn')?.addEventListener('click', () => {
        document.getElementById('avatarUpload').click();
    });
    
    document.getElementById('avatarUpload')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                const avatarUrl = ev.target.result;
                document.getElementById('avatarPreview').innerHTML = `<img src="${avatarUrl}" class="w-full h-full object-cover rounded-full">`;
                const profile = JSON.parse(localStorage.getItem('sitri_profile') || '{}');
                profile.avatar = avatarUrl;
                localStorage.setItem('sitri_profile', JSON.stringify(profile));
            };
            reader.readAsDataURL(file);
        }
    });
    
    document.getElementById('profileForm')?.addEventListener('submit', (e) => {
        e.preventDefault();
        saveProfile();
    });
    
    document.getElementById('cancelProfileBtn')?.addEventListener('click', () => {
        loadProfile();
    });
    
    document.getElementById('deleteAccountBtn')?.addEventListener('click', () => {
        if (confirm('Are you sure you want to delete your account? All data will be lost forever.')) {
            localStorage.clear();
            alert('Account deleted. Redirecting to home...');
            window.location.href = '/';
        }
    });
    
    // Logout button handler
    document.getElementById('logoutBtn')?.addEventListener('click', logout);
    
    // Initialize
    loadProfile();
</script>
@endpush
@endsection