class Dropdown {
    constructor(element, options = {}) {
        this.typeArray = ["select", "autocomplete"];

        this.element = element;
        this.type = options?.type?.toLowerCase() ?? "select";
        this.id = options?.id ?? false;
        this.class = options?.class ?? false;
        this.search = 
            options?.search != false
            ? {
                id: options?.search?.id ?? false,
                name: options?.search?.name ?? false,
                focusable: true,
                placeholder: options?.search?.placeholder ?? false,
            }
            : false;
        this.noResult = 
            options?.noResult != false
            ? {
                helper: options?.noResult?.helper ?? `Coba cari dengan kata kunci lain${options?.noResult?.button != false ? ", atau tambahkan data baru jika diperlukan" : ""}.`,
                button: 
                    options?.noResult?.button != false
                    ? {
                        text: 
                            typeof options?.noResult?.button === "string" ?
                                options.noResult.button
                                : options?.noResult?.button?.text ?? "Tambah Data Baru",
                        id: options?.noResult?.button?.id ?? false,
                        html: options?.noResult?.button?.html ?? false,
                    }
                    : false,
            }
            : false;
        this.autocomplete = {
            basedOnOption: options?.autocomplete?.basedOnOption ?? true,
            clearBox: options?.autocomplete?.clearBox ?? true,
        };

        this.init();
        this.typeArray;
    }

    /**
     * Fungsi untuk inisialisasi dropdown
     */
    init() {
        if (this.element && this.typeArray.includes(this.type)) {
            this.element.style.display = "none";
            this.element.removeAttribute("tabindex");

            if (!this.element.nextElementSibling?.classList.contains(`dropdown`)) {
                let selected = this.element.options[this.element.selectedIndex];

                // Create div.dropdown-select
                const div = document.createElement("div");
                div.className = `dropdown dropdown_${this.type}${this.class ? " "+this.class : ""}${this.element.classList.contains("error")? " error": ""}${this.element.classList.contains("loading")? " loading": ""}`;
                div.id = this.id ? this.id : "";
                div.tabIndex = this.type != "autocomplete" ? 0 : -1;
                let list =
                    (this.type != "autocomplete" ? `<span class="current">${selected.text}</span>` : "") +
                    `<div class="dropdown__box-list">` +
                        '<div class="dropdown__list">' +
                            "<ul></ul>" +
                        "</div>" +
                    '</div>' +
                    (this.type == "autocomplete" && this.autocomplete.clearBox ? `<div class="dropdown__clear-search-box" style="display: ${selected.text ? "flex": "none"}"></div>` : '');
                div.innerHTML = list.trim();
                this.element.after(div);

                // Append options
                let dropdown = this.element.nextElementSibling;
                let options = this.element.querySelectorAll("option");
                options.forEach((obj, i) => {
                    if (obj.text) {
                        const li = document.createElement("li");
                        const liClass = `dropdown__option ${obj.selected ? "selected " : ""} ${obj.disabled ? "disabled " : ""}`;
                        li.className = liClass;
                        if (this.type == "select" || this.type == "autocomplete") {
                            li.setAttribute("data-value", obj.value);
                            li.setAttribute("data-alt", obj.dataset.alt ?? "");
                        }
                        li.innerHTML = obj.text;
    
                        dropdown.querySelector("ul").appendChild(li);
                    }
                });

                // Empty Div
                if ((this.type == "select" || this.type == "autocomplete") && this.noResult != false) {
                    const emptyDiv = document.createElement("div");
                    emptyDiv.className = `dropdown__empty`;
                    const information = `<div class="dropdown__empty-information"><h2></h2><p>${this.noResult.helper}</p></div>`;
                    const btnAction = this.noResult.button.html
                        ? this.noResult.button.html
                        : `<button class="btn btn_secondary" id="${this.noResult.button.id ? this.noResult.button.id : ""}">${this.noResult.button.text}</button>`;
                    const action = this.noResult.button
                        ? `<div class="dropdown__empty-action">${btnAction}</div>`
                        : "";
                    emptyDiv.innerHTML = information.trim() + action.trim();
                    dropdown.querySelector(".dropdown__list").appendChild(emptyDiv);
                }

                // Search Div
                if (this.type == "autocomplete" || this.search != false) {
                    const input = `<input autocomplete="off" onkeyup="filterDropdownOptions(this)" class="dropdown__search-box ${this.search.focusable ? "focusable" : ""} ${this.autocomplete.basedOnOption ? "basedOnOption" : ""}" ${this.search.id ? 'id="'+this.search.id+'"' : ""} ${this.search.name ? 'name="'+this.search.name+'"' : ""} type="text" placeholder="${this.search.placeholder ? this.search.placeholder : ""}" tabindex="-1" ${this.type == "autocomplete" ? 'value="' + selected.text + '"': ""}>`;
                    if (this.type == "select") {
                        const searchDiv = document.createElement("div");
                        searchDiv.className = `dropdown__search`;
                        searchDiv.innerHTML = input.trim();
                        dropdown.querySelector(".dropdown__list").before(searchDiv);
                    } else {
                        dropdown.innerHTML = input.trim() + dropdown.innerHTML;
                        dropdown.querySelector(".dropdown__search-box").removeAttribute("tabindex");
                    }
                }
            }
        }
    }
    
