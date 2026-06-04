 // Función para leer el texto en voz alta
 function speak(text) {
    const speech = new SpeechSynthesisUtterance(text);
    speech.lang = "es-ES"; // Configurar idioma español
    speechSynthesis.speak(speech);
}

// Detectar cuando un elemento recibe foco con Tab
document.querySelectorAll('.read').forEach(element => {
    element.addEventListener('focus', function() {
        speak(this.innerText || this.placeholder);
    });
});
document.querySelectorAll('.readable').forEach(img => {
img.addEventListener('focus', function() {
speak(this.alt);
    });
});