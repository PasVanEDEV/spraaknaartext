// Voeg CSS animaties toe
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    
    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }
`;
document.head.appendChild(style);

document.addEventListener('DOMContentLoaded', () => {
    // Initialiseer de tekstbewerker
    
    const startButton = document.getElementById('startButton');
    const copyButton = document.getElementById('copyButton');
    const downloadButton = document.getElementById('downloadButton');
    const clearButton = document.getElementById('clearButton');
    const resultDiv = document.getElementById('result');
    const statusBar = document.getElementById('statusBar');
    
    let recognition;
    let isRecording = false;
    let allFinalTranscripts = '';
    
    // Check if browser supports speech recognition
    if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
        startButton.disabled = true;
        statusBar.textContent = 'Sorry, uw browser ondersteunt geen spraakherkenning.';
        statusBar.style.color = 'var(--danger-color)';
        return;
    }
    
    // Initialize speech recognition
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    recognition = new SpeechRecognition();
    
    // Configure recognition
    recognition.continuous = true;
    recognition.interimResults = true;
    recognition.lang = 'nl-NL'; // Dutch language
    
    // Event handlers
    startButton.addEventListener('click', toggleRecording);
    copyButton.addEventListener('click', copyToClipboard);
    downloadButton.addEventListener('click', downloadTranscript);
    clearButton.addEventListener('click', clearTranscript);
    
    recognition.onresult = (event) => {
        let interimTranscript = '';
        let currentFinalTranscript = '';
        
        for (let i = event.resultIndex; i < event.results.length; i++) {
            const transcript = event.results[i][0].transcript;
            if (event.results[i].isFinal) {
                currentFinalTranscript += transcript + ' ';
            } else {
                interimTranscript = transcript;
            }
        }
        
        allFinalTranscripts += currentFinalTranscript; // Voeg de nieuwe finale transcriptie toe
        
        // Update the result div with both final and interim results
        resultDiv.innerHTML = allFinalTranscripts + '<span style="color:#999">' + interimTranscript + '</span>';
        
        // Auto-scroll to bottom
        resultDiv.scrollTop = resultDiv.scrollHeight;
    };
    
    recognition.onstart = () => {
        statusBar.textContent = 'Luisteren...';
        statusBar.style.color = 'var(--primary-color)';
    };
    
    recognition.onerror = (event) => {
        console.error('Speech recognition error', event.error);
        let errorMessage = 'Er is een spraakherkenningsfout opgetreden.';
        switch (event.error) {
            case 'not-allowed':
                errorMessage = 'Toegang tot de microfoon geweigerd. Sta toegang toe in uw browserinstellingen.';
                break;
            case 'no-speech':
                errorMessage = 'Geen spraak gedetecteerd. Probeer opnieuw.';
                break;
            case 'network':
                errorMessage = 'Netwerkfout. Controleer uw internetverbinding.';
                break;
            case 'aborted':
                errorMessage = 'Spraakherkenning gestopt.';
                break;
            case 'audio-capture':
                errorMessage = 'Geen microfoon gevonden of audio-invoerprobleem.';
                break;
            case 'bad-grammar':
                errorMessage = 'Grammaticafout. (Dit gebeurt zelden met standaard API)';
                break;
            case 'language-not-supported':
                errorMessage = 'De geselecteerde taal wordt niet ondersteund.';
                break;
            case 'service-not-allowed':
                errorMessage = 'Toegang tot de spraakherkenningsservice geweigerd.';
                break;
            case 'continuous-recognition-failed':
                errorMessage = 'Doorlopende herkenning mislukt. Probeer opnieuw.';
                break;
            default:
                errorMessage = `Fout: ${event.error}.`;
                break;
        }
        statusBar.textContent = errorMessage;
        statusBar.style.color = 'var(--danger-color)';
        stopRecording();
    };
    
    recognition.onend = () => {
        if (isRecording) {
            // If still supposed to be recording, restart recognition
            recognition.start();
            statusBar.textContent = 'Opnieuw verbinden met microfoon...';
            statusBar.style.color = 'var(--primary-color)';
        } else {
            statusBar.textContent = 'Opname gestopt.';
            statusBar.style.color = 'var(--text-color)';
        }
    };
    
    function toggleRecording() {
        if (isRecording) {
            stopRecording();
        } else {
            startRecording();
        }
    }
    
    function startRecording() {
        try {
            recognition.start();
            isRecording = true;
            allFinalTranscripts = ''; // Wis ook de opgeslagen finale transcripties
            // Update de button content met een stop icoon
            const micIcon = startButton.querySelector('i');
            const textSpan = startButton.querySelector('span');
            
            micIcon.className = 'fas fa-stop';
            textSpan.textContent = 'Stop Opname';
            
            startButton.classList.add('recording');
            
            resultDiv.textContent = ''; // Clear previous results
            
            // Voeg een animatie toe aan het resultatenvak
            resultDiv.style.animation = 'fadeIn 0.5s ease-in-out';
            statusBar.textContent = 'Starten...'; // Initial status on start
            statusBar.style.color = 'var(--text-color)';
        } catch (error) {
            console.error('Error starting speech recognition:', error);
            statusBar.textContent = 'Kon opname niet starten. Controleer microfoon.';
            statusBar.style.color = 'var(--danger-color)';
        }
    }
    
    function stopRecording() {
        isRecording = false;
        recognition.stop();
        
        // Reset de button content naar het microfoon icoon
        const micIcon = startButton.querySelector('i');
        const textSpan = startButton.querySelector('span');
        
        micIcon.className = 'fas fa-microphone';
        textSpan.textContent = 'Start Opname';
        
        startButton.classList.remove('recording');
        // Status bar update handled by recognition.onend for natural stop
    }
    
    function getTranscriptText() {
        return resultDiv.textContent || resultDiv.innerText;
    }

    function copyToClipboard() {
        const textToCopy = getTranscriptText().trim();
        if (!textToCopy) {
            statusBar.textContent = 'Niets te kopiëren!';
            statusBar.style.color = 'var(--secondary-color)';
            setTimeout(() => { statusBar.textContent = ''; statusBar.style.color = ''; }, 3000);
            return;
        }
        
        navigator.clipboard.writeText(textToCopy)
            .then(() => {
                statusBar.textContent = 'Transcriptie gekopieerd!';
                statusBar.style.color = 'var(--primary-color)';
                setTimeout(() => { statusBar.textContent = ''; statusBar.style.color = ''; }, 3000);
            })
            .catch(err => {
                console.error('Kon tekst niet kopiëren: ', err);
                statusBar.textContent = 'Kon tekst niet kopiëren. Probeer handmatig.';
                statusBar.style.color = 'var(--danger-color)';
                setTimeout(() => { statusBar.textContent = ''; statusBar.style.color = ''; }, 3000);
            });
    }

    function downloadTranscript() {
        const textToDownload = getTranscriptText().trim();
        if (!textToDownload) {
            statusBar.textContent = 'Niets te downloaden!';
            statusBar.style.color = 'var(--secondary-color)';
            setTimeout(() => { statusBar.textContent = ''; statusBar.style.color = ''; }, 3000);
            return;
        }

        // Maak een blob van de tekst
        const blob = new Blob([textToDownload], { type: 'text/plain;charset=utf-8' });
        
        // Maak een download link
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        
        // Genereer een bestandsnaam met de huidige datum en tijd
        const now = new Date();
        const timestamp = now.toISOString()
            .replace(/[:.]/g, '-')
            .replace('T', '_')
            .substring(0, 19);
        const filename = `transcript-${timestamp}.txt`;
        
        // Stel de download link in
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        
        a.click();
        
        // Maak schoon
        setTimeout(() => {
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            statusBar.textContent = 'Transcriptie gedownload!';
            statusBar.style.color = 'var(--primary-color)';
            setTimeout(() => { statusBar.textContent = ''; statusBar.style.color = ''; }, 3000);
        }, 100);
    }

    function clearTranscript() {
        allFinalTranscripts = '';
        resultDiv.innerHTML = '';
        statusBar.textContent = 'Transcriptieveld geleegd!';
        statusBar.style.color = 'var(--secondary-color)';
        setTimeout(() => { statusBar.textContent = ''; statusBar.style.color = ''; }, 3000);
    }
});
