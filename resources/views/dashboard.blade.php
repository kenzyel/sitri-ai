@extends('layouts.app')

@section('title', 'Chat')

@section('content')
<div class="max-w-4xl mx-auto px-4 md:px-6 py-8 pb-32 lg:pb-8">
    
    <!-- Welcome Message -->
    <div id="welcomeMessage" class="flex flex-col items-center justify-center min-h-[60vh] text-center animate-fadeIn">
        <div class="w-24 h-24 gradient-sitri rounded-2xl flex items-center justify-center mb-5 shadow-md dark:shadow-2xl">
            <i class="fas fa-robot text-4xl text-white"></i>
        </div>
        <h2 class="text-3xl font-bold gradient-sitri-text mb-3">Welcome to Sitri</h2>
        <p class="text-gray-600 dark:text-gray-400 max-w-md mb-6">Your intelligent assistant, ready to help.</p>
        
        <!-- Example prompts -->
        <div class="flex flex-wrap gap-2 justify-center">
            <button class="example-prompt px-4 py-2 bg-gray-100 dark:bg-purple-900/30 hover:bg-gray-200 dark:hover:bg-purple-800/50 rounded-full text-sm text-gray-700 dark:text-purple-300 transition border border-gray-200 dark:border-purple-500/30">Buatkan presentasi</button>
            <button class="example-prompt px-4 py-2 bg-gray-100 dark:bg-purple-900/30 hover:bg-gray-200 dark:hover:bg-purple-800/50 rounded-full text-sm text-gray-700 dark:text-purple-300 transition border border-gray-200 dark:border-purple-500/30">Analisis data</button>
            <button class="example-prompt px-4 py-2 bg-gray-100 dark:bg-purple-900/30 hover:bg-gray-200 dark:hover:bg-purple-800/50 rounded-full text-sm text-gray-700 dark:text-purple-300 transition border border-gray-200 dark:border-purple-500/30">Generate kode</button>
            <button class="example-prompt px-4 py-2 bg-gray-100 dark:bg-purple-900/30 hover:bg-gray-200 dark:hover:bg-purple-800/50 rounded-full text-sm text-gray-700 dark:text-purple-300 transition border border-gray-200 dark:border-purple-500/30">Desain slide</button>
        </div>
    </div>
    
    <!-- Chat Messages Area -->
    <div id="chatMessages" class="space-y-4">
        <!-- Messages will appear here -->
    </div>
</div>

