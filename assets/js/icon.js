let count = 1;

document.querySelectorAll(".category-container")?.forEach((container) => {
  count = count % 8 || 8;
  container.querySelector(".icon").classList.add(`category-icon-${count++}`);
});
