@extends('layouts.app')

@section('title', 'Files - Sitri')

@section('content')
<style>
    .file-card {
        transition: all 0.2s ease;
    }
    .file-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    }
    .storage-bar {
        transition: width 0.3s ease;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-in {
        animation: slideIn 0.2s ease;
    }
    .file-type-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
</style>

<div class="h-full flex flex-col">
    
    <!-- Header -->
    <div class="border-b border-gray-200 dark:border-purple-900/30 bg-white dark:bg-gray-950/50 px-4 md:px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <i class="fas fa-folder-open text-purple-500 dark:text-purple-400 text-xl"></i>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Files</h2>
            <span class="text-xs text-gray-500 dark:text-gray-400">| Manage your assets</span>
        </div>
        <div class="flex items-center gap-2">
            <button id="uploadFileBtn" class="gradient-sitri px-4 py-1.5 rounded-lg text-sm text-white font-medium hover:opacity-90 transition shadow-md">
                <i class="fas fa-upload mr-1"></i> Upload
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 overflow-auto p-6">
        <div class="max-w-7xl mx-auto">
            
            <!-- Storage Info Card -->
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 p-4 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-database text-purple-500"></i>
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Storage Usage</span>
                            <span class="text-xs text-gray-500" id="storageUsedText">0 MB</span>
                            <span class="text-xs text-gray-400">/</span>
                            <span class="text-xs text-gray-500" id="storageLimitText">100 MB</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div id="storageBar" class="storage-bar bg-gradient-to-r from-purple-500 to-purple-600 h-2 rounded-full" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button id="upgradeStorageBtn" class="px-3 py-1.5 text-xs bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-lg hover:opacity-90 transition">
                            <i class="fas fa-crown mr-1"></i> Upgrade Storage
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Filter Tabs -->
            <div class="flex gap-2 mb-4 border-b border-gray-200 dark:border-purple-900/30 pb-2 overflow-x-auto no-scrollbar">
                <button class="filter-tab active px-3 py-1.5 text-sm rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400" data-filter="all">
                    <i class="fas fa-folder-open mr-1"></i> All Files
                </button>
                <button class="filter-tab px-3 py-1.5 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition" data-filter="image">
                    <i class="fas fa-image mr-1"></i> Images
                </button>
                <button class="filter-tab px-3 py-1.5 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition" data-filter="document">
                    <i class="fas fa-file-alt mr-1"></i> Documents
                </button>
                <button class="filter-tab px-3 py-1.5 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition" data-filter="video">
                    <i class="fas fa-video mr-1"></i> Videos
                </button>
                <button class="filter-tab px-3 py-1.5 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition" data-filter="code">
                    <i class="fas fa-code mr-1"></i> Code
                </button>
            </div>
            
            <!-- Search Bar -->
            <div class="mb-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" id="searchFileInput" placeholder="Search files by name..." 
                           class="w-full pl-9 pr-3 py-2 text-sm bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-purple-900/30 rounded-xl focus:outline-none focus:border-purple-500 dark:focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-500/20 text-gray-700 dark:text-gray-300">
                </div>
            </div>
            
            <!-- Files Grid -->
            <div id="filesGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                <!-- Files will be dynamically inserted -->
            </div>
            
            <!-- Empty State -->
            <div id="emptyState" class="hidden flex flex-col items-center justify-center py-16 text-center">
                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-folder-open text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">No files yet</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 max-w-md mb-4">Upload your first file or generate images/videos to see them here.</p>
                <button id="emptyUploadBtn" class="gradient-sitri px-5 py-2 rounded-xl text-white text-sm font-medium hover:opacity-90 transition shadow-md">
                    <i class="fas fa-upload mr-2"></i> Upload File
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-md mx-4 border border-gray-200 dark:border-purple-900/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Upload File</h3>
            <button id="closeUploadModalBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6">
            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-purple-900/30 rounded-xl cursor-pointer hover:border-purple-500 transition bg-gray-50 dark:bg-gray-900/50">
                <div class="flex flex-col items-center justify-center pt-3">
                    <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Click to upload or drag & drop</p>
                    <p class="text-xs text-gray-400">Max file size: 10MB</p>
                </div>
                <input type="file" id="fileUploadInput" class="hidden" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,.py,.js,.php,.json">
            </label>
            <div id="uploadPreview" class="hidden mt-3">
                <div class="flex items-center gap-3 p-2 bg-gray-100 dark:bg-gray-800 rounded-lg">
                    <i class="fas fa-file text-purple-500"></i>
                    <span id="uploadFileName" class="text-sm text-gray-700 dark:text-gray-300 flex-1 truncate"></span>
                    <span id="uploadFileSize" class="text-xs text-gray-500"></span>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30 flex justify-end gap-3">
            <button id="cancelUploadBtn" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition">Cancel</button>
            <button id="confirmUploadBtn" class="gradient-sitri px-4 py-2 rounded-lg text-sm text-white font-medium hover:opacity-90 transition">Upload</button>
        </div>
    </div>
</div>

<!-- File Preview Modal -->
<div id="previewModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-2xl mx-4 border border-gray-200 dark:border-purple-900/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 id="previewFileName" class="text-lg font-semibold text-gray-800 dark:text-white">File Preview</h3>
            <button id="closePreviewModalBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="previewContent" class="p-6 flex justify-center items-center min-h-[300px]">
            <!-- Preview content will be inserted here -->
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30 flex justify-end gap-3">
            <button id="downloadPreviewBtn" class="gradient-sitri px-4 py-2 rounded-lg text-sm text-white font-medium hover:opacity-90 transition">
                <i class="fas fa-download mr-1"></i> Download
            </button>
        </div>
    </div>
</div>

<!-- Upgrade Storage Modal -->
<div id="upgradeStorageModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-950 rounded-xl shadow-2xl w-full max-w-md mx-4 border border-gray-200 dark:border-purple-900/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-purple-900/30 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Upgrade Storage</h3>
            <button id="closeUpgradeModalBtn" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6 space-y-3">
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition storage-option" data-storage="5" data-price="4.99">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">Premium</p>
                    <p class="text-xs text-gray-500">5 GB Storage</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-purple-600 dark:text-purple-400">$4.99</p>
                    <p class="text-xs text-gray-500">/month</p>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-orange-500 transition storage-option" data-storage="50" data-price="19.99">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">PRO</p>
                    <p class="text-xs text-gray-500">50 GB Storage + Priority</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-orange-600 dark:text-orange-400">$19.99</p>
                    <p class="text-xs text-gray-500">/month</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-purple-900/30">
            <button id="confirmUpgradeBtn" class="w-full gradient-sitri text-white py-2 rounded-lg font-medium hover:opacity-90 transition">Upgrade Now</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ==================== FILE STORAGE SYSTEM ====================
    let files = [];
    let currentFilter = 'all';
    let searchQuery = '';
    let selectedFileForPreview = null;
    let selectedStorage = null;
    let currentFileToUpload = null;
    
    // Storage limit (Free: 100MB)
    const FREE_STORAGE_LIMIT_MB = 100;
    let currentStorageUsedMB = 0;
    
    function loadFiles() {
        const saved = localStorage.getItem('sitri_files');
        if (saved) {
            try {
                files = JSON.parse(saved);
                calculateStorageUsage();
            } catch(e) { files = []; }
        }
        
        // Add sample files for demo
        if (files.length === 0) {
            const sampleFiles = [
                { id: '1', name: 'presentasi_design.png', type: 'image', size: 2.5, url: 'https://placehold.co/400x300/8b5cf6/white?text=Design', createdAt: new Date().toLocaleString(), source: 'Design Studio' },
                { id: '2', name: 'ai_generated_cat.png', type: 'image', size: 1.8, url: 'https://placehold.co/400x300/ec4899/white?text=AI+Cat', createdAt: new Date().toLocaleString(), source: 'AI Image Gen' },
                { id: '3', name: 'script.py', type: 'code', size: 0.5, url: null, content: 'print("Hello, World!")', createdAt: new Date().toLocaleString(), source: 'Code Sandbox' },
                { id: '4', name: 'laporan_penjualan.pdf', type: 'document', size: 1.2, url: null, createdAt: new Date().toLocaleString(), source: 'Upload' },
                { id: '5', name: 'promo_video.mp4', type: 'video', size: 15.5, url: 'https://placehold.co/640x360/f59e0b/white?text=Video+Preview', createdAt: new Date().toLocaleString(), source: 'AI Video Gen' },
            ];
            files = sampleFiles;
            calculateStorageUsage();
            saveFiles();
        }
    }
    
    function calculateStorageUsage() {
        currentStorageUsedMB = files.reduce((sum, file) => sum + (file.size || 0), 0);
        updateStorageDisplay();
    }
    
    function updateStorageDisplay() {
        const usedMB = currentStorageUsedMB.toFixed(1);
        const limitMB = FREE_STORAGE_LIMIT_MB;
        const percentage = Math.min((currentStorageUsedMB / limitMB) * 100, 100);
        
        document.getElementById('storageUsedText').textContent = `${usedMB} MB`;
        document.getElementById('storageLimitText').textContent = `${limitMB} MB`;
        document.getElementById('storageBar').style.width = `${percentage}%`;
        
        // Change color if near limit
        if (percentage > 90) {
            document.getElementById('storageBar').classList.remove('bg-gradient-to-r', 'from-purple-500', 'to-purple-600');
            document.getElementById('storageBar').classList.add('bg-red-500');
        } else {
            document.getElementById('storageBar').classList.add('bg-gradient-to-r', 'from-purple-500', 'to-purple-600');
            document.getElementById('storageBar').classList.remove('bg-red-500');
        }
    }
    
    function saveFiles() {
        localStorage.setItem('sitri_files', JSON.stringify(files));
        calculateStorageUsage();
    }
    
    function addFile(file) {
        const newId = Date.now().toString();
        const newFile = {
            id: newId,
            name: file.name,
            type: file.type,
            size: file.size,
            url: file.url,
            content: file.content,
            createdAt: new Date().toLocaleString(),
            source: 'Upload'
        };
        
        // Check storage limit
        if (currentStorageUsedMB + file.size > FREE_STORAGE_LIMIT_MB) {
            alert(`Storage full! You have ${FREE_STORAGE_LIMIT_MB}MB limit. Upgrade to Premium for more space.`);
            return false;
        }
        
        files.unshift(newFile);
        saveFiles();
        renderFiles();
        return true;
    }
    
    function deleteFile(fileId) {
        if (confirm('Delete this file permanently?')) {
            const index = files.findIndex(f => f.id === fileId);
            if (index !== -1) {
                files.splice(index, 1);
                saveFiles();
                renderFiles();
            }
        }
    }
    
    function getFileIcon(type) {
        const icons = {
            image: 'fa-image',
            document: 'fa-file-alt',
            video: 'fa-video',
            code: 'fa-code'
        };
        return icons[type] || 'fa-file';
    }
    
    function getFileColor(type) {
        const colors = {
            image: 'from-pink-500 to-rose-500',
            document: 'from-blue-500 to-cyan-500',
            video: 'from-orange-500 to-amber-500',
            code: 'from-purple-500 to-indigo-500'
        };
        return colors[type] || 'from-gray-500 to-gray-600';
    }
    
    function formatFileSize(sizeMB) {
        if (sizeMB < 1) return `${(sizeMB * 1024).toFixed(0)} KB`;
        return `${sizeMB.toFixed(1)} MB`;
    }
    
    function renderFiles() {
        const container = document.getElementById('filesGrid');
        const emptyState = document.getElementById('emptyState');
        
        let filteredFiles = files;
        
        // Apply filter
        if (currentFilter !== 'all') {
            filteredFiles = filteredFiles.filter(f => f.type === currentFilter);
        }
        
        // Apply search
        if (searchQuery) {
            filteredFiles = filteredFiles.filter(f => f.name.toLowerCase().includes(searchQuery.toLowerCase()));
        }
        
        if (filteredFiles.length === 0) {
            container.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }
        
        emptyState.classList.add('hidden');
        
        container.innerHTML = filteredFiles.map(file => `
            <div class="file-card bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-purple-900/30 overflow-hidden cursor-pointer" onclick="previewFile('${file.id}')">
                <div class="h-32 bg-gradient-to-br ${getFileColor(file.type)} flex items-center justify-center">
                    ${file.url ? 
                        `<img src="${file.url}" class="w-full h-full object-cover">` : 
                        `<i class="fas ${getFileIcon(file.type)} text-white text-4xl"></i>`
                    }
                </div>
                <div class="p-3">
                    <p class="text-sm font-medium text-gray-800 dark:text-white truncate" title="${escapeHtml(file.name)}">${escapeHtml(file.name)}</p>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-xs text-gray-500">${formatFileSize(file.size)}</span>
                        <button onclick="event.stopPropagation(); deleteFile('${file.id}')" class="text-gray-400 hover:text-red-500 transition">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">${file.source || 'Uploaded'}</p>
                </div>
            </div>
        `).join('');
    }
    
    function previewFile(fileId) {
        const file = files.find(f => f.id === fileId);
        if (!file) return;
        
        selectedFileForPreview = file;
        const modal = document.getElementById('previewModal');
        const previewContent = document.getElementById('previewContent');
        const fileName = document.getElementById('previewFileName');
        
        fileName.textContent = file.name;
        
        if (file.type === 'image' && file.url) {
            previewContent.innerHTML = `<img src="${file.url}" class="max-w-full max-h-[60vh] object-contain rounded">`;
        } else if (file.type === 'video' && file.url) {
            previewContent.innerHTML = `<video controls class="max-w-full max-h-[60vh] rounded"><source src="${file.url}" type="video/mp4"></video>`;
        } else if (file.type === 'code' && file.content) {
            previewContent.innerHTML = `<pre class="bg-gray-900 text-gray-200 p-4 rounded-lg overflow-auto max-h-[60vh] text-xs font-mono">${escapeHtml(file.content)}</pre>`;
        } else {
            previewContent.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas ${getFileIcon(file.type)} text-gray-400 text-5xl mb-3"></i>
                    <p class="text-gray-500">Preview not available</p>
                    <p class="text-xs text-gray-400 mt-2">${formatFileSize(file.size)} • ${file.type}</p>
                </div>
            `;
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function downloadFile() {
        if (selectedFileForPreview) {
            if (selectedFileForPreview.url) {
                const link = document.createElement('a');
                link.href = selectedFileForPreview.url;
                link.download = selectedFileForPreview.name;
                link.click();
            } else if (selectedFileForPreview.content) {
                const blob = new Blob([selectedFileForPreview.content], { type: 'text/plain' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = selectedFileForPreview.name;
                link.click();
                URL.revokeObjectURL(url);
            } else {
                alert('Download not available for this file');
            }
        }
    }
    
    function showUploadModal() {
        document.getElementById('uploadModal').classList.remove('hidden');
        document.getElementById('uploadModal').classList.add('flex');
    }
    
    function closeUploadModal() {
        document.getElementById('uploadModal').classList.add('hidden');
        document.getElementById('uploadModal').classList.remove('flex');
        document.getElementById('fileUploadInput').value = '';
        document.getElementById('uploadPreview').classList.add('hidden');
        currentFileToUpload = null;
    }
    
    function handleFileSelect(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        const fileSizeMB = file.size / (1024 * 1024);
        if (fileSizeMB > 10) {
            alert('File too large! Max 10MB');
            return;
        }
        
        let fileType = 'document';
        if (file.type.startsWith('image/')) fileType = 'image';
        else if (file.type.startsWith('video/')) fileType = 'video';
        else if (file.name.endsWith('.py') || file.name.endsWith('.js') || file.name.endsWith('.php') || file.name.endsWith('.json')) fileType = 'code';
        
        currentFileToUpload = {
            name: file.name,
            type: fileType,
            size: fileSizeMB,
            file: file
        };
        
        document.getElementById('uploadFileName').textContent = file.name;
        document.getElementById('uploadFileSize').textContent = formatFileSize(fileSizeMB);
        document.getElementById('uploadPreview').classList.remove('hidden');
    }
    
    async function confirmUpload() {
        if (!currentFileToUpload) return;
        
        let fileUrl = null;
        let fileContent = null;
        
        if (currentFileToUpload.type === 'image') {
            const reader = new FileReader();
            fileUrl = await new Promise((resolve) => {
                reader.onload = (e) => resolve(e.target.result);
                reader.readAsDataURL(currentFileToUpload.file);
            });
        } else if (currentFileToUpload.type === 'code') {
            const reader = new FileReader();
            fileContent = await new Promise((resolve) => {
                reader.onload = (e) => resolve(e.target.result);
                reader.readAsText(currentFileToUpload.file);
            });
        }
        
        const added = addFile({
            name: currentFileToUpload.name,
            type: currentFileToUpload.type,
            size: currentFileToUpload.size,
            url: fileUrl,
            content: fileContent
        });
        
        if (added) {
            closeUploadModal();
            renderFiles();
        }
    }
    
    function showUpgradeModal() {
        document.getElementById('upgradeStorageModal').classList.remove('hidden');
        document.getElementById('upgradeStorageModal').classList.add('flex');
    }
    
    function closeUpgradeModal() {
        document.getElementById('upgradeStorageModal').classList.add('hidden');
        document.getElementById('upgradeStorageModal').classList.remove('flex');
        selectedStorage = null;
        document.querySelectorAll('.storage-option').forEach(o => o.classList.remove('border-purple-500', 'border-orange-500'));
    }
    
    function upgradeStorage() {
        if (selectedStorage) {
            alert(`Upgrade to ${selectedStorage.storage === 5 ? 'Premium' : 'PRO'} plan with ${selectedStorage.storage}GB storage for $${selectedStorage.price}/month! (Demo)`);
            closeUpgradeModal();
        } else {
            alert('Please select a plan');
        }
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // ==================== EVENT LISTENERS ====================
    document.getElementById('uploadFileBtn')?.addEventListener('click', showUploadModal);
    document.getElementById('emptyUploadBtn')?.addEventListener('click', showUploadModal);
    document.getElementById('closeUploadModalBtn')?.addEventListener('click', closeUploadModal);
    document.getElementById('cancelUploadBtn')?.addEventListener('click', closeUploadModal);
    document.getElementById('confirmUploadBtn')?.addEventListener('click', confirmUpload);
    document.getElementById('fileUploadInput')?.addEventListener('change', handleFileSelect);
    document.getElementById('closePreviewModalBtn')?.addEventListener('click', () => {
        document.getElementById('previewModal').classList.add('hidden');
        document.getElementById('previewModal').classList.remove('flex');
    });
    document.getElementById('downloadPreviewBtn')?.addEventListener('click', downloadFile);
    document.getElementById('upgradeStorageBtn')?.addEventListener('click', showUpgradeModal);
    document.getElementById('closeUpgradeModalBtn')?.addEventListener('click', closeUpgradeModal);
    document.getElementById('confirmUpgradeBtn')?.addEventListener('click', upgradeStorage);
    
    // Filter tabs
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.filter-tab').forEach(t => {
                t.classList.remove('active', 'bg-purple-100', 'dark:bg-purple-900/30', 'text-purple-600', 'dark:text-purple-400');
                t.classList.add('text-gray-600', 'dark:text-gray-400');
            });
            tab.classList.add('active', 'bg-purple-100', 'dark:bg-purple-900/30', 'text-purple-600', 'dark:text-purple-400');
            tab.classList.remove('text-gray-600', 'dark:text-gray-400');
            currentFilter = tab.dataset.filter;
            renderFiles();
        });
    });
    
    // Search
    document.getElementById('searchFileInput')?.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        renderFiles();
    });
    
    // Storage option selection
    document.querySelectorAll('.storage-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.storage-option').forEach(o => {
                o.classList.remove('border-purple-500', 'border-orange-500');
            });
            option.classList.add(option.dataset.storage === '5' ? 'border-purple-500' : 'border-orange-500');
            selectedStorage = { storage: parseInt(option.dataset.storage), price: parseFloat(option.dataset.price) };
        });
    });
    
    // Initialize
    loadFiles();
    renderFiles();
    
    // Expose globals
    window.deleteFile = deleteFile;
    window.previewFile = previewFile;
</script>
@endpush
@endsection