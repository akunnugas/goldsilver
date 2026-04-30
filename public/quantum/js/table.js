// check all .check-item
$(".check-all-item").click(function (e) {
    $(this)
        .closest("table")
        .find("td .check-item")
        .prop("checked", this.checked);
});

$(".check-item").click(function (e) {
    let table = $(this).closest("table");
    if (table.find(".check-item:checked").length == table.find(".check-item").length) {
        table.find(".check-all-item").prop("checked", true);
    } else {
        table.find(".check-all-item").prop("checked", false);
    }
});

document.addEventListener("DOMContentLoaded", () => {
    const tableMaxs = document.querySelectorAll(".table-max");
    tableMaxs.forEach((tableMax) => {
        const setTableMax = (e) => {
            div = e.closest(".table-max");

            if (div) {
                if (e.offsetWidth > div.offsetWidth) {
                    div.classList.add("table-max_absolute");

                    let cellActions = e.querySelectorAll(".cell-action");
                    cellActions.forEach((cellAction) => {
                        cellAction.style.height = cellAction.closest("tr").offsetHeight + "px";
                        cellAction.style.maxHeight = cellAction.closest("tr").offsetHeight + "px";
                    });
                } else {
                    div.classList.remove("table-max_absolute");
                }
            }
            // console.log(e.offsetWidth, div.offsetWidth);
        }

        // FIXME: Masih ngebug diukuran tertentu
        // const observer = new ResizeObserver((entries) => {
        //     for (let entry of entries) {
        //       const {width} = entry.contentRect;
        //       setTableMax(tableMax.querySelector("table"));
        //     }
        // });
        // observer.observe(tableMax.querySelector("table"))

        // FIXME: Sementara dibikin gini dulu
        setTableMax(tableMax.querySelector("table"));
        window.addEventListener("resize", (e) => {
            setTableMax(tableMax.querySelector("table"));
        })
    });
});