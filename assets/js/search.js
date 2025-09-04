function setupSearch(searchInputId, targetRowsSelector) {
  const searchInput = document.getElementById(searchInputId);
  const rows = document.querySelectorAll(targetRowsSelector) ?? [];

  if (!searchInput || !rows.length) {
    return;
  }

  searchInput.addEventListener("input", function (e) {
    const term = e.target.value.toLowerCase().trim();
    const showRows = [];

    rows.forEach((row) => {
      const lines = row.querySelectorAll(".search-text");
      let showRow = false;

      lines.forEach((element) => {
        if (element.textContent.toLowerCase().includes(term)) {
          showRow = true;
        }
      });

      showRows.push({
        row: row,
        show: showRow,
      });
    });

    showRows.forEach((item) => {
      item.row.style.display = item.show ? "" : "none";
    });
  });
}

setupSearch("searchInput", ".search-row");
setupSearch("searchInput", ".task");
