document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-confirm]").forEach((el) =>
    el.addEventListener("click", (e) => {
      if (!confirm(el.dataset.confirm || "Are you sure?")) e.preventDefault();
    }),
  );
  document
    .querySelectorAll("[data-min-date]")
    .forEach((el) => (el.min = new Date().toISOString().slice(0, 10)));
  const start = document.querySelector("#start_date"),
    end = document.querySelector("#end_date");
  if (start && end) {
    start.addEventListener("change", () => {
      end.min = start.value;
      if (end.value && end.value < start.value) end.value = start.value;
    });
  }
});
