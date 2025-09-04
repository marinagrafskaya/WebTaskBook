const modalQuickActions = document.getElementById("quickActionsModal");
const btnQuickActions = document.querySelector(".btn-quick-actions");

btnQuickActions?.addEventListener("click", function () {
  if (modalQuickActions) {
    openModal(modalQuickActions);
    closeModal(modalQuickActions);
  }
});