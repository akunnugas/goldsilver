import { deleteOldCaches, getCachedData } from "./cache";
import { getAppUrl } from "./configs";
import Icons from "./icons";
import JWT from "./jwt";
import {
    JWTPayloadTypes,
    NavigationsAttributesTypes,
} from "./navigation-widget";

export type NavigationStepAttributesTypes = {
    description: string;
    file_url: string;
    id: number;
    is_done: boolean;
    name: string;
    navigation_id: number;
    order: number;
    path: string;
    updated_at: string;
};

export type NavigationSteps = {
    file_url: string;
    id: number;
    navigation_code: string;
    order: number;
    path: string;
    role_id: number;
    steps: Array<NavigationStepAttributesTypes>;
};

class NavigationSidebar extends HTMLElement {
    public token: string;
    public applicationId: string;
    public moduleCode: string;

    private selectedNavigation: NavigationsAttributesTypes | null = null;
    private navigationSteps: Array<NavigationStepAttributesTypes> = [];
    private rootElement: HTMLDivElement;
    private localStorageProxy: WindowProxy;
    private openTries: number = 0;
    private cacheKey: string = "_navigation-detail";
    private navigationStepUrl: string = getAppUrl() + "/api/v1/navigations/";
    private payload: JWTPayloadTypes;
    private isFetch = false;

    constructor() {
        super();
        this.token =
            this.getAttribute("token") ||
            (localStorage.getItem("_navigation__token") as string);
        this.applicationId =
            this.getAttribute("application-id") ||
            (localStorage.getItem("_navigation__application-id") as string);

        if (!this.token) {
            throw new Error("There is no token provided");
        }

        if (!this.applicationId) {
            throw new Error("There is no application id provided");
        }

        if (this.token && this.applicationId) {
            localStorage.setItem("_navigation__token", this.token);
            localStorage.setItem(
                "_navigation__application-id",
                this.applicationId
            );
        }

        this.payload = JWT.parseJwt(this.token);
        this.moduleCode =
            (localStorage.getItem("_navigation__module-code") as string) +
            "-" +
            this.payload?.user.role;
        // Render widget if exist
        window.addEventListener(
            "navigation:widget-loaded",
            function () {
                this.moduleCode =
                    (localStorage.getItem(
                        "_navigation__module-code"
                    ) as string) +
                    "-" +
                    this.payload?.user.role;

                // Check if there is an active navigation
                this.checkNavigationStatus();
            }.bind(this)
        );

        this.render();
    }

    /**
     * Render the component
     *
     * @return {void}
     */
    public render(): void {
        // attach shadow dom
        const shadow = this.attachShadow({ mode: "open" });

        // Load style
        const style = document.createElement("style");
        style.innerHTML = `
            @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
            @import url('${getAppUrl()}/build/assets/navigation.css');
        `;

        shadow.append(style);

        // Append style
        shadow.appendChild(style);

        // Root element
        const root = document.createElement("div");
        root.setAttribute("id", "nav-side");
        root.style.setProperty("display", "none");

        // Wait for style to load
        style.onload = (): void => {
            root.removeAttribute("style");
        };

        // Wrapper root element
        this.rootElement = document.createElement("div");
        this.rootElement.setAttribute("id", "navigation-sidebar");

        const sidebarButton = document.createElement("div");
        sidebarButton.setAttribute("class", "navigation-sidebar_button");
        sidebarButton.innerHTML = Icons.chevronLeftIcon() + Icons.mapsIcon();
        root.appendChild(sidebarButton);

        // Build header
        this.buildHeader();

        // Build body
        this.buildBody();

        // Append wrapper root element
        root.appendChild(this.rootElement);
        // Append root element
        shadow.appendChild(root);

        // Expose the listener
        this.exposeListener();

        this.localStorageProxy = new Proxy(window, {
            set: function (
                target: Window & typeof globalThis,
                key: string | symbol,
                value: any
            ) {
                if (key === "_navigation__is-active") {
                    localStorage.setItem(
                        "_navigation__is-active",
                        value as string
                    );

                    // Check if there is an active navigation
                    if (
                        localStorage.getItem("_navigation__is-active") ===
                            "true" &&
                        localStorage.getItem(
                            `_navigation__active-data-${this.moduleCode}`
                        ) !== null
                    ) {
                        shadow
                            .querySelector(".navigation-sidebar_button")
                            ?.classList.add("active");
                    } else {
                        shadow
                            .querySelector(".navigation-sidebar_button")
                            ?.classList.remove("active");
                    }
                }

                target[key] = value;
                return true;
            }.bind(this),

            get: function (
                target: Window & typeof globalThis,
                key: string | symbol
            ) {
                if (key === "_navigation__is-active") {
                    return localStorage.getItem("_navigation__is-active");
                }

                return target[key];
            }.bind(this),
        });

        // Check if there is an active navigation
        this.checkNavigationStatus();

        const closeSidebar = this.closeSidebar.bind(this);
        const openSidebarEvent = this.openSidebarEvent;
        const userRole = this.payload?.user.role;
        (
            shadow.querySelector(
                ".navigation-sidebar_button"
            ) as HTMLButtonElement
        )?.addEventListener("click", function () {
            const moduleCode =
                (localStorage.getItem("_navigation__module-code") as string) +
                "-" +
                userRole;
            const activeNavigation = localStorage.getItem(
                `_navigation__active-data-${moduleCode}`
            );
            const isSidebarOpen =
                this.parentElement?.classList.contains("open");
            if (!isSidebarOpen) {
                openSidebarEvent(
                    JSON.parse(activeNavigation as string) || "{}"
                );
            } else {
                closeSidebar();
            }
        });
    }

