@extends('layouts.app')

@section('title', 'Design Studio - Sitri')

@section('content')
<style>
    /* Design Studio Styles */
    .canvas-container {
        position: relative;
        overflow: auto;
        background: repeating-conic-gradient(#e5e5e5 0% 25%, #ffffff 0% 50%) 50% / 20px 20px;
        min-height: 500px;
        max-height: calc(100vh - 200px);
    }
    .dark .canvas-container {
        background: repeating-conic-gradient(#2a2a2a 0% 25%, #1a1a1a 0% 50%) 50% / 20px 20px;
    }
    
    .canvas {
        position: relative;
        margin: 20px auto;
        box-shadow: 0 20px 35px -10px rgba(0,0,0,0.3);
        cursor: crosshair;
        background: white;
    }
    .dark .canvas {
        background: #1e1e2e;
        box-shadow: 0 20px 35px -10px rgba(0,0,0,0.5);
    }
    
    .canvas-element {
        position: absolute;
        cursor: move;
        user-select: none;
        transition: box-shadow 0.1s ease;
    }
    .canvas-element.selected {
        outline: 2px solid #8b5cf6;
        outline-offset: 2px;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
    }
    
    .resize-handle {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #8b5cf6;
        border: 2px solid white;
        border-radius: 50%;
        z-index: 10;
    }
    .resize-handle-se { bottom: -5px; right: -5px; cursor: se-resize; }
    
    .ai-generate-panel {
        transition: all 0.3s ease;
    }
    
    .generated-template {
        transition: all 0.2s;
    }
    .generated-template:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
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
</style>

<div class="h-full flex flex-col">
    
    <!-- Design Studio Header -->
    <div class="border-b border-gray-200 dark:border-purple-900/30 bg-white dark:bg-gray-950/50 px-4 md:px-6 py-2 flex items-center justify-between flex-wrap gap-2">
        <div class="flex items-center gap-3">
            <i class="fas fa-palette text-purple-500 dark:text-purple-400 text-xl"></i>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Design Studio</h2>
            <span class="text-xs text-gray-500 dark:text-gray-400">| AI-Powered Design</span>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button id="zoomOutBtn" class="p-1.5 text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 rounded-lg transition">
                <i class="fas fa-search-minus"></i>
            </button>
            <span id="zoomLevel" class="text-xs text-gray-600 dark:text-gray-400 w-12 text-center">100%</span>
            <button id="zoomInBtn" class="p-1.5 text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 rounded-lg transition">
                <i class="fas fa-search-plus"></i>
            </button>
            <div class="w-px h-5 bg-gray-300 dark:bg-gray-700 mx-1"></div>
            <button id="saveDesignBtn" class="px-3 py-1.5 text-sm text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition">
                <i class="fas fa-save mr-1"></i> Save
            </button>
            <button id="exportDesignBtn" class="gradient-sitri px-4 py-1.5 rounded-lg text-sm text-white font-medium hover:opacity-90 transition shadow-md">
                <i class="fas fa-download mr-1"></i> Export
            </button>
        </div>
    </div>
    
    <!-- Main Design Area -->
    <div class="flex flex-1 overflow-hidden">
        
        <!-- Left Panel - Templates & Elements -->
        <div id="designLeftPanel" class="w-80 bg-white dark:bg-gray-950 border-r border-gray-200 dark:border-purple-900/30 flex flex-col overflow-y-auto transition-all duration-300 flex-shrink-0">
            
            <!-- AI Generate Section -->
            <div class="p-4 border-b border-gray-200 dark:border-purple-900/30 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-950/30 dark:to-pink-950/30">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fas fa-magic text-purple-500 text-sm"></i>
                    <span class="text-sm font-semibold text-purple-700 dark:text-purple-300">AI Generate Design</span>
                    <span class="text-xs premium-badge px-1.5 py-0.5 rounded-full text-white ml-auto" style="background: linear-gradient(135deg, #8b5cf6, #d946ef);">Premium</span>
                </div>
                <textarea id="aiPrompt" rows="2" 
                          placeholder="Describe your design...&#10;Example: &quot;Buat poster cafe minimalis dengan warna coklat krem, tulisan Coffee &amp; Co&quot;"
                          class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-200 dark:border-purple-500/30 rounded-lg focus:outline-none focus:border-purple-500 resize-none"></textarea>
                <div class="flex gap-2 mt-2">
                    <select id="designType" class="flex-1 px-2 py-1 text-sm border border-gray-200 dark:border-purple-500/30 rounded-lg bg-white dark:bg-gray-900">
                        <option value="poster">Poster</option>
                        <option value="instagram">Instagram Post</option>
                        <option value="presentation">Presentation Slide</option>
                        <option value="flyer">Flyer/Brosur</option>
                        <option value="card">Kartu Nama</option>
                    </select>
                    <button id="aiGenerateBtn" class="gradient-sitri px-3 py-1 rounded-lg text-white text-sm font-medium hover:opacity-90 transition">
                        <i class="fas fa-wand-magic mr-1"></i> Generate
                    </button>
                </div>
                <div class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex gap-2">
                    <span>✨ Try: "Modern tech company profile"</span>
                    <span>🎨 "Minimalist wedding invitation"</span>
                </div>
            </div>
            
            <!-- Templates Section -->
            <div class="border-b border-gray-200 dark:border-purple-900/30">
                <button id="toggleTemplatesBtn" class="w-full px-4 py-2 flex items-center justify-between text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-purple-900/20 transition">
                    <span class="font-medium text-sm"><i class="fas fa-th-large mr-2 text-purple-500"></i>Templates</span>
                    <i id="templatesIcon" class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div id="templatesContent" class="px-4 pb-3">
                    <div class="grid grid-cols-2 gap-2">
                        <div class="template-card cursor-pointer rounded-lg border border-gray-200 dark:border-purple-500/30 p-2 hover:border-purple-400 transition" data-template="business">
                            <div class="h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mb-1">
                                <i class="fas fa-briefcase text-white text-xl"></i>
                            </div>
                            <p class="text-xs text-center text-gray-600 dark:text-gray-400">Business</p>
                        </div>
                        <div class="template-card cursor-pointer rounded-lg border border-gray-200 dark:border-purple-500/30 p-2 hover:border-purple-400 transition" data-template="creative">
                            <div class="h-16 bg-gradient-to-br from-pink-500 to-orange-500 rounded-lg flex items-center justify-center mb-1">
                                <i class="fas fa-palette text-white text-xl"></i>
                            </div>
                            <p class="text-xs text-center text-gray-600 dark:text-gray-400">Creative</p>
                        </div>
                        <div class="template-card cursor-pointer rounded-lg border border-gray-200 dark:border-purple-500/30 p-2 hover:border-purple-400 transition" data-template="minimal">
                            <div class="h-16 bg-gradient-to-br from-gray-400 to-gray-600 rounded-lg flex items-center justify-center mb-1">
                                <i class="fas fa-circle text-white text-xl"></i>
                            </div>
                            <p class="text-xs text-center text-gray-600 dark:text-gray-400">Minimal</p>
                        </div>
                        <div class="template-card cursor-pointer rounded-lg border border-gray-200 dark:border-purple-500/30 p-2 hover:border-purple-400 transition" data-template="modern">
                            <div class="h-16 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-lg flex items-center justify-center mb-1">
                                <i class="fas fa-chart-line text-white text-xl"></i>
                            </div>
                            <p class="text-xs text-center text-gray-600 dark:text-gray-400">Modern</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Elements Section -->
            <div class="border-b border-gray-200 dark:border-purple-900/30">
                <button id="toggleElementsBtn" class="w-full px-4 py-2 flex items-center justify-between text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-purple-900/20 transition">
                    <span class="font-medium text-sm"><i class="fas fa-shapes mr-2 text-purple-500"></i>Elements</span>
                    <i id="elementsIcon" class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div id="elementsContent" class="px-4 pb-3">
                    <div class="grid grid-cols-4 gap-2">
                        <div class="element-item flex flex-col items-center gap-1 p-2 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-purple-900/20 transition" data-element="text">
                            <i class="fas fa-font text-gray-500 group-hover:text-purple-500 text-lg"></i>
                            <span class="text-xs text-gray-500">Text</span>
                        </div>
                        <div class="element-item flex flex-col items-center gap-1 p-2 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-purple-900/20 transition" data-element="rectangle">
                            <i class="fas fa-square text-gray-500 text-lg"></i>
                            <span class="text-xs text-gray-500">Shape</span>
                        </div>
                        <div class="element-item flex flex-col items-center gap-1 p-2 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-purple-900/20 transition" data-element="circle">
                            <i class="fas fa-circle text-gray-500 text-lg"></i>
                            <span class="text-xs text-gray-500">Circle</span>
                        </div>
                        <div class="element-item flex flex-col items-center gap-1 p-2 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-purple-900/20 transition" data-element="image">
                            <i class="fas fa-image text-gray-500 text-lg"></i>
                            <span class="text-xs text-gray-500">Image</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upload Section -->
            <div class="border-b border-gray-200 dark:border-purple-900/30">
                <button id="toggleUploadBtn" class="w-full px-4 py-2 flex items-center justify-between text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-purple-900/20 transition">
                    <span class="font-medium text-sm"><i class="fas fa-upload mr-2 text-purple-500"></i>Upload</span>
                    <i id="uploadIcon" class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div id="uploadContent" class="px-4 pb-3">
                    <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 dark:border-purple-900/30 rounded-lg cursor-pointer hover:border-purple-500 transition bg-gray-50 dark:bg-gray-900/50">
                        <div class="flex flex-col items-center justify-center pt-3">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-xl mb-1"></i>
                            <p class="text-xs text-gray-500">Click to upload image</p>
                        </div>
                        <input type="file" id="imageUpload" class="hidden" accept="image/*">
                    </label>
                </div>
            </div>
            
            <!-- Layers Section -->
            <div class="flex-1">
                <div class="px-4 py-2 border-b border-gray-200 dark:border-purple-900/30">
                    <h3 class="text-sm font-semibold text-purple-600 dark:text-purple-400 flex items-center gap-2">
                        <i class="fas fa-layer-group"></i> Layers
                    </h3>
                </div>
                <div id="layersList" class="p-2 space-y-1 max-h-48 overflow-y-auto">
                    <div class="text-center text-gray-500 text-xs py-4">No elements yet</div>
                </div>
            </div>
        </div>

        <!-- Center - Canvas -->
        <div class="flex-1 overflow-hidden flex flex-col">
            
            <!-- Canvas Container -->
            <div class="flex-1 overflow-auto p-4 canvas-container" id="canvasContainer">
                <div id="canvas" class="canvas" style="width: 800px; min-height: 500px; position: relative;">
                    <div class="absolute inset-0 flex items-center justify-center text-gray-400 dark:text-gray-600 pointer-events-none" id="emptyCanvasMessage">
                        <div class="text-center">
                            <i class="fas fa-paintbrush text-4xl mb-2 text-purple-400"></i>
                            <p class="text-sm">Describe your design using AI or choose a template</p>
                            <p class="text-xs mt-1">✨ Try: "Buat poster cafe minimalis"</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Loading State for AI -->
            <div id="aiLoading" class="hidden absolute inset-0 bg-black/50 backdrop-blur-sm z-40 items-center justify-center">
                <div class="bg-white dark:bg-gray-900 rounded-xl p-6 text-center shadow-2xl">
                    <div class="w-16 h-16 rounded-full loading-shimmer mx-auto mb-4"></div>
                    <p class="text-gray-700 dark:text-gray-300 font-medium">Sitri is designing...</p>
                    <p class="text-xs text-gray-500 mt-1">Creating your masterpiece with AI</p>
                </div>
            </div>
        </div>

        <!-- Right Panel - Properties -->
        <div class="w-72 bg-white dark:bg-gray-950 border-l border-gray-200 dark:border-purple-900/30 overflow-y-auto flex-shrink-0">
            
            <!-- Slide Properties -->
            <div class="p-4 border-b border-gray-200 dark:border-purple-900/30">
                <h3 class="text-sm font-semibold text-purple-600 dark:text-purple-400 mb-3">Canvas</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500 block mb-1">Background Color</label>
                        <div class="flex gap-2">
                            <input type="color" id="slideBgColor" value="#ffffff" class="w-10 h-10 rounded-lg border cursor-pointer">
                            <input type="text" id="slideBgColorText" value="#ffffff" class="flex-1 px-2 py-1 text-sm border rounded-lg bg-white dark:bg-gray-900">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Element Properties -->
            <div id="elementProperties" class="p-4 hidden">
                <h3 class="text-sm font-semibold text-purple-600 mb-3">Element</h3>
                <div class="space-y-3">
                    <div id="textProps" class="hidden">
                        <input type="text" id="elementText" class="w-full px-2 py-1 text-sm border rounded-lg">
                        <input type="number" id="elementFontSize" class="w-full px-2 py-1 text-sm border rounded-lg mt-2">
                        <input type="color" id="elementColor" class="w-full h-8 rounded-lg mt-2">
                    </div>
                    <div id="shapeProps" class="hidden">
                        <input type="color" id="elementFillColor" class="w-full h-8 rounded-lg">
                    </div>
                    <button id="deleteElementBtn" class="w-full bg-red-500 text-white text-xs py-1.5 rounded-lg hover:bg-red-600 transition">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ==================== STATE ====================
    let currentDesign = {
        background: '#ffffff',
        width: 800,
        height: 500,
        elements: []
    };
    let selectedElementId = null;
    let zoom = 100;
    let isDragging = false;
    let dragStartX, dragStartY, elementStartX, elementStartY;
    
    // DOM Elements
    const canvas = document.getElementById('canvas');
    const slideBgColor = document.getElementById('slideBgColor');
    const slideBgColorText = document.getElementById('slideBgColorText');
    const layersList = document.getElementById('layersList');
    const elementProperties = document.getElementById('elementProperties');
    const textProps = document.getElementById('textProps');
    const shapeProps = document.getElementById('shapeProps');
    
    // ==================== RENDER CANVAS ====================
    function renderCanvas() {
        canvas.style.width = currentDesign.width + 'px';
        canvas.style.minHeight = currentDesign.height + 'px';
        canvas.style.backgroundColor = currentDesign.background;
        canvas.style.transform = `scale(${zoom / 100})`;
        canvas.style.transformOrigin = 'top center';
        document.getElementById('zoomLevel').textContent = zoom + '%';
        
        const elementsHtml = currentDesign.elements.map(el => {
            const isSelected = selectedElementId === el.id;
            let styles = '';
            let content = '';
            
            if (el.type === 'text') {
                styles = `left: ${el.x}px; top: ${el.y}px; font-size: ${el.fontSize}px; color: ${el.color}; font-family: ${el.fontFamily || 'Inter'};`;
                content = `<div class="canvas-element ${isSelected ? 'selected' : ''}" style="${styles}" data-id="${el.id}" data-type="text">${el.content}</div>`;
            } else if (el.type === 'rectangle') {
                styles = `left: ${el.x}px; top: ${el.y}px; width: ${el.width}px; height: ${el.height}px; background: ${el.fillColor}; border-radius: ${el.borderRadius || 0}px;`;
                content = `<div class="canvas-element ${isSelected ? 'selected' : ''}" style="${styles}" data-id="${el.id}" data-type="rectangle"></div>`;
            } else if (el.type === 'circle') {
                styles = `left: ${el.x}px; top: ${el.y}px; width: ${el.width}px; height: ${el.height}px; background: ${el.fillColor}; border-radius: 50%;`;
                content = `<div class="canvas-element ${isSelected ? 'selected' : ''}" style="${styles}" data-id="${el.id}" data-type="circle"></div>`;
            } else if (el.type === 'image') {
                styles = `left: ${el.x}px; top: ${el.y}px; width: ${el.width}px; height: ${el.height}px;`;
                content = `<div class="canvas-element ${isSelected ? 'selected' : ''}" style="${styles}" data-id="${el.id}" data-type="image"><img src="${el.src}" style="width:100%;height:100%;object-fit:contain;"></div>`;
            }
            
            if (isSelected) {
                content = content.replace('</div>', '<div class="resize-handle resize-handle-se"></div></div>');
            }
            return content;
        }).join('');
        
        canvas.innerHTML = elementsHtml || '<div class="absolute inset-0 flex items-center justify-center text-gray-400 pointer-events-none" id="emptyCanvasMessage"><div class="text-center"><i class="fas fa-paintbrush text-4xl mb-2 text-purple-400"></i><p class="text-sm">Describe your design using AI or choose a template</p></div></div>';
        
        attachElementHandlers();
        updateLayersList();
    }
    
    function attachElementHandlers() {
        document.querySelectorAll('.canvas-element').forEach(el => {
            el.addEventListener('mousedown', (e) => {
                if (e.target.classList.contains('resize-handle')) {
                    startResize(e, el);
                } else {
                    selectElement(el.dataset.id);
                    startDrag(e, el);
                }
            });
            el.addEventListener('click', (e) => { e.stopPropagation(); selectElement(el.dataset.id); });
        });
        canvas.addEventListener('click', () => deselectElement());
    }
    
    function selectElement(id) {
        selectedElementId = id;
        const el = currentDesign.elements.find(e => e.id === id);
        if (el) {
            elementProperties.classList.remove('hidden');
            if (el.type === 'text') {
                textProps.classList.remove('hidden');
                shapeProps.classList.add('hidden');
                document.getElementById('elementText').value = el.content;
                document.getElementById('elementFontSize').value = el.fontSize;
                document.getElementById('elementColor').value = el.color;
            } else {
                textProps.classList.add('hidden');
                shapeProps.classList.remove('hidden');
                document.getElementById('elementFillColor').value = el.fillColor;
            }
        }
        renderCanvas();
    }
    
    function deselectElement() {
        selectedElementId = null;
        elementProperties.classList.add('hidden');
        renderCanvas();
    }
    
    function updateLayersList() {
        if (currentDesign.elements.length === 0) {
            layersList.innerHTML = '<div class="text-center text-gray-500 text-xs py-4">No elements yet</div>';
            return;
        }
        layersList.innerHTML = currentDesign.elements.map(el => `
            <div class="flex items-center justify-between px-2 py-1 rounded cursor-pointer hover:bg-gray-100 ${selectedElementId === el.id ? 'bg-purple-50' : ''}" onclick="selectElementById('${el.id}')">
                <span class="text-xs">${el.type === 'text' ? el.content.substring(0, 15) : el.type}</span>
                <button onclick="deleteElementById('${el.id}'); event.stopPropagation();" class="text-red-500 text-xs">✕</button>
            </div>
        `).join('');
    }
    
    function addElement(type) {
        const newId = 'elem_' + Date.now();
        let newEl = {};
        if (type === 'text') {
            newEl = { id: newId, type: 'text', content: 'New Text', x: 100, y: 100, fontSize: 16, color: '#000000', fontFamily: 'Inter' };
        } else if (type === 'rectangle') {
            newEl = { id: newId, type: 'rectangle', x: 100, y: 100, width: 120, height: 80, fillColor: '#8b5cf6', borderRadius: 8 };
        } else if (type === 'circle') {
            newEl = { id: newId, type: 'circle', x: 100, y: 100, width: 80, height: 80, fillColor: '#8b5cf6' };
        } else if (type === 'image') {
            newEl = { id: newId, type: 'image', x: 100, y: 100, width: 150, height: 150, src: 'https://placehold.co/150x150' };
        }
        currentDesign.elements.push(newEl);
        selectedElementId = newId;
        renderCanvas();
        saveToLocal();
    }
    
    function deleteElement(id) {
        currentDesign.elements = currentDesign.elements.filter(e => e.id !== id);
        if (selectedElementId === id) selectedElementId = null;
        renderCanvas();
        saveToLocal();
    }
    
    function startDrag(e, element) {
        isDragging = true;
        const el = currentDesign.elements.find(e => e.id === element.dataset.id);
        if (!el) return;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        elementStartX = el.x;
        elementStartY = el.y;
        document.addEventListener('mousemove', onDrag);
        document.addEventListener('mouseup', stopDrag);
    }
    
    function onDrag(e) {
        if (!isDragging) return;
        const el = currentDesign.elements.find(e => e.id === selectedElementId);
        if (el) {
            el.x = Math.max(0, Math.min(elementStartX + (e.clientX - dragStartX), currentDesign.width - (el.width || 100)));
            el.y = Math.max(0, Math.min(elementStartY + (e.clientY - dragStartY), currentDesign.height - (el.height || 50)));
            renderCanvas();
        }
    }
    
    function stopDrag() {
        isDragging = false;
        document.removeEventListener('mousemove', onDrag);
        document.removeEventListener('mouseup', stopDrag);
        saveToLocal();
    }
    
    function startResize(e, element) {
        e.stopPropagation();
        isDragging = true;
        const el = currentDesign.elements.find(e => e.id === element.dataset.id);
        if (!el) return;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        elementStartX = el.width || 100;
        elementStartY = el.height || 50;
        document.addEventListener('mousemove', onResize);
        document.addEventListener('mouseup', stopResize);
    }
    
    function onResize(e) {
        if (!isDragging) return;
        const el = currentDesign.elements.find(e => e.id === selectedElementId);
        if (el) {
            el.width = Math.max(30, elementStartX + (e.clientX - dragStartX));
            el.height = Math.max(30, elementStartY + (e.clientY - dragStartY));
            renderCanvas();
        }
    }
    
    function stopResize() {
        isDragging = false;
        document.removeEventListener('mousemove', onResize);
        document.removeEventListener('mouseup', stopResize);
        saveToLocal();
    }
    
    // ==================== AI GENERATE DESIGN ====================
    async function aiGenerateDesign() {
        const prompt = document.getElementById('aiPrompt').value.trim();
        const designType = document.getElementById('designType').value;
        
        if (!prompt) {
            alert('Please describe the design you want to create');
            return;
        }
        
        // Show loading
        const loadingDiv = document.getElementById('aiLoading');
        loadingDiv.classList.remove('hidden');
        loadingDiv.classList.add('flex');
        
        // Simulate AI processing
        setTimeout(() => {
            // Clear existing design
            currentDesign = {
                background: '#ffffff',
                width: designType === 'instagram' ? 1080 : 800,
                height: designType === 'instagram' ? 1080 : (designType === 'presentation' ? 600 : 500),
                elements: []
            };
            
            // Parse prompt untuk generate elements
            const promptLower = prompt.toLowerCase();
            let elements = [];
            let bgColor = '#ffffff';
            
            // Determine background color based on prompt
            if (promptLower.includes('cafe') || promptLower.includes('coffee')) {
                bgColor = '#f5e6d3';
                elements.push({ id: 'ai_' + Date.now() + '_1', type: 'text', content: 'Coffee & Co', x: 200, y: 200, fontSize: 48, color: '#6b3e1c', fontFamily: 'Georgia' });
                elements.push({ id: 'ai_' + Date.now() + '_2', type: 'text', content: prompt, x: 200, y: 280, fontSize: 20, color: '#8b5e3c', fontFamily: 'Inter' });
            } else if (promptLower.includes('modern') || promptLower.includes('tech')) {
                bgColor = '#1a1a2e';
                elements.push({ id: 'ai_' + Date.now() + '_1', type: 'rectangle', x: 50, y: 50, width: 700, height: 400, fillColor: '#16213e', borderRadius: 12 });
                elements.push({ id: 'ai_' + Date.now() + '_2', type: 'text', content: 'INNOVATION', x: 100, y: 150, fontSize: 36, color: '#e94560', fontFamily: 'Arial' });
                elements.push({ id: 'ai_' + Date.now() + '_3', type: 'text', content: prompt, x: 100, y: 220, fontSize: 18, color: '#ffffff', fontFamily: 'Inter' });
            } else if (promptLower.includes('wedding') || promptLower.includes('invitation')) {
                bgColor = '#fff5f5';
                elements.push({ id: 'ai_' + Date.now() + '_1', type: 'circle', x: 300, y: 150, width: 200, height: 200, fillColor: '#fecdd3' });
                elements.push({ id: 'ai_' + Date.now() + '_2', type: 'text', content: 'Wedding Invitation', x: 250, y: 280, fontSize: 32, color: '#b83b5e', fontFamily: 'Georgia' });
                elements.push({ id: 'ai_' + Date.now() + '_3', type: 'text', content: prompt, x: 200, y: 340, fontSize: 16, color: '#9b4d6e', fontFamily: 'Inter' });
            } else {
                // Default creative design
                bgColor = '#f0f4ff';
                elements.push({ id: 'ai_' + Date.now() + '_1', type: 'rectangle', x: 0, y: 0, width: currentDesign.width, height: 100, fillColor: '#8b5cf6', borderRadius: 0 });
                elements.push({ id: 'ai_' + Date.now() + '_2', type: 'text', content: prompt.substring(0, 30), x: 50, y: 200, fontSize: 32, color: '#1e1e2e', fontFamily: 'Inter' });
                elements.push({ id: 'ai_' + Date.now() + '_3', type: 'text', content: 'AI Generated Design', x: 50, y: 260, fontSize: 16, color: '#666666', fontFamily: 'Inter' });
            }
            
            currentDesign.background = bgColor;
            currentDesign.elements = elements;
            selectedElementId = null;
            
            renderCanvas();
            updateLayersList();
            saveToLocal();
            
            loadingDiv.classList.add('hidden');
            loadingDiv.classList.remove('flex');
            
            alert('✨ Design generated! You can now edit the elements.');
        }, 2000);
    }
    
    // ==================== SAVE & EXPORT ====================
    function saveToLocal() {
        localStorage.setItem('sitri_design', JSON.stringify(currentDesign));
    }
    
    function loadFromLocal() {
        const saved = localStorage.getItem('sitri_design');
        if (saved) {
            try {
                const data = JSON.parse(saved);
                currentDesign = data;
                renderCanvas();
                updateLayersList();
                slideBgColor.value = currentDesign.background;
                slideBgColorText.value = currentDesign.background;
            } catch(e) {}
        }
    }
    
    function exportDesign() {
        html2canvas(canvas.querySelector('.canvas') || canvas).then(canvas => {
            const link = document.createElement('a');
            link.download = 'design.png';
            link.href = canvas.toDataURL();
            link.click();
        }).catch(() => {
            alert('Export feature ready! (html2canvas needed)');
        });
    }
    
    function zoomIn() { zoom = Math.min(zoom + 10, 200); renderCanvas(); }
    function zoomOut() { zoom = Math.max(zoom - 10, 50); renderCanvas(); }
    
    // ==================== EVENT LISTENERS ====================
    document.getElementById('aiGenerateBtn')?.addEventListener('click', aiGenerateDesign);
    document.getElementById('zoomInBtn')?.addEventListener('click', zoomIn);
    document.getElementById('zoomOutBtn')?.addEventListener('click', zoomOut);
    document.getElementById('saveDesignBtn')?.addEventListener('click', saveToLocal);
    document.getElementById('exportDesignBtn')?.addEventListener('click', exportDesign);
    document.getElementById('deleteElementBtn')?.addEventListener('click', () => { if (selectedElementId) deleteElement(selectedElementId); });
    
    document.getElementById('elementText')?.addEventListener('input', (e) => {
        const el = currentDesign.elements.find(el => el.id === selectedElementId);
        if (el && el.type === 'text') { el.content = e.target.value; renderCanvas(); saveToLocal(); }
    });
    document.getElementById('elementFontSize')?.addEventListener('input', (e) => {
        const el = currentDesign.elements.find(el => el.id === selectedElementId);
        if (el && el.type === 'text') { el.fontSize = parseInt(e.target.value); renderCanvas(); saveToLocal(); }
    });
    document.getElementById('elementColor')?.addEventListener('input', (e) => {
        const el = currentDesign.elements.find(el => el.id === selectedElementId);
        if (el && el.type === 'text') { el.color = e.target.value; renderCanvas(); saveToLocal(); }
    });
    document.getElementById('elementFillColor')?.addEventListener('input', (e) => {
        const el = currentDesign.elements.find(el => el.id === selectedElementId);
        if (el && (el.type === 'rectangle' || el.type === 'circle')) { el.fillColor = e.target.value; renderCanvas(); saveToLocal(); }
    });
    
    slideBgColor.addEventListener('input', () => {
        currentDesign.background = slideBgColor.value;
        slideBgColorText.value = slideBgColor.value;
        renderCanvas();
        saveToLocal();
    });
    slideBgColorText.addEventListener('input', () => {
        currentDesign.background = slideBgColorText.value;
        slideBgColor.value = slideBgColorText.value;
        renderCanvas();
        saveToLocal();
    });
    
    document.querySelectorAll('.template-card').forEach(t => {
        t.addEventListener('click', () => {
            const type = t.dataset.template;
            const colors = { business: '#1e3a5f', creative: '#831843', minimal: '#f5f5f5', modern: '#0f766e' };
            currentDesign.background = colors[type] || '#ffffff';
            currentDesign.elements = [];
            slideBgColor.value = currentDesign.background;
            slideBgColorText.value = currentDesign.background;
            renderCanvas();
            saveToLocal();
            alert(`Template "${type}" applied! Use AI to add content.`);
        });
    });
    
    document.querySelectorAll('.element-item').forEach(el => {
        el.addEventListener('click', () => addElement(el.dataset.element));
    });
    
    document.getElementById('imageUpload')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                addElement('image');
                const newEl = currentDesign.elements[currentDesign.elements.length - 1];
                if (newEl) newEl.src = ev.target.result;
                renderCanvas();
                saveToLocal();
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Toggle sections
    ['Templates', 'Elements', 'Upload'].forEach(section => {
        const btn = document.getElementById(`toggle${section}Btn`);
        const content = document.getElementById(`${section.toLowerCase()}Content`);
        const icon = document.getElementById(`${section.toLowerCase()}Icon`);
        if (btn && content) {
            let open = true;
            btn.addEventListener('click', () => {
                open = !open;
                content.style.display = open ? 'block' : 'none';
                icon.classList.toggle('fa-chevron-down', open);
                icon.classList.toggle('fa-chevron-right', !open);
            });
        }
    });
    
    // Sidebar collapse handler
    function handleSidebarCollapse() {
        const ds = document.getElementById('desktopSidebar');
        const lp = document.getElementById('designLeftPanel');
        if (ds && lp) {
            if (ds.classList.contains('sidebar-hidden')) {
                lp.style.width = '0'; lp.style.overflow = 'hidden'; lp.style.padding = '0'; lp.style.margin = '0'; lp.style.borderRight = 'none';
            } else {
                lp.style.width = ''; lp.style.overflow = ''; lp.style.padding = ''; lp.style.margin = ''; lp.style.borderRight = '';
            }
        }
    }
    setTimeout(handleSidebarCollapse, 150);
    window.addEventListener('sidebarToggled', handleSidebarCollapse);
    
    // Expose globals
    window.selectElementById = (id) => selectElement(id);
    window.deleteElementById = (id) => deleteElement(id);
    
    // Initialize
    loadFromLocal();
    renderCanvas();
</script>
@endpush
@endsection