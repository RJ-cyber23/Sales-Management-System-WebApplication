// Siguraduhin na ang lahat ng selectors ay tama
const sendBtn = document.querySelector('.btn-primary');
const chatInput = document.querySelector('input[placeholder="Type a message..."]');
const chatBody = document.querySelector('.card-body.bg-light');

function appendMessage(sender, text, isUser = false) {
    const wrapper = document.createElement('div');
    wrapper.classList.add('mb-2');
    if (isUser) wrapper.classList.add('text-end');

    const label = document.createElement('strong');
    label.textContent = `${sender}: `;

    const messageSpan = document.createElement('span');
    messageSpan.textContent = text; 

    wrapper.appendChild(label);
    wrapper.appendChild(messageSpan);
    chatBody.appendChild(wrapper);
    chatBody.scrollTop = chatBody.scrollHeight;
}

if (sendBtn) {
    sendBtn.addEventListener('click', async () => {
        const message = chatInput.value.trim();
        if (!message) return;

        // 1. SAFE CHECK: Kunin ang CSRF Token
        const csrfTag = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTag) {
            appendMessage('System', 'Error: CSRF Token not found. I-refresh ang page.', false);
            return;
        }
        const token = csrfTag.getAttribute('content');

        appendMessage('You', message, true);
        chatInput.value = ''; 

        const loadingDiv = document.createElement('div');
        loadingDiv.id = 'loading';
        loadingDiv.className = 'mb-2 text-primary small';
        loadingDiv.textContent = 'AI is thinking...';
        chatBody.appendChild(loadingDiv);
        chatBody.scrollTop = chatBody.scrollHeight;

        try {
            const response = await fetch('/ai/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json', // Sinasabi sa Laravel na JSON ang kailangan natin
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ message: message })
            });

            // 2. CHECK HTTP STATUS: Kung hindi 200 OK
            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.reply || `Server Error ${response.status}`);
            }

            const data = await response.json();
            const loadingElement = document.getElementById('loading');
            if (loadingElement) loadingElement.remove();
            
            appendMessage('AI', data.reply, false);

        } catch (error) {
            const loadingElement = document.getElementById('loading');
            if (loadingElement) loadingElement.remove();
            
            // I-log natin ang totoong error sa Console (F12) para makita mo sa Debian
            console.error('DEBUG:', error);
            appendMessage('System', 'Error: ' + error.message, false);
        }
    });
}

// Para gumana ang "Enter" key
chatInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendBtn.click();
});