    private openSidebarEvent(data: NavigationsAttributesTypes): void {
        const dispatchTriggerSidePanel = new CustomEvent(
            "navigation:open-sidepanel",
            {
                detail: data,
            }
        );

        window.dispatchEvent(dispatchTriggerSidePanel);
    }

    /**
     * check if the sidebar is active
     *
     * @return {void}
     */
    private checkNavigationStatus(): void {
        let activeData: string | NavigationsAttributesTypes | null =
            localStorage.getItem(`_navigation__active-data-${this.moduleCode}`);
        if (
            !(
                localStorage.getItem("_navigation__is-active") &&
                activeData &&
                activeData !== "null"
            )
        ) {
            this.localStorageProxy["_navigation__is-active"] = false;
        } else {
            try {
                // get active data
                activeData = JSON.parse(
                    activeData as string
                ) as NavigationsAttributesTypes;

                this.localStorageProxy["_navigation__is-active"] = true;

                let fadeInDetail:
                    | string
                    | null
                    | {
                          path: string;
                          counter: number;
                      } = localStorage.getItem("_navigation__fade-in");

                // check if there is a fade in detail not null
                if (fadeInDetail != null) {
                    fadeInDetail = JSON.parse(fadeInDetail as string) as {
                        path: string;
                        counter: number;
                    };

                    fadeInDetail.counter = fadeInDetail.counter + 1;

                    // check if navigate to other page
                    if (fadeInDetail.path !== window.location.pathname) {
                        fadeInDetail.path = window.location.pathname;
                        fadeInDetail.counter = 1;
                    }

                    // set the counter in localstorage
                    if (
                        !activeData.activePaths.includes(
                            window.location.pathname
                        )
                    ) {
                        fadeInDetail = null;
                        // flush _navigation__fade-in
                        localStorage.removeItem("_navigation__fade-in");
                    } else {
                        // set the counter in localstorage
                        localStorage.setItem(
                            "_navigation__fade-in",
                            JSON.stringify(fadeInDetail)
                        );
                    }
                } else {
                    // set default fade in detail
                    fadeInDetail = {
                        path: window.location.pathname,
                        counter: 1,
                    };

                    // set the counter in localstorage
                    if (
                        !activeData.activePaths.includes(
                            window.location.pathname
                        )
                    ) {
                        fadeInDetail = null;
                        // flush _navigation__fade-in
                        localStorage.removeItem("_navigation__fade-in");
                    } else {
                        // set the counter in localstorage
                        localStorage.setItem(
                            "_navigation__fade-in",
                            JSON.stringify(fadeInDetail)
                        );
                    }
                }

                // open sidebar in first navigate to page and fade in detail counter is 1
                if (
                    this.openTries === 0 &&
                    activeData?.activePaths?.includes(
                        window.location.pathname
                    ) &&
                    <number>fadeInDetail?.counter == 1
                ) {
                    setTimeout(
                        function () {
                            // click .navigation-sidebar_button
                            (
                                this.shadowRoot?.querySelector(
                                    ".navigation-sidebar_button"
                                ) as HTMLButtonElement
                            )?.click();

                            setTimeout(
                                function () {
                                    this.closeSidebar();
                                }.bind(this),
                                1000
                            );
                        }.bind(this),
                        800
                    );
                    this.openTries += 1;
                }
            } catch {
                // flush _navigation__fade-in
                localStorage.removeItem("_navigation__fade-in");
                this.localStorageProxy["_navigation__is-active"] = false;
            }
        }
    }

    /**
     * Delay the execution
     *
     * @param {number} ms
     * @return {Promise<void>}
     */
    private delay(ms: number): Promise<void> {
        return new Promise((resolve) => setTimeout(resolve, ms));
    }

