document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".module__item").forEach((moduleItem) => {
        moduleItem.addEventListener("click", (e) => {
            e.target.closest(".module__item").querySelector('input[type="radio"]').checked = true;
        });
    });
});