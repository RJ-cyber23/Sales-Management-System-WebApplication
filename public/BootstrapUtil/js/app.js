// ===== DASHBOARD UI ENHANCEMENTS =====

document.addEventListener('DOMContentLoaded', () => {
	const promptButtons = document.querySelectorAll('.ai-prompt');
	const chatInput = document.querySelector('input[placeholder="Type a message..."]');
	const darkModeToggle = document.getElementById('darkModeToggle');
	const currentTime = document.getElementById('currentTime');

	promptButtons.forEach((button) => {
		button.addEventListener('click', () => {
			if (!chatInput) return;
			chatInput.value = button.dataset.prompt || '';
			chatInput.focus();
		});
	});

	if (darkModeToggle) {
		darkModeToggle.addEventListener('click', () => {
			document.body.classList.toggle('dark-mode');
		});
	}

	if (currentTime) {
		const updateClock = () => {
			const now = new Date();
			currentTime.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
		};
		updateClock();
		setInterval(updateClock, 1000);
	}

	const chatToggle = document.getElementById('chatToggle');
	const chatWidget = document.getElementById('salesChatWidget');
	const chatScrollUp = document.getElementById('chatScrollUp');
	const chatScrollDown = document.getElementById('chatScrollDown');
	const chatNowButton = document.getElementById('chatNowButton');
	const chatFocusButton = document.getElementById('chatFocusButton');
    const chatBody = document.querySelector('#salesChatWidget .card-body.bg-light');

	if (chatToggle && chatWidget) {
		chatToggle.addEventListener('click', () => {
			const collapsed = chatWidget.classList.toggle('collapsed');
			chatToggle.innerHTML = '<i class="bi bi-dash-lg"></i>';
			chatToggle.setAttribute('aria-expanded', String(!collapsed));
		});
	}

	const scrollChat = (offset) => {
		if (!chatBody) return;
		chatBody.scrollBy({ top: offset, left: 0, behavior: 'smooth' });
	};

	if (chatScrollUp) {
		chatScrollUp.addEventListener('click', () => scrollChat(-180));
	}

	if (chatScrollDown) {
		chatScrollDown.addEventListener('click', () => scrollChat(180));
	}

	const openChat = () => {
		if (!chatWidget) return;
		if (chatWidget.classList.contains('collapsed')) {
			chatWidget.classList.remove('collapsed');
			if (chatToggle) {
				chatToggle.innerHTML = '<i class="bi bi-dash-lg"></i>';
				chatToggle.setAttribute('aria-expanded', 'true');
			}
		}
		chatWidget.scrollIntoView({ behavior: 'smooth', block: 'end' });
		if (chatInput) chatInput.focus();
	};

	if (chatNowButton) {
		chatNowButton.addEventListener('click', openChat);
	}

	if (chatFocusButton) {
		chatFocusButton.addEventListener('click', openChat);
	}
});
