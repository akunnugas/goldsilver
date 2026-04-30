import NavigationSidebar from "./navigation-sidebar";

async function preview() {
    // register navigation element
    customElements.define("nav-side", NavigationSidebar);
}

window.addEventListener("load", preview);
