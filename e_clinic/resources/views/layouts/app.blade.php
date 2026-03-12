<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>@yield('title', 'MedAI Assistant')</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- MASCOT GLOBAL STYLES --- */
        #mascot-root {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 150px;
            z-index: 99999; 
            cursor: grab;
            display: none; 
            flex-direction: column;
            align-items: center;
            background: transparent;
            user-select: none !important;
            -webkit-user-select: none !important;
            -webkit-user-drag: none !important;
            user-drag: none !important;
            -webkit-tap-highlight-color: transparent;
            transition: opacity 0.3s ease;
        }
        #mascot-root:active { cursor: grabbing; }

        .character-container {
            animation: floatUpDown 3s ease-in-out infinite;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            pointer-events: auto;
            -webkit-user-drag: none !important;
            user-drag: none !important;
        }

        @keyframes floatUpDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .character-img {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 5px 12px rgba(0,0,0,0.3));
            pointer-events: none !important; 
            -webkit-user-drag: none !important;
            user-drag: none !important;
            user-select: none !important;
        }

        /* --- CHAT BUBBLE --- */
        .chat-box {
            position: absolute;
            bottom: 115%; 
            left: 50%;
            transform: translateX(-50%);
            width: 300px; 
            background: white;
            border-radius: 20px;
            border: 3px solid #00acc1;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            display: none; 
            flex-direction: column;
            margin-bottom: 22px; 
            color: #333;
            user-select: text; 
        }

        .chat-box::after {
            content: '';
            position: absolute;
            bottom: -18px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 18px 15px 0;
            border-style: solid;
            border-color: #00acc1 transparent transparent;
            z-index: 1;
        }

        .chat-messages { 
            height: 190px; 
            overflow-y: auto; 
            padding: 15px; 
            font-size: 14px; 
            display: flex; 
            flex-direction: column; 
            gap: 10px;
            scroll-behavior: smooth;
            scrollbar-width: none;  
        }
        .chat-messages::-webkit-scrollbar { display: none; }

        .bot { background: #e0f7fa; color: #006064; padding: 10px; border-radius: 15px 15px 15px 0; align-self: flex-start; text-align: left; white-space: pre-wrap; }
        .user { background: #00acc1; color: white; padding: 10px; border-radius: 15px 15px 0 15px; align-self: flex-end; text-align: left; }
        
        /* Thinking animation style */
        .thinking { font-style: italic; opacity: 0.7; }

        .chat-input { 
            display: flex; 
            padding: 10px; 
            border-top: 1px solid #eee; 
            background: #fafafa; 
            border-radius: 0 0 17px 17px;
            gap: 6px;
            align-items: center;
        }
        
        .chat-input input { 
            flex: 1; 
            min-width: 0; 
            border: 1px solid #ddd; 
            border-radius: 20px; 
            padding: 8px 12px; 
            outline: none; 
            color: #333;
            font-size: 13px;
        }

        .icon-btn {
            background: #00acc1;
            color: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            flex-shrink: 0; 
        }
        .icon-btn:hover { background: #00838f; transform: scale(1.05); }
        .icon-btn i { font-size: 14px; }

        .name-tag {
            font-size: 12px; font-weight: bold; color: white; background: #00acc1; 
            padding: 4px 18px; border-radius: 20px; margin-top: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            pointer-events: none;
            user-select: none;
        }
    </style>
    @yield('extra_head')
</head>
<body>
    <div id="app">
        <main>
            @yield('content')
        </main>

        <div id="mascot-root">
            <div class="chat-box" id="mayaChat">
                <div class="chat-messages" id="chatList"></div>
                
                <div class="chat-input">
                    <button class="icon-btn" onclick="window.toggleMic()" title="Voice Input">
                        <i class="fa-solid fa-microphone"></i>
                    </button>

                    <input type="text" id="userInput" placeholder="Type here..." onkeydown="if(event.key==='Enter') window.send()">

                    <button class="icon-btn" onclick="window.toggleSpeech()" title="Speak Response">
                        <i class="fa-solid fa-volume-high"></i>
                    </button>

                    <button class="icon-btn" onclick="window.send()">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </div>
            </div>

            <div class="character-container" onclick="window.toggleChat()">
                <img id="main-character-img" src="" alt="Doctor" class="character-img" ondragstart="return false;">
                <div class="name-tag" id="main-name-tag"></div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const doctors = [
                { name: "Dr. Devlina", img: "https://cdn-icons-png.flaticon.com/512/1154/1154444.png" },
                { name: "Dr. Aditi", img: "https://cdn-icons-png.flaticon.com/512/4825/4825038.png" },
                { name: "Dr. Sarah", img: "https://cdn-icons-png.flaticon.com/512/4825/4825015.png" },
                { name: "Dr. Priya", img: "https://cdn-icons-png.flaticon.com/512/1154/1154481.png" },
                { name: "Dr. Ananya", img: "https://cdn-icons-png.flaticon.com/512/4825/4825044.png" }
            ];

            const mascot = document.getElementById('mascot-root');
            const chat = document.getElementById('mayaChat');
            const list = document.getElementById('chatList');
            const charImg = document.getElementById('main-character-img');
            const charName = document.getElementById('main-name-tag');

            let xOffset = parseFloat(localStorage.getItem('mascotX')) || 0;
            let yOffset = parseFloat(localStorage.getItem('mascotY')) || 0;
            let isDragging = false, hasMoved = false;

            // --- SPEECH STATES ---
            let recognition;
            let lastBotResponse = "";

            function saveChat(role, text) {
                let history = JSON.parse(localStorage.getItem('mascotHistory')) || [];
                history.push({ role, text });
                localStorage.setItem('mascotHistory', JSON.stringify(history));
            }

            function appendToUI(role, text) {
                const msg = document.createElement('div');
                msg.className = role;
                msg.textContent = text;
                list.appendChild(msg);
                list.scrollTop = list.scrollHeight;
                return msg; 
            }

            function loadChat() {
                list.innerHTML = '';
                let history = JSON.parse(localStorage.getItem('mascotHistory')) || [];
                const savedDoc = JSON.parse(localStorage.getItem('mascotDoc'));
                
                if (history.length > 0) {
                    history.forEach(item => {
                        appendToUI(item.role, item.text);
                        if(item.role === 'bot') lastBotResponse = item.text;
                    });
                } else if (savedDoc) {
                    const intro = `Hello! I am ${savedDoc.name}, your MedAI Assistant.`;
                    appendToUI('bot', intro);
                    saveChat('bot', intro);
                    lastBotResponse = intro;
                }
            }

            // --- WEB SPEECH API INITIALIZATION ---
            if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                recognition = new SpeechRecognition();
                recognition.continuous = false;
                recognition.lang = 'en-US';

                recognition.onresult = (event) => {
                    const transcript = event.results[0][0].transcript;
                    document.getElementById('userInput').value = transcript;
                    window.send();
                };
            }

            window.toggleMic = function() {
                if (recognition) {
                    try { recognition.start(); } catch(e) { console.log("Mic already active"); }
                } else {
                    alert("Speech recognition not supported in this browser.");
                }
            };

            // --- UPDATED VOICE SELECTION LOGIC ---
            let voices = [];

            // Fetch voices when they are loaded by the browser
            window.speechSynthesis.onvoiceschanged = () => {
                voices = window.speechSynthesis.getVoices();
            };

            window.toggleSpeech = function() {
                if ('speechSynthesis' in window) {
                    if (window.speechSynthesis.speaking) {
                        window.speechSynthesis.cancel();
                        return;
                    }

                    if (lastBotResponse) {
                        const utterance = new SpeechSynthesisUtterance(lastBotResponse);
                        const currentDoc = charName.textContent;

                        // Voice Mapping Logic
                        // Adjust these "includes" strings based on your OS (e.g., "Google", "Microsoft", "Samantha")
                        if (currentDoc === "Dr. Devlina") {
                            utterance.voice = voices.find(v => v.name.includes("Heera"));
                        } else if (currentDoc === "Dr. Aditi") {
                            utterance.voice = voices.find(v => v.name.includes("Google US English") || v.name.includes("Female"));
                        } else if (currentDoc === "Dr. Sarah") {
                            // Male Voice 1
                            utterance.voice = voices.find(v => v.name.includes("Male") || v.name.includes("David") || v.name.includes("Alex"));
                        } else if (currentDoc === "Dr. Priya") {
                            // Male Voice 2
                            utterance.voice = voices.find(v => v.name.includes("Guy") || v.name.includes("Natural") || v.name.includes("George"));
                        } else if (currentDoc === "Dr. Ananya") {
                            // Male Voice 3
                            utterance.voice = voices.find(v => v.name.includes("Mark") || v.name.includes("Ravi") || v.name.includes("Stefan"));
                        }

                        utterance.lang = 'en-US';
                        window.speechSynthesis.speak(utterance);
                    }
                }
            };

            window.addEventListener('dragstart', function(e) {
                if (e.target.closest('#mascot-root')) e.preventDefault();
            });

            window.addEventListener('DOMContentLoaded', () => {
                if (localStorage.getItem('mascotActive') === 'true') {
                    try {
                        const savedDoc = JSON.parse(localStorage.getItem('mascotDoc')) || doctors[0];
                        renderMascot(savedDoc);
                        loadChat();

                        if(Math.abs(xOffset) > window.innerWidth) xOffset = 0;
                        if(Math.abs(yOffset) > window.innerHeight) yOffset = 0;
                        mascot.style.transform = `translate3d(${xOffset}px, ${yOffset}px, 0)`;
                        mascot.style.display = 'flex';
                        chat.style.display = 'none'; 
                    } catch(e) { localStorage.clear(); }
                }
            });

            window.startAssistant = function() {
                const currentDisplay = window.getComputedStyle(mascot).display;
                if (currentDisplay === 'none') {
                    const randomDoc = doctors[Math.floor(Math.random() * doctors.length)];
                    localStorage.setItem('mascotActive', 'true');
                    localStorage.setItem('mascotDoc', JSON.stringify(randomDoc));
                    renderMascot(randomDoc);
                    loadChat();
                    mascot.style.display = 'flex';
                    chat.style.display = 'none';
                } else {
                    mascot.style.display = 'none';
                    chat.style.display = 'none';
                    localStorage.setItem('mascotActive', 'false');
                    localStorage.removeItem('mascotHistory');
                    xOffset = 0; yOffset = 0;
                    mascot.style.transform = `translate3d(0, 0, 0)`;
                    localStorage.setItem('mascotX', 0);
                    localStorage.setItem('mascotY', 0);
                    if(window.speechSynthesis) window.speechSynthesis.cancel();
                }
            };

            function renderMascot(doc) {
                if(!doc) return;
                charImg.src = doc.img;
                charName.textContent = doc.name;
            }

            window.toggleChat = function() {
                if (!hasMoved) {
                    const currentChatDisplay = window.getComputedStyle(chat).display;
                    chat.style.display = (currentChatDisplay === 'flex') ? 'none' : 'flex';
                    if (chat.style.display === 'flex') {
                        list.scrollTop = list.scrollHeight;
                    }
                }
            };

            window.send = async function() {
                const input = document.getElementById('userInput');
                const text = input.value.trim();
                if (!text) return;

                const docName = charName.textContent || "MedAI Assistant";

                appendToUI('user', text);
                saveChat('user', text);
                input.value = '';

                const thinkingMsg = appendToUI('bot', `${docName} thinking...`);
                thinkingMsg.classList.add('thinking');

                try {
                    const response = await fetch('http://localhost:8000/api/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            query: text,
                            url: window.location.href,
                            doctor_name: docName
                        })
                    });

                    thinkingMsg.remove();

                    if (!response.ok) throw new Error('Network response was not ok');

                    const data = await response.json();
                    appendToUI('bot', data.response);
                    saveChat('bot', data.response);
                    lastBotResponse = data.response; 

                } catch (error) {
                    if(thinkingMsg) thinkingMsg.remove();
                    const errorMsg = "I'm sorry, I'm having trouble connecting to my servers.";
                    appendToUI('bot', errorMsg);
                    saveChat('bot', errorMsg);
                    lastBotResponse = errorMsg;
                    console.error('Fetch error:', error);
                }
            };

            mascot.addEventListener("mousedown", (e) => {
                if (e.target.closest('.chat-box')) return;
                let initialX = e.clientX - xOffset;
                let initialY = e.clientY - yOffset;
                isDragging = true;
                hasMoved = false;
                const move = (ev) => {
                    if(!isDragging) return;
                    hasMoved = true;
                    ev.preventDefault();
                    xOffset = ev.clientX - initialX;
                    yOffset = ev.clientY - initialY;
                    mascot.style.transform = `translate3d(${xOffset}px, ${yOffset}px, 0)`;
                    chat.style.display = 'none'; 
                };
                const stop = () => {
                    isDragging = false;
                    localStorage.setItem('mascotX', xOffset);
                    localStorage.setItem('mascotY', yOffset);
                    document.removeEventListener("mousemove", move);
                    document.removeEventListener("mouseup", stop);
                };
                document.addEventListener("mousemove", move);
                document.addEventListener("mouseup", stop);
            });
        })();
    </script>
    @yield('scripts')
</body>
</html>