document.addEventListener('DOMContentLoaded', () => {
    const voiceBtn = document.getElementById('voice-search-btn');
    const searchInput = document.getElementById('live-search');

    if (!voiceBtn || !searchInput) return;

    if (!window.SpeechRecognition && !window.webkitSpeechRecognition) {
        voiceBtn.style.display = 'none';
        return;
    }

    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const recognition = new SpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'en-US';

    voiceBtn.addEventListener('click', () => {
        voiceBtn.classList.add('text-neonBlue', 'recording-ring');
        recognition.start();
    });

    recognition.onresult = (event) => {
        const text = event.results[0][0].transcript;
        searchInput.value = text;
        voiceBtn.classList.remove('text-neonBlue', 'recording-ring');
        searchInput.focus();
        
        const changeEvent = new Event('input', { bubbles: true });
        searchInput.dispatchEvent(changeEvent);
    };

    recognition.onerror = () => {
        voiceBtn.classList.remove('text-neonBlue', 'recording-ring');
    };

    recognition.onend = () => {
        voiceBtn.classList.remove('text-neonBlue', 'recording-ring');
    };
});
