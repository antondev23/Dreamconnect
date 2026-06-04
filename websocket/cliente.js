const ws = new WebSocket('ws://localhost:3080');
const messagesDiv = document.getElementById('messages');
const usernameInput = document.getElementById('username');
const messageInput = document.getElementById('message-input');
const sendBtn = document.getElementById('send-btn');
const form = document.querySelector('.form-container');

ws.addEventListener('open', () => {
    console.log('Conectado al servidor WebSocket');
    if (usernameInput && usernameInput.value.trim()) {
        const mensaje = {
            tipus: 'registre',
            dades: usernameInput.value.trim()
        };
        ws.send(JSON.stringify(mensaje));
        usernameInput.disabled = true;
    }
    const chatId = document.getElementById('chatId').value;
    if (chatId) {
        cargarMensajes(chatId); 
    }

});

ws.addEventListener('message', (event) => {
    const mensaje = JSON.parse(event.data);
    console.log("Mensaje recibido:", mensaje);
    const messageElement = document.createElement('div');

    if (mensaje.tipus === 'missatge' || mensaje.tipus === 'missatge-directe') {
        const hora = new Date();
        const horaFormateada = hora.getHours().toString().padStart(2, '0') + ':' +
            hora.getMinutes().toString().padStart(2, '0');
        messageElement.innerHTML = `<span class="text-muted" style="font-size: 0.75rem;">${horaFormateada}</span> ${mensaje.dades}`;

        if (mensaje.autor === usernameInput.value) {
            messageElement.classList.add('mensaje', 'mensaje-enviado');
        } else {
            messageElement.classList.add('mensaje', 'mensaje-recibido');
        }
    } else if (mensaje.tipus === 'info') {
        messageElement.textContent = mensaje.dades;
        messageElement.classList.add('mensaje', 'mensaje-info');
    }

    messagesDiv.appendChild(messageElement);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
});

ws.addEventListener('close', () => {
    console.log("Conexión cerrada.");
    const messageElement = document.createElement('div');
    messageElement.textContent = 'La conexión con el servidor se ha cerrado.';
    messageElement.classList.add('mensaje', 'mensaje-info');
    messagesDiv.appendChild(messageElement);
});

ws.addEventListener('error', (event) => {
    console.log('Error en la conexión:', event);
    ws.close();
    const messageElement = document.createElement('div');
    messageElement.textContent = 'Ha ocurrido un error en la conexión.';
    messageElement.classList.add('mensaje', 'mensaje-info');
    messagesDiv.appendChild(messageElement);
});

form.addEventListener('submit', (event) => {
    event.preventDefault(); // Evita el envío del formulario y recarga

    const texto = messageInput.value.trim();
    if (!texto) return;

    const destinatarioId = document.getElementById('destinatarioId').value;
    const chatId = document.getElementById('chatId').value;

    if (!chatId || !destinatarioId || !usernameInput.value) {
        console.error("Error: Datos insuficientes para enviar mensaje.");
        return;
    }

    const mensaje = {
        tipus: 'missatge-directe',
        dades: texto,
        autor: usernameInput.value.trim(),
        destinatari: destinatarioId,
        chatId: chatId
    };

    console.log("Enviando mensaje:", mensaje);
    ws.send(JSON.stringify(mensaje));
    messageInput.value = '';
    messageInput.focus();

    const hora = new Date();
    const horaFormateada = hora.getHours().toString().padStart(2, '0') + ':' +
        hora.getMinutes().toString().padStart(2, '0');

    const messageElement = document.createElement('div');
    messageElement.innerHTML = `<span class="text-muted" style="font-size: 0.75rem;">${horaFormateada}</span> ${texto}`;
    messageElement.classList.add('mensaje', 'mensaje-enviado');
    messagesDiv.appendChild(messageElement);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
});



async function cargarMensajes(chatId) {
    try {
        const response = await fetch(`http://localhost/proyectofinal/get_mensajes_chat.php?chat_id=${chatId}`);
        const data = await response.json();

        const messagesDiv = document.getElementById('messages');
        messagesDiv.innerHTML = '';

        if (data.success) {
            data.messages.forEach((msg) => {
                const messageElement = document.createElement('div');


                const hora = new Date(msg.sent_at);
                const horaFormateada = hora.getHours().toString().padStart(2, '0') + ':' +
                    hora.getMinutes().toString().padStart(2, '0');

                messageElement.innerHTML = `<span class="text-muted" style="font-size: 0.75rem;">${horaFormateada}</span> ${msg.content}`;

                console.log(msg.sender_id);

                console.log(document.getElementById('username').value.trim());

                const userId = document.getElementById('username').value.trim();
                const senderId = String(msg.sender_id).trim();

                if (senderId === userId) {
                    messageElement.classList.add('mensaje', 'mensaje-enviado');
                } else {
                    messageElement.classList.add('mensaje', 'mensaje-recibido');
                }


                messagesDiv.appendChild(messageElement);
            });

            messagesDiv.scrollTop = messagesDiv.scrollHeight; // Scroll automático abajo
        } else {
            console.error('Error cargando mensajes:', data.error);
        }
    } catch (error) {
        console.error('Error en la petición:', error);
    }
}

