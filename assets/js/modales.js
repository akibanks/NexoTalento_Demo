const abrirModal = (boton) => {
  const modal = document.getElementById(boton.dataset.abrir);
  if (!modal) {
    return;
  }
  const destino = modal.querySelector("[data-campo]");
  if (destino && boton.dataset.detalle) {
    destino.textContent = boton.dataset.detalle;
  }
  modal.showModal();
};

document.querySelectorAll("[data-abrir]").forEach((boton) => {
  boton.addEventListener("click", () => abrirModal(boton));
});

document.querySelectorAll("dialog").forEach((modal) => {
  modal.addEventListener("click", (evento) => {
    const area = modal.getBoundingClientRect();
    const fuera = evento.clientX < area.left || evento.clientX > area.right
      || evento.clientY < area.top || evento.clientY > area.bottom;
    if (evento.target === modal && fuera) {
      modal.close();
    }
  });
});
