document.addEventListener("DOMContentLoaded", () => {
    document.body.addEventListener("click", (e) => {
        if (e.target.closest(".dropdown-action.show")) {
            // 
        } else {
            document.querySelectorAll(".dropdown-action").forEach((dropdownAction) => {
                dropdownAction.classList.remove("show");
            });
        }
    });
    document.querySelectorAll('[data-toggle="dropdown"]').forEach((dropdownToggle) => {
        dropdownToggle.addEventListener("click", (e) => {
            let target = e.target.closest(".dropdown-action");
            document.querySelectorAll(".dropdown-action").forEach((dropdownAction) => {
                if (dropdownAction !== target) {
                    dropdownAction.classList.remove("show");
                }
            });
            e.target.closest(".dropdown-action").classList.toggle("show");
            // FIXME: Pastikan berjalan baik nanti
            // console.log(e.target.getBoundingClientRect());
            // console.log(e.target.offsetHeight);
            // console.log(e.target.parentNode.clientHeight);
        });
    });
});