@extends('layouts.app')

@section('title', 'AI Video Generator - Sitri PRO')

@section('content')
<style>
    .video-card {
        transition: all 0.3s ease;
    }
    .video-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 35px -10px rgba(0,0,0,0.3);
    }
    .pro-badge {
        background: linear-gradient(135deg, #f59e0b, #ea580c);
    }
    .credit-badge-pro {
        background: linear-gradient(135deg, #f59e0b, #ea580c);
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    .loading-shimmer {
        background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }
    .dark .loading-shimmer {
        background: linear-gradient(90deg, #1f2937 25%, #374151 50%, #1f2937 75%);
    }
    .style-card {
        transition: all 0.2s;
    }
    .style-card:hover {
        transform: translateY(-3px);
    }
    .style-card.active {
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.1);
    }
</style>

<div class="h-full flex flex-col">
    
    <!-- Header -->
    <div class="border-b border-gray-200 dark:border-purple-900/30 bg-white dark:bg-gray-950/50 px-4 md:px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <i class="fas fa-video text-orange-500 dark:text-orange-400 text-xl"></i>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">AI Video Generator</h2>
            <span class="text-xs px-2 py-0.5 rounded-full pro-badge text-white">PRO</span>
        </div>
        <div class="flex items-center gap-3">
            <!-- Credits Display -->
            <div class="flex items-center gap-2 bg-gray-100 dark:bg-gray-800 rounded-lg px-3 py-1.5">
                <i class="fas fa-coins text-orange-500"></i>
                <span class="text-sm font-semibold text-gray-800 dark:text-white" id="videoCreditsDisplay">5</span>
                <span class="text-xs text-gray-500">credits</span>
                <button id="buyVideoCreditsBtn" class="text-xs pro-badge text-white px-2 py-0.5 rounded ml-1 hover:opacity-90">
                    + Buy
                </button>
            </div>
            <button id="videoHistoryBtn" class="text-gray-600 dark:text-gray-400 hover:text-orange-600 dark:hover:text-orange-400 transition px-3 py-1.5 text-sm rounded-lg border border-gray-200 dark:border-purple-900/30">
                <i class="fas fa-history mr-1"></i> History
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 overflow-auto p-6">
        <div class="max-w-6xl mx-auto">
            
            <!-- PRO Upsell Banner -->
            <div class="bg-gradient-to-r from-orange-500/20 to-amber-500/20 border border-orange-500/30 rounded-xl p-4 mb-6">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-crown text-orange-500 text-2xl"></i>
                        <div>
                            <p class="text-sm font-semibold text-orange-700 dark:text-orange-400">PRO Feature: AI Video Generator</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Generate stunning videos from text or images. 5 free credits included!</p>
                        </div>
                    </div>
                    <button id="upgradeProBtn" class="pro-badge text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:opacity-90 transition shadow-md">
                        <i class="fas fa-crown mr-1"></i> Upgrade to PRO
                    </button>
                </div>
            </div>
            
            <!-- Input Section -->
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6 mb-6">
                
                <!-- Mode Toggle -->
                <div class="flex gap-2 mb-4 border-b border-gray-200 dark:border-gray-800 pb-2">
                    <button id="textToVideoBtn" class="mode-btn active px-4 py-1.5 text-sm rounded-lg bg-orange-500 text-white">Text to Video</button>
                    <button id="imageToVideoBtn" class="mode-btn px-4 py-1.5 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition">Image to Video</button>
                </div>
                
                <!-- Text to Video Mode -->
                <div id="textModePanel">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Describe the video you want to create</label>
                        <textarea id="videoPrompt" rows="3" 
                                  placeholder="E.g., A beautiful sunset over a futuristic city, cinematic style, flying cars, neon lights, 4k, slow motion"
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-purple-500/30 rounded-xl bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-500/20 resize-none"></textarea>
                    </div>
                </div>
                
                <!-- Image to Video Mode (hidden initially) -->
                <div id="imageModePanel" class="hidden">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Upload image to animate</label>
                        <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 dark:border-purple-900/30 rounded-xl cursor-pointer hover:border-orange-500 transition bg-gray-50 dark:bg-gray-900/50">
                            <div class="flex flex-col items-center justify-center pt-3">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Click to upload image</p>
                                <p class="text-xs text-gray-400">JPG, PNG, GIF (max 10MB)</p>
                            </div>
                            <input type="file" id="imageToVideoUpload" class="hidden" accept="image/*">
                        </label>
                        <div id="uploadedImagePreview" class="hidden mt-3">
                            <img id="uploadedImagePreviewImg" class="w-32 h-32 object-cover rounded-lg">
                        </div>
                    </div>
                </div>
                
                <!-- Style Presets -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Style</label>
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="cinematic">
                            <i class="fas fa-film text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Cinematic</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="anime">
                            <i class="fas fa-dragon text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Anime</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="realistic">
                            <i class="fas fa-camera text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Realistic</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="3d">
                            <i class="fas fa-cube text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">3D Render</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="painting">
                            <i class="fas fa-paintbrush text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Painting</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="cyberpunk">
                            <i class="fas fa-microchip text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Cyberpunk</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-orange-500 transition" data-style="fantasy">
                            <i class="fas fa-dragon text-orange-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Fantasy</p>
                        </div>
                    </div>
                </div>
                
                <!-- Options Row -->
                <div class="flex flex-wrap gap-4 mb-4">
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Duration</label>
                        <select id="videoDuration" class="px-3 py-1.5 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 text-sm">
                            <option value="3">3 seconds (5 credits)</option>
                            <option value="5">5 seconds (8 credits)</option>
                            <option value="10">10 seconds (15 credits)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Resolution</label>
                        <select id="videoResolution" class="px-3 py-1.5 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 text-sm">
                            <option value="720p">720p (1x)</option>
                            <option value="1080p">1080p (2x credits)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Motion</label>
                        <select id="videoMotion" class="px-3 py-1.5 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 text-sm">
                            <option value="slow">Slow</option>
                            <option value="medium" selected>Medium</option>
                            <option value="fast">Fast</option>
                        </select>
                    </div>
                </div>
                
                <!-- Credit Info -->
                <div class="flex items-center justify-between pt-2 border-t border-gray-200 dark:border-gray-800">
                    <div class="text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        This generation will cost <span id="estimatedVideoCost">5</span> credit(s)
                    </div>
                    <button id="generateVideoBtn" class="pro-badge text-white px-6 py-2 rounded-xl font-medium hover:opacity-90 transition shadow-md">
                        <i class="fas fa-video mr-2"></i> Generate Video
                    </button>
                </div>
            </div>
            
            <!-- Generation Result -->
            <div id="videoResultSection" class="hidden">
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Generated Videos</h3>
                        <button id="clearVideoResultBtn" class="text-gray-500 hover:text-red-500 text-sm">Clear</button>
                    </div>
                    <div id="generatedVideosGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Videos will appear here -->
                    </div>
                </div>
            </div>
            
            <!-- Loading State -->
            <div id="videoLoadingState" class="hidden bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-8 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full loading-shimmer mb-4"></div>
                    <div class="w-48 h-4 loading-shimmer rounded mb-2"></div>
                    <div class="w-32 h-3 loading-shimmer rounded"></div>
                    <p class="text-gray-500 dark:text-gray-400 mt-4 text-sm">Sitri PRO is rendering your video... (AI Video Gen)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- History Modal -->
<div id="videoHistoryModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-4xl mx-4 border border-gray-200 dark:border-purple-900/30 max-h-[80vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Video Generation History</h3>
            <button id="closeVideoHistoryBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="videoHistoryList" class="flex-1 overflow-auto p-4">
            <!-- History items will be inserted here -->
        </div>
    </div>
</div>

<!-- Buy Credits Modal -->
<div id="buyVideoCreditsModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-md mx-4 border border-gray-200 dark:border-purple-900/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Buy PRO Credits</h3>
            <button id="closeBuyVideoCreditsBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6 space-y-3">
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-orange-500 transition credit-option" data-credits="20" data-price="4.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">20 Credits</p><p class="text-xs text-gray-500">~4 videos (5s)</p></div>
                <div class="text-right"><p class="font-bold text-orange-600 dark:text-orange-400">$4.99</p><p class="text-xs text-gray-500">$0.25/credit</p></div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-orange-500 transition credit-option" data-credits="50" data-price="9.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">50 Credits</p><p class="text-xs text-gray-500">~10 videos (5s)</p></div>
                <div class="text-right"><p class="font-bold text-orange-600 dark:text-orange-400">$9.99</p><p class="text-xs text-gray-500">$0.20/credit</p></div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-orange-500 transition credit-option" data-credits="100" data-price="14.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">100 Credits</p><p class="text-xs text-gray-500">~20 videos (5s)</p></div>
                <div class="text-right"><p class="font-bold text-orange-600 dark:text-orange-400">$14.99</p><p class="text-xs text-gray-500">$0.15/credit</p></div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-orange-500 transition credit-option" data-credits="250" data-price="29.99">
                <div><p class="font-semibold text-gray-800 dark:text-white">250 Credits</p><p class="text-xs text-gray-500">~50 videos (5s)</p></div>
                <div class="text-right"><p class="font-bold text-orange-600 dark:text-orange-400">$29.99</p><p class="text-xs text-gray-500">$0.12/credit</p></div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30">
            <button id="confirmBuyVideoCreditsBtn" class="w-full pro-badge text-white py-2 rounded-lg font-medium hover:opacity-90 transition">Buy Now</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ==================== PRO CREDIT SYSTEM ====================
    let videoCredits = 5; // Free PRO credits for new user
    let selectedStyle = 'cinematic';
    let currentMode = 'text';
    let uploadedImage = null;
    let videoHistory = [];
    let selectedPackage = null;
    
    function loadVideoCredits() {
        const saved = localStorage.getItem('sitri_video_credits');
        if (saved) videoCredits = parseInt(saved);
        const savedHistory = localStorage.getItem('sitri_video_history');
        if (savedHistory) videoHistory = JSON.parse(savedHistory);
        updateVideoCreditsDisplay();
    }
    
    function saveVideoCredits() {
        localStorage.setItem('sitri_video_credits', videoCredits);
        localStorage.setItem('sitri_video_history', JSON.stringify(videoHistory));
    }
    
    function updateVideoCreditsDisplay() {
        document.getElementById('videoCreditsDisplay').textContent = videoCredits;
    }
    
    function useVideoCredit(cost) {
        if (videoCredits < cost) {
            showVideoNotification(`Insufficient PRO credits! You need ${cost} credits but only have ${videoCredits}.`, 'warning');
            showBuyVideoCreditsModal();
            return false;
        }
        videoCredits -= cost;
        saveVideoCredits();
        updateVideoCreditsDisplay();
        return true;
    }
    
    function calculateVideoCost() {
        const duration = parseInt(document.getElementById('videoDuration').value);
        const resolution = document.getElementById('videoResolution').value;
        
        let baseCost = duration === 3 ? 5 : (duration === 5 ? 8 : 15);
        if (resolution === '1080p') baseCost *= 2;
        
        document.getElementById('estimatedVideoCost').textContent = baseCost;
        return baseCost;
    }
    
    // ==================== VIDEO GENERATION ====================
    function generateVideo() {
        const mode = currentMode;
        let cost = calculateVideoCost();
        
        if (mode === 'text') {
            const prompt = document.getElementById('videoPrompt').value.trim();
            if (!prompt) {
                showVideoNotification('Please describe the video you want to create', 'warning');
                return;
            }
            if (!useVideoCredit(cost)) return;
            
            generateFromPrompt(prompt, cost);
        } else {
            if (!uploadedImage) {
                showVideoNotification('Please upload an image first', 'warning');
                return;
            }
            if (!useVideoCredit(cost)) return;
            
            generateFromImage(uploadedImage, cost);
        }
    }
    
    function generateFromPrompt(prompt, cost) {
        showVideoLoading();
        
        setTimeout(() => {
            const duration = parseInt(document.getElementById('videoDuration').value);
            const resolution = document.getElementById('videoResolution').value;
            const motion = document.getElementById('videoMotion').value;
            const style = selectedStyle;
            
            const videoId = Date.now();
            // Demo: placeholder video preview
            const videoUrl = `https://placehold.co/640x360/1a1a2e/ffffff?text=Sitri+PRO+Video%0A${encodeURIComponent(prompt.substring(0, 30))}%0A${style}+${duration}s`;
            
            const videoItem = {
                id: videoId,
                type: 'text',
                prompt: prompt,
                style: style,
                duration: duration,
                resolution: resolution,
                motion: motion,
                url: videoUrl,
                createdAt: new Date().toLocaleString()
            };
            
            videoHistory.unshift(videoItem);
            if (videoHistory.length > 20) videoHistory.pop();
            saveVideoCredits();
            
            displayGeneratedVideo(videoItem);
            hideVideoLoading();
            showVideoNotification(`Video generated! -${cost} credits`, 'success');
        }, 3000);
    }
    
    function generateFromImage(imageData, cost) {
        showVideoLoading();
        
        setTimeout(() => {
            const duration = parseInt(document.getElementById('videoDuration').value);
            const resolution = document.getElementById('videoResolution').value;
            const motion = document.getElementById('videoMotion').value;
            const style = selectedStyle;
            
            const videoId = Date.now();
            const videoUrl = imageData;
            
            const videoItem = {
                id: videoId,
                type: 'image',
                imageUrl: imageData,
                style: style,
                duration: duration,
                resolution: resolution,
                motion: motion,
                url: videoUrl,
                createdAt: new Date().toLocaleString()
            };
            
            videoHistory.unshift(videoItem);
            if (videoHistory.length > 20) videoHistory.pop();
            saveVideoCredits();
            
            displayGeneratedVideo(videoItem);
            hideVideoLoading();
            showVideoNotification(`Video generated! -${cost} credits`, 'success');
        }, 3000);
    }
    
    function displayGeneratedVideo(video) {
        const container = document.getElementById('generatedVideosGrid');
        const resultSection = document.getElementById('videoResultSection');
        
        resultSection.classList.remove('hidden');
        
        const videoHtml = `
            <div class="video-card bg-gray-100 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-purple-900/30">
                <div class="aspect-video bg-gray-900 flex items-center justify-center">
                    <img src="${video.url}" alt="Video preview" class="w-full h-full object-cover">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-black/50 flex items-center justify-center cursor-pointer hover:bg-black/70 transition" onclick="alert('Video playback demo - Full PRO feature coming soon!')">
                            <i class="fas fa-play text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-3">
                    <p class="text-xs text-gray-500 truncate">${escapeHtml(video.prompt || 'Image to Video')}</p>
                    <div class="flex justify-between items-center mt-2">
                        <div class="flex gap-1">
                            <span class="text-xs px-1.5 py-0.5 rounded bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400">${video.style}</span>
                            <span class="text-xs px-1.5 py-0.5 rounded bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400">${video.duration}s</span>
                        </div>
                        <button onclick="downloadVideo('${video.url}', 'sitri-pro-${video.id}.mp4')" class="text-orange-500 hover:text-orange-600 text-sm">
                            <i class="fas fa-download"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        container.innerHTML = videoHtml + container.innerHTML;
    }
    
    function downloadVideo(url, filename) {
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        link.click();
    }
    
    function showVideoLoading() {
        document.getElementById('videoLoadingState').classList.remove('hidden');
        document.getElementById('videoResultSection').classList.add('hidden');
    }
    
    function hideVideoLoading() {
        document.getElementById('videoLoadingState').classList.add('hidden');
    }
    
    function showVideoHistory() {
        const modal = document.getElementById('videoHistoryModal');
        const historyList = document.getElementById('videoHistoryList');
        
        if (videoHistory.length === 0) {
            historyList.innerHTML = '<div class="text-center text-gray-500 py-8">No video history yet. Generate your first PRO video!</div>';
        } else {
            historyList.innerHTML = videoHistory.map(v => `
                <div class="flex items-center gap-4 p-3 border-b border-gray-200 dark:border-gray-800">
                    <div class="w-24 h-14 bg-gray-800 rounded flex items-center justify-center">
                        <img src="${v.url}" class="w-full h-full object-cover rounded">
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-800 dark:text-white truncate">${escapeHtml(v.prompt || 'Image to Video')}</p>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs text-gray-500">${v.style}</span>
                            <span class="text-xs text-gray-500">${v.duration}s</span>
                            <span class="text-xs text-gray-500">${v.createdAt}</span>
                        </div>
                    </div>
                    <button onclick="downloadVideo('${v.url}', 'sitri-pro-${v.id}.mp4')" class="text-orange-500 hover:text-orange-600">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            `).join('');
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function showBuyVideoCreditsModal() {
        const modal = document.getElementById('buyVideoCreditsModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function closeBuyVideoCreditsModal() {
        const modal = document.getElementById('buyVideoCreditsModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        selectedPackage = null;
        document.querySelectorAll('#buyVideoCreditsModal .credit-option').forEach(o => o.classList.remove('border-orange-500'));
    }
    
    function buyVideoCredits(credits, price) {
        if (confirm(`Purchase ${credits} PRO credits for $${price}? (Demo - no actual charge)`)) {
            videoCredits += credits;
            saveVideoCredits();
            updateVideoCreditsDisplay();
            alert(`Successfully purchased ${credits} PRO credits! Your total: ${videoCredits}`);
            closeBuyVideoCreditsModal();
        }
    }
    
    function showVideoNotification(message, type = 'info') {
        const colors = { info: '#f59e0b', success: '#22c55e', warning: '#f59e0b', error: '#ef4444' };
        const toast = document.createElement('div');
        toast.className = `fixed bottom-20 right-4 bg-white dark:bg-gray-900 border-l-4 shadow-lg rounded-lg p-3 z-50 animate-slide-in`;
        toast.style.borderLeftColor = colors[type];
        toast.innerHTML = `<div class="flex items-center gap-2"><i class="fas ${type === 'info' ? 'fa-info-circle' : type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}" style="color: ${colors[type]}"></i><span class="text-sm text-gray-800 dark:text-gray-200">${message}</span></div>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // ==================== EVENT LISTENERS ====================
    document.getElementById('generateVideoBtn')?.addEventListener('click', generateVideo);
    document.getElementById('videoHistoryBtn')?.addEventListener('click', showVideoHistory);
    document.getElementById('buyVideoCreditsBtn')?.addEventListener('click', showBuyVideoCreditsModal);
    document.getElementById('clearVideoResultBtn')?.addEventListener('click', () => {
        document.getElementById('videoResultSection').classList.add('hidden');
        document.getElementById('generatedVideosGrid').innerHTML = '';
    });
    document.getElementById('upgradeProBtn')?.addEventListener('click', () => alert('PRO Plan - Unlimited everything! (Demo)'));
    
    // Mode toggle
    document.getElementById('textToVideoBtn')?.addEventListener('click', () => {
        currentMode = 'text';
        document.getElementById('textModePanel').classList.remove('hidden');
        document.getElementById('imageModePanel').classList.add('hidden');
        document.getElementById('textToVideoBtn').classList.add('active', 'bg-orange-500', 'text-white');
        document.getElementById('textToVideoBtn').classList.remove('text-gray-600', 'dark:text-gray-400', 'bg-transparent');
        document.getElementById('imageToVideoBtn').classList.remove('active', 'bg-orange-500', 'text-white');
        document.getElementById('imageToVideoBtn').classList.add('text-gray-600', 'dark:text-gray-400');
    });
    
    document.getElementById('imageToVideoBtn')?.addEventListener('click', () => {
        currentMode = 'image';
        document.getElementById('textModePanel').classList.add('hidden');
        document.getElementById('imageModePanel').classList.remove('hidden');
        document.getElementById('imageToVideoBtn').classList.add('active', 'bg-orange-500', 'text-white');
        document.getElementById('imageToVideoBtn').classList.remove('text-gray-600', 'dark:text-gray-400', 'bg-transparent');
        document.getElementById('textToVideoBtn').classList.remove('active', 'bg-orange-500', 'text-white');
        document.getElementById('textToVideoBtn').classList.add('text-gray-600', 'dark:text-gray-400');
    });
    
    // Style selection
    document.querySelectorAll('.style-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.style-card').forEach(c => c.classList.remove('active'));
            card.classList.add('active');
            selectedStyle = card.dataset.style;
        });
    });
    document.querySelector('.style-card[data-style="cinematic"]')?.classList.add('active');
    
    // Image upload
    document.getElementById('imageToVideoUpload')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                uploadedImage = ev.target.result;
                const preview = document.getElementById('uploadedImagePreview');
                const previewImg = document.getElementById('uploadedImagePreviewImg');
                previewImg.src = uploadedImage;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Cost calculation
    ['videoDuration', 'videoResolution'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', calculateVideoCost);
    });
    
    // Modal buttons
    document.getElementById('closeVideoHistoryBtn')?.addEventListener('click', () => {
        document.getElementById('videoHistoryModal').classList.add('hidden');
        document.getElementById('videoHistoryModal').classList.remove('flex');
    });
    document.getElementById('closeBuyVideoCreditsBtn')?.addEventListener('click', closeBuyVideoCreditsModal);
    document.getElementById('confirmBuyVideoCreditsBtn')?.addEventListener('click', () => {
        if (selectedPackage) buyVideoCredits(selectedPackage.credits, selectedPackage.price);
        else alert('Please select a credit package');
    });
    
    // Credit package selection
    document.querySelectorAll('#buyVideoCreditsModal .credit-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('#buyVideoCreditsModal .credit-option').forEach(o => o.classList.remove('border-orange-500'));
            option.classList.add('border-orange-500');
            selectedPackage = { credits: parseInt(option.dataset.credits), price: parseFloat(option.dataset.price) };
        });
    });
    
    // Initialize
    calculateVideoCost();
    loadVideoCredits();
</script>
@endpush
@endsection