<!-- Fixed Input Area -->
<div class="fixed bottom-0 left-0 right-0 bg-white/95 dark:bg-gray-950/95 backdrop-blur-md border-t border-gray-200 dark:border-purple-900/30 p-4 z-30 transition-all duration-300 shadow-lg dark:shadow-xl"
     id="inputArea">
    <div class="max-w-4xl mx-auto">
        
        <div id="filePreview" class="hidden mb-3 flex flex-wrap gap-2"></div>
        
        <div class="flex items-end gap-3 bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-purple-500/30 shadow-sm dark:shadow-lg focus-within:border-purple-400 dark:focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-200 dark:focus-within:ring-purple-500/20 transition-all duration-200">
            
            <textarea id="messageInput" rows="1" 
                      placeholder="Tanya atau upload file..."
                      class="flex-1 px-4 py-3 bg-transparent border-0 focus:outline-none resize-none text-gray-800 dark:text-gray-200 placeholder:text-gray-400 dark:placeholder:text-gray-500 text-sm max-h-32 min-h-[44px]"></textarea>
            
            <div class="flex items-center gap-1 px-2 pb-2">
                <label for="fileUpload" class="cursor-pointer text-gray-500 dark:text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 transition p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-purple-900/30">
                    <i class="fas fa-paperclip text-lg"></i>
                    <input type="file" id="fileUpload" multiple class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,.jpg,.jpeg,.png,.gif">
                </label>
                
                <button id="voiceBtn" class="text-gray-500 dark:text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 transition p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-purple-900/30">
                    <i class="fas fa-microphone text-lg"></i>
                </button>
                
                <button id="sendBtn" class="gradient-sitri text-white p-2 rounded-xl hover:opacity-90 transition-all duration-200 shadow-md min-w-[40px]">
                    <i class="fas fa-paper-plane text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // File upload handling
    const fileUpload = document.getElementById('fileUpload');
    const filePreview = document.getElementById('filePreview');
    let selectedFiles = [];
    
    fileUpload.addEventListener('change', (e) => {
        const files = Array.from(e.target.files);
        selectedFiles = [...selectedFiles, ...files];
        updateFilePreview();
    });
    
    function updateFilePreview() {
        if (selectedFiles.length === 0) {
            filePreview.classList.add('hidden');
            filePreview.innerHTML = '';
            return;
        }
        
        filePreview.classList.remove('hidden');
        filePreview.innerHTML = selectedFiles.map((file, index) => `
            <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-500/30 rounded-lg px-3 py-1.5 flex items-center gap-2 text-sm animate-fadeIn">
                <i class="fas fa-file text-purple-500 dark:text-purple-400 text-xs"></i>
                <span class="text-gray-700 dark:text-gray-300 text-xs max-w-[150px] truncate">${file.name}</span>
                <button onclick="removeFile(${index})" class="text-gray-500 dark:text-gray-500 hover:text-red-500 transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        `).join('');
    }
    
    window.removeFile = (index) => {
        selectedFiles.splice(index, 1);
        updateFilePreview();
        fileUpload.value = '';
    };
    
    // Send message
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.getElementById('chatMessages');
    const welcomeDiv = document.getElementById('welcomeMessage');
    
    function addMessage(role, content, files = []) {
        if (welcomeDiv && chatMessages.children.length === 0) {
            welcomeDiv.style.display = 'none';
        }
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex gap-3 animate-fadeIn mb-4 ${role === 'user' ? 'justify-end' : ''}`;
        
        if (role === 'user') {
            messageDiv.innerHTML = `
                <div class="flex-1 flex justify-end">
                    <div class="gradient-sitri text-white rounded-2xl rounded-tr-sm px-4 py-2 max-w-[80%] shadow-md">
                        <p class="text-sm">${escapeHtml(content)}</p>
                        ${files.length > 0 ? `<div class="mt-2 flex flex-wrap gap-1">${files.map(f => `<span class="text-xs bg-white/20 rounded px-2 py-0.5"><i class="fas fa-file"></i> ${f.name}</span>`).join('')}</div>` : ''}
                        <span class="text-[10px] text-white/70 block text-right mt-1">${new Date().toLocaleTimeString()}</span>
                    </div>
                </div>
                <div class="w-8 h-8 bg-gray-200 dark:bg-gray-800 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-gray-600 dark:text-gray-400 text-sm"></i>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="w-8 h-8 gradient-sitri rounded-full flex items-center justify-center flex-shrink-0 shadow-md">
                    <i class="fas fa-robot text-white text-xs"></i>
                </div>
                <div class="flex-1">
                    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-purple-500/20 rounded-2xl rounded-tl-sm px-4 py-2 shadow-sm">
                        <p class="text-gray-800 dark:text-gray-300 text-sm leading-relaxed">${escapeHtml(content)}</p>
                        <span class="text-[10px] text-gray-400 dark:text-gray-500 block text-left mt-1">${new Date().toLocaleTimeString()}</span>
                    </div>
                </div>
            `;
        }
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function sendMessage() {
        const message = messageInput.value.trim();
        if (!message && selectedFiles.length === 0) return;
        
        addMessage('user', message || '(Upload file)', selectedFiles);
        
        setTimeout(() => {
            let response = "Terima kasih! ";
            if (selectedFiles.length > 0) {
                response += `Saya terima ${selectedFiles.length} file. `;
            }
            if (message) {
                response += `Pesan: "${message}". `;
            }
            response += "Sedang diproses.";
            addMessage('assistant', response);
        }, 500);
        
        messageInput.value = '';
        selectedFiles = [];
        updateFilePreview();
        fileUpload.value = '';
        messageInput.style.height = 'auto';
    }
    
    sendBtn.addEventListener('click', sendMessage);
    
    messageInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 128) + 'px';
    });
    
    document.getElementById('voiceBtn')?.addEventListener('click', () => {
        alert('Voice input akan segera hadir!');
    });
    
    document.querySelectorAll('.example-prompt').forEach(btn => {
        btn.addEventListener('click', () => {
            messageInput.value = btn.innerText;
            sendMessage();
        });
    });
</script>
@endpush
@endsection