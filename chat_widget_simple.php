<!-- WIDGET DE CHATBOT - VERSIÓN SIMPLIFICADA SIN CONFLICTOS -->
<style>
.chatbot-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 99999;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

.chatbot-toggle-btn {
    width: 78px;
    height: 78px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.7);
    cursor: pointer;
    box-shadow: 0 12px 34px rgba(53, 91, 255, 0.35);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.24s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: visible;
    background: transparent;
    padding: 0;
}

.chatbot-toggle-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background-image: url('Icono_chat_bot.png');
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    filter: drop-shadow(0 3px 6px rgba(0,0,0,0.12));
}

.chatbot-toggle-btn::after {
    content: '';
    position: absolute;
    inset: -12px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(53, 91, 255, 0.28) 0%, rgba(53, 91, 255, 0) 60%);
    z-index: -2;
    filter: blur(8px);
}

.chatbot-toggle-btn:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 14px 34px rgba(68, 97, 255, 0.45);
}

.chatbot-toggle-btn:active {
    transform: translateY(-2px) scale(0.99);
}

.chatbot-toggle-btn .bot-icon {
    width: 46px;
    height: 46px;
    background-image: url('Icono_chat_bot.png');
    background-repeat: no-repeat;
    background-position: center;
    background-size: 80%;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.12));
}

.chatbot-window {
    position: fixed;
    bottom: 112px;
    right: 24px;
    width: 400px;
    max-width: calc(100vw - 32px);
    height: 560px;
    max-height: calc(100vh - 140px);
    background: white;
    border-radius: 18px;
    box-shadow: 0 14px 48px rgba(15, 23, 42, 0.14);
    display: none;
    flex-direction: column;
    border: 1px solid #e5e7eb;
}

.chatbot-window.active {
    display: flex;
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.chatbot-header {
    background: linear-gradient(135deg, #6aa7ff 0%, #4461ff 100%);
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-radius: 18px 18px 0 0;
    box-shadow: 0 4px 16px rgba(68, 97, 255, 0.25);
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chatbot-avatar {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
}

.chatbot-avatar::before {
    content: '';
    position: absolute;
    inset: 3px;
    border-radius: 50%;
    background-image: url('Icono_chat_bot.png');
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.12));
}

.chatbot-title h4 {
    margin: 0;
    font-size: 16px;
}

.chatbot-status {
    font-size: 12px;
    opacity: 0.9;
}

.chatbot-close-btn {
    background: transparent;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    width: 30px;
    height: 30px;
    border-radius: 50%;
}

.chatbot-close-btn:hover {
    background: rgba(255, 255, 255, 0.2);
}

.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f9fafb;
}

