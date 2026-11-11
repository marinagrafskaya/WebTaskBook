document.querySelectorAll(".btn-edit-task")?.forEach((btn) => {
  btn.addEventListener("click", async (e) => {
    const editModal = document.getElementById("editModal");
    const id = e.currentTarget.dataset.id;

    try {
      const url = new URL("/action/task/task.php", window.location.href);
      url.searchParams.append("id", id);

      const response = await fetch(url.toString());
      const taskData = await response.json();

      const list = editModal.querySelector(".wrapper-fields");

      if (!taskData.success) {
        list.innerHTML = `<p>${taskData.error}</p>`;
      } else {
        list.innerHTML = `
        <h3>Редактирование задания (${taskData.task.title})</h3>
        <input type="hidden" name="id" value="${taskData.task.id}">
        <select name="id_group">
          <option value="">Выберите раздел</option>
          ${taskData.groups
            .map(
              (group) =>
                `<option value="${group.id}" ${
                  group.id === taskData.task.id_group ? "selected" : ""
                }>
              ${group.title}
            </option>`
            )
            .join("")}
        </select>

        <input
          type="text"
          name="title"
          value="${taskData.task.title}">

        <select name="type">
          <option value="Тест" ${
            taskData.task.type === "Тест" ? "selected" : ""
          }>Тест</option>
          <option value="Практическая работа" ${
            taskData.task.type === "Практическая работа" ? "selected" : ""
          }>Практическая работа</option>
          <option value="Теоретический материал" ${
            taskData.task.type === "Теоретический материал" ? "selected" : ""
          }>Теоретический материал</option>
        </select>

        <div>
        <input type="file" accept=".pdf" name="file">
        <a href="${taskData.task.file}" class="file-link">
            Открыть текущий файл
        </a>
        </div>

        <label>
          <input
          name="status"
            type="checkbox"
            value="true"
            ${taskData.task.status ? "checked" : ""}
          > Активно
        </label>

        <button class="btn">Сохранить</button>
        <a class="btn btn-red close-btn">Отмена</a>
      `;
      }
    } catch (error) {
      console.error("Ошибка загрузки данных:", error);
    }

    openModal(editModal);
    closeModal(editModal);
  });
});


