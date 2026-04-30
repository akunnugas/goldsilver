class Pagination {
    constructor(element, options = {}) {
        this.element = element;
        this.url = 
            this.element?.dataset.pageUrl ?
                this.element.dataset.pageUrl
            : options?.url ?? "";
        this.stringification = 
            this.element?.dataset.pageStringification ?
                this.element.dataset.pageStringification
            : options?.stringification ?? "<<$page>>";
        this.total = 
            this.element?.dataset.pageTotal ?
                this.element.dataset.pageTotal
            : options?.total ?? 1;
        this.current = 
            this.element?.dataset.pageCurrent ?
                this.element.dataset.pageCurrent
            : options?.current ?? 1;
        this.pageLimit = 
            this.element?.dataset.pageLimit ?
                this.element.dataset.pageLimit
            : options?.limit ?? 7;
            
        this.init();
    }

    init() {
        this.total = parseInt(this.total);
        this.current = parseInt(this.current);
        this.pageLimit = Math.floor(parseInt(this.pageLimit));
        this.pageLimit = this.pageLimit % 2 == 0 ? this.pageLimit + 1 : this.pageLimit;

        this.element.style.display = "none";
        const div = document.createElement("div");
        div.className = 'pagination';

        const page = (number) => {
            return `<li class="pagination__item${this.current == number ? " active" : ""}"><a href="${this.linkPage(number)}"${this.current == number ? ' onclick="return false;"' : ""}>${number}</a></li>`
        }
        const ellepsis = () => {
            return `<li class="pagination__ellipsis">...</li>`;
        }
        
        if(this.current <= 1) {
            div.innerHTML += `<button class="pagination__button-previous " disabled><a href="#" onclick="return false;"></a></button>`;
        } else {
            div.innerHTML += `<button class="pagination__button-previous"><a href="${this.linkPage(this.current - 1)}"></a></button>`;
        }
        if(this.total > 1) {
            let paginationList = document.createElement("ul");
            paginationList.className = "pagination__list";

            let near = Math.floor(this.pageLimit / 2);
            let toLimit = this.total - near;
            let gapCurrent = near - 2;

            let beforeCurrent = this.current - gapCurrent;
            let afterCurrent = this.current + gapCurrent;
            
            paginationList.innerHTML += page(1).trim();
            if(this.total > 1 && this.total <= this.pageLimit) {
                for(let i = 2; i <= this.total; i++) {
                    paginationList.innerHTML += page(i).trim();
                }
            } else {
                if (this.current <= (1 + near )) {
                    for(let i = 2; i <= (this.pageLimit - 2); i++) {
                        paginationList.innerHTML += page(i).trim();
                    }
                    paginationList.innerHTML += ellepsis();
                    paginationList.innerHTML += page(this.total).trim();
                } else if (this.current > toLimit) {
                    paginationList.innerHTML += ellepsis();
                    for(let i = toLimit; i <= this.total; i++) {
                        paginationList.innerHTML += page(i).trim();
                    }
                } else if (this.current <= this.total) {
                    paginationList.innerHTML += ellepsis();

                    for(let i = beforeCurrent; i <= afterCurrent; i++) {
                        paginationList.innerHTML += page(i);
                    }

                    paginationList.innerHTML += ellepsis();
                    paginationList.innerHTML += page(this.total).trim();
                } else {
                    paginationList.innerHTML += ellepsis();
                    paginationList.innerHTML += page(this.total).trim();
                }
            }
            div.appendChild(paginationList);
        } else {
            div.innerHTML += page(1).trim();
        }
        if(this.current >= this.total) {
            div.innerHTML += `<button class="pagination__button-next " disabled><a href="#" onclick="return false;"></a></button>`;
        } else {
            div.innerHTML += `<button class="pagination__button-next"><a href="${this.linkPage(this.current + 1)}"></a></button>`;
        }

        this.element.after(div);
    }

    linkPage(number) {
        return this.url.replace(this.stringification, number);
    }
}