    /**
     * Get navigation steps
     *
     * @param navigation
     * @returns {Promise<NavigationSteps>}
     */
    public async getNavigationSteps(
        navigation: NavigationsAttributesTypes
    ): Promise<NavigationSteps | void> {
        this.appendLoader();
        try {
            const url =
                this.navigationStepUrl +
                navigation?.id +
                "?" +
                new URLSearchParams({
                    role: this.payload?.user.role,
                });

            let cachedData = await getCachedData(this.cacheKey, url);

            if (cachedData) {
                this.removeLoader();
                return cachedData?.data;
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

            const { data } = await response.json();

            this.removeLoader();

            if (response.ok) {
                return data;
            }
            throw new Error("Something went wrong");
        } catch (error) {
            // clear all cache
            deleteOldCaches();
            // append error
            this.appendErrorElement();
            console.error("Navigation-Error: ", error);
        }
    }

    /**
     * Post check or uncheck navigation step
     *
     * @param {string} id
     * @param {boolean} isChecked
     * @return {Promise<string>}
     */
    public async postCheckNavigationStep(
        id: string,
        isChecked: boolean = true
    ): Promise<string> {
        const response = await fetch(
            getAppUrl() +
                "/api/v1/steps/" +
                parseInt(id) +
                `${isChecked ? "/check" : "/uncheck"}`,
            {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: "Bearer " + this.token,
                    "X-Application-Id": this.applicationId,
                    "X-Pathname": window.location.pathname,
                },
            }
        );

        const { data } = await response.json();
        return data.updated_at;
    }

    /**
     * Post check many or uncheck navigation step
     *
     * @param {string} ids
     * @param {boolean} isChecked
     * @return {Promise<Array>}
     */
    public async postCheckManyNavigationStep(
        ids: string,
        isChecked: boolean = true
    ): Promise<Array<NavigationStepAttributesTypes>> {
        const response = await fetch(getAppUrl() + "/api/v1/steps/check", {
            method: isChecked ? "POST" : "DELETE",
            body: JSON.stringify({
                ids: ids,
            }),
            headers: {
                "Content-Type": "application/json",
                Authorization: "Bearer " + this.token,
                "X-Application-Id": this.applicationId,
                "X-Pathname": window.location.pathname,
            },
        });

        const { data } = await response.json();
        return data;
    }

