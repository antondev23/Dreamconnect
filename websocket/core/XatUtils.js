/**
 * @typedef {"missatge"|"missatge-directe"|"registre"|"comanda"|"info"} TipusMissatge
 */

/**
 * @typedef {Object} MissatgeRebut
 * @property {TipusMissatge} tipus tipus de missatge rebut
 * @property {string} dades el missatge a enviar
 * @property {string} [destinatari] tipus del missatge
 */

/**
 * @typedef {Object} MissatgeEnviat
 * @property {TipusMissatge} tipus tipus de missatge enviat
 * @property {string} dades el missatge a enviar
 * @property {string} [autor]  l'autor del missatge
 * @property {string} [temps] l'epoch (hora al servidor) a la que s'envia el missatge
 */

/**
 * @typedef {Object} Usuari
 * @property {string} nom el nom de l'usuari
 * @property {WebSocket} ws la connexió amb l'usuari
 */



export class XatUtils {

    /**
     * @param {string} nom 
     * @param {WebSocket} ws 
     * @returns {Usuari}
     */
    static creaUsuari(nom, ws) {
        return {
            "nom": nom,
            "ws": ws
        };
    }

    /**
     * @param {WebSocket} author_ws
     * @param {Object} usuaris
     * @param {MissatgeEnviat} missatge
     */
    static notificarUsuaris(author_ws, usuaris, missatge) {
        for(let key of Object.keys(usuaris)) {
            if(usuaris[key].ws == author_ws) continue;

            usuaris[key].ws.send(missatge);
        }
    }

    /**
     * 
     * @param {TipusMissatge} tipus el tipus de dades enviat
     * @param {string} missatge el missatge a enviar 
     * @param {string} [autor] el nom de l'autor
     * @returns {string} un string en format JSON d'un objecte de tipus missatgeEnviat
     * @see MissatgeEnviat
     */
    static preparaMissatge(tipus, missatge, autor = undefined) {
        return JSON.stringify(
            tipus === "missatge" || tipus === "missatge-directe"
                ? {
                    tipus: tipus,
                    autor: autor,
                    dades: missatge,
                    temps: Date.now()
                }
                : {
                    tipus: tipus,
                    dades: missatge
                }
        );
    }

    /**
     * 
     * @param {string} missatge  
     * @returns {MissatgeRebut}
     */
    static llegeixMissatge(missatge) {
        return JSON.parse(missatge);
    }
}
