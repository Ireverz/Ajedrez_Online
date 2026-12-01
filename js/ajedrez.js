
import { Chess } from "https://cdn.jsdelivr.net/npm/chess.js@1.4.0/+esm";

// Crear el juego utilizando la posición guardada en PHP
const juego = new Chess(FEN_INICIAL);

const tablero = document.getElementById("tablero");
const estado = document.getElementById("estado");
const historial = document.getElementById("historial");

let seleccion = null;
let destinos = [];
let ultimaFen = FEN_INICIAL;
let movimientos = [];
let guardandoMovimiento = false;

const piezas = {
    wk: "♔", wq: "♕", wr: "♖",
    wb: "♗", wn: "♘", wp: "♙",
    bk: "♚", bq: "♛", br: "♜",
    bb: "♝", bn: "♞", bp: "♟"
};

function miTurno() {
    return juego.turn() === MI_COLOR;
}

function dibujarTablero() {

    tablero.innerHTML = "";

    const filas = MI_COLOR === "w"
        ? [8,7,6,5,4,3,2,1]
        : [1,2,3,4,5,6,7,8];

    const columnas = MI_COLOR === "w"
        ? ["a","b","c","d","e","f","g","h"]
        : ["h","g","f","e","d","c","b","a"];

    filas.forEach((fila, i) => {

        columnas.forEach((columna, j) => {

            const casilla = columna + fila;
            const pieza = juego.get(casilla);

            const elemento = document.createElement("div");

            elemento.className =
                "casilla " +
                ((i + j) % 2 === 0 ? "clara" : "oscura");

            if (seleccion === casilla) {
                elemento.classList.add("seleccionada");
            }

            if (destinos.includes(casilla)) {
                elemento.classList.add("destino");
            }

            if (pieza) {

                const color = pieza.color;
                const simbolo = piezas[color + pieza.type];

                elemento.textContent = simbolo;

                elemento.classList.add(
                    color === "w"
                        ? "piezas-blancas"
                        : "piezas-negras"
                );

            }

            elemento.addEventListener("click", () => {
                seleccionarCasilla(casilla);
            });

            tablero.appendChild(elemento);

        });

    });

}

function seleccionarCasilla(casilla) {

    if (guardandoMovimiento || !miTurno() || juego.isGameOver()) {
        return;
    }

    const pieza = juego.get(casilla);

    if (seleccion && destinos.includes(casilla)) {
        realizarMovimiento(seleccion, casilla);
        return;
    }

    if (pieza && pieza.color === MI_COLOR) {

        seleccion = casilla;

        destinos = juego.moves({
            square: casilla,
            verbose: true
        }).map(m => m.to);

    } else {

        seleccion = null;
        destinos = [];

    }

    dibujarTablero();

}

async function realizarMovimiento(origen, destino) {

    if (guardandoMovimiento) return;

    const fenAnterior = juego.fen();

    let opciones = {
        from: origen,
        to: destino
    };

    const pieza = juego.get(origen);

    if (pieza && pieza.type === "p" &&
        (destino.endsWith("8") || destino.endsWith("1"))) {

        const promocion = prompt(
            "Promocionar a: q (reina), r (torre), b (alfil), n (caballo)",
            "q"
        );

        const eleccion = (promocion || "q").toLowerCase();

        opciones.promotion = ["q","r","b","n"].includes(eleccion)
            ? eleccion
            : "q";
    }

    let movimiento;

    try {

        movimiento = juego.move(opciones);

    } catch (error) {

        estado.textContent = "Movimiento no permitido.";
        return;

    }

    guardandoMovimiento = true;

    seleccion = null;
    destinos = [];

    dibujarTablero();

    estado.textContent = "Guardando movimiento...";

    try {

        const respuesta = await fetch("php/guardar_movimiento.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                codigo: CODIGO,
                csrf_token: CSRF,
                fen_anterior: fenAnterior,
                fen_nuevo: juego.fen(),
                origen: movimiento.from,
                destino: movimiento.to,
                pieza: movimiento.piece,
                notacion: movimiento.san,
                promocion: movimiento.promotion || ""

            })

        });

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.ok) {
            throw new Error(datos.error || "No se pudo guardar.");
        }

        ultimaFen = juego.fen();

        // Consultar nuevamente para recuperar el historial completo
        await actualizarPartida();

    } catch (error) {

        // Recuperar el tablero si el movimiento no se guardó
        juego.load(fenAnterior);

        ultimaFen = fenAnterior;

        dibujarTablero();
        mostrarEstado();

        estado.textContent = "Error: " + error.message;

    } finally {

        guardandoMovimiento = false;

    }

}

function mostrarEstado() {

    if (juego.isCheckmate()) {

        estado.textContent =
            "¡Jaque mate! Ganaron " +
            (juego.turn() === "w" ? "las negras." : "las blancas.");

    } else if (juego.isDraw()) {

        estado.textContent = "La partida terminó en empate.";

    } else if (juego.isCheck()) {

        estado.textContent =
            "¡Jaque! Turno de " +
            (juego.turn() === "w" ? "blancas." : "negras.");

    } else {

        estado.textContent =
            "Turno de " +
            (juego.turn() === "w" ? "blancas." : "negras.") +
            (miTurno() ? " ¡Te toca!" : " Esperando al rival.");

    }

}

function mostrarHistorial() {

    historial.innerHTML = "";

    if (movimientos.length === 0) {
        historial.textContent = "Todavía no hay movimientos.";
        return;
    }

    movimientos.forEach((m, i) => {

        const renglon = document.createElement("div");

        renglon.textContent =
            Math.floor(i / 2) + 1 +
            (i % 2 === 0 ? ". " : "... ") +
            m.notacion;

        historial.appendChild(renglon);

    });

}

async function actualizarPartida() {

    try {

        const respuesta = await fetch(
            "php/consultar_partida.php?codigo=" +
            encodeURIComponent(CODIGO),
            { cache: "no-store" }
        );

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.ok) {
            throw new Error(datos.error || "Error consultando partida.");
        }

        if (datos.fen !== ultimaFen) {

            juego.load(datos.fen);
            ultimaFen = datos.fen;

            seleccion = null;
            destinos = [];

            dibujarTablero();
            mostrarEstado();

        }

        movimientos = datos.movimientos || [];
        mostrarHistorial();

    } catch (error) {

        estado.textContent = error.message;

    }

}

window.actualizarPartida = actualizarPartida;

// Iniciar partida recuperando el estado guardado
async function iniciar() {

    try {

        // El tablero ya contiene FEN_INICIAL.
        // Consultamos MySQL para obtener el estado más reciente.
        await actualizarPartida();

        dibujarTablero();
        mostrarEstado();

        // Sincronizar movimientos del rival cada segundo
        setInterval(() => {

            if (!guardandoMovimiento) {
                actualizarPartida();
            }

        }, 1000);

    } catch (error) {

        estado.textContent = "No se pudo iniciar la partida.";

    }

}

iniciar();