    /**
     * Expose the listener
     *
     * @return {void}
     */
    public exposeListener(): void {
        // Open sidepanel
        window.addEventListener(
            "navigation:open-sidepanel",
            async (data): Promise<void> => {
                document
                    .querySelector("html")
                    ?.style.setProperty("overflow", "hidden");
                const { detail } =
                    data as CustomEvent<NavigationsAttributesTypes>;

                this.selectedNavigation = detail;
                this.rootElement.classList.add("collapse");
                this.rootElement.parentElement?.classList.add("open");

                // Add active class to the collapse button
                this.rootElement.parentElement
                    ?.querySelector(".navigation-sidebar_button")
                    ?.classList.add("active");

                setTimeout(() => {
                    this.rootElement.parentElement
                        ?.querySelector(".navigation-sidebar_button")
                        ?.classList.add("sidebar-open");
                }, 0);

                // Fill the header
                this.fillHeader(detail);

                // Empty the sidebar body
                var recentList = this.shadowRoot?.querySelectorAll(
                    ".navigation-sidebar_navigation-step"
                ) as NodeListOf<HTMLDivElement>;
                for (var i = 0; i < recentList.length; i++) {
                    (recentList[i] as any).parentNode.removeChild(
                        recentList[i]
                    );
                }

                const response = await this.getNavigationSteps(detail);
                const steps = response?.steps;

                // Fill the sidebar list with ordered navigation steps
                this.navigationSteps = steps?.sort(
                    (
                        a: NavigationStepAttributesTypes,
                        b: NavigationStepAttributesTypes
                    ) => a.order - b.order
                ) as Array<NavigationStepAttributesTypes>;
                this.navigationSteps?.forEach((step) => {
                    this.appendNavigationStep(step);
                });

                if (
                    this.navigationSteps?.length ===
                    this.navigationSteps.filter((step) => step.is_done).length
                ) {
                    this.appendSuccessElement();
                }
            }
        );

        // Check active navigation
        this.shadowRoot?.addEventListener(
            "click",
            async (event): Promise<void> => {
                const target = event.target as HTMLElement;
                if (target.closest(".right-wrapper__checkbox-input")) {
                    this.isFetch = true;
                    const outerCheckbox =
                        target.parentElement?.parentElement?.querySelector(
                            ".navigation-step__right-wrapper__checkbox"
                        ) as HTMLDivElement;
                    const animatedCheckbox = this.checkedAnimation();
                    if ((target as HTMLInputElement).checked) {
                        (target as HTMLInputElement).style.display = "none";
                        outerCheckbox.appendChild(animatedCheckbox);
                        const response = await this.postCheckNavigationStep(
                            target.getAttribute("data-step-id") as string
                        );
                        await this.delay(300);
                        animatedCheckbox.remove();
                        (target as HTMLInputElement).style.display = "block";
                        target.parentElement?.parentElement?.classList.add(
                            "step-done"
                        );
                        // Add updated at component
                        const updatedAtElement = document.createElement("p");
                        updatedAtElement.setAttribute(
                            "class",
                            "navigation-step__right-wrapper__subtitle__updated-at"
                        );
                        updatedAtElement.setAttribute("data-date", response);
                        updatedAtElement.innerText = `Diselesaikan pada ${response}`;
                        (
                            outerCheckbox.parentElement?.querySelector(
                                ".navigation-step__right-wrapper"
                            ) as HTMLDivElement
                        ).appendChild(updatedAtElement);
                    } else {
                        target.setAttribute("disabled", "disabled");
                        await this.postCheckNavigationStep(
                            target.getAttribute("data-step-id") as string,
                            false
                        );

                        target.parentElement?.parentElement?.classList.remove(
                            "step-done"
                        );

                        // Remove updated at component
                        (
                            outerCheckbox.parentElement?.querySelector(
                                ".navigation-step__right-wrapper__subtitle__updated-at"
                            ) as HTMLDivElement
                        ).remove();

                        target.removeAttribute("disabled");
                    }

                    // Trigger oncheck event
                    this.onCheckEvent();
                    this.isFetch = false;
                }
            }
        );

        // Close sidepanel
        this.shadowRoot?.addEventListener("click", (event) => {
            const target = event.target as HTMLElement;
            if (
                !target.closest("#navigation-sidebar") &&
                !target.closest(".navigation-sidebar_button")
            ) {
                this.closeSidebar();
            }
        });

        // Check all navigation step
        this.shadowRoot
            ?.querySelector("#check-all-navigation-step")
            ?.addEventListener("click", async (event): Promise<void> => {
                const target = event.target as HTMLElement;
                // check box list only not checked
                const checkboxList = this.shadowRoot?.querySelectorAll(
                    ".right-wrapper__checkbox-input:not(:checked)"
                ) as NodeListOf<HTMLInputElement>;
                // mapped checkboxList id to array
                const checkboxListId = Array.from(checkboxList).map(
                    (checkbox) => checkbox.getAttribute("data-step-id")
                );
                const jsonCheckboxListId = JSON.stringify(checkboxListId);

                // Post to API
                const postCheck = await this.postCheckManyNavigationStep(
                    jsonCheckboxListId,
                    true
                );

                await new Promise((resolve) => {
                    checkboxList.forEach((checkbox, i) => {
                        if (!checkbox.checked) {
                            checkbox.checked = true;
                            checkbox.dispatchEvent(new Event("click"));
                            // add navigation-sidebar_navigation-step step-done
                            checkbox.parentElement?.parentElement?.classList.add(
                                "step-done"
                            );
                            const checkedResponse = postCheck[
                                i
                            ] as NavigationStepAttributesTypes;

                            // set navigation-step__right-wrapper__subtitle__updated-at
                            const updatedAtElement =
                                document.createElement("p");
                            updatedAtElement.setAttribute(
                                "class",
                                "navigation-step__right-wrapper__subtitle__updated-at"
                            );
                            updatedAtElement.setAttribute(
                                "data-date",
                                checkedResponse?.updated_at
                            );
                            updatedAtElement.innerText = `Diselesaikan pada ${checkedResponse?.updated_at}`;
                            (
                                checkbox.parentElement?.parentElement?.querySelector(
                                    ".navigation-step__right-wrapper"
                                ) as HTMLDivElement
                            ).appendChild(updatedAtElement);
                        }
                    });

                    resolve(true);
                });

                this.onCheckEvent();
            });

        //Reset navigation step
        this.shadowRoot
            ?.querySelector("#reset-navigation-step")
            ?.addEventListener("click", async (event) => {
                const triggerReset = new CustomEvent("navigation:reset", {
                    detail: {
                        selectedNavigation: this.selectedNavigation,
                        steps: this.navigationSteps,
                    },
                });

                window.dispatchEvent(triggerReset);
                this.closeSidebar();
            });

        // action on open step navigation url
        this.shadowRoot?.addEventListener(
            "click",
            function (event: Event) {
                // if contains ?.querySelector(".navigation-step__right-wrapper__title")
                const target = event.target as HTMLElement;
                if (target.closest(".navigation-step__right-wrapper__title")) {
                    const target = event.target as HTMLElement;
                    const url = target.getAttribute("data-url");
                    if (url) {
                        // Set active navigation
                        const activePaths = (
                            this
                                .navigationSteps as Array<NavigationStepAttributesTypes>
                        ).map((step) => step.path);
                        this.localStorageProxy["_navigation__is-active"] = true;
                        localStorage.setItem(
                            `_navigation__active-data-${this.moduleCode}`,
                            JSON.stringify({
                                ...this.selectedNavigation,
                                activePaths,
                            })
                        );
                        // set active sidebar button
                        this.rootElement.parentElement
                            ?.querySelector(".navigation-sidebar_button")
                            ?.classList.add("active");

                        // open new tab
                        // now is not used
                        // window.open(url, "_blank");

                        window.location.href = url;
                    }
                }
            }.bind(this)
        );
    }

