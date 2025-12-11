document.addEventListener("DOMContentLoaded", () => {
  // Animación para ocultar el mensaje de éxito
  const msg = document.querySelector(".mensaje-exito");
  if (msg) {
    setTimeout(() => {
      msg.style.animation = "fadeOut 0.6s forwards";
      setTimeout(() => msg.remove(), 600);
    }, 3000);
  }
});

document.addEventListener("DOMContentLoaded", () => {
  // Animación mensaje de éxito
  const msg = document.querySelector(".mensaje-exito");
  if (msg) {
    setTimeout(() => {
      msg.style.animation = "fadeOut 0.6s forwards";
      setTimeout(() => msg.remove(), 600);
    }, 3000);
  }

  // MODO OSCURO
  const toggle = document.getElementById("modoOscuroToggle");

  // Cargar preferencia guardada
  if (localStorage.getItem("modoOscuro") === "true") {
    document.body.classList.add("dark");
    toggle.textContent = "☀️";
  }

  // Activar/desactivar
  toggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");

    const activo = document.body.classList.contains("dark");
    localStorage.setItem("modoOscuro", activo);

    toggle.textContent = activo ? "☀️" : "🌙";
  });
});
