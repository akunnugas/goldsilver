// const mains = [
//     "/assets/js/alert.js",
//     "/assets/js/avatar.js",
//     "/assets/js/collapse.js",
//     '/assets/js/dropdown-action.js',
//     '/assets/js/dropdown-menu.js',
//     '/assets/js/dropdown.js',
//     "/assets/js/modal.js",
//     "/assets/js/module.js",
//     "/assets/js/pagination.js",
//     "/assets/js/progress.js",
//     "/assets/js/forms.js",
//     "/assets/js/slider.js",
//     "/assets/js/table.js",
//     "/assets/js/tabs.js",
//     "/assets/js/tooltip.js",
// ];

// const others = [
//     // Others third party
// ];

// const startComment = document.createComment(
//     "[START] This script auto generate by app.js"
// );
// document.body.appendChild(startComment);
// mains.forEach((main) => {
//     const js = document.createElement("script");
//     js.type = "text/javascript";
//     js.src = main;
//     document.body.appendChild(js);
// });
// const endComment = document.createComment("[END] generate script");
// document.body.appendChild(endComment);

// [START] App js
$(document).ready(() => {
    // [START] Layout Managerial
    // Collapse for layout managerial
    $(".layout-managerial .sidebar").css({
        transition: "none",
    });
    setTimeout(() => {
        $(".layout-managerial .sidebar").css({
            transition: "",
        });
    }, 500);
    if (
        window.innerWidth <= parseInt(getComputedStyle(document.documentElement).getPropertyValue("--qn-breakpoint-md")) * 16
    ) {
        if (!$(".layout-managerial").hasClass("collapse")) {
            $(".layout-managerial").addClass("collapse");
        }
    }
    if (
        window.innerWidth >=
        parseInt(
            getComputedStyle(document.documentElement).getPropertyValue(
                "--qn-breakpoint-md"
            )
        ) *
            16
    ) {
        $(".layout-managerial").removeClass("collapse");
    }

    // Insert humbarger and overlay
    $(".layout-managerial").append('<div class="layout-overlay"></div>');
    $(".layout-managerial")
        .find(".header__content")
        .find(".wrap-text")
        .prepend('<div class="sidebar-mobile__toggle"></div>');

    $(".sidebar-mobile__toggle").click(() => {
        $(".layout-managerial").removeClass("collapse");
        $(".layout-managerial .sidebar").css("width", "0px");
        $(".layout-managerial .sidebar").css("display", "flex");
        setTimeout(() => {
            $(".layout-managerial .sidebar").css("width", "");
        }, 1);
        $(".layout-managerial .sidebar").css("overflow", "hidden");
        setTimeout(() => {
            $(".layout-managerial .sidebar").css("overflow", "");
        }, 350);
    });
    $(".layout-overlay").click(function (e) {
        if (
            !$(".layout-managerial").hasClass("collapse") &&
            e.target.classList.contains("layout-overlay")
        ) {
            // $(".layout-managerial .sidebar").css("width", "0px");
            // setTimeout(() => {
            //     $(".layout-managerial .sidebar").css("width", "");
            //     $(".layout-managerial .sidebar").css("display", "");
            // }, 350)
            if (
                window.innerWidth <=
                parseInt(
                    getComputedStyle(document.documentElement).getPropertyValue(
                        "--qn-breakpoint-sm"
                    )
                ) *
                    16
            ) {
                $(".layout-managerial .sidebar").css("overflow", "hidden");
                $(".layout-managerial .sidebar").css("width", "0px");
                setTimeout(() => {
                    $(".layout-managerial .sidebar").css("overflow", "");
                    $(".layout-managerial .sidebar").css("width", "");
                    $(".layout-managerial .sidebar").css("display", "");
                    $(".layout-managerial").addClass("collapse");
                }, 350);
            } else {
                $(".layout-managerial").addClass("collapse");
            }
            // $(".sidebar__toggle").trigger("click");
        }
    });

    // Set Data Menu Parent in dropdown
    document.querySelectorAll(".dropdown-menu").forEach((dropdownMenu) => {
        let groupName = dropdownMenu.querySelector(".dropdown-menu__toggle .toggle__titles-wrapper p");
        if(groupName) {
            dropdownMenu.querySelector('.dropdown-menu__float-wrapper .dropdown-menu__items-wrapper')?.setAttribute("data-menu-parent", groupName.innerHTML);
        }
    })

    window.addEventListener('resize', function(event) {
        if (
            window.innerWidth <= parseInt(getComputedStyle(document.documentElement).getPropertyValue("--qn-breakpoint-sm")) * 16
        ) {
            if ($(".layout-managerial").hasClass("collapse")) {
                $(".layout-managerial > .sidebar").css("display", "");
            } else {
                $(".layout-managerial > .sidebar").css("display", "flex");
            }
        }
    }, true);
});
$(".sidebar__toggle").click(function () {
    $(".layout-managerial").toggleClass("collapse");
    $(".layout-managerial > .sidebar").css("display", "");
    if (!$(".layout-managerial").hasClass("collapse")) {
        $(".layout-managerial > .sidebar").css("display", "flex");
    }
});
$(function () {
    // whenever we hover over a menu item that has a submenu
    $(".nav__item, .dropdown-menu").on("mouseover", function (e) {
        // $(this).closest(".sidebar__nav__wrapper").css({
        //     overflow: "visible",
        // });
        let $menuItem = $(this);
        let $titleWrapper = $(this).find(".item__title");
        let $submenuWrapper = $(this).find(".dropdown-menu__float-wrapper");

        let menuItemPos = e.target.closest(".nav__item-action")?.getClientRects()[0];
        let menuItemDropdownPos = e.target.closest(".dropdown-menu")?.getClientRects()[0];

        let menuWrapper = null;
        let menuPosition = null;
        
        if (menuItemPos) {
            menuWrapper = $titleWrapper;
            menuPosition = menuItemPos;
        } else if (menuItemDropdownPos) {
            menuWrapper = $submenuWrapper;
            menuPosition = menuItemDropdownPos;
        }

        if(menuWrapper) {
            menuWrapper.css({
                top: menuPosition?.top,
            });
        }

        let window_height = $(window).height() - 20;
        let submenuWrapper_offset = 16;
        let submenuWrapper_position = menuPosition?.top;

        if (
            window_height - submenuWrapper_position <
            menuWrapper?.outerHeight()
        ) {
            let top_pos =
                submenuWrapper_position -
                (menuWrapper.outerHeight() -
                    (window_height - submenuWrapper_position));

            menuWrapper.css({
                top: top_pos,
                "--qn-dropdown-menu-float-pos": menuPosition.top - top_pos + 8 + "px",
            });
        } else {
            menuWrapper?.css({
                top: submenuWrapper_position,
            });
        }
    });
    
    $(".item__title, .dropdown-menu__float-wrapper").on("mouseover", function (e) {
        let layoutMan = e.target.closest(".layout-managerial.collapse");
        if(layoutMan) {
            let navWrapper = layoutMan.querySelector(".nav__wrapper");
            if (navWrapper) {
                navWrapper.classList.add("hovered");
            }
        }
    });
    $(".item__title, .dropdown-menu__float-wrapper").on("mouseleave", function (e) {
        let layoutMan = e.target.closest(".layout-managerial.collapse");
        if(layoutMan) {
            let navWrapper = layoutMan.querySelector(".nav__wrapper");
            if (navWrapper) {
                navWrapper.classList.remove("hovered");
            }
        }
    });
});
// [END] App js

// FIXME: HANYA UNTUK UJI COBA
// Set cookie saat sidebar di-collapse/uncollapse
function setSidebarState(state) {
    document.cookie = "sidebarState=" + state + ";path=/";
}

setSidebarState("collapse");
  
  // Ambil nilai cookie ketika halaman dimuat
function getSidebarState() {
    var name = "sidebarState=";
    var decodedCookie = decodeURIComponent(document.cookie);
    var cookieArray = decodedCookie.split(';');
    for(var i = 0; i < cookieArray.length; i++) {
        var cookie = cookieArray[i];
        while (cookie.charAt(0) == ' ') {
        cookie = cookie.substring(1);
        }
        if (cookie.indexOf(name) == 0) {
        return cookie.substring(name.length, cookie.length);
        }
    }
    return "";
}