    private leavePageConfirmation(isActive: boolean): void {
        // alert user leave page if there are unsaved changes
        const beforeUnloadListener = (event: any) => {
            event.preventDefault();
            return ((event.returnValue as string) = "");
        };

        if (isActive) {
            document.addEventListener("input", (event: Event) => {
                if ((event?.target as HTMLInputElement).value !== "") {
                    window.addEventListener(
                        "beforeunload",
                        beforeUnloadListener,
                        {
                            capture: true,
                        }
                    );
                } else {
                    window.removeEventListener(
                        "beforeunload",
                        beforeUnloadListener,
                        {
                            capture: true,
                        }
                    );
                }
            });

            document.addEventListener("submit", () => {
                window.removeEventListener(
                    "beforeunload",
                    beforeUnloadListener,
                    {
                        capture: true,
                    }
                );
            });
        } else {
            window.removeEventListener("beforeunload", beforeUnloadListener, {
                capture: true,
            });
        }
    }

    /**
     * Close sidebar
     *
     * @return {void}
     */
    private closeSidebar(): void {
        if (!this.isFetch) {
            // Remove error element first if exist
            this.removeErrorElement();
            // remove alert success element
            this.removeSuccessElement();
            this.rootElement.classList.remove("collapse");
            this.rootElement.parentElement?.classList.remove("open");
            this.rootElement.parentElement
                ?.querySelector(".navigation-sidebar_button")
                ?.classList.remove("sidebar-open");

            // Check if the navigation action is active, then don't remove the active class, otherwise remove it
            if (
                localStorage.getItem("_navigation__is-active") !== "true" &&
                localStorage.getItem(
                    `_navigation__active-data-${this.moduleCode}`
                ) === null
            ) {
                this.rootElement.parentElement
                    ?.querySelector(".navigation-sidebar_button")
                    ?.classList.remove("active");
            }
            this.navigationSteps = [];
            this.selectedNavigation = null;

            document.querySelector("html")?.style.removeProperty("overflow");
        }
    }

    /**
     * Trigger the check event
     *
     * @return {void}
     */
    private onCheckEvent(): void {
        const userStepsData = Array.from(
            <NodeListOf<HTMLInputElement>>(
                this.shadowRoot?.querySelectorAll(
                    ".right-wrapper__checkbox-input"
                )
            )
        ).map((element: HTMLInputElement) => {
            return {
                id: element.getAttribute("data-step-id") as string,
                isChecked: element.checked,
                updatedAt: element.parentElement?.parentElement
                    ?.querySelector(
                        ".navigation-step__right-wrapper__subtitle__updated-at"
                    )
                    ?.getAttribute("data-date") as string,
            };
        });

        const dispatchCheckStep = new CustomEvent("navigation:action-check", {
            detail: {
                navigation_id: this.selectedNavigation?.id,
                module_code: this.selectedNavigation?.module_code,
                navigation_code: this.selectedNavigation?.navigation_code,
                done: userStepsData.filter((step) => step.isChecked).length,
                total: userStepsData.length,
                percentage: Math.round(
                    (userStepsData.filter((step) => step.isChecked).length /
                        userStepsData.length) *
                        100
                ),
                steps: userStepsData,
            },
        });

        window.dispatchEvent(dispatchCheckStep);

        // If there are checked steps, then set the navigation action to true
        if (
            localStorage.getItem("_navigation__is-active") != undefined &&
            this.selectedNavigation
        ) {
            const activePaths = this.navigationSteps.map((step) => step.path);
            localStorage.setItem(
                `_navigation__active-data-${this.moduleCode}`,
                JSON.stringify({
                    ...this.selectedNavigation,
                    activePaths,
                })
            );
            this.localStorageProxy["_navigation__is-active"] = true;
        }

        // If all steps are checked, then set the navigation action to false
        if (
            userStepsData.filter((step) => step.isChecked).length ===
            userStepsData.length
        ) {
            this.appendSuccessElement();
            // flush _navigation__is-active to false
            this.localStorageProxy["_navigation__is-active"] = false;
            // flush _navigation__active-data
            localStorage.removeItem(
                `_navigation__active-data-${this.moduleCode}`
            );
            // flush _navigation__fade-in
            localStorage.removeItem("_navigation__fade-in");
            // Add active cause the sidepanel is open
            this.shadowRoot
                ?.querySelector(".navigation-sidebar_button")
                ?.classList.add("active");
        } else {
            this.removeSuccessElement();
        }
    }

