document.addEventListener("DOMContentLoaded", () => {
    const dropdownMenus = document.querySelectorAll(".dropdown-menu__toggle");
    // On All Dropdown click
    dropdownMenus.forEach((dropdown) => {
        dropdown.addEventListener("click", (event) => {
            if(!event.target.closest(".layout-managerial").classList.contains("collapse")) {
                const target = event.target.closest(".dropdown-menu");
                const item = target.querySelector(".dropdown-menu__items-wrapper");
    
                const wrapperHeight = () => {
                    let itemWrapperHeight = 0;
                    target.querySelectorAll(".dropdown-menu__items-wrapper > *").forEach(e => {
                        itemWrapperHeight += e.getBoundingClientRect().height;
                    })
                    let itemStyle = window.getComputedStyle ? getComputedStyle(item, null) : item.currentStyle;
                    itemWrapperHeight += parseInt(itemStyle.paddingTop, 10);
                    itemWrapperHeight += parseInt(itemStyle.paddingBottom, 10);
                    itemWrapperHeight += parseInt(itemStyle.marginTop, 10);
                    itemWrapperHeight += parseInt(itemStyle.marginBottom, 10);
                    return itemWrapperHeight;
                }
                
                const isOpen = target.classList.contains("open");
                if (!isOpen) {
                    target.classList.add("open");
                    item.classList.add("expand-enter-active");
                    item.style.height = "0";
    
                    item.style.height = wrapperHeight() + "px";
                    let autoHeight = setTimeout(() => {
                        item.classList.remove("expand-enter-active");
                        item.style.height = "auto";
                    }, 350); // Pastikan interval waktu di sini sama dengan animation-delay pada .expand-enter-active
                } else {
                    item.classList.add("expand-leave-active");
                    item.style.height = wrapperHeight() + "px";
    
                    let setHeight = setTimeout(() => {
                        item.style.height = "0px";
                    }, 1);
    
                    let setClose = setTimeout(() => {
                        item.classList.remove("expand-leave-active");
                        target.classList.remove("open");
                    }, 350); // Pastikan interval waktu di sini sama dengan animation-delay pada .expand-enter-active
                }
            }
        });
        dropdown.addEventListener("dblclick", (event) => {
            event.preventDefault();
        });
    });
    
    const dropdownMenuOpened = document.querySelectorAll(".dropdown-menu__item.active");
    dropdownMenuOpened.forEach((dropdown) => {
        const dropdownMenu = dropdown?.closest(".dropdown-menu");
        const isOpen = dropdownMenu?.classList.contains("open");
        if (!isOpen) {
            dropdownMenu.classList.add("open");
        }
    })
});