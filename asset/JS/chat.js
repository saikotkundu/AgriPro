// Real-time Chat JavaScript
class ChatApp {
    constructor() {
        this.messagesContainer = document.getElementById('chat-messages');
        this.messageInput = document.getElementById('message-input');
        this.sendButton = document.getElementById('send-button');
        this.typingIndicator = document.getElementById('typing-indicator');
        this.lastMessageId = 0;
        this.isTyping = false;
        this.typingTimeout = null;
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.loadMessages();
        this.startPolling();
    }
    
    setupEventListeners() {
        this.sendButton.addEventListener('click', () => this.sendMessage());
        this.messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });
        
        this.messageInput.addEventListener('input', () => this.handleTyping());
    }
    
    async sendMessage() {
        const message = this.messageInput.value.trim();
        if (!message) return;
        
        this.sendButton.disabled = true;
        this.sendButton.textContent = 'Sending...';
        
        try {
            const response = await fetch('../controller/chatController.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=send&message=${encodeURIComponent(message)}`
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.messageInput.value = '';
                this.addMessageToUI(result.message);
            } else {
                alert('Failed to send message: ' + result.error);
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('Error sending message. Please try again.');
        } finally {
            this.sendButton.disabled = false;
            this.sendButton.textContent = 'Send';
        }
    }
    
    async loadMessages() {
        try {
            const response = await fetch('../controller/chatController.php?action=get');
            const result = await response.json();
            
            if (result.success) {
                this.messagesContainer.innerHTML = '';
                result.messages.forEach(message => {
                    this.addMessageToUI(message);
                });
                this.scrollToBottom();
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        }
    }
    
    startPolling() {
        setInterval(() => {
            this.checkForNewMessages();
        }, 2000); // Check every 2 seconds
    }
    
    async checkForNewMessages() {
        try {
            const response = await fetch(`../controller/chatController.php?action=get&last_id=${this.lastMessageId}`);
            const result = await response.json();
            
            if (result.success && result.messages.length > 0) {
                result.messages.forEach(message => {
                    this.addMessageToUI(message);
                });
                this.scrollToBottom();
            }
        } catch (error) {
            console.error('Error checking for new messages:', error);
        }
    }
    
    addMessageToUI(message) {
        const messageElement = document.createElement('div');
        messageElement.className = `message ${message.sender_id == this.getCurrentUserId() ? 'sent' : 'received'}`;
        
        const time = new Date(message.timestamp).toLocaleTimeString();
        
        messageElement.innerHTML = `
            <div class="message-header">${message.sender_name}</div>
            <div class="message-content">${this.escapeHtml(message.message)}</div>
            <div class="message-time">${time}</div>
        `;
        
        this.messagesContainer.appendChild(messageElement);
        this.lastMessageId = Math.max(this.lastMessageId, message.id);
        this.scrollToBottom();
    }
    
    handleTyping() {
        if (!this.isTyping) {
            this.isTyping = true;
            this.showTypingIndicator();
        }
        
        clearTimeout(this.typingTimeout);
        this.typingTimeout = setTimeout(() => {
            this.isTyping = false;
            this.hideTypingIndicator();
        }, 1000);
    }
    
    showTypingIndicator() {
        this.typingIndicator.textContent = 'Someone is typing...';
        this.typingIndicator.classList.add('show');
    }
    
    hideTypingIndicator() {
        this.typingIndicator.classList.remove('show');
    }
    
    scrollToBottom() {
        this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    getCurrentUserId() {
        // This should be set from PHP session
        return window.currentUserId || 0;
    }
}

// Initialize chat when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new ChatApp();
});
