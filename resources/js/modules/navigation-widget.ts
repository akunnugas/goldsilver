import { getCachedData } from "./cache";
import { getAppUrl } from "./configs";
import JWT from "./jwt";
import Icons from "./icons";
import { getLatestChangelog } from "./changelog";

export type NavigationsAttributesTypes = {
    id: number;
    role_id: number;
    navigation_code: string;
    module_code: string;
    base_path: string;
    title: string;
    subtitle: string;
    order: number;
    file_url: string;
    path: string;
    link_knowledgebase: string;
    progress: {
        percentage: number;
        done: number;
        total: number;
    };
    activePaths: Array<string>;
};
export type NavigationsTypes = Array<NavigationsAttributesTypes>;
export type JWTPayloadTypes = {
    host: string;
    user: {
        email: string;
        name: string;
        reference_code: string;
        role: string;
        timezone?: string;
    };
    client: {
        code: string;
        name: string;
    };
    exp: number;
};

class NavigationWidget extends HTMLElement {
    public token: string;
    public applicationId: string;
    public module_code: string;
    public navigations: NavigationsTypes = [];
    public name: string;

    private cacheKey = "_navigation-list";
    private navigationUrl: string;
    private isShowAll: boolean = false;
    private payload: JWTPayloadTypes;
    private accentColor: string | null = null;
    private disableShowHide: boolean = false;

    constructor() {
        super();
        this.token =
            this.getAttribute("token") ||
            (localStorage.getItem("_navigation__token") as string);
        this.applicationId =
            this.getAttribute("application-id") ||
            (localStorage.getItem("_navigation__application-id") as string);
        this.module_code =
            this.getAttribute("module-code") ||
            (localStorage.getItem("_navigation__module-code") as string);

        // attach shadow dom
        const shadow = this.attachShadow({ mode: "open" });

        if (!this.module_code) {
            throw new Error("There is no module code provided");
        }

        if (!this.token) {
            throw new Error("There is no token provided");
        }

        if (!this.applicationId) {
            throw new Error("There is no application id provided");
        }

        localStorage.setItem("_navigation__token", this.token);
        localStorage.setItem("_navigation__application-id", this.applicationId);
        localStorage.setItem("_navigation__module-code", this.module_code);
        localStorage.setItem(
            "_navigation__hide-widget-module-lists",
            localStorage.getItem("_navigation__hide-widget-module-lists") ||
                JSON.stringify([])
        );

        this.payload = JWT.parseJwt(this.token);
        this.accentColor = this.getAttribute("accent-color");
        this.disableShowHide = this.getAttribute("disable-showhide") === "true";

        // Set navigation url
        this.navigationUrl =
            getAppUrl() +
            "/api/v1/navigations?" +
            new URLSearchParams({
                module_code: this.module_code,
                role: this.payload?.user.role,
            });

        this.render(shadow);
    }

    /**
     * Render the component
     */
    public async render(shadow: ShadowRoot): Promise<void> {
        const { data } = await this.getNavigations();

        // Dispatch event on data loaded
        const dispatchLoaded = new CustomEvent("navigation:data-loaded", {
            detail: {
                data,
                changelog: getLatestChangelog(),
            },
        });

        window.dispatchEvent(dispatchLoaded);

        if (!data.length) {
            return;
        }

        this.navigations = data;

        // Load style
        const style = document.createElement("style");
        style.innerHTML = `
            @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
            @import url('${getAppUrl()}/build/assets/navigation.css');

            ${
                this.accentColor
                    ? `
                #nav-widget {
                    background: ${this.accentColor} !important;
                }
            `
                    : ""
            }

            #nav-widget {
                opacity: 1;
                transition: all 0.3s ease-in-out;
            }
            
            #nav-widget.hide {
                opacity: 0;
            }
        `;

        shadow.append(style);

        // Root element
        const rootElement = document.createElement("div");
        rootElement.setAttribute("id", "nav-widget");
        rootElement.style.setProperty("display", "none");