    /**
     * Checked Animation
     *
     * @return {HTMLDivElement}
     */
    public checkedAnimation(): HTMLDivElement {
        const innerCheckBox = `
            <svg class="checked-animation_checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52"> 
                <circle class="checked-animation_checkmark__circle" cx="26" cy="26" r="25" fill="none"/> 
                <path class="checked-animation_checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
            </svg>`;

        const checkedAnimationElement = document.createElement("div");
        checkedAnimationElement.setAttribute(
            "class",
            "navigation-sidebar__checked-animation"
        );
        checkedAnimationElement.innerHTML = innerCheckBox;

        return checkedAnimationElement;
    }

    /**
     * Build the header
     */
    public buildHeader(): void {
        // Make header element
        const headerElement = document.createElement("div");
        headerElement.setAttribute("class", "navigation-sidebar__header");

        // Make close active button
        const headerCloseButtonElement = document.createElement("button");
        headerCloseButtonElement.setAttribute("class", "close-button");
        headerCloseButtonElement.innerHTML = Icons.xMark();
        headerElement.appendChild(headerCloseButtonElement);

        // Make header home button
        // const headerHomeButtonElement = document.createElement("button");
        // headerHomeButtonElement.setAttribute("class", "home-button");

        // // Make header home button icon
        // headerHomeButtonElement.innerHTML = Icons.homeIcon() + "Beranda";
        // headerElement.appendChild(headerHomeButtonElement);

        // Make header title
        const headerTitleElement = document.createElement("h1");
        headerTitleElement.setAttribute("id", "nav-sidebar-header__title");
        headerTitleElement.innerText = "Navigation";
        headerElement.appendChild(headerTitleElement);

        // Make header description wrapper
        const headerDescriptionWrapperElement = document.createElement("div");
        headerDescriptionWrapperElement.setAttribute(
            "class",
            "navigation-sidebar__header-body"
        );
        // Make header description
        const headerDescriptionElement = document.createElement("p");
        headerDescriptionElement.setAttribute(
            "id",
            "nav-sidebar-header__description"
        );
        headerDescriptionElement.innerText = "Select a navigation";
        headerDescriptionWrapperElement.appendChild(headerDescriptionElement);

        // Make header description button
        const headerDescriptionButtonElement = document.createElement("button");
        headerDescriptionButtonElement.setAttribute(
            "id",
            "nav-sidebar-header__button"
        );
        headerDescriptionButtonElement.innerHTML =
            Icons.playIconCircle() + "Lihat Tutorial";

        // Make knowledge base button
        const headerKnowledgeBaseButtonElement =
            document.createElement("button");
        headerKnowledgeBaseButtonElement.setAttribute(
            "id",
            "nav-sidebar-header__button-knowledge-base"
        );
        headerKnowledgeBaseButtonElement.innerHTML =
            Icons.bookIcon() + "Lihat Knowledge Base";

        headerDescriptionWrapperElement.appendChild(
            headerDescriptionButtonElement
        );

        headerDescriptionWrapperElement.appendChild(
            headerKnowledgeBaseButtonElement
        );

        headerElement.appendChild(headerDescriptionWrapperElement);

        this.rootElement.appendChild(headerElement);
    }

