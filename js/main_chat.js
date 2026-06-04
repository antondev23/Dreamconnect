let socket = new WebSocket('ws://localhost:3080'); // o tu dominio

socket.onopen = function() {
    console.log("Conectado al chat!");
};

socket.onmessage = function(event) {
    let data = JSON.parse(event.data);
    console.log("Nuevo mensaje: " + data.mensaje);
    // Aquí lo mostrarías en tu chat
};

function enviarMensaje(usuario, mensaje) {
    socket.send(JSON.stringify({ usuario: usuario, mensaje: mensaje }));
}
