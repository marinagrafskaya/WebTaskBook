function openModal(modalId) {
  modalId.style.display = "block";
}

function closeModal(modalId) {
  modalId.querySelector('.close-btn')?.addEventListener("click", function () {
    modalId.style.display = "none";
  });
}