    /**
     * Fungsi untuk mengatur state pada searchBox
     *
     * @param {string} type - state (opsional, default "default").
     */
    setInputSearch(type = "default") {
        let selectSearch = this.element.nextElementSibling?.querySelector('.dropdown__search');
        if (selectSearch) {
            selectSearch.classList.remove("error");
            selectSearch.classList.remove("loading");
            if (type == "error") {
                selectSearch.classList.add("error");
            } else if (type == "loading") {
                selectSearch.classList.add("loading");
            }
        }
        if (this.type == "autocomplete") {
            this.setSelect(type);
        }
    }

    /**
     * Fungsi untuk mengatur state pada dropdown.
     *
     * @param {string} type - state (opsional, default "default").
     */
    setSelect(type = "default") {
        let select = this.element.nextElementSibling?.closest('.dropdown');
        if (select) {
            select.classList.remove("error");
            select.classList.remove("loading");
            if (type == "error") {
                select.classList.add("error");
            } else if (type == "loading") {
                select.classList.add("loading");
            }
        }
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const dropdowns = document.querySelectorAll(".dropdown");
    // On All Dropdown click
    dropdowns.forEach((dropdown) => {
        dropdown.addEventListener("click", (event) => {
            const target = event.target.closest(".dropdown");
            if (
                event.target.closest(".dropdown_filter .dropdown__option, .dropdown_autocomplete .dropdown__clear-search-box, .dropdown__search-box, .disabled, .dropdown__empty") &&
                !event.target.closest(".dropdown__empty-action")
            ) {
                return;
            }

            dropdowns.forEach((otherDropdown) => {
                if (otherDropdown !== target) {
                    otherDropdown.classList.remove("open");
                }
            });

            const isOpen = target.classList.toggle("open");
            if (isOpen && !target.classList.contains("disabled")) {
                target
                    .querySelector(".dropdown__search-box")
                    ?.setAttribute("tabindex", 0);
                if (target.classList.contains("dropdown_select") || target.classList.contains("dropdown_autocomplete")) {
                    target
                        .querySelectorAll(".dropdown__option:not(.disabled)")
                        .forEach((option) => option.setAttribute("tabindex", 0));
                }
                target
                    .querySelector(".dropdown__option.selected")
                    ?.focus();
                target.querySelector(".focusable")?.focus();
                target.querySelector(".focusable")?.select();
                target.querySelectorAll("button").forEach((button) => {
                    button.removeAttribute("tabindex");
                });
            } else {
                if(!target.closest(".dropdown_autocomplete")) {
                    target
                        .querySelector(".dropdown__search-box")
                        ?.setAttribute("tabindex", -1);
                }
                target
                    .querySelectorAll(".dropdown__option")
                    .forEach((option) => option.removeAttribute("tabindex"));
                target.querySelectorAll("button").forEach((button) => {
                    button.setAttribute("tabindex", -1);
                });
            }

            if (target.classList.contains("dropdown_autocomplete") && target.classList.contains("open")) {
                target.querySelector(".dropdown__search-box")?.focus();
                target.querySelector(".dropdown__search-box")?.select();
            }
        });
        dropdown.addEventListener("keydown", (event) => {
            const isOpen = event.target.closest(".dropdown.open");
            if (event.keyCode == 32 || event.keyCode == 13) {
                if (!event.target.closest(".dropdown.dropdown_autocomplete")) {
                    event.target.dispatchEvent(new Event("click"));
                }
            }
            if (event.keyCode == 13) {
                event.preventDefault();
            }
        });
    });

    // On Dropdown Autocomplete click
    const openDropdownAutocomplete = (event) => {
        const dropdown = event.target.closest(".dropdown_autocomplete");
        const target = event.target;
        
        dropdowns.forEach((otherDropdown) => {
            if (otherDropdown !== target) {
                otherDropdown.classList.remove("open");
            }
        });

        const isOpen = dropdown.classList.toggle("open");
        if (isOpen && !dropdown.classList.contains("disabled")) {
            dropdown
                .querySelectorAll(".dropdown__option")
                .forEach((option) => option.setAttribute("tabindex", 0));
            dropdown
                .querySelectorAll(".dropdown__option.disabled")
                .forEach((option) => option.removeAttribute("tabindex"));
        } else {
            dropdown
                .querySelectorAll(".dropdown__option")
                .forEach((option) => option.removeAttribute("tabindex"));
        }
    }

    // On Search Box in Dropdown Autocomplete click
    document.querySelectorAll(".dropdown_autocomplete").forEach((dropdown) => {
        const searchBox = dropdown.querySelector('.dropdown__search-box');
        const clearBox = dropdown.querySelector('.dropdown__clear-search-box');
        
        searchBox.addEventListener("click", (event) => {
            openDropdownAutocomplete(event);

            dropdown.querySelector(".focusable")?.focus();
            dropdown.querySelector(".focusable")?.select();
        });
        searchBox.addEventListener("keypress", (event) => {
            openDropdownAutocomplete(event);
        });

        searchBox.addEventListener("input", (event) => {
            const clearBox = event.target.closest(".dropdown_autocomplete").querySelector(".dropdown__clear-search-box");
            if (clearBox) {
                if (event.target.value) {
                    clearBox.style.display = "flex";
                } else {
                    clearBox.style.display = "none";
                }
            }
        });

        clearBox?.addEventListener("click", (event) => {
            const dropdown = event.target.closest(".dropdown");
            const select = dropdown?.previousElementSibling;

            if (select) {
                select.value = "";
                searchBox.value = "";
                searchBox.dispatchEvent(new Event("keyup"));
                searchBox.dispatchEvent(new Event("input"));
                dropdown.querySelectorAll(".dropdown__option.selected").forEach((selected) => {
                    selected.classList.remove("selected");
                });
                if (dropdown.classList.contains("open")) {
                    searchBox.focus();
                }
            }
        })
    });

    // Reset all dropdown
    const resetAllDropdown = () => {
        dropdowns.forEach((dropdown) => {
            if(dropdown.classList.contains("dropdown_select")) {
                dropdown
                    .querySelector(".dropdown__search-box")
                    ?.setAttribute("tabindex", -1);
            }
            dropdown
                .querySelectorAll(".dropdown__option")
                .forEach((option) => option.removeAttribute("tabindex"));
            dropdown.classList.remove("open");
            dropdown.querySelectorAll("button").forEach((button) => {
                button.setAttribute("tabindex", -1);
            });
        });
    }

    // On outside Dropdown click
    document.addEventListener("click", (event) => {
        const target = event.target.closest(".open");
        const dropdownAutocomplete = document.querySelector(".dropdown_autocomplete.open");
        if (dropdownAutocomplete) {
            const basedOnOption = dropdownAutocomplete.querySelector(".dropdown__search-box.basedOnOption");
            const selectedOption = dropdownAutocomplete.querySelector(".dropdown__option.selected");
            if (basedOnOption) {
                basedOnOption.value = selectedOption ? selectedOption.textContent : "";
                basedOnOption.dispatchEvent(new Event("keyup"));
                basedOnOption.dispatchEvent(new Event("input"));
            } else {
                dropdownAutocomplete.previousElementSibling.value = dropdownAutocomplete.querySelector(".dropdown__search-box").value;
            }
        }

        if (!target) {
            resetAllDropdown();
        }
    });

    // On tab click
    document.addEventListener("keyup", (event) => {
        if (event.code == 'Tab') {
            if (!document.activeElement.closest(".dropdown.open")) {
                resetAllDropdown();
            }
        }
    });

    // On all type Dropdown Options click
    const dropdownOptions = document.querySelectorAll(".dropdown .dropdown__option");
    dropdownOptions.forEach((option) => {
        option.addEventListener("click", (event) => {
            const target = event.target;
            if (target.matches(".dropdown .dropdown__option:not(.disabled)") && (target.closest('.dropdown_select') || target.closest('.dropdown_autocomplete'))) {
                const list = target.closest(".dropdown__list");

                const selected = list.querySelector(".selected");
                selected && selected.classList.remove("selected");
                target.classList.add("selected");

                const text = target.textContent;
                const currentLabel = target.closest(".dropdown").querySelector(".current");
                if(currentLabel) {
                    currentLabel.textContent = text;
                } else {
                    target.closest(".dropdown").querySelector(".dropdown__search-box").value = target.textContent;
                }
                
                const select = target.closest(".dropdown").previousElementSibling;
                select.value = target.dataset.value;
                select.dispatchEvent(new Event("change"));
            }
        });
        option.addEventListener("keydown", (event) => {
            const isOpen = option.closest(".dropdown.open");
            if (isOpen) {
                if (
                    event.keyCode >= 65 && event.keyCode <= 90 ||
                    event.keyCode >= 48 && event.keyCode <= 57 ||
                    event.keyCode >= 186 && event.keyCode <= 222
                ) {
                    const searchBox = event.target.closest(".dropdown").querySelector(".dropdown__search-box");
                    searchBox?.focus();
                } else if (event.keyCode == 32 || event.keyCode == 13) {
                    event.target.dispatchEvent(new Event("click"));
                    isOpen.dispatchEvent(new Event("click"));
                }
            }
        });
    });
      
});

// On Dropdown Search-box keyup
function filterDropdownOptions(element) {
    const valThis = element.value;
    const parent = element.closest(".dropdown");
    const listItems = parent.querySelectorAll("ul > li");
    listItems.forEach((li) => {
        const text = li.textContent;
        text.trim().toLowerCase().indexOf(valThis.trim().toLowerCase()) > -1 || li.dataset.alt.trim().toLowerCase().indexOf(valThis.trim().toLowerCase()) > -1
            ? (li.style.display = "block")
            : (li.style.display = "none");
    });
    const listVisible = parent.querySelectorAll(
        "ul > li[style='display: block;']"
    );
    const emptyDiv = parent.querySelector(".dropdown__empty");
    if(emptyDiv) {
        if (listVisible.length < 1) {
            const titlePattern = `<i>"</i>${valThis} tidak ditemukan<i>"</i>`;
            const text = parent.querySelector(
                ".dropdown__empty-information h2"
            );
            text.innerHTML = titlePattern;
            parent.querySelector(".dropdown__empty").style.display = "flex";
        } else {
            parent.querySelector(".dropdown__empty").style.display = "none";
        }
    }
}
