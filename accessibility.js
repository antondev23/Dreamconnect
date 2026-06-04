const accessibility = {
    fontSize: 100,
  
    toggleModal() {
      const modal = document.getElementById('accessibility-modal');
      modal.classList.toggle('active');
      modal.setAttribute('aria-hidden', !modal.classList.contains('active'));
    },
  
    closeModal() {
      const modal = document.getElementById('accessibility-modal');
      modal.classList.remove('active');
      modal.setAttribute('aria-hidden', 'true');
    },
  
    increaseFont() {
      this.fontSize += 10;
      document.body.style.fontSize = this.fontSize + '%';
    },
  
    decreaseFont() {
      this.fontSize = Math.max(50, this.fontSize - 10);
      document.body.style.fontSize = this.fontSize + '%';
    },
  
    toggleGrayscale() {
      document.body.classList.toggle('grayscale');
    },
  
    toggleInvert() {
      document.body.classList.toggle('invert');
    },
  
    toggleContrast() {
      document.body.classList.toggle('high-contrast');
    },
  
    reset() {
      this.fontSize = 100;
      document.body.style.fontSize = '';
      document.body.classList.remove('grayscale', 'invert', 'high-contrast');
    }
  };
  
  // ✅ Aquí está el punto importante: evento para desplegar el modal
  document.getElementById('accessibility-btn').addEventListener('click', () => {
    accessibility.toggleModal();
  });
  