</div> <!-- End content-wrapper -->
</main> <!-- End main-content -->
</div> <!-- End dashboard-container -->

<!-- AI Chatbot UI -->
<div id="chatbot-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 10000; font-family: 'Inter', sans-serif;">
    <!-- Chat Icon -->
    <div id="chat-icon" onclick="toggleChat()" style="background: var(--primary-color); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.2); transition: transform 0.2s;">
        <i class="fas fa-robot" style="font-size: 1.5rem;"></i>
    </div>

    <!-- Chat Window -->
    <div id="chat-window" style="display: none; position: absolute; bottom: 75px; right: 0; width: 320px; height: 450px; background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.15); overflow: hidden; flex-direction: column; border: 2px solid var(--primary-color);">
        <!-- Header -->
        <div style="background: var(--primary-color); padding: 15px; color: white; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-robot"></i>
                <h4 style="margin: 0; font-size: 1rem;">MediHeal Assistant</h4>
            </div>
            <button onclick="toggleChat()" style="background: none; border: none; color: white; cursor: pointer; font-size: 1.2rem;"><i class="fas fa-times"></i></button>
        </div>
        
        <div id="chat-body" style="flex: 1; padding: 15px; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 10px;">
            <div style="background: white; padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 80%; width: fit-content; box-shadow: 0 1px 2px rgba(0,0,0,0.05); font-size: 0.9rem; color: var(--text-main); border: 1px solid #e2e8f0;">
                Hello! 👋 I'm your MediHeal Assistant. How can I help you today?
            </div>
        </div>
        
        <div style="padding: 15px; background: white; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
            <input type="text" id="chat-input" placeholder="Type a message..." style="flex: 1; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 20px; outline: none; font-size: 0.9rem;" onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()" style="background: var(--primary-color); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<style>
#chat-icon:hover { transform: scale(1.05); }
.user-msg { background: var(--primary-color); color: white; padding: 10px 15px; border-radius: 15px 15px 0 15px; max-width: 80%; align-self: flex-end; font-size: 0.9rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
.bot-msg { background: white; padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 80%; align-self: flex-start; font-size: 0.9rem; color: var(--text-main); border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
.bot-typing { align-self: flex-start; color: var(--text-muted); font-size: 0.8rem; font-style: italic; margin-left: 10px; }
</style>


<script>
function toggleChat() {
    const chatWindow = document.getElementById('chat-window');
    const icon = document.querySelector('#chat-icon i');
    if (chatWindow.style.display === 'none') {
        chatWindow.style.display = 'flex';
        icon.classList.remove('fa-robot');
        icon.classList.add('fa-times');
    } else {
        chatWindow.style.display = 'none';
        icon.classList.remove('fa-times');
        icon.classList.add('fa-robot');
    }
}

async function sendMessage() {
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    if (!message) return;
    appendMessage(message, 'user');
    input.value = '';
    
    const typingId = 'typing-' + Date.now();
    const chatBody = document.getElementById('chat-body');
    const typingDiv = document.createElement('div');
    typingDiv.className = 'bot-typing';
    typingDiv.id = typingId;
    typingDiv.innerHTML = 'MediHeal Assistant is typing...';
    chatBody.appendChild(typingDiv);
    chatBody.scrollTop = chatBody.scrollHeight;
    
    try {
        const response = await fetch('<?= BASE_URL ?>/api/chatbot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message })
        });
        
        const data = await response.json();
        
        document.getElementById(typingId).remove();
        
        if (data.error) {
            appendMessage(data.error, 'bot');
        } else {
            appendMessage(data.reply, 'bot');
        }
    } catch (error) {
        document.getElementById(typingId).remove();
        appendMessage('Connection error. Please try again.', 'bot');
    }
}

function appendMessage(text, sender) {
    const chatBody = document.getElementById('chat-body');
    const div = document.createElement('div');
    div.className = sender === 'user' ? 'user-msg' : 'bot-msg';
    
    let formattedText = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    formattedText = formattedText.replace(/\n/g, '<br>');
    
    div.innerHTML = formattedText;
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
}
</script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
<script src="<?= BASE_URL ?>/assets/js/cart.js"></script>
</body>

</html>