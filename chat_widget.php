<!-- 
    WIDGET DE CHATBOT FLOTANTE
    Incluir en cualquier página con: <?php include 'chat_widget.php'; ?>
-->

<style>
/* --- ESTILOS DEL CHATBOT --- */
.chatbot-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

/* Botón flotante del chatbot */
.chatbot-toggle-btn {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #5B73E8;
    border: none;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(91, 115, 232, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: visible;
}

.chatbot-toggle-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(91, 115, 232, 0.45);
    background: #4961d9;
}

.chatbot-toggle-btn:active {
    transform: translateY(-1px);
}

.chatbot-toggle-btn img {
    width: 45px;
    height: 45px;
    object-fit: contain;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
}

/* Badge de notificación */
.chatbot-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 11px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

/* Ventana del chat */
.chatbot-window {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 380px;
    max-width: calc(100vw - 40px);
    height: 550px;
    max-height: calc(100vh - 120px);
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: slideUp 0.3s ease;
}

.chatbot-window.active {
    display: flex;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Header del chat */
.chatbot-header {
    background: #5B73E8;
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chatbot-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.chatbot-avatar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.chatbot-title {
    display: flex;
    flex-direction: column;
}

.chatbot-title h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.chatbot-status {
    font-size: 12px;
    opacity: 0.9;
    display: flex;
    align-items: center;
    gap: 5px;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.chatbot-close-btn {
    background: transparent;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background 0.2s;
}

.chatbot-close-btn:hover {
    background: rgba(255, 255, 255, 0.2);
}

/* Área de mensajes */
.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f9fafb;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.chatbot-messages::-webkit-scrollbar {
    width: 6px;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

/* Mensajes */
.chat-message {
    display: flex;
    gap: 10px;
    animation: messageSlide 0.3s ease;
}

@keyframes messageSlide {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chat-message.user {
    flex-direction: row-reverse;
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #5B73E8;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.message-avatar img {
    width: 20px;
    height: 20px;
}

.message-avatar.user-avatar {
    background: #5B73E8;
    color: white;
    font-weight: 600;
    font-size: 14px;
}

.message-content {
    max-width: 75%;
    background: white;
    padding: 12px 166px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    line-height: 1.6;
    font-size: 14px;
    color: #1f2937;
}

.chat-message.user .message-content {
    background: #5B73E8;
    color: white;
    border-radius: 16px 16px 4px 16px;
}

.chat-message.bot .message-content {
    border-radius: 16px 16px 16px 4pxlinear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.message-time {
    font-size: 11px;
    color: #9ca3af;
    margin-top: 4px;
}

/* Indicador de escritura */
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

.typing-dot:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-dot:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typingBounce {
    0%, 60%, 100% {
        transform: translateY(0);
    }
    30% {
        transform: translateY(-10px);
    }
}

/* Input area */
.chatbot-input-area {
    padding: 16px;
    background: white;
    border-top: 1px solid #e5e7eb;
    display: flex;
    gap: 10px;
}

.chatbot-input {
    flex: 1;
    border: 1px solid #e5e7eb;
    border-radius: 24px;
    padding: 10px 16px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
}

.chatbot-input:focus {
    border-color: #667eea;
}
#5B73E8;
    border: none;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.chatbot-send-btn:hover:not(:disabled) {
    background: #4961d9;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(91, 115, 232, 0.4);
}

.chatbot-send-btn:active:not(:disabled) {
    transform: scale(0.95);
}

.chatbot-send-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #9ca3af2px rgba(102, 126, 234, 0.4);
}

.chatbot-send-btn:disabled {
    opacity: 0.5;EEF2FF 0%, #E0E7FF 100%);
    padding: 18px;
    border-radius: 16px;
    margin-bottom: 10px;
    border-left: 4px solid #5B73E8;
    box-shadow: 0 2px 8px rgba(91, 115, 232, 0.08);
}

.welcome-message h5 {
    margin: 0 0 10px 0;
    color: #5B73E8;
    font-size: 15px;
    font-weight: 600;
}

.welcome-message p {
    margin: 0;
    font-size: 13px;
    color: #475569;
    line-height: 1.6

.welcome-message p {
    margin: 0;
    font-size: 13px;
    color: #4b5563;
    line-height: 1.5;
}

/* Sugerencias rápi20px;
    padding: 8px 14px;
    font-size: 12px;
    color: #5B73E8;
    cursor: pointer;
    transition: all 0.2s ease;
    font-weight: 500;
}

.suggestion-btn:hover {
    background: #5B73E8;
    color: white;
    border-color: #5B73E8;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(91, 115, 232, 0.25)
    padding: 6px 12px;
    font-size: 12px;
    color: #667eea;
    cursor: pointer;
    transition: all 0.2s;
}

.suggestion-btn:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

/* Responsive */
@media (max-width: 480px) {
    .chatbot-window {
        width: calc(100vw - 20px);
        right: 10px;
        bottom: 80px;
        height: calc(100vh - 100px);
    }
    
    .chatbot-toggle-btn {
        width: 55px;
        height: 55px;
    }
}
</style>

<!-- HTML del Widget -->
<div class="chatbot-container">
    <!-- Botón flotante -->
    <button class="chatbot-toggle-btn" id="chatbotToggle" onclick="toggleChatbot()">
        <img src="Icono_chat_bot.png" alt="Chatbot">
    </button>
    
    <!-- Ventana del chat -->
    <div class="chatbot-window" id="chatbotWindow">
        <!-- Header -->
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">
                    <img src="Icono_chat_bot.png" alt="Bot">
                </div>
                <div class="chatbot-title">
                    <h4>Asistente InventoryOS</h4>
                    <div class="chatbot-status">
                        <span class="status-dot"></span>
                        <span>En línea</span>
                    </div>
                </div>
            </div>
            <button class="chatbot-close-btn" onclick="toggleChatbot()">×</button>
        </div>
        
        <!-- Área de mensajes -->
        <div class="chatbot-messages" id="chatMessages">
            <!-- Mensaje de bienvenida -->
            <div class="welcome-message">
                <h5>👋 ¡Hola! Soy tu asistente virtual</h5>
                <p>Puedo ayudarte con información sobre inventario, ventas, alertas y más. ¿En qué puedo asistirte?</p>
                <div class="quick-suggestions">
                    <button class="suggestion-btn" onclick="sendSuggestion('¿Cuántos productos tengo?')">
                        📦 Productos
                    </button>
                    <button class="suggestion-btn" onclick="sendSuggestion('¿Hay alertas de stock?')">
                        🚨 Alertas
                    </button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Resumen de ventas')">
                        💰 Ventas
                    </button>
                </div>
            </div>
            
            <!-- Indicador de escritura -->
            <div class="typing-indicator" id="typingIndicator">
                <div class="message-avatar">
                    <img src="Icono_chat_bot.png" alt="Bot">
                </div>
                <div class="typing-dots">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>
        </div>
        
        <!-- Área de input -->
        <div class="chatbot-input-area">
            <input 
                type="text" 
                class="chatbot-input" 
                id="chatInput" 
                placeholder="Escribe tu pregunta..."
                maxlength="500"
                onkeypress="handleKeyPress(event)"
            >
            <button class="chatbot-send-btn" id="sendBtn" onclick="sendMessage()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
// Variables globales
let isChatOpen = false;

// Toggle del chatbot
function toggleChatbot() {
    const chatWindow = document.getElementById('chatbotWindow');
    isChatOpen = !isChatOpen;
    
    if (isChatOpen) {
        chatWindow.classList.add('active');
        document.getElementById('chatInput').focus();
    } else {
        chatWindow.classList.remove('active');
    }
}

// Manejar Enter en el input
function handleKeyPress(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
    }
}

// Enviar sugerencia rápida
function sendSuggestion(text) {
    document.getElementById('chatInput').value = text;
    sendMessage();
}

// Función para enviar mensaje
async function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    // Limpiar input y deshabilitar envío
    input.value = '';
    toggleSendButton(false);
    
    // Agregar mensaje del usuario
    addMessage(message, 'user');
    
    // Mostrar indicador de escritura
    showTypingIndicator(true);
    
    try {
        // Llamar al backend
        const response = await fetch('chat.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ mensaje: message })
        });
        
        const data = await response.json();
        
        // Ocultar indicador de escritura
        showTypingIndicator(false);
        
        if (data.success) {
            // Agregar respuesta del bot
            addMessage(data.respuesta, 'bot');
        } else {
            // Mostrar error
            addMessage('❌ ' + (data.error || 'Error al procesar tu mensaje. Por favor intenta de nuevo.'), 'bot');
        }
    } catch (error) {
        showTypingIndicator(false);
        addMessage('❌ Error de conexión. Por favor verifica tu conexión a internet.', 'bot');
        console.error('Error:', error);
    }
    
    // Habilitar botón de envío
    toggleSendButton(true);
}

// Agregar mensaje al chat
function addMessage(text, sender) {
    const messagesContainer = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${sender}`;
    
    const time = new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
    
    if (sender === 'user') {
        messageDiv.innerHTML = `
            <div class="message-content">
                ${escapeHtml(text)}
                <div class="message-time">${time}</div>
            </div>
            <div class="message-avatar user-avatar">
                <?php echo strtoupper(substr($_SESSION['usuario'] ?? 'U', 0, 1)); ?>
            </div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <img src="Icono_chat_bot.png" alt="Bot">
            </div>
            <div class="message-content">
                ${formatBotMessage(text)}
                <div class="message-time">${time}</div>
            </div>
        `;
    }
    
    messagesContainer.appendChild(messageDiv);
    
    // Scroll automático al último mensaje
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

// Mostrar/ocultar indicador de escritura
function showTypingIndicator(show) {
    const indicator = document.getElementById('typingIndicator');
    const messagesContainer = document.getElementById('chatMessages');
    
    if (show) {
        indicator.classList.add('active');
    } else {
        indicator.classList.remove('active');
    }
    
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

// Habilitar/deshabilitar botón de envío
function toggleSendButton(enabled) {
    const sendBtn = document.getElementById('sendBtn');
    sendBtn.disabled = !enabled;
}

// Escapar HTML para prevenir XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Formatear mensaje del bot (preservar saltos de línea, etc.)
function formatBotMessage(text) {
    return escapeHtml(text)
        .replace(/\n/g, '<br>')
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>');
}

// Auto-focus en el input cuando se abre el chat
document.addEventListener('DOMContentLoaded', function() {
    console.log('🤖 Chatbot widget cargado correctamente');
    
    const chatInput = document.getElementById('chatInput');
    const chatButton = document.getElementById('chatbotToggle');
    
    if (!chatButton) {
        console.error('❌ No se encontró el botón del chatbot');
    } else {
        console.log('✅ Botón del chatbot encontrado');
    }
    
    // Observer para detectar cuando el chat se abre
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.target.classList.contains('active')) {
                chatInput.focus();
            }
        });
    });
    
    observer.observe(document.getElementById('chatbotWindow'), {
        attributes: true,
        attributeFilter: ['class']
    });
});
</script>
