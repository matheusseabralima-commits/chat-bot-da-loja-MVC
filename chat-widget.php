<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistente da Coleção</title>
    <style>
        /* CSS Básico para a aparência do Chat */
        html, body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        .chat-container {
            width: 100%;
            height: 100%; 
            border: none;
            border-radius: 0;
            box-shadow: none;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-sizing: border-box; 
        }

        .chat-header {
            background-color: #8A2BE2; /* Roxo Decepticon */
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.2em;
            font-weight: bold;
            flex-shrink: 0; 
        }

        .chat-box {
            flex-grow: 1;
            height: 400px; 
            padding: 15px;
            overflow-y: auto;
            border-bottom: 1px solid #eee;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 75%;
            word-wrap: break-word;
        }

        .message.user {
            background-color: #C41E3A; /* Vermelho Autobot */
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .message.bot {
            background-color: #e9ecef;
            color: #333;
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        .message.bot.typing {
            color: #777;
            font-style: italic;
        }

        .input-area {
            display: flex;
            padding: 10px;
            background-color: #f9f9f9;
            flex-shrink: 0; 
        }

        #user-input {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 20px;
            margin-right: 10px;
            font-size: 1em;
        }

        #send-btn {
            padding: 10px 20px;
            background-color: #8A2BE2; /* Roxo Decepticon */
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1em;
        }

        #send-btn:hover {
            background-color: #6a1a9f;
        }
    </style>
</head>
<body>

    <div class="chat-container">
        <div class="chat-header">
            Assistente da Loja 3D
        </div>
        <div class="chat-box" id="chat-box">
            <div class="message bot">
                Olá! Sou o assistente da Loja 3D. Posso ajudar a encontrar produtos. O que você procura?
            </div>
        </div>
        <div class="input-area">
             <input type="text" id="user-input" placeholder="Pergunte sobre 'polvo'...">
            <button id="send-btn">Enviar</button>
        </div>
    </div>

    <script>
        // --- LÓGICA JAVASCRIPT ---
        const chatBox = document.getElementById('chat-box');
        const userInput = document.getElementById('user-input');
        const sendButton = document.getElementById('send-btn');

        // ===================================================================
        // ATUALIZAÇÃO PRINCIPAL: URL DO BACKEND PHP
        // APONTA PARA O NOVO "CÉREBRO" DA LOJA 3D
        // ===================================================================
        const BACKEND_URL = 'api-loja.php'; 

        sendButton.addEventListener('click', handleSendMessage);
        userInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                handleSendMessage();
            }
        });

        async function handleSendMessage() {
            const question = userInput.value.trim();
            if (question === '') return;

            displayMessage(question, 'user');
            userInput.value = '';
            displayTypingIndicator();

            try {
                const response = await fetch(BACKEND_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ question: question }) 
                });

                if (!response.ok) throw new Error('Erro ao contatar o servidor PHP.');

                const data = await response.json(); 
                const botResponse = data.response;

                removeTypingIndicator();
                displayMessage(botResponse, 'bot');

            } catch (error) {
                console.error('Erro ao buscar resposta do backend:', error);
                removeTypingIndicator();
                displayMessage('Desculpe, estou com estática no comunicador (Erro de API). Tente novamente.', 'bot');
            }
        }
        
        function displayMessage(message, sender) {
            const messageElement = document.createElement('div');
            messageElement.classList.add('message', sender);
            messageElement.textContent = message;
            chatBox.appendChild(messageElement);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function displayTypingIndicator() {
            const typingElement = document.createElement('div');
            typingElement.classList.add('message', 'bot', 'typing');
            typingElement.id = 'typing-indicator';
            typingElement.textContent = '...';
            chatBox.appendChild(typingElement);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function removeTypingIndicator() {
            const typingElement = document.getElementById('typing-indicator');
            if (typingElement) chatBox.removeChild(typingElement);
        }
    </script>
</body>
</html>