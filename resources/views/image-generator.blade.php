@extends('layouts.app')

@section('title', 'AI Image Generator - Sitri')

@section('content')
<style>
    .generated-image {
        transition: all 0.3s ease;
    }
    .generated-image:hover {
        transform: scale(1.02);
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.3);
    }
    .credit-badge {
        background: linear-gradient(135deg, #f59e0b, #ea580c);
    }
    .premium-badge {
        background: linear-gradient(135deg, #8b5cf6, #d946ef);
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    .loading-shimmer {
        background: linear-gradient(90deg, #1e1e2e 25%, #2d2d4a 50%, #1e1e2e 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }
    .style-card {
        transition: all 0.2s;
    }
    .style-card:hover {
        transform: translateY(-3px);
    }
    .style-card.active {
        border-color: #8b5cf6;
        background: rgba(139, 92, 246, 0.1);
    }
</style>

<div class="h-full flex flex-col">
    
    <!-- Header -->
    <div class="border-b border-gray-200 dark:border-purple-900/30 bg-white dark:bg-gray-950/50 px-4 md:px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <i class="fas fa-magic text-purple-500 dark:text-purple-400 text-xl"></i>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">AI Image Generator</h2>
            <span class="text-xs px-2 py-0.5 rounded-full premium-badge text-white">Premium</span>
        </div>
        <div class="flex items-center gap-3">
            <!-- Credits Display -->
            <div class="flex items-center gap-2 bg-gray-100 dark:bg-gray-800 rounded-lg px-3 py-1.5">
                <i class="fas fa-coins text-yellow-500"></i>
                <span class="text-sm font-semibold text-gray-800 dark:text-white" id="creditsDisplay">50</span>
                <span class="text-xs text-gray-500">credits</span>
                <button id="buyCreditsBtn" class="text-xs credit-badge text-white px-2 py-0.5 rounded ml-1 hover:opacity-90">
                    + Buy
                </button>
            </div>
            <button id="historyBtn" class="text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition px-3 py-1.5 text-sm rounded-lg border border-gray-200 dark:border-purple-900/30">
                <i class="fas fa-history mr-1"></i> History
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 overflow-auto p-6">
        <div class="max-w-6xl mx-auto">
            
            <!-- Input Section -->
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6 mb-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Describe the image you want to create</label>
                    <textarea id="promptInput" rows="3" 
                              placeholder="E.g., A futuristic city at sunset, cyberpunk style, neon lights, flying cars, 4k, highly detailed"
                              class="w-full px-4 py-3 border border-gray-300 dark:border-purple-500/30 rounded-xl bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20 resize-none"></textarea>
                </div>
                
                <!-- Style Presets -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Style</label>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-purple-500 transition" data-style="realistic">
                            <i class="fas fa-camera text-purple-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Realistic</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-purple-500 transition" data-style="anime">
                            <i class="fas fa-dragon text-purple-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Anime</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-purple-500 transition" data-style="cyberpunk">
                            <i class="fas fa-microchip text-purple-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Cyberpunk</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-purple-500 transition" data-style="fantasy">
                            <i class="fas fa-dragon text-purple-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Fantasy</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-purple-500 transition" data-style="painting">
                            <i class="fas fa-paintbrush text-purple-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Painting</p>
                        </div>
                        <div class="style-card cursor-pointer rounded-lg p-2 text-center border border-gray-200 dark:border-purple-900/30 hover:border-purple-500 transition" data-style="3d">
                            <i class="fas fa-cube text-purple-500 text-lg mb-1"></i>
                            <p class="text-xs text-gray-600 dark:text-gray-400">3D Render</p>
                        </div>
                    </div>
                </div>
                
                <!-- Options Row -->
                <div class="flex flex-wrap gap-4 mb-4">
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Size</label>
                        <select id="sizeSelect" class="px-3 py-1.5 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 text-sm">
                            <option value="512x512">512x512 (1 credit)</option>
                            <option value="1024x1024">1024x1024 (2 credits)</option>
                            <option value="1024x1792">1024x1792 (3 credits)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Quality</label>
                        <select id="qualitySelect" class="px-3 py-1.5 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 text-sm">
                            <option value="standard">Standard (1 credit)</option>
                            <option value="hd">HD (2 credits)</option>
                            <option value="4k">4K (3 credits)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Number of images</label>
                        <select id="numImagesSelect" class="px-3 py-1.5 border border-gray-300 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 text-sm">
                            <option value="1">1 image</option>
                            <option value="2">2 images (2x credits)</option>
                            <option value="3">3 images (3x credits)</option>
                            <option value="4">4 images (4x credits)</option>
                        </select>
                    </div>
                </div>
                
                <!-- Credit Info -->
                <div class="flex items-center justify-between pt-2 border-t border-gray-200 dark:border-gray-800">
                    <div class="text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        This generation will cost <span id="estimatedCost">1</span> credit(s)
                    </div>
                    <button id="generateBtn" class="gradient-sitri px-6 py-2 rounded-xl text-white font-medium hover:opacity-90 transition shadow-md">
                        <i class="fas fa-magic mr-2"></i> Generate
                    </button>
                </div>
            </div>
            
            <!-- Generation Result -->
            <div id="resultSection" class="hidden">
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Generated Images</h3>
                        <div class="flex gap-2">
                            <button id="downloadAllBtn" class="text-gray-500 hover:text-purple-600 text-sm">Download All</button>
                            <button id="clearResultBtn" class="text-gray-500 hover:text-red-500 text-sm">Clear</button>
                        </div>
                    </div>
                    <div id="generatedImagesGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Images will appear here -->
                    </div>
                </div>
            </div>
            
            <!-- Loading State -->
            <div id="loadingState" class="hidden bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-8 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full loading-shimmer mb-4"></div>
                    <div class="w-48 h-4 loading-shimmer rounded mb-2"></div>
                    <div class="w-32 h-3 loading-shimmer rounded"></div>
                    <p class="text-gray-500 dark:text-gray-400 mt-4 text-sm">Sitri is creating your masterpiece...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- History Modal -->
<div id="historyModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-4xl mx-4 border border-gray-200 dark:border-purple-900/30 max-h-[80vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Generation History</h3>
            <button id="closeHistoryBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="historyList" class="flex-1 overflow-auto p-4">
            <!-- History items will be inserted here -->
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
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="50" data-price="4.99">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">50 Credits</p>
                    <p class="text-xs text-gray-500">~50 generations</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-purple-600 dark:text-purple-400">$4.99</p>
                    <p class="text-xs text-gray-500">$0.10/credit</p>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="200" data-price="14.99">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">200 Credits</p>
                    <p class="text-xs text-gray-500">~200 generations</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-purple-600 dark:text-purple-400">$14.99</p>
                    <p class="text-xs text-gray-500">$0.075/credit</p>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="500" data-price="29.99">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">500 Credits</p>
                    <p class="text-xs text-gray-500">~500 generations</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-purple-600 dark:text-purple-400">$29.99</p>
                    <p class="text-xs text-gray-500">$0.06/credit</p>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition credit-option" data-credits="1000" data-price="49.99">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">1000 Credits</p>
                    <p class="text-xs text-gray-500">~1000 generations</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-purple-600 dark:text-purple-400">$49.99</p>
                    <p class="text-xs text-gray-500">$0.05/credit</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30">
            <button id="confirmBuyCreditsBtn" class="w-full gradient-sitri text-white py-2 rounded-lg font-medium hover:opacity-90 transition">Buy Now</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Credit system
    let userCredits = 50; // Default free credits
    let selectedStyle = 'realistic';
    let generationHistory = [];
    let currentGeneratedImages = [];
    let selectedPackage = null;
    
    // Load from localStorage
    function loadData() {
        const savedCredits = localStorage.getItem('sitri_credits');
        if (savedCredits) userCredits = parseInt(savedCredits);
        const savedHistory = localStorage.getItem('sitri_image_history');
        if (savedHistory) generationHistory = JSON.parse(savedHistory);
        
        updateCreditsDisplay();
    }
    
    function saveData() {
        localStorage.setItem('sitri_credits', userCredits);
        localStorage.setItem('sitri_image_history', JSON.stringify(generationHistory));
    }
    
    function updateCreditsDisplay() {
        document.getElementById('creditsDisplay').textContent = userCredits;
    }
    
    function calculateCost() {
        const size = document.getElementById('sizeSelect').value;
        const quality = document.getElementById('qualitySelect').value;
        const numImages = parseInt(document.getElementById('numImagesSelect').value);
        
        const sizeCost = { '512x512': 1, '1024x1024': 2, '1024x1792': 3 }[size] || 1;
        const qualityCost = { 'standard': 1, 'hd': 2, '4k': 3 }[quality] || 1;
        
        const totalCost = sizeCost * qualityCost * numImages;
        document.getElementById('estimatedCost').textContent = totalCost;
        return totalCost;
    }
    
    function generateImage() {
        const prompt = document.getElementById('promptInput').value.trim();
        if (!prompt) {
            alert('Please describe the image you want to create');
            return;
        }
        
        const cost = calculateCost();
        if (userCredits < cost) {
            alert(`Insufficient credits! You need ${cost} credits but only have ${userCredits}. Please buy more credits.`);
            document.getElementById('buyCreditsBtn').click();
            return;
        }
        
        // Deduct credits
        userCredits -= cost;
        updateCreditsDisplay();
        saveData();
        
        // Show loading
        document.getElementById('loadingState').classList.remove('hidden');
        document.getElementById('resultSection').classList.add('hidden');
        
        // Simulate AI generation (demo)
        setTimeout(() => {
            const numImages = parseInt(document.getElementById('numImagesSelect').value);
            const size = document.getElementById('sizeSelect').value;
            const style = selectedStyle;
            const promptText = prompt;
            
            const generatedImages = [];
            for (let i = 0; i < numImages; i++) {
                // Demo: using placeholder images with different colors based on style
                const colors = {
                    realistic: ['4f46e5', '7c3aed', '8b5cf6', 'a78bfa'],
                    anime: ['ec4899', 'f43f5e', 'fb7185', 'fda4af'],
                    cyberpunk: ['06b6d4', '3b82f6', '8b5cf6', 'd946ef'],
                    fantasy: ['a855f7', 'd946ef', 'e879f9', 'f0abfc'],
                    painting: ['f97316', 'ef4444', 'f87171', 'fca5a5'],
                    '3d': ['10b981', '34d399', '6ee7b7', 'a7f3d0']
                };
                const colorList = colors[style] || colors.realistic;
                const color = colorList[i % colorList.length];
                const imageUrl = `https://placehold.co/${size.replace('x', 'x')}/${color}/white?text=${encodeURIComponent(promptText.substring(0, 30))}`;
                
                generatedImages.push({
                    id: Date.now() + i,
                    url: imageUrl,
                    prompt: promptText,
                    style: style,
                    size: size,
                    createdAt: new Date().toLocaleString()
                });
            }
            
            // Save to history
            generationHistory.unshift(...generatedImages);
            if (generationHistory.length > 50) generationHistory = generationHistory.slice(0, 50);
            saveData();
            
            currentGeneratedImages = generatedImages;
            displayGeneratedImages(generatedImages);
            
            document.getElementById('loadingState').classList.add('hidden');
            document.getElementById('resultSection').classList.remove('hidden');
            
        }, 2000);
    }
    
    function displayGeneratedImages(images) {
        const container = document.getElementById('generatedImagesGrid');
        container.innerHTML = images.map(img => `
            <div class="generated-image bg-gray-100 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-purple-900/30">
                <img src="${img.url}" alt="Generated" class="w-full h-auto cursor-pointer" onclick="openImagePreview('${img.url}')">
                <div class="p-3">
                    <p class="text-xs text-gray-500 truncate">${escapeHtml(img.prompt)}</p>
                    <div class="flex justify-between items-center mt-2">
                        <div class="flex gap-1">
                            <span class="text-xs px-1.5 py-0.5 rounded bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400">${img.style}</span>
                            <span class="text-xs px-1.5 py-0.5 rounded bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400">${img.size}</span>
                        </div>
                        <button onclick="downloadImage('${img.url}', 'sitri-${img.id}.png')" class="text-purple-500 hover:text-purple-600 text-sm">
                            <i class="fas fa-download"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    function downloadImage(url, filename) {
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        link.click();
    }
    
    function downloadAllImages() {
        currentGeneratedImages.forEach((img, index) => {
            downloadImage(img.url, `sitri-${img.id}.png`);
        });
    }
    
    function openImagePreview(url) {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black/90 z-50 flex items-center justify-center cursor-pointer';
        modal.onclick = () => modal.remove();
        modal.innerHTML = `<img src="${url}" class="max-w-[90vw] max-h-[90vh] object-contain">`;
        document.body.appendChild(modal);
    }
    
    function showHistory() {
        const modal = document.getElementById('historyModal');
        const historyList = document.getElementById('historyList');
        
        if (generationHistory.length === 0) {
            historyList.innerHTML = '<div class="text-center text-gray-500 py-8">No generation history yet. Start creating!</div>';
        } else {
            historyList.innerHTML = generationHistory.map(img => `
                <div class="flex items-center gap-4 p-3 border-b border-gray-200 dark:border-gray-800">
                    <img src="${img.url}" class="w-16 h-16 object-cover rounded-lg">
                    <div class="flex-1">
                        <p class="text-sm text-gray-800 dark:text-white truncate">${escapeHtml(img.prompt)}</p>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs text-gray-500">${img.style}</span>
                            <span class="text-xs text-gray-500">${img.size}</span>
                            <span class="text-xs text-gray-500">${img.createdAt}</span>
                        </div>
                    </div>
                    <button onclick="downloadImage('${img.url}', 'sitri-${img.id}.png')" class="text-purple-500 hover:text-purple-600">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            `).join('');
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function showBuyCredits() {
        const modal = document.getElementById('buyCreditsModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function buyCredits(credits, price) {
        // Demo: simulate payment
        if (confirm(`Purchase ${credits} credits for $${price}? (Demo - no actual charge)`)) {
            userCredits += credits;
            updateCreditsDisplay();
            saveData();
            alert(`Successfully purchased ${credits} credits! Your total credits: ${userCredits}`);
            document.getElementById('buyCreditsModal').classList.add('hidden');
            document.getElementById('buyCreditsModal').classList.remove('flex');
        }
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Event Listeners
    document.getElementById('generateBtn')?.addEventListener('click', generateImage);
    document.getElementById('historyBtn')?.addEventListener('click', showHistory);
    document.getElementById('buyCreditsBtn')?.addEventListener('click', showBuyCredits);
    document.getElementById('clearResultBtn')?.addEventListener('click', () => {
        document.getElementById('resultSection').classList.add('hidden');
        currentGeneratedImages = [];
    });
    document.getElementById('downloadAllBtn')?.addEventListener('click', downloadAllImages);
    document.getElementById('closeHistoryBtn')?.addEventListener('click', () => {
        document.getElementById('historyModal').classList.add('hidden');
        document.getElementById('historyModal').classList.remove('flex');
    });
    document.getElementById('closeBuyCreditsBtn')?.addEventListener('click', () => {
        document.getElementById('buyCreditsModal').classList.add('hidden');
        document.getElementById('buyCreditsModal').classList.remove('flex');
    });
    document.getElementById('confirmBuyCreditsBtn')?.addEventListener('click', () => {
        if (selectedPackage) {
            buyCredits(selectedPackage.credits, selectedPackage.price);
        } else {
            alert('Please select a credit package');
        }
    });
    
    // Style selection
    document.querySelectorAll('.style-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.style-card').forEach(c => c.classList.remove('active'));
            card.classList.add('active');
            selectedStyle = card.dataset.style;
        });
    });
    // Set default active style
    document.querySelector('.style-card[data-style="realistic"]')?.classList.add('active');
    
    // Credit package selection
    document.querySelectorAll('.credit-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.credit-option').forEach(o => o.classList.remove('border-purple-500'));
            option.classList.add('border-purple-500');
            selectedPackage = {
                credits: parseInt(option.dataset.credits),
                price: parseFloat(option.dataset.price)
            };
        });
    });
    
    // Update cost when options change
    ['sizeSelect', 'qualitySelect', 'numImagesSelect'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', calculateCost);
    });
    
    // Initialize
    calculateCost();
    loadData();
    
    // Sidebar collapse handler
    function handleSidebarCollapse() {
        const desktopSidebar = document.getElementById('desktopSidebar');
        const mainContent = document.querySelector('.flex-1.overflow-auto');
        if (mainContent) {
            // Content already adapts automatically
        }
    }
    
    setTimeout(handleSidebarCollapse, 150);
    window.addEventListener('sidebarToggled', handleSidebarCollapse);
</script>
@endpush
@endsection