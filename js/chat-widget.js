// js/chat-widget.js

// Espera a página carregar para adicionar os eventos
document.addEventListener('DOMContentLoaded', () => {
    
    const chatBubble = document.getElementById('chat-bubble');
    const chatWidget = document.getElementById('chat-widget');

    // Se os elementos não existirem, não faz nada
    if (!chatBubble || !chatWidget) {
        return;
    }

    // Adiciona o evento de clique na bolha
    chatBubble.addEventListener('click', () => {
        // Alterna a exibição do widget
        if (chatWidget.style.display === 'none' || chatWidget.style.display === '') {
            chatWidget.style.display = 'block';
        } else {
            chatWidget.style.display = 'none';
        }
    });
});