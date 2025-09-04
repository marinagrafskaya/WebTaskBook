const searchInput = document.getElementById("searchTask");
const searchResult = document.querySelector(".search-box-result");
let sortedArray = [];
let dataLoaded = false;

async function loadTasks() {
  try {
    const url = new URL("/action/task/get-tasks.php", window.location.href);
    const response = await fetch(url.toString());
    const data = await response.json();
    list = Object.values(data);

    list.forEach((value) => {
      value.tasks.forEach((element) => {
        const task = {
          group_title: value.group_title,
          title: element.title,
          status: element.status,
          file: element.file,
        };
        sortedArray.push(task);
      });
    });

    dataLoaded = true;
  } catch (error) {
    console.error("Ошибка при загрузке задач:", error);
  }
}

searchInput?.addEventListener("input", async (e) => {
  const str = e.target.value.toLowerCase();

  if (str === "") {
    searchResult.innerHTML = "";
    return;
  }

  if (!dataLoaded) {
    await loadTasks();
  }

  const filteredResults = sortedArray.filter(
    (task) =>
      task.title.toLowerCase().includes(str) ||
      task.group_title.toLowerCase().includes(str)
  );

  displayResults(filteredResults);
});

function displayResults(data) {
  searchResult.innerHTML = "";

   if (data.length === 0) {
    return;  
  }

  searchResult.innerHTML = data.map((task) => {
    const linkClass = task.status ? "" : "closed";
    const href = task.status ? `href="${task.file}"` : "";
    
    return `
      <li>
        <a class="${linkClass}" ${href}>
          <span class="group">${task.group_title}</span>
          <span class="title">${task.title}</span>
        </a>
      </li>
    `;
  }).join("");
}