    /**
     * Fill the header
     *
     * @param {NavigationsAttributesTypes} navigation
     * @return {void}
     */
    public fillHeader(navigation: NavigationsAttributesTypes): void {
        // Set header title
        (
            this.shadowRoot?.getElementById(
                "nav-sidebar-header__title"
            ) as HTMLHeadElement
        ).innerText = navigation?.title;

        // Set header description
        (
            this.shadowRoot?.getElementById(
                "nav-sidebar-header__description"
            ) as HTMLParagraphElement
        ).innerText =
            navigation?.subtitle ||
            `Ikuti semua panduan dibawah ini untuk dapat melakukan ${navigation?.title?.toLowerCase()} dengan baik dan benar.`;

        const navHeaderTutorialButton = this.shadowRoot?.getElementById(
            "nav-sidebar-header__button"
        ) as HTMLButtonElement;
        // Set header description button link
        if (navigation?.file_url) {
            navHeaderTutorialButton.setAttribute(
                "onclick",
                navigation?.file_url
                    ? `window.open("${navigation?.file_url}")`
                    : "javascript:void(0)"
            );
            navHeaderTutorialButton.removeAttribute("style");
        } else {
            navHeaderTutorialButton.style.display = "none";
        }

        const navHeaderKnowledgeBaseButton = this.shadowRoot?.getElementById(
            "nav-sidebar-header__button-knowledge-base"
        ) as HTMLButtonElement;

        // Set header knowledge base button link
        if (navigation?.link_knowledgebase) {
            navHeaderKnowledgeBaseButton.setAttribute(
                "onclick",
                navigation?.link_knowledgebase
                    ? `window.open("${navigation?.link_knowledgebase}")`
                    : "javascript:void(0)"
            );
            navHeaderKnowledgeBaseButton.removeAttribute("style");
        } else {
            navHeaderKnowledgeBaseButton.style.display = "none";
        }

        // // Set header home button link
        // (
        //     this.shadowRoot?.querySelector(".home-button") as HTMLButtonElement
        // ).setAttribute(
        //     "onclick",
        //     "location = '" +
        //         window.location.origin +
        //         navigation?.base_path +
        //         "'"
        // );

        // Event close active button
        (
            this.shadowRoot?.querySelector(".close-button") as HTMLButtonElement
        ).addEventListener(
            "click",
            function () {
                if (!this.isFetch) {
                    // flush _navigation__active-data
                    localStorage.removeItem(
                        `_navigation__active-data-${this.moduleCode}`
                    );
                    // flush _navigation__is-active to false
                    this.localStorageProxy["_navigation__is-active"] = false;
                    // flush _navigation__fade-in
                    localStorage.removeItem("_navigation__fade-in");
                    this.closeSidebar();
                }
            }.bind(this)
        );
    }

    /**
     * Build the body
     *
     * @return {void}
     */
    public buildBody(): void {
        const bodyElement = document.createElement("div");
        bodyElement.setAttribute("class", "navigation-sidebar__body");

        // Apend sidebar body reset container
        this.appendSidebarBodyReset(bodyElement);

        this.rootElement.appendChild(bodyElement);
    }

    /**
     * Append sidebar body reset container
     *
     * @param {HTMLDivElement} bodyElement
     * @return {void}
     */
    public appendSidebarBodyReset(bodyElement: HTMLDivElement): void {
        const resetContainerElement = document.createElement("div");
        resetContainerElement.setAttribute(
            "class",
            "navigation-sidebar__body-reset"
        );

        // Make reset button
        const resetButtonElement = document.createElement("button");
        resetButtonElement.setAttribute("class", "body-reset_reset-button");
        resetButtonElement.setAttribute("id", "reset-navigation-step");
        resetButtonElement.innerHTML = Icons.resetIcon() + "<span>Reset</span>";
        resetContainerElement.appendChild(resetButtonElement);

        // Make check all button
        const checkAllButtonElement = document.createElement("button");
        checkAllButtonElement.setAttribute(
            "class",
            "body-reset_check-all-button"
        );
        checkAllButtonElement.setAttribute("id", "check-all-navigation-step");
        checkAllButtonElement.innerText = "Tandai Selesai Semua";
        resetContainerElement.appendChild(checkAllButtonElement);

        bodyElement.appendChild(resetContainerElement);
    }

