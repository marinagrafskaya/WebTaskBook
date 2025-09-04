const modalUser = document.getElementById("addUserForm");
const btn = document.querySelector(".user-form-btn");

btn?.addEventListener("click", function () {
  if (modalUser) {
    openModal(modalUser);
    closeModal(modalUser);
  }
});