.chat-message {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.chat-message.user {
    flex-direction: row-reverse;
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #5B73E8;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
    flex-shrink: 0;
}

.message-content {
    max-width: 75%;
    padding: 12px 16px;
    border-radius: 16px;
    font-size: 14px;
    line-height: 1.6;
}

.chat-message.bot .message-content {
    background: white;
    color: #1f2937;
    border-radius: 16px 16px 16px 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.chat-message.user .message-content {
    background: #5B73E8;
    color: white;
    border-radius: 16px 16px 4px 16px;
}

.welcome-message {
    background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
    padding: 18px;
    border-radius: 16px;
    margin-bottom: 15px;
    border-left: 4px solid #5B73E8;
}

.welcome-message h5 {
    margin: 0 0 10px 0;
    color: #5B73E8;
    font-size: 15px;
}

.welcome-message p {
    margin: 0 0 10px 0;
    font-size: 13px;
    color: #475569;
}

.quick-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.suggestion-btn {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    padding: 8px 14px;
    font-size: 12px;
    color: #5B73E8;
    cursor: pointer;
    font-weight: 500;
}

.suggestion-btn:hover {
    background: #5B73E8;
    color: white;
    transform: translateY(-1px);
}

.typing-indicator {
    display: none;
    gap: 10px;
}

.typing-indicator.active {
    display: flex;
}

.typing-dots {
    display: flex;
    gap: 4px;
    padding: 12px 16px;
    background: white;
    border-radius: 12px;
}

.typing-dot {
    width: 8px;
    height: 8px;
    background: #94a3b8;
    border-radius: 50%;
    animation: typingBounce 1.4s infinite;
}

.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes typingBounce {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}

.chatbot-input-area {
    padding: 16px;
    background: white;
    border-top: 1px solid #e5e7eb;
    display: flex;
    gap: 10px;
    border-radius: 0 0 16px 16px;
}

.chatbot-input {
    flex: 1;
    border: 1px solid #e5e7eb;
    border-radius: 24px;
    padding: 10px 16px;
    font-size: 14px;
    outline: none;
}

.chatbot-input:focus {
    border-color: #5B73E8;
}

.chatbot-send-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #5B73E8;
    border: none;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chatbot-send-btn:hover:not(:disabled) {
    background: #4961d9;
}

.chatbot-send-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<div class="chatbot-container">
    <button class="chatbot-toggle-btn" onclick="toggleChatbot()" aria-label="Abrir asistente"></button>
    
    <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">
                    <img src="Icono_chat_bot.png" alt="Bot">
                </div>
                <div class="chatbot-title">
                    <h4>Asistente InventoryOS</h4>
                    <div class="chatbot-status">En línea</div>
                </div>
            </div>
            <button class="chatbot-close-btn" onclick="toggleChatbot()">×</button>
        </div>
        
        <div class="chatbot-messages" id="chatMessages">
            <div class="welcome-message">
                <h5>👋 ¡Hola! Soy tu asistente virtual</h5>
                <p>Puedo ayudarte con información sobre inventario, ventas, alertas y más. ¿En qué puedo asistirte?</p>
                <div class="quick-suggestions">
                    <button class="suggestion-btn" onclick="sendSuggestion('¿Cuántos productos tengo?')">📦 Productos</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('¿Hay alertas de stock?')">🚨 Alertas</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Resumen de ventas')">💰 Ventas</button>
                </div>
            </div>
            
            <div class="typing-indicator" id="typingIndicator">
                <div class="message-avatar">
                    <img src="Icono_chat_bot.png" alt="Bot" style="width:20px;height:20px;">
                </div>
                <div class="typing-dots">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>
        </div>
        
        <div class="chatbot-input-area">
            <input type="text" class="chatbot-input" id="chatInput" placeholder="Escribe tu pregunta..." maxlength="500" onkeypress="if(event.key==='Enter') sendMessage()">
            <button class="chatbot-send-btn" id="sendBtn" onclick="sendMessage()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
let isChatOpen = false;

function toggleChatbot() {
    const chatWindow = document.getElementById('chatbotWindow');
    isChatOpen = !isChatOpen;
    chatWindow.classList.toggle('active', isChatOpen);
    if (isChatOpen) document.getElementById('chatInput').focus();
}

function sendSuggestion(text) {
    document.getElementById('chatInput').value = text;
    sendMessage();
}

async function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    if (!message) return;
    
    input.value = '';
    document.getElementById('sendBtn').disabled = true;
    
    addMessage(message, 'user');
    showTypingIndicator(true);
    
    try {
        const response = await fetch('chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mensaje: message })
        });
        
        const data = await response.json();
        showTypingIndicator(false);
        
        if (data.success) {
            addMessage(data.respuesta, 'bot');
        } else {
            addMessage('❌ ' + (data.error || 'Error al procesar tu mensaje.'), 'bot');
        }
    } catch (error) {
        showTypingIndicator(false);
        addMessage('❌ Error de conexión.', 'bot');
        console.error('Error:', error);
    }
    
    document.getElementById('sendBtn').disabled = false;
}

function addMessage(text, sender) {
    const container = document.getElementById('chatMessages');
    const time = new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${sender}`;
    
    if (sender === 'user') {
        messageDiv.innerHTML = `
            <div class="message-content">${escapeHtml(text)}</div>
            <div class="message-avatar"><?php echo isset($_SESSION['usuario']) ? strtoupper(substr($_SESSION['usuario'], 0, 1)) : 'U'; ?></div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <img src="Icono_chat_bot.png" alt="Bot" style="width:20px;height:20px;">
            </div>
            <div class="message-content">${formatBotMessage(text)}</div>
        `;
    }
    
    container.appendChild(messageDiv);
    container.scrollTop = container.scrollHeight;
}

function showTypingIndicator(show) {
    const indicator = document.getElementById('typingIndicator');
    indicator.classList.toggle('active', show);
    document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatBotMessage(text) {
    return escapeHtml(text)
        .replace(/\n/g, '<br>')
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>');
}

console.log('🤖 Chatbot cargado correctamente');
</script>