    /**
     * Append navigation step
     *
     * @return {void}
     */
    public appendNavigationStep(step: NavigationStepAttributesTypes): void {
        const navigationStepElement = document.createElement("div");
        navigationStepElement.setAttribute(
            "class",
            "navigation-sidebar_navigation-step"
        );

        // Make two div left element
        const divLeftElement = document.createElement("div");
        divLeftElement.setAttribute("class", "navigation-step__left-wrapper");

        // Make number box element
        const numberBoxElement = document.createElement("div");
        numberBoxElement.setAttribute(
            "class",
            "navigation-step__left-wrapper__number"
        );
        numberBoxElement.innerText = step.order.toString();
        divLeftElement.appendChild(numberBoxElement);

        navigationStepElement.appendChild(divLeftElement);

        // Make two div right element
        const divRightElement = document.createElement("div");
        divRightElement.setAttribute("class", "navigation-step__right-wrapper");

        // Make title element
        const titleElement = document.createElement("h2");
        titleElement.setAttribute(
            "class",
            "navigation-step__right-wrapper__title"
        );
        titleElement.setAttribute(
            "data-url",
            `${window.location.origin}${step.path}`
        );
        titleElement.innerText = step.name;

        // Make done badge on right of subtitle element
        const doneBadgeElement = document.createElement("span");
        doneBadgeElement.setAttribute(
            "class",
            "navigation-step__right-wrapper__subtitle__done-badge"
        );
        doneBadgeElement.innerText = "Done";

        titleElement.appendChild(doneBadgeElement);
        divRightElement.appendChild(titleElement);

        // Make subtitle element
        const subtitleElement = document.createElement("p");
        subtitleElement.setAttribute(
            "class",
            "navigation-step__right-wrapper__subtitle"
        );
        subtitleElement.innerText = step.description;
        divRightElement.appendChild(subtitleElement);

        navigationStepElement.appendChild(divRightElement);

        //Make third div checkbox element
        const divCheckboxElement = document.createElement("div");
        divCheckboxElement.setAttribute(
            "class",
            "navigation-step__right-wrapper__checkbox"
        );

        // Make checkbox element
        const checkboxElement = document.createElement("input");
        checkboxElement.setAttribute("type", "checkbox");
        checkboxElement.setAttribute(
            "id",
            "checkbox-navigation-step-" + step.id
        );
        checkboxElement.setAttribute("class", "right-wrapper__checkbox-input");
        checkboxElement.setAttribute("data-step-id", step.id.toString());
        divCheckboxElement.appendChild(checkboxElement);

        navigationStepElement.appendChild(divCheckboxElement);

        // Append navigation step element
        (
            this.shadowRoot?.querySelector(
                ".navigation-sidebar__body"
            ) as HTMLDivElement
        )?.appendChild(navigationStepElement);

        if (step.is_done) {
            checkboxElement.setAttribute("checked", "checked");
            navigationStepElement.classList.add("step-done");

            // Add updated at component
            const updatedAtElement = document.createElement("p");
            updatedAtElement.setAttribute(
                "class",
                "navigation-step__right-wrapper__subtitle__updated-at"
            );
            updatedAtElement.setAttribute("data-date", step.updated_at);
            updatedAtElement.innerText = `Diselesaikan pada ${step.updated_at}`;
            divRightElement.appendChild(updatedAtElement);
        }
    }

    private appendErrorElement(): void {
        const errorElement = document.createElement("div");
        errorElement.setAttribute("class", "navigation-sidebar__error");
        errorElement.innerHTML = `
            ${Icons.errorIcon()}
            <div class="navigation-sidebar__error__message">
                <p>Terjadi kesalahan saat memuat data.</p>
                <button id="refresh_sidebar_error">Mulai Ulang</button>
            </div>
        `;

        const closeSidebar = this.closeSidebar.bind(this);
        errorElement.querySelector("#refresh_sidebar_error")?.addEventListener(
            "click",
            function () {
                closeSidebar();
                // flush _navigation__active-data
                localStorage.removeItem(
                    `_navigation__active-data-${this.moduleCode}`
                );
                // flush _navigation__fade-in
                localStorage.removeItem("_navigation__fade-in");
                // flush _navigation__is-active
                localStorage.addItem("_navigation__is-active", false);
            }.bind(this)
        );

        this.rootElement
            .querySelector(".navigation-sidebar__body")
            ?.appendChild(errorElement);
    }

    private appendSuccessElement(): void {
        // if element already exist, remove it
        this.removeSuccessElement();
        const successElement = document.createElement("div");
        successElement.setAttribute("class", "navigation-sidebar__success");
        successElement.innerHTML = `
            ${Icons.successIcon()}
            <div class="navigation-sidebar__success__message">
                <p>Selamat, Anda telah menyelesaikan semua tahapan ${
                    this.selectedNavigation?.title
                }.</p>
            </div>
            <button class="navigation-sidebar__success__close-alert">${Icons.xMark()}</button>
        `;

        this.rootElement
            .querySelector(".navigation-sidebar__body")
            ?.prepend(successElement);

        // close alert
        successElement
            .querySelector(".navigation-sidebar__success__close-alert")
            ?.addEventListener("click", function (event) {
                this.parentElement.style.display = "none";
            });
    }

    /**
     * Remove success element
     *
     * @return {void}
     */
    private removeSuccessElement(): void {
        this.rootElement
            .querySelector(
                ".navigation-sidebar__body .navigation-sidebar__success"
            )
            ?.remove();
    }

    /**
     * Remove error element
     *
     * @return {void}
     */
    private removeErrorElement(): void {
        this.rootElement
            .querySelector(
                ".navigation-sidebar__body .navigation-sidebar__error"
            )
            ?.remove();
    }

    /**
     * Append loader
     *
     * @return {void}
     */
    public appendLoader(): void {
        const html = `<div class="loader"></div>`;
        const loaderElement = document.createElement("div");
        loaderElement.setAttribute("class", "navigation-sidebar__loader");
        loaderElement.innerHTML = html;

        this.rootElement.appendChild(loaderElement);
    }

    /**
     * Remove loader
     *
     * @return {void}
     */
    public removeLoader(): void {
        const loaderElement = this.shadowRoot?.querySelector(
            ".navigation-sidebar__loader"
        );
        if (loaderElement) {
            loaderElement.remove();
        }
    }
}

export default NavigationSidebar;
