import { getAppUrl } from "../configs";
import Icons from "../icons";
import { NavigationsAttributesTypes } from "../navigation-widget";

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
    private selectedNavigation: NavigationsAttributesTypes | null = null;
    private navigationSteps: Array<NavigationStepAttributesTypes> = [];
    private rootElement: HTMLDivElement;
    private isFetch = false;

    constructor() {
        super();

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
    }

    /**
     * Get navigation steps
     *
     * @param navigation
     * @returns {Promise<NavigationSteps>}
     */
    public async getNavigationSteps(): Promise<NavigationSteps | void> {
        this.appendLoader();
        try {
            const steps = localStorage.getItem(
                `_navigation__preview-data`
            ) as string;
            this.removeLoader();
            return JSON.parse(steps) as NavigationSteps;
        } catch (e) {
            console.error(e);
        }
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

                const response = await this.getNavigationSteps();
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
        // Remove error element first if exist
        this.removeErrorElement();
        // remove alert success element
        this.removeSuccessElement();
        this.rootElement.classList.remove("collapse");
        this.rootElement.parentElement?.classList.remove("open");
        this.rootElement.parentElement
            ?.querySelector(".navigation-sidebar_button")
            ?.classList.remove("sidebar-open");
        this.rootElement.parentElement
            ?.querySelector(".navigation-sidebar_button")
            ?.classList.remove("active");

        // Check if the navigation action is active, then don't remove the active class, otherwise remove it
        this.navigationSteps = [];
        this.selectedNavigation = null;
        document.querySelector("html")?.style.removeProperty("overflow");
    }

    /**
     * Build the header
     */
    public buildHeader(): void {
        // Make header element
        const headerElement = document.createElement("div");
        headerElement.setAttribute("class", "navigation-sidebar__header");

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

        const navHeader = this.shadowRoot?.getElementById(
            "nav-sidebar-header__button"
        ) as HTMLButtonElement;
        // Set header description button link
        if (navigation?.file_url) {
            navHeader.setAttribute(
                "onclick",
                navigation?.file_url
                    ? `window.open("${navigation?.file_url}")`
                    : "javascript:void(0)"
            );
            navHeader.removeAttribute("style");
        } else {
            navHeader.style.display = "none";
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

        const closeSidebar = this.closeSidebar.bind(this);
        (
            this.shadowRoot?.querySelector(
                ".navigation-sidebar_button"
            ) as HTMLButtonElement
        )?.addEventListener("click", function () {
            closeSidebar();
        });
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
