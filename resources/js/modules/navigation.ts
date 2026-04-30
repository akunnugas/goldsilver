import runAppCache from "./app-cache-event";
import { getCachedData } from "./cache";
import { readChangelog, showChangelog, showChangelogs } from "./changelog";
import { getAppUrl } from "./configs";
import JWT from "./jwt";
import NavigationResetConfirmation from "./navigation-confirmation";
import NavigationSidebar from "./navigation-sidebar";
import NavigationWidget from "./navigation-widget";
import RatingWidget from "./rating-widget";

async function initNavigationMenu() {
    // Dispatch event on data load
    const dispatchLoaded = new CustomEvent("navigation:load", {
        detail: {
            /**
             * Flush navigation storage
             *
             * @return {void}
             */
            flush: function (): void {
                Object.keys(localStorage)
                    .filter(function (storage) {
                        return storage.includes("_navigation_");
                    })
                    .forEach(function (storage) {
                        localStorage.removeItem(storage);
                    });

                // Flush rating widget localStorage (rated / enabled per module)
                Object.keys(localStorage)
                    .filter(function (storage) {
                        return storage.startsWith("_rating_");
                    })
                    .forEach(function (storage) {
                        localStorage.removeItem(storage);
                    });

                // Flush cache
                caches.keys().then(function (keys) {
                    for (const key of keys) {
                        const isOurCache = key.startsWith("_navigation-");
                        if (isOurCache) {
                            caches.delete(key);
                        }
                    }
                });
            },

            /**
             * Flush navigation cache
             * 
             * @return {void}
             */
            flushCache: function (): void {
                caches.keys().then(function (keys) {
                    for (const key of keys) {
                        const isOurCache = key.startsWith("_navigation-");
                        if (isOurCache) {
                            caches.delete(key);
                        }
                    }
                });
            },

            /**
             * Validate module code
             * @param moduleCode
             *
             * @return {void}
             */
            validateModule: function (moduleCode: string): void {
                const activeModuleCode = localStorage.getItem(
                    `_navigation__module-code`
                );
                if (activeModuleCode !== moduleCode) {
                    localStorage.removeItem(`_navigation__module-code`);
                    localStorage.setItem("_navigation__is-active", "false");
                }
            },

            /**
             * Get navigation cache
             */
            getCache: async function () {
                const cacheName = "_navigation-list";
                const moduleCode = localStorage.getItem("_navigation__module-code") as string;
                const token = localStorage.getItem("_navigation__token") as string;
                const payload = JWT.parseJwt(token);

                const url = getAppUrl() +
                    "/api/v1/navigations?" +
                    new URLSearchParams({
                        module_code: moduleCode,
                        role: payload.user.role,
                    });

                return await getCachedData(cacheName, url);
            },

            /**
             * Changelog
             */
            showChangelogs: async function () {
                return showChangelogs();
            },
            showChangelog: async function (id: string) {
                return showChangelog(id);
            },
            readChangelog: async function (id: string) {
                return readChangelog(id);
            },
        },
    });

    window.dispatchEvent(dispatchLoaded);

    // register navigation element
    customElements.define("nav-side", NavigationSidebar);
    customElements.define("nav-widget", NavigationWidget);
    customElements.define(
        "nav-reset-confirmation",
        NavigationResetConfirmation
    );
    
    // Register rating widget
    customElements.define("nav-rating", RatingWidget);

    // run app cache
    runAppCache();

    // append nav confirmation modal to body
    const navConfirmation = document.createElement("nav-reset-confirmation");
    document.body.appendChild(navConfirmation);

    // Auto-init rating widget if module code exists
    const moduleCode = localStorage.getItem("_navigation__module-code");
    if (moduleCode) {
        setTimeout(() => {
            // If host application already provides a <nav-rating> element
            // (for example inside its own content area), reuse it instead
            // of creating a new floating widget.
            const existingRating = document.querySelector(
                "nav-rating"
            ) as HTMLElement | null;

            if (existingRating) {
                if (!existingRating.getAttribute("module-code")) {
                    existingRating.setAttribute("module-code", moduleCode);
                }
                return;
            }

            const ratingWidget = document.createElement("nav-rating");
            ratingWidget.setAttribute("module-code", moduleCode);
            document.body.appendChild(ratingWidget);
        }, 3000); // Show after 3 seconds
    }
}

window.addEventListener("load", initNavigationMenu);
