import { WebSocketServer } from 'ws';
import { XatUtils } from './core/XatUtils.js';

const PORT = 3080;
const wss = new WebSocketServer({ port: PORT });
const usuaris = {};

wss.on('connection', (ws) => {
    let nom = "Anònim_" + Date.now();
    usuaris[nom] = XatUtils.creaUsuari(nom, ws);
    console.log(`S'ha connectat un nou usuari [${nom}]`);

    ws.on('message', async (data) => {
        let msg = XatUtils.llegeixMissatge(data);
        console.log("este es el contenido de el mensaje:", msg);
        if (!msg.tipus) return;

        switch (msg.tipus) {
            case "registre":
                if (!Object.keys(usuaris).includes(msg.dades)) {
                    console.log(`Un usuari ha canviat el seu nom [${nom}] -> [${msg.dades}]`);
                    usuaris[msg.dades] = usuaris[nom];
                    delete usuaris[nom];
                    nom = msg.dades;
                    // Ya no se hace fetch a get_mensajes.php
                } else {
                    ws.send(XatUtils.preparaMissatge("info", "Ja existeix una persona amb aquest nom"));
                }
                break;

            case "missatge-directe":
                if (!msg.destinatari) {
                    ws.send(XatUtils.preparaMissatge("info", "Has d'especificar un destinatari"));
                    return;
                }

                // Enviar mensaje al destinatario si está conectado
                if (usuaris[msg.destinatari]) {
                    usuaris[msg.destinatari].ws.send(
                        XatUtils.preparaMissatge("missatge-directe", msg.dades, nom)
                    );
                }

                // Guardar el mensaje en la base de datos
                try {
                    const res = await fetch('http://localhost/proyectofinal/insert_mensaje.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({
                            chat_id: msg.chatId,
                            sender_id: nom,
                            receiver: msg.destinatari,
                            content: msg.dades
                        }),
                    });

                    const result = await res.json();
                    if (!result.success) {
                        console.error('Error des de PHP:', result.error);
                    }
                } catch (error) {
                    console.error('Error en la petició PHP:', error);
                }
                break;

            case "missatge":
                XatUtils.notificarUsuaris(ws, usuaris, XatUtils.preparaMissatge("missatge", msg.dades, nom));
                break;

            case "comanda":
                switch (msg.dades) {
                    case "ajuda":
                    case "help":
                        ws.send(XatUtils.preparaMissatge("info", "Llistat de comandes disponibles:\n/ajuda: mostra aquesta ajuda\n/usuaris: Mostra el llistat d'usuaris connectats"));
                        break;
                    case "usuaris":
                    case "users":
                        ws.send(XatUtils.preparaMissatge("info", "Llistat d'usuaris connectats:\n" + Object.keys(usuaris).join("\n")));
                        break;
                }
                break;
        }
    });

    ws.on("close", () => {
        console.log(nom + " s'ha desconnectat");
        delete usuaris[nom];
    });
});

console.log("WebSocket server escoltant a ws://localhost:" + PORT);