        // Wait for style to load
        style.onload = (): void => {
            rootElement.removeAttribute("style");
            if (!this.disableShowHide) {
                // Now is not used
                // Append button Show and Hide
                // const showHideButton = document.createElement("button");
                // showHideButton.setAttribute(
                //     "class",
                //     "navigation-widget-show-hide"
                // );
                // showHideButton.innerHTML =
                //     Icons.eyeIcon() + " <p>Sembunyikan Panduan</p>";
                // shadow.prepend(showHideButton);

                window.addEventListener(
                    "navigation:action-showhide",
                    this.showHide.bind(this)
                );
                this.checkIsHide();
            }
        };

        // Add guide as background
        const guideBackground = document.createElement("div");
        guideBackground.setAttribute("class", "navigation-widget__guide-float");
        guideBackground.innerHTML = Icons.guideLarge();
        rootElement.appendChild(guideBackground);

        // Wrapper element
        const wrapperElement = document.createElement("div");
        wrapperElement.setAttribute("id", "navigation-widget");

        // Navigation Title
        const navigationTitle = document.createElement("div");
        navigationTitle.setAttribute("class", "navigation-widget-title");
        navigationTitle.innerHTML =
            Icons.pattern() + `Ikuti Petunjuk Panduan Kerja`;
        wrapperElement.appendChild(navigationTitle);

        // Scroll next element
        const scrollNextButton = document.createElement("div");
        scrollNextButton.setAttribute("class", "navigation-widget-scroll-next");
        scrollNextButton.innerHTML = Icons.scrollNext();
        rootElement.appendChild(scrollNextButton);

        // Scroll prev element
        const scrollPrevButton = document.createElement("div");
        scrollPrevButton.setAttribute("class", "navigation-widget-scroll-prev");
        scrollPrevButton.innerHTML = Icons.scrollPrev();
        rootElement.appendChild(scrollPrevButton);

        // Load navigations
        this.loadNavigations(wrapperElement);
        rootElement.appendChild(wrapperElement);

        // Append root element
        shadow.appendChild(rootElement);

        // Expose event listener
        this.exposeListener();

        // Dispatch event on data loaded
        const dispatchDataLoaded = new CustomEvent("navigation:widget-loaded", {
            detail: data,
        });

