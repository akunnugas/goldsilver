document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('[data-dismiss="modal"]').forEach((modal) => {
        modal.addEventListener("click", (e) => {
            e.preventDefault();
            e.target.closest(".modal").classList.toggle("is-visible");
        });
    });
    document.querySelectorAll('[data-toggle="modal"]').forEach((modal) => {
        modal.addEventListener("click", (e) => {
            e.preventDefault();
            const target = e.target.closest('[data-toggle="modal"]').getAttribute("data-target");
            if (target) {
                document.querySelector(target)?.classList.toggle("is-visible");
            }
        });
    });
});