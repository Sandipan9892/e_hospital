<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAI Assistant</title>
    <style>
        body { margin: 0; height: 100vh; background: #f4f7f6; font-family: 'Poppins', sans-serif; overflow: hidden; display: flex; align-items: center; justify-content: center; }

        #activate-btn {
            padding: 15px 35px;
            font-size: 18px;
            font-weight: 600;
            color: white;
            background: #00acc1;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,172,193,0.3);
            transition: 0.3s;
        }

        #mascot-root {
            position: absolute;
            bottom: 30px;
            right: 30px;
            width: 150px;
            z-index: 2000;
            cursor: grab;
            display: none;
            flex-direction: column;
            align-items: center;
            background: transparent;
            /* PREVENT TEXT SELECTION */
            user-select: none;
            -webkit-user-drag: none;
            -webkit-tap-highlight-color: transparent;
        }

        .character-container {
            animation: floatUpDown 3s ease-in-out infinite;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            pointer-events: auto;
        }

        @keyframes floatUpDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .character-img {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 5px 12px rgba(0,0,0,0.3));
            /* PREVENT IMAGE SELECTION */
            pointer-events: none; 
            user-select: none;
        }

        .chat-box {
            position: absolute;
            bottom: 115%; 
            left: 50%;
            transform: translateX(-50%);
            width: 280px;
            background: white;
            border-radius: 20px;
            border: 3px solid #00acc1;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            display: none;
            flex-direction: column;
            margin-bottom: 15px;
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
            -ms-overflow-style: none;  
            scrollbar-width: none;  
        }
        .chat-messages::-webkit-scrollbar { display: none; }

        .bot { background: #e0f7fa; color: #006064; padding: 10px; border-radius: 15px 15px 15px 0; align-self: flex-start; }
        .user { background: #00acc1; color: white; padding: 10px; border-radius: 15px 15px 0 15px; align-self: flex-end; }

        .chat-input { display: flex; padding: 12px; border-top: 1px solid #eee; background: #fafafa; border-radius: 0 0 17px 17px; }
        .chat-input input { flex: 1; border: 1px solid #ddd; border-radius: 20px; padding: 8px 15px; outline: none; }
        .chat-input button { background: #00acc1; color: white; border: none; padding: 8px 15px; border-radius: 20px; margin-left: 5px; cursor: pointer; font-weight: bold; }

        .name-tag {
            font-size: 12px; font-weight: bold; color: white; background: #00acc1; 
            padding: 4px 18px; border-radius: 20px; margin-top: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            pointer-events: none; /* Prevents selection highlighting on the tag */
        }
    </style>
</head>
<body>

<button id="activate-btn" onclick="startAssistant()">Activate MedAI Assistant</button>

<div id="mascot-root">
    <div class="chat-box" id="mayaChat">
        <div class="chat-messages" id="chatList">
            <div class="bot" id="intro-text"></div>
        </div>
        <div class="chat-input">
            <input type="text" id="userInput" placeholder="Type here..." onkeydown="if(event.key==='Enter') send()">
            <button onclick="send()">Send</button>
        </div>
    </div>

    <div class="character-container" onclick="toggleChat()">
        <img id="main-character-img" src="" alt="Doctor" class="character-img">
        <div class="name-tag" id="main-name-tag"></div>
    </div>
</div>

<script>
    const doctors = [
        { name: "Dr. Maya", img: "https://cdn-icons-png.flaticon.com/512/1154/1154444.png" },
        { name: "Dr. Aditi", img: "https://cdn-icons-png.flaticon.com/512/4825/4825038.png" },
        { name: "Dr. Sarah", img: "https://cdn-icons-png.flaticon.com/512/4825/4825015.png" },
        { name: "Dr. Priya", img: "https://cdn-icons-png.flaticon.com/512/1154/1154481.png" },
        { name: "Dr. Ananya", img: "https://cdn-icons-png.flaticon.com/512/4825/4825044.png" }
    ];

    doctors.forEach(doc => { const img = new Image(); img.src = doc.img; });

    const mascot = document.getElementById('mascot-root');
    const chat = document.getElementById('mayaChat');
    const list = document.getElementById('chatList');
    const charImg = document.getElementById('main-character-img');
    const charName = document.getElementById('main-name-tag');
    const activateBtn = document.getElementById('activate-btn');

    let isDragging = false, hasMoved = false, currentX, currentY, initialX, initialY, xOffset = 0, yOffset = 0;

    function startAssistant() {
        const randomDoc = doctors[Math.floor(Math.random() * doctors.length)];
        charImg.src = randomDoc.img;
        charName.textContent = randomDoc.name;
        document.getElementById('intro-text').textContent = `Hello! I am ${randomDoc.name}, your MedAI Assistant. I am here to help. How can I assist?`;
        activateBtn.style.display = 'none';
        mascot.style.display = 'flex';
    }

    mascot.addEventListener("mousedown", (e) => {
        if (e.target.closest('.chat-box')) return;
        initialX = e.clientX - xOffset;
        initialY = e.clientY - yOffset;
        isDragging = true;
        hasMoved = false; // Reset movement check
        document.addEventListener("mousemove", onMouseMove);
        document.addEventListener("mouseup", onMouseUp);
    });

    function onMouseMove(e) {
        if (!isDragging) return;
        hasMoved = true; 
        e.preventDefault();
        currentX = e.clientX - initialX;
        currentY = e.clientY - initialY;
        xOffset = currentX;
        yOffset = currentY;
        mascot.style.transform = `translate3d(${currentX}px, ${currentY}px, 0)`;
        chat.style.display = 'none'; // Auto-close during drag
    }

    function onMouseUp() {
        isDragging = false;
        document.removeEventListener("mousemove", onMouseMove);
        document.removeEventListener("mouseup", onMouseUp);
    }

    function toggleChat() {
        // Toggle only if the character wasn't actually dragged
        if (!hasMoved) {
            chat.style.display = (chat.style.display === 'flex') ? 'none' : 'flex';
        }
    }

    function send() {
        const input = document.getElementById('userInput');
        if (!input.value.trim()) return;
        const uMsg = document.createElement('div');
        uMsg.className = 'user'; uMsg.textContent = input.value;
        list.appendChild(uMsg);
        input.value = '';
        list.scrollTop = list.scrollHeight;

        setTimeout(() => {
            const bMsg = document.createElement('div');
            bMsg.className = 'bot';
            bMsg.textContent = "I've noted that concern. Is there anything else you'd like to share?";
            list.appendChild(bMsg);
            list.scrollTop = list.scrollHeight;
        }, 600);
    }
</script>

</body>
</html>