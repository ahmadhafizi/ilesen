/**
 * MPS Bot - Main JavaScript
 * Handles state management, chat functionality, and API interactions
 */

// ============================================
// Application State
// ============================================

const MPSBot = {
    // Current state: 'landing' or 'chat'
    currentState: 'landing',
    
    // Messages array
    messages: [],
    
    // Session ID for tracking conversation
    sessionId: null,
    
    // Is currently waiting for response
    isWaitingResponse: false,
    
    // DOM Elements (cached)
    elements: {},
    
    /**
     * Initialize the application
     */
    init() {
        console.log('MPS Bot initializing...');
        
        // Generate session ID
        this.sessionId = this.generateSessionId();
        
        // Cache DOM elements
        this.cacheElements();
        
        // Bind event listeners
        this.bindEvents();
        
        console.log('MPS Bot ready!');
    },
    
    /**
     * Cache all DOM elements
     */
    cacheElements() {
        // Landing state elements
        this.elements.landingState = document.getElementById('landingState');
        this.elements.mainInput = document.getElementById('mainInput');
        this.elements.btnSend = document.getElementById('btnSend');
        this.elements.btnClose = document.getElementById('btnClose');
        this.elements.questionCards = document.querySelectorAll('.question-card');
        
        // Chat state elements
        this.elements.chatState = document.getElementById('chatState');
        this.elements.chatInput = document.getElementById('chatInput');
        this.elements.btnSendChat = document.getElementById('btnSendChat');
        this.elements.btnBack = document.getElementById('btnBack');
        this.elements.btnCloseChat = document.getElementById('btnCloseChat');
        this.elements.messagesScroll = document.getElementById('messagesScroll');
        this.elements.quickReplyChips = document.querySelectorAll('.quick-reply-chip');
    },
    
    /**
     * Bind all event listeners
     */
    bindEvents() {
        // Landing input - Enter key
        this.elements.mainInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.handleMainInputSend();
            }
        });
        
        // Landing send button
        this.elements.btnSend.addEventListener('click', () => {
            this.handleMainInputSend();
        });
        
        // Close button (Landing)
        this.elements.btnClose.addEventListener('click', () => {
            this.handleClose();
        });
        
        // Question cards (Soalan Popular)
        this.elements.questionCards.forEach(card => {
            card.addEventListener('click', () => {
                const question = card.getAttribute('data-question');
                this.handleQuickQuestion(question);
            });
        });
        
        // Chat input - Enter key
        this.elements.chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.handleChatInputSend();
            }
        });
        
        // Chat send button
        this.elements.btnSendChat.addEventListener('click', () => {
            this.handleChatInputSend();
        });
        
        // Back button
        this.elements.btnBack.addEventListener('click', () => {
            this.switchToLanding();
        });
        
        // Close button (Chat)
        this.elements.btnCloseChat.addEventListener('click', () => {
            this.handleClose();
        });
        
        // Quick reply chips
        this.elements.quickReplyChips.forEach(chip => {
            chip.addEventListener('click', () => {
                const question = chip.getAttribute('data-question');
                this.sendMessage(question);
            });
        });
    },
    
    /**
     * Handle main input send (from landing page)
     */
    handleMainInputSend() {
        const message = this.elements.mainInput.value.trim();
        
        if (!message) {
            this.showInputError('Sila masukkan soalan…');
            return;
        }
        
        // Clear input
        this.elements.mainInput.value = '';
        
        // Switch to chat mode and send message
        this.switchToChat();
        
        // Small delay to allow transition to complete
        setTimeout(() => {
            this.sendMessage(message);
        }, 100);
    },
    
    /**
     * Handle quick question click (Option A: immediate send)
     */
    handleQuickQuestion(question) {
        // Switch to chat mode
        this.switchToChat();
        
        // Small delay to allow transition to complete
        setTimeout(() => {
            this.sendMessage(question);
        }, 100);
    },
    
    /**
     * Handle chat input send
     */
    handleChatInputSend() {
        const message = this.elements.chatInput.value.trim();
        
        if (!message) {
            return;
        }
        
        // Clear input
        this.elements.chatInput.value = '';
        
        // Send message
        this.sendMessage(message);
    },
    
    /**
     * Send a message
     */
    async sendMessage(messageText) {
        if (this.isWaitingResponse) {
            console.log('Already waiting for response...');
            return;
        }
        
        // Add user message
        this.addMessage('user', messageText);
        
        // Show typing indicator
        this.showTypingIndicator();
        
        // Disable send buttons
        this.setLoadingState(true);
        
        try {
            // Call API
            const response = await this.callAPI(messageText);
            
            // Hide typing indicator
            this.hideTypingIndicator();
            
            // Add bot response
            this.addMessage('bot', response.reply);
            
            // Handle suggestions if provided
            if (response.suggestions && response.suggestions.length > 0) {
                this.updateQuickReplies(response.suggestions);
            }
            
        } catch (error) {
            console.error('Error sending message:', error);
            
            // Hide typing indicator
            this.hideTypingIndicator();
            
            // Show error message
            this.addMessage('bot', 'Maaf, sistem sedang sibuk. Sila cuba lagi.');
        } finally {
            // Enable send buttons
            this.setLoadingState(false);
        }
    },
    
    /**
     * Call the backend API
     */
    async callAPI(message) {
        this.isWaitingResponse = true;
        
        try {
            const response = await fetch('/mpsbot/ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCSRFToken()
                },
                body: JSON.stringify({
                    message: message,
                    session_id: this.sessionId
                })
            });
            
            if (!response.ok) {
                throw new Error('API request failed');
            }
            
            const data = await response.json();
            return data;
            
        } catch (error) {
            console.error('API call error:', error);
            
            // Return mock response for demo/development
            return this.getMockResponse(message);
            
        } finally {
            this.isWaitingResponse = false;
        }
    },
    
    /**
     * Get mock response (for demo/development)
     */
    getMockResponse(message) {
        // Simulate API delay
        return new Promise((resolve) => {
            setTimeout(() => {
                const responses = {
                    'ada deposit': {
                        reply: 'Ya, untuk lesen penjaja, deposit diperlukan sebanyak RM50 hingga RM200 bergantung pada jenis dan lokasi perniagaan. Deposit ini akan dikembalikan selepas tamat tempoh lesen jika tiada pelanggaran.',
                        suggestions: ['Cara mohon lesen', 'Dokumen diperlukan', 'Tempoh kelulusan']
                    },
                    'boleh batal lesen': {
                        reply: 'Ya, anda boleh membuat permohonan pembatalan lesen. Sila kemukakan borang pembatalan di Pejabat MPS bersama salinan lesen asal. Deposit akan dipulangkan dalam tempoh 14 hari bekerja.',
                        suggestions: ['Proses pembatalan', 'Syarat pemulangan deposit', 'Borang pembatalan']
                    },
                    'perlukah pamer lesen': {
                        reply: 'Ya, adalah wajib untuk memaparkan lesen perniagaan di tempat yang mudah dilihat oleh orang awam dan pegawai penguatkuasa. Kegagalan berbuat demikian boleh dikenakan kompaun.',
                        suggestions: ['Cara pamer yang betul', 'Penalti jika tidak pamer', 'Saiz lesen']
                    },
                    'tempoh proses': {
                        reply: 'Tempoh pemprosesan permohonan lesen adalah antara 14 hingga 21 hari bekerja selepas dokumen lengkap diterima. Anda boleh semak status permohonan melalui portal i-Lesen atau hubungi bahagian khidmat pelanggan.',
                        suggestions: ['Semak status permohonan', 'Hubungi MPS', 'Dokumen diperlukan']
                    },
                    'pembaharuan': {
                        reply: 'Pembaharuan lesen perlu dibuat 30 hari sebelum tarikh tamat. Anda boleh membaharui secara online melalui portal i-Lesen atau datang terus ke kaunter MPS. Yuran pembaharuan adalah sama seperti yuran lesen baru.',
                        suggestions: ['Cara pembaharuan online', 'Yuran pembaharuan', 'Dokumen diperlukan']
                    },
                    'panduan i-lesen': {
                        reply: 'i-Lesen adalah sistem dalam talian untuk pengurusan lesen MPS. Anda boleh mohon lesen baru, membuat pembaharuan, semak status, dan cetak salinan lesen melalui sistem ini. Daftar akaun di portal.mps.gov.my/i-lesen',
                        suggestions: ['Cara daftar akaun', 'Login i-Lesen', 'Tutorial penggunaan']
                    }
                };
                
                // Find matching response
                const lowerMessage = message.toLowerCase();
                for (const [key, value] of Object.entries(responses)) {
                    if (lowerMessage.includes(key)) {
                        resolve(value);
                        return;
                    }
                }
                
                // Default response
                resolve({
                    reply: 'Terima kasih atas soalan anda. Untuk maklumat lanjut mengenai "' + message + '", sila hubungi Bahagian Khidmat Pelanggan MPS di talian 03-6137 3000 atau email ke info@mps.gov.my. Kami sedia membantu!',
                    suggestions: ['Hubungi MPS', 'Soalan popular', 'Info am lesen']
                });
            }, 1500); // Simulate 1.5s API delay
        });
    },
    
    /**
     * Add a message to the chat
     */
    addMessage(sender, text) {
        const messageObj = {
            sender: sender,
            text: text,
            time: new Date()
        };
        
        this.messages.push(messageObj);
        
        // Create message element
        const messageEl = this.createMessageElement(messageObj);
        
        // Remove welcome message if this is the first message
        if (this.messages.length === 1) {
            const welcomeEl = this.elements.messagesScroll.querySelector('.chat-welcome');
            if (welcomeEl) {
                welcomeEl.remove();
            }
        }
        
        // Append to messages container
        this.elements.messagesScroll.appendChild(messageEl);
        
        // Scroll to bottom
        this.scrollToBottom();
    },
    
    /**
     * Create message element
     */
    createMessageElement(messageObj) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${messageObj.sender}`;
        
        const bubbleDiv = document.createElement('div');
        bubbleDiv.className = 'message-bubble';
        bubbleDiv.textContent = messageObj.text;
        
        const timeDiv = document.createElement('div');
        timeDiv.className = 'message-time';
        timeDiv.textContent = this.formatTime(messageObj.time);
        
        bubbleDiv.appendChild(timeDiv);
        messageDiv.appendChild(bubbleDiv);
        
        return messageDiv;
    },
    
    /**
     * Show typing indicator
     */
    showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message bot typing-message';
        typingDiv.id = 'typingIndicator';
        
        const bubbleDiv = document.createElement('div');
        bubbleDiv.className = 'message-bubble';
        
        const indicatorDiv = document.createElement('div');
        indicatorDiv.className = 'typing-indicator';
        indicatorDiv.innerHTML = `
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        `;
        
        bubbleDiv.appendChild(indicatorDiv);
        typingDiv.appendChild(bubbleDiv);
        
        this.elements.messagesScroll.appendChild(typingDiv);
        this.scrollToBottom();
    },
    
    /**
     * Hide typing indicator
     */
    hideTypingIndicator() {
        const typingEl = document.getElementById('typingIndicator');
        if (typingEl) {
            typingEl.remove();
        }
    },
    
    /**
     * Update quick reply chips
     */
    updateQuickReplies(suggestions) {
        // This would dynamically update the quick reply chips
        // For now, we'll keep the static ones
        console.log('Suggestions received:', suggestions);
    },
    
    /**
     * Switch from landing to chat state
     */
    switchToChat() {
        this.currentState = 'chat';
        
        // Hide landing, show chat
        this.elements.landingState.style.display = 'none';
        this.elements.chatState.style.display = 'flex';
        
        // Focus on chat input
        setTimeout(() => {
            this.elements.chatInput.focus();
        }, 100);
    },
    
    /**
     * Switch from chat to landing state
     */
    switchToLanding() {
        this.currentState = 'landing';
        
        // Hide chat, show landing
        this.elements.chatState.style.display = 'none';
        this.elements.landingState.style.display = 'block';
        
        // Clear messages (optional - keep conversation if needed)
        // this.clearMessages();
    },
    
    /**
     * Clear all messages
     */
    clearMessages() {
        this.messages = [];
        
        // Reset messages scroll
        this.elements.messagesScroll.innerHTML = `
            <div class="chat-welcome">
                <div class="welcome-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <p>Hai! Saya MPS Bot. Tanya saya apa-apa tentang lesen Majlis Perbandaran Selayang.</p>
            </div>
        `;
    },
    
    /**
     * Handle close button
     */
    handleClose() {
        // In a real application, this might close a modal or redirect
        if (confirm('Adakah anda pasti ingin menutup MPS Bot?')) {
            console.log('Closing MPS Bot...');
            // window.close() or redirect to homepage
            window.location.href = '/';
        }
    },
    
    /**
     * Set loading state (disable/enable buttons)
     */
    setLoadingState(isLoading) {
        this.elements.btnSend.disabled = isLoading;
        this.elements.btnSendChat.disabled = isLoading;
        
        if (isLoading) {
            // Show spinner on send button
            const spinner = document.createElement('div');
            spinner.className = 'spinner';
            spinner.id = 'sendSpinner';
            
            const icon = this.elements.btnSendChat.querySelector('i');
            if (icon) {
                icon.style.display = 'none';
            }
            this.elements.btnSendChat.appendChild(spinner);
            
        } else {
            // Remove spinner
            const spinner = document.getElementById('sendSpinner');
            if (spinner) {
                spinner.remove();
            }
            
            const icon = this.elements.btnSendChat.querySelector('i');
            if (icon) {
                icon.style.display = 'block';
            }
        }
    },
    
    /**
     * Show input error
     */
    showInputError(message) {
        // Add red border to input
        this.elements.mainInput.style.borderColor = '#EF4444';
        
        // Shake animation
        this.elements.mainInput.parentElement.classList.add('shake');
        
        setTimeout(() => {
            this.elements.mainInput.style.borderColor = '';
            this.elements.mainInput.parentElement.classList.remove('shake');
        }, 500);
        
        console.warn('Input error:', message);
    },
    
    /**
     * Scroll messages to bottom
     */
    scrollToBottom() {
        setTimeout(() => {
            this.elements.messagesScroll.scrollTop = this.elements.messagesScroll.scrollHeight;
        }, 100);
    },
    
    /**
     * Format time for message timestamp
     */
    formatTime(date) {
        const hours = date.getHours().toString().padStart(2, '0');
        const minutes = date.getMinutes().toString().padStart(2, '0');
        return `${hours}:${minutes}`;
    },
    
    /**
     * Generate unique session ID
     */
    generateSessionId() {
        return 'sess_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    },
    
    /**
     * Get CSRF token from meta tag or cookie
     */
    getCSRFToken() {
        // Try to get from meta tag (Laravel default)
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            return metaTag.getAttribute('content');
        }
        
        // Try to get from cookie
        const cookies = document.cookie.split(';');
        for (let cookie of cookies) {
            const [name, value] = cookie.trim().split('=');
            if (name === 'XSRF-TOKEN') {
                return decodeURIComponent(value);
            }
        }
        
        // Return empty if not found (for demo mode)
        return '';
    }
};

// ============================================
// Initialize when DOM is ready
// ============================================

document.addEventListener('DOMContentLoaded', () => {
    MPSBot.init();
});

// ============================================
// Export for external access (optional)
// ============================================

window.MPSBot = MPSBot;