        window.dispatchEvent(dispatchDataLoaded);
    }

    /**
     * Show hide navigation widget listener
     *
     * @return {void}
     */
    private showHide(): void {
        var hideWidgetModules = [];
        try {
            hideWidgetModules = JSON.parse(
                localStorage.getItem(
                    "_navigation__hide-widget-module-lists"
                ) as string
            );
            const navWidget = this?.shadowRoot?.querySelector(
                "#nav-widget"
            ) as HTMLDivElement;
            // add module code to hide list if not exist
            if (!hideWidgetModules.includes(this.module_code as never)) {
                hideWidgetModules.push(this.module_code as never);

                localStorage.setItem(
                    "_navigation__hide-widget-module-lists",
                    JSON.stringify(hideWidgetModules)
                );
                navWidget.classList.add("hide");
                setTimeout(function () {
                    navWidget.style.setProperty("display", "none");
                }, 300)
            } else {
                // remove module code from hide list
                hideWidgetModules = hideWidgetModules.filter(
                    (item: string) => item !== this.module_code
                );
                localStorage.setItem(
                    "_navigation__hide-widget-module-lists",
                    JSON.stringify(hideWidgetModules)
                );
                navWidget.style.removeProperty("display");
                setTimeout(function () {
                    navWidget.classList.remove("hide");
                }, 10)
            }
        } catch {
            localStorage.setItem(
                "_navigation__hide-widget-module-lists",
                JSON.stringify([])
            );
        }
    }

    /**
     * Check is hide
     *
     * @return {void}
     */
    private checkIsHide(): void {
        let hideWidgetModules = [];
        try {
            hideWidgetModules = JSON.parse(
                localStorage.getItem(
                    "_navigation__hide-widget-module-lists"
                ) as string
            );
            if (hideWidgetModules.includes(this.module_code as never)) {
                (
                    this?.shadowRoot?.querySelector(
                        "#nav-widget"
                    ) as HTMLDivElement
                ).style.setProperty("display", "none");
            } else {
                (
                    this?.shadowRoot?.querySelector(
                        "#nav-widget"
                    ) as HTMLDivElement
                ).style.removeProperty("display");
            }
        } catch {
            localStorage.setItem(
                "_navigation__hide-widget-module-lists",
                JSON.stringify([])
            );
        }
    }

    /**
     * Get navigations data
     *
     * @return {Promise<{}>}
     */
    private async getNavigations(): Promise<{
        data: NavigationsTypes;
        message: string;
        status: string;
    }> {
        const url = this.navigationUrl;
        let cachedData = await getCachedData(this.cacheKey, url);

        if (cachedData) {
            return cachedData;
        }

        const response = await fetch(url, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                Authorization: "Bearer " + this.token,
                "X-Application-Id": this.applicationId,
                "X-Pathname": window.location.pathname,
            },
        });

        const cacheStorage = await caches.open(this.cacheKey);
        cacheStorage.put(url, response.clone());

        return await response.json();
    }

    /**
     * Expose all listener
     */
    private exposeListener(): void {
        // Listener to trigger sidepanel
        const startNavigationElements = this.shadowRoot?.querySelectorAll(
            ".navigation-section__bottom_start"
        );

        // Listener to trigger open sidepanel
        startNavigationElements?.forEach((element) => {
            element.addEventListener("click", (event) => {
                const navigationId = (
                    event.target as HTMLButtonElement
                ).getAttribute("data-id") as string;

                const selectedNavigation = this.navigations.find(
                    (navigation) => navigation.id === parseInt(navigationId)
                );

                const dispatchTriggerSidePanel = new CustomEvent(
                    "navigation:open-sidepanel",
                    {
                        detail: selectedNavigation,
                    }
                );

                window.dispatchEvent(dispatchTriggerSidePanel);
            });
        });

        // Listen check action from sidepanel
        window.addEventListener("navigation:action-check", (data) => {
            try {
                const detail: {
                    navigation_id: number;
                    module_code: string;
                    navigation_code: string;
                    done: number;
                    total: number;
                    percentage: number;
                    steps: Array<any>;
                } = (data as CustomEvent).detail;

                // Get element navigation by data-code-id
                const navigationElement = this.shadowRoot?.querySelector(
                    `[data-code-id="${detail.navigation_code}"]`
                ) as HTMLDivElement;

                // Fill progress bar
                const progressBarFillElement = navigationElement.querySelector(
                    ".navigation-progress__bar-fill"
                ) as HTMLDivElement;
                this.fillProgressBar(progressBarFillElement, detail);

                const startNavigationElement = navigationElement.querySelector(
                    ".navigation-section__bottom_start"
                ) as HTMLButtonElement;
                this.setStatusButton(startNavigationElement, detail);

                // Set progress status
                const progressStatusTextElement =
                    navigationElement.querySelector(
                        ".navigation-progress__status-text"
                    ) as HTMLParagraphElement;
                this.setProgressStatus(progressStatusTextElement, detail);
            } catch {
                console.error("Navigation-Error: something went wrong");
            }
        });

        // element scroll next
        const scrollNextButton = this.shadowRoot?.querySelector(
            ".navigation-widget-scroll-next"
        ) as HTMLDivElement;

        let scrollPosition = 0;
        scrollNextButton.addEventListener("click", () => {
            const navItems = this.shadowRoot?.querySelectorAll(
                "#navigation-widget .navigation-items"
            ) as NodeListOf<HTMLDivElement>;

            var scrollPosition: any =
                this?.shadowRoot?.querySelector(
                    "#navigation-widget"
                )?.scrollLeft;
            var desiredElement: HTMLDivElement | null = null;

            for (var i = 0; i < navItems.length; i++) {
                var child = navItems[i];
                var childScrollPosition = child.offsetLeft;

                if (childScrollPosition >= scrollPosition + 250) {
                    desiredElement = child;
                    break;
                }
            }

            if (desiredElement) {
                if (desiredElement.nextElementSibling) {
                    this?.shadowRoot
                        ?.querySelector("#navigation-widget")
                        ?.scrollTo({
                            left: desiredElement.offsetLeft - 50,
                            behavior: "smooth",
                        });
                } else {
                    this?.shadowRoot
                        ?.querySelector("#navigation-widget")
                        ?.scrollTo({
                            left: desiredElement.offsetLeft + 50,
                            behavior: "smooth",
                        });
                }
            }
        });

        // element scroll prev
        const scrollPrevButton = this.shadowRoot?.querySelector(
            ".navigation-widget-scroll-prev"
        ) as HTMLDivElement;
        // disable scroll prev button first
        scrollPrevButton.style.display = "none";

        scrollPrevButton.addEventListener("click", () => {
            const navItems = this.shadowRoot?.querySelectorAll(
                "#navigation-widget .navigation-items"
            ) as NodeListOf<HTMLDivElement>;

            var scrollPosition: any =
                this?.shadowRoot?.querySelector(
                    "#navigation-widget"
                )?.scrollLeft;

            const pushAllBeforeElement: Array<HTMLDivElement> = [];
            var desiredElement: HTMLDivElement | null | undefined = null;

            for (var i = 0; i < navItems.length; i++) {
                var child = navItems[i];
                var childScrollPosition = child.offsetLeft;

                if (childScrollPosition <= scrollPosition + 250) {
                    desiredElement = child;
                    pushAllBeforeElement.push(child);
                } else {
                    break;
                }
            }

            desiredElement =
                pushAllBeforeElement[pushAllBeforeElement.length - 2] ||
                pushAllBeforeElement[0];
            if (desiredElement) {
                if (pushAllBeforeElement.length <= 2) {
                    this?.shadowRoot
                        ?.querySelector("#navigation-widget")
                        ?.scrollTo({
                            left: 0,
                            behavior: "smooth",
                        });
                } else {
                    if (desiredElement.nextElementSibling) {
                        this?.shadowRoot
                            ?.querySelector("#navigation-widget")
                            ?.scrollTo({
                                left: desiredElement.offsetLeft - 50,
                                behavior: "smooth",
                            });
                    } else {
                        this?.shadowRoot
                            ?.querySelector("#navigation-widget")
                            ?.scrollTo({
                                left: desiredElement.offsetLeft + 50,
                                behavior: "smooth",
                            });
                    }
                }
            }
        });

        const navWidgetRoot = this.shadowRoot?.querySelector(
            "#nav-widget"
        ) as HTMLDivElement;

        const navigationWidgetElement = this.shadowRoot?.querySelector(
            "#navigation-widget"
        ) as HTMLDivElement;

        // on scroll
        // if element not scrollable then hide scrollNextButton
        if (
            navigationWidgetElement.scrollWidth ===
            navigationWidgetElement.clientWidth
        ) {
            scrollNextButton.style.display = "none";
        } else {
            scrollNextButton.style.display = "flex";
        }

        navWidgetRoot.addEventListener("mouseover", () => {
            handleScroll();
            navigationWidgetElement.addEventListener("scroll", handleScroll);

            // if element not scrollable then hide scrollNextButton
            if (
                navigationWidgetElement.scrollWidth ===
                navigationWidgetElement.clientWidth
            ) {
                scrollNextButton.style.display = "none";
            } else {
                scrollNextButton.style.display = "flex";
            }
        });

        navWidgetRoot.addEventListener("mouseleave", () => {
            navigationWidgetElement.removeEventListener("scroll", handleScroll);
            scrollPrevButton.style.display = "none";
            scrollNextButton.style.display = "none";
        });

        function handleScroll() {
            if (navigationWidgetElement.scrollLeft > 60) {
                scrollPrevButton.style.display = "flex";
            } else {
                scrollPrevButton.style.display = "none";
            }
        }
    }

    /**
     * Load navigations item
     *
     * @param {HTMLDivElement} rootElement
     * @return {void}
     */
    private loadNavigations(rootElement: HTMLDivElement): void {
        this.navigations
            ?.sort(
                (
                    a: NavigationsAttributesTypes,
                    b: NavigationsAttributesTypes
                ) => {
                    return a.order - b.order;
                }
            )
            .forEach((navigation: NavigationsAttributesTypes) => {
                rootElement.appendChild(this.navigationItem(navigation));
            });

        if (this.navigations.length > 7) {
            this.addShowMoreCard(rootElement);
        }
    }

    /**
     * Add show more card
     *
     * @param {HTMLDivElement} rootElement
     * @return {void}
     */
    private addShowMoreCard(rootElement: HTMLDivElement): void {
        const showMoreCard = document.createElement("div");
        showMoreCard.setAttribute("class", "navigation-items show-more");
        showMoreCard.innerHTML = `
            ${Icons.showMore()}
            <button>Lihat Semua</button>
        `;

        showMoreCard.querySelector("button")?.addEventListener("click", () => {
            this.isShowAll = !this.isShowAll;
            if (this.isShowAll) {
                this.shadowRoot
                    ?.querySelector("#navigation-widget")
                    ?.classList.add("show-all");
                this.addWidgetHeader();

                // navigation-widget__guide-float to bottom
                const guideFloat = this.shadowRoot?.querySelector(
                    ".navigation-widget__guide-float"
                ) as HTMLDivElement;
                guideFloat.style.bottom = "0";
            }
        });

        rootElement.appendChild(showMoreCard);
    }

    private addWidgetHeader(): void {
        const element = this.shadowRoot?.querySelector("#nav-widget");
        const headerElement = document.createElement("div");
        // If element not class navigation-widget-header exist
        if (!element?.querySelector(".navigation-widget-header")) {
            headerElement.setAttribute("class", "navigation-widget-header");
            headerElement.innerHTML = `
                <div class="navigation-widget-header__title">
                    Ikuti Petunjuk Panduan Kerja
                </div>
                <button class="navigation-widget-header__button">${Icons.chevronDown()} Tampilkan Beberapa Saja</button>
            `;
            headerElement
                .querySelector(".navigation-widget-header__button")
                ?.addEventListener("click", () => {
                    element?.removeChild(headerElement);
                    if (this.isShowAll) {
                        this.isShowAll = !this.isShowAll;
                        this.shadowRoot
                            ?.querySelector("#navigation-widget")
                            ?.classList.remove("show-all");
                        this.removeWidgetHeader();
                    }
                });
            element?.prepend(headerElement);
        }
    }

    private removeWidgetHeader(): void {
        const element = this.shadowRoot?.querySelector("#nav-widget");
        const headerElement = element?.querySelector(
            ".navigation-widget-header"
        ) as HTMLDivElement;

        const guideFloat = this.shadowRoot?.querySelector(
            ".navigation-widget__guide-float"
        ) as HTMLDivElement;
        guideFloat.style.bottom = "";

        headerElement?.remove();
    }

    /**
     * Navigation item
     *
     * @param {NavigationsAttributesTypes} navigation
     * @returns {HTMLDivElement}
     */
    private navigationItem(
        navigation: NavigationsAttributesTypes
    ): HTMLDivElement {
        // Navigation items
        const itemsElement = document.createElement("div");
        itemsElement.setAttribute("class", "navigation-items");
        itemsElement.setAttribute("data-code-id", navigation.navigation_code);

        // Item Title
        const titleElement = document.createElement("div");
        titleElement.setAttribute("class", "navigation-title");
        titleElement.innerHTML = Icons.guideBadge() + navigation.title;
        itemsElement.appendChild(titleElement);

        // Item Subtitle
        // Now is not used
        // const subtitleElement = document.createElement("p");
        // subtitleElement.setAttribute("class", "navigation-subtitle");
        // subtitleElement.innerText = navigation.subtitle;
        // itemsElement.appendChild(subtitleElement);

        // Add progress section
        const progressElement = document.createElement("div");
        progressElement.setAttribute("class", "navigation-progress");

        // Add progress and status section
        const progressStatusElement = document.createElement("div");
        progressStatusElement.setAttribute(
            "class",
            "navigation-progress__status"
        );

        // Add progress text with new p tag
        const progressTextElement = document.createElement("p");
        progressTextElement.setAttribute("class", "navigation-progress__text");
        progressTextElement.innerText = "Progres";
        progressStatusElement.appendChild(progressTextElement);

        // Add progress status with new p tag
        const progressStatusTextElement = document.createElement("p");
        progressStatusTextElement.setAttribute(
            "class",
            "navigation-progress__status-text"
        );

        // Set progress status text
        this.setProgressStatus(progressStatusTextElement, navigation.progress);
        progressStatusElement.appendChild(progressStatusTextElement);

        progressElement.appendChild(progressStatusElement);

        // Add navigation progress bar
        const progressBarElement = document.createElement("div");
        progressBarElement.setAttribute("class", "navigation-progress__bar");

        // Add navigation bar fill
        const progressBarFillElement = document.createElement("div");
        progressBarFillElement.setAttribute(
            "class",
            "navigation-progress__bar-fill"
        );
        // Fill progress bar width
        this.fillProgressBar(progressBarFillElement, navigation.progress);
        progressBarElement.appendChild(progressBarFillElement);
        progressElement.appendChild(progressBarElement);

        itemsElement.appendChild(progressElement);

        // Underline
        const underlineElement = document.createElement("div");
        underlineElement.setAttribute("class", "underline");
        itemsElement.appendChild(underlineElement);

        // Add section wrapping guide badge and start navigation
        const sectionElement = document.createElement("div");
        sectionElement.setAttribute("class", "navigation-section__bottom");

        // // Guide badge
        // Now is not used
        // const svgIconBadge = `
        //     <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        //     <path d="M5.30005 3.37501V7.50001M8.30005 4.50001V8.62501M8.55161 10.3742L10.9891 9.15548C11.1797 9.0602 11.3 8.86543 11.3 8.65237V2.41016C11.3 1.992 10.86 1.72004 10.486 1.90704L8.55161 2.87423C8.39325 2.95341 8.20685 2.95341 8.04849 2.87423L5.55161 1.62579C5.39325 1.54661 5.20685 1.54661 5.04849 1.62579L2.61099 2.84454C2.42043 2.93982 2.30005 3.1346 2.30005 3.34766V9.58987C2.30005 10.008 2.7401 10.28 3.11411 10.093L5.04849 9.12579C5.20685 9.04661 5.39325 9.04661 5.55161 9.12579L8.04849 10.3742C8.20685 10.4534 8.39325 10.4534 8.55161 10.3742Z" stroke="#6C737F" stroke-width="0.84" stroke-linecap="round" stroke-linejoin="round"/>
        //     </svg>
        // `;
        // const guideBadgeElement = document.createElement("div");
        // guideBadgeElement.setAttribute(
        //     "class",
        //     "navigation-section__bottom_guide"
        // );
        // guideBadgeElement.innerHTML = svgIconBadge + " Guide";
        // sectionElement.appendChild(guideBadgeElement);

        // Button start navigation
        const startNavigationElement = document.createElement("button");
        startNavigationElement.setAttribute(
            "class",
            "navigation-section__bottom_start"
        );

        this.setStatusButton(startNavigationElement, navigation.progress);

        startNavigationElement.setAttribute(
            "data-id",
            navigation.id as unknown as string
        );
        startNavigationElement.setAttribute(
            "data-trigger-code",
            navigation.navigation_code
        );
        sectionElement.appendChild(startNavigationElement);

        itemsElement.appendChild(sectionElement);

        return itemsElement;
    }

    /**
     * Set status button
     *
     * @param {HTMLButtonElement} element
     * @param {object} data
     *
     * @return void
     */
    private setStatusButton(
        element: HTMLButtonElement,
        data: {
            percentage: number;
            done: number;
            total: number;
        }
    ): void {
        element.innerText =
            data.percentage > 0 && data.percentage < 100
                ? "Proses"
                : data.percentage === 100
                ? "Selesai"
                : "Mulai";
    }

    /**
     * Fill progress bar
     *
     * @param {HTMLDivElement} element
     * @param {object} data
     *
     * @return void
     */
    private fillProgressBar(
        element: HTMLDivElement,
        data: {
            percentage: number;
            done: number;
            total: number;
        }
    ): void {
        element.style.width = `${data.percentage}%`;
        element.style.background =
            data.percentage <= 50
                ? "#FFB800"
                : data.percentage === 100
                ? "#008F7A"
                : "#0F6AF5";
    }

    /**
     * Set progress status
     *
     * @param {HTMLParagraphElement} element
     * @param data
     */
    private setProgressStatus(
        element: HTMLParagraphElement,
        data: {
            percentage: number;
            done: number;
            total: number;
        }
    ): void {
        element.innerText =
            data.done > 0
                ? `${data.done} dari ${data.total} tahap`
                : "Belum Mulai";
    }
}

export default NavigationWidget;
