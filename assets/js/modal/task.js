document.querySelectorAll("#usersBody .btn-task")?.forEach((btn) => {
  btn.addEventListener("click", async (e) => {
    const idUser = e.currentTarget.dataset.user;
    const taskModal = document.getElementById("taskModal");
    try {
      const url = new URL("/action/task/user-task.php", window.location.href);
      url.searchParams.append("id", idUser);

      const response = await fetch(url.toString());
      let data = await response.json();
      const forma = taskModal.querySelector(".wrapper-scroll");
      const userName = taskModal.querySelector(".name");

      if (!data.success) {
        forma.innerHTML = `<p>${data.error}</p>`;
        document.querySelector(".btn-task-status").disabled = true;
      } else {
        userName.innerHTML = `(${data.full_name})`;
        forma.innerHTML = data.tasks
          .map(
            (task) =>
              `<div class="search-row-task">
                <input type="hidden" name="tasks[${task.id}][id_task]" value="${
                task.id
              }"/>
                <label class="search-text">${task.title} (${task.type}):</label>
                <select name="tasks[${task.id}][status]">
                    <option value="1" ${
                      task.is_completed === 1
                        ? 'selected class="passed-status"'
                        : ""
                    }>Пройден</option>
                    <option value="0" ${
                      task.is_completed === 0 ? "selected" : ""
                    }>Не пройден</option>
                </select>
            </div>
            <hr>`
          )
          .join("");
        forma.innerHTML += `<input type="hidden" name="id_user" value="${idUser}"/>`;
      }
    } catch (error) {
      console.error("Ошибка загрузки:", error);
    }

    openModal(taskModal);
    setupSearch("taskSearch", ".search-row-task");
    closeModal(taskModal);
  });
});
