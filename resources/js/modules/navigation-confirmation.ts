import { getAppUrl } from "./configs";
import { NavigationStepAttributesTypes } from "./navigation-sidebar";
import { NavigationsAttributesTypes } from "./navigation-widget";

export default class NavigationResetConfirmation extends HTMLElement {
    private applicationId: string;
    private token: string;
    private rootElement: HTMLDivElement;
    private selectedNavigation: NavigationsAttributesTypes;
    private steps: Array<NavigationStepAttributesTypes>;

    constructor() {
        super();
        this.applicationId =
            localStorage.getItem("_navigation__application-id") || "";
        this.token = localStorage.getItem("_navigation__token") || "";
        this.render();
    }

    private render() {
        const shadow = this.attachShadow({ mode: "open" });
        // append modal wrapper as root element
        this.rootElement = document.createElement("div");
        this.rootElement.setAttribute("id", "navigation-reset-modal");
        this.rootElement.innerHTML = `
            <div class="navigation-reset-modal__content">
                <div class="navigation-reset-modal__content__body">
                    <h2>Apakah Anda yakin mau reset tanda centang di panduan ini?</h2>
                    <p>Setiap tahapan yang sudah anda tandai selesai akan terhapus, tetapi tidak dengan data yang telah di isi.</p>
                </div>
                <div class="navigation-reset-modal__content__footer">
                    <button id="close" class="primary-outline">Batalkan</button>
                    <button id="reset-submit" class="primary-solid">Reset</button>
                </div>
            </div>`;
        this.rootElement.style.setProperty("display", "none");

        // Load style
        const style = document.createElement("style");
        style.innerHTML = `
            @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
            @import url('${getAppUrl()}/build/assets/navigation.css');
        `;

        shadow.append(style);

        // Wait for style to load
        style.onload = (): void => {
            this.rootElement.removeAttribute("style");
        };
        shadow.appendChild(this.rootElement);

        this.exposeListener();
    }

    private exposeListener() {
        // close modal
        const close = this.rootElement.querySelector("#close");
        close?.addEventListener("click", () => {
            if (this.selectedNavigation) {
                this.rootElement.classList.remove("open");
                const dispatchTriggerSidePanel = new CustomEvent(
                    "navigation:open-sidepanel",
                    {
                        detail: this.selectedNavigation,
                    }
                );

                window.dispatchEvent(dispatchTriggerSidePanel);
            }
        });

        // trigger open modal
        window.addEventListener("navigation:reset", (event) => {
            const { detail } = event as CustomEvent<{
                selectedNavigation: NavigationsAttributesTypes;
                steps: Array<NavigationStepAttributesTypes>;
            }>;
            this.selectedNavigation = detail.selectedNavigation;
            this.steps = detail.steps;
            if (this.selectedNavigation) {
                this.rootElement.classList.add("open");
                (
                    this.rootElement.querySelector(
                        ".navigation-reset-modal__content__body h2"
                    ) as HTMLHeadingElement
                ).textContent = `Yakin ingin reset check list ${this.selectedNavigation?.title}?`;
            }
        });

        // reset-submit
        const resetSubmit = this.rootElement.querySelector("#reset-submit");
        resetSubmit?.addEventListener("click", async () => {
            if (this.selectedNavigation) {
                await this.resetNavigation(this.selectedNavigation.id);
                const dispatchCheckStep = new CustomEvent(
                    "navigation:action-check",
                    {
                        detail: {
                            navigation_id: this.selectedNavigation?.id,
                            module_code: this.selectedNavigation?.module_code,
                            navigation_code:
                                this.selectedNavigation?.navigation_code,
                            done: 0,
                            total: this.selectedNavigation?.progress?.total,
                            percentage: 0,
                            steps: this.steps.map((step) => {
                                return {
                                    id: step.id,
                                    isChecked: false,
                                };
                            }),
                        },
                    }
                );

                window.dispatchEvent(dispatchCheckStep);

                // flush _navigation__is-active
                localStorage.setItem("_navigation__is-active", "false");

                // flush _navigation__active-data
                localStorage.removeItem(
                    `_navigation__active-data-${this.selectedNavigation?.module_code}`
                );

                // flush _navigation__fade-in
                localStorage.removeItem("_navigation__fade-in");

                setTimeout(() => {
                    // click close
                    (close as HTMLButtonElement).click();
                }, 100);
            }
        });
    }

    /**
     * reset navigation step
     *
     * @param {number} id
     * @return {Promise<Array>}
     */
    public async resetNavigation(
        id: number
    ): Promise<Array<NavigationStepAttributesTypes>> {
        const response = await fetch(
            getAppUrl() + "/api/v1/navigations/" + id + "/reset",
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
        return data;
    }
}
