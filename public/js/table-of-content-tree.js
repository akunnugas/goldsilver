const initTree = () => {
    window.sortedParents = [];
    window.prevElemLevel = null;
    window.prevElemParent = null;
    window.prevElemExpand = null;
    // defaultnya tree daftar isi tidak di expand
    $(document)
        .find(".hierarchy-box")
        .find(".hierarchy-box_tree__items")
        .not($(document).find(".hierarchy-box").find("li[data-level='1']"))
        .slideUp(0);

    // default expand button jika ada child maka dimunculkan
    $(document)
        .find(".hierarchy-box_tree__items")
        .each(function () {
            const isHasChild =
                $(document).find(`li[data-parent='${$(this).attr("id")}']`)
                    .length > 0;
            if (isHasChild) {
                $(this).find(".expand-child").css("display", "flex");
            } else {
                $(this).find(".expand-child").css("display", "none");
            }
        });

    $(document).ready(function () {
        // sort daftar isi
        $("#tree").sortable({
            handle: ".sortable",
            listType: "ul",
            items: "li",
            axis: "y",
            start: function (event, ui) {
                // Sembunyikan children ketika mulai short
                const sortedName = ui.item.attr("data-name");
                const list = $(`li[data-name*='${sortedName}']`).not(ui.item);
                if (ui.item.attr("data-expanded") == "true") {
                    list.slideUp(100);
                }
                window.sortedChild = {
                    old: list,
                    new: list.clone(),
                };
            },
            update: function (event, ui) {
                const { originalPosition } = ui;

                window.prevElemLevel = ui.item.prev().attr("data-level");
                window.prevElemParent = ui.item.prev().attr("data-parent");
                window.prevElemExpand = ui.item.prev().attr("data-expanded");

                // Skip hidden list
                if (ui.item.position().top > originalPosition.top) {
                    if (ui.item.next().is(":visible")) {
                        return;
                    }
                    let nextHiddenItem = ui.item
                        .nextAll()
                        .filter(":hidden")
                        .first();
                    const nextItemParent = nextHiddenItem.attr("data-parent");

                    if (nextItemParent != "") {
                        const nextItemParentName = $(
                            `li#${nextItemParent}`
                        ).attr("data-name");
                        const lastNextItem = $(
                            `li[data-name*='${nextItemParentName}']`
                        ).last();
                        if (lastNextItem.length > 0)
                            lastNextItem.after(ui.item);
                    }
                }
            },
            async stop(event, ui) {
                const { offset, originalPosition } = ui;

                const isOffset =
                    ui.item.position().top === originalPosition.top;
                if (isOffset) {
                    if (window.sortedChild) {
                        $(window.sortedChild.old).remove();
                        $(window.sortedChild.old).insertAfter(ui.item);
                        if (ui.item.attr("data-expanded") == "true") {
                            $(window.sortedChild.old).slideDown();
                        }
                    }
                    window.sortedChild = null;
                    return;
                }

                // hapus children lama
                if (window.sortedChild) {
                    $(window.sortedChild.old).remove();
                }

                const oldLevel = ui.item.attr("data-level");
                const nextItem = ui.item.next();
                const prevItem = ui.item.prev();
                const prevItemLevel = parseInt(prevItem.attr("data-level"));
                const nextItemLevel = parseInt(nextItem.attr("data-level"));
                let referenceItem;

                if (nextItem.length > 0 && prevItem.length > 0) {
                    let padLevel;
                    if (prevItemLevel < nextItemLevel) {
                        padLevel =
                            nextItemLevel === 1
                                ? "0px"
                                : `${(nextItemLevel - 1) * 20}px`;
                        referenceItem = nextItem;
                        ui.item.attr("data-level", nextItemLevel);
                    } else {
                        padLevel =
                            prevItemLevel === 1
                                ? "0px"
                                : `${(prevItemLevel - 1) * 20}px`;
                        referenceItem = prevItem;
                        ui.item.attr("data-level", prevItemLevel);
                    }
                    ui.item.css("padding-left", padLevel);
                } else {
                    let padLevel;
                    if (nextItem.length > 0) {
                        padLevel =
                            nextItemLevel === 1
                                ? "0px"
                                : `${(nextItemLevel - 1) * 20}px`;
                        referenceItem = nextItem;
                        ui.item.attr("data-level", nextItemLevel);
                    } else {
                        padLevel =
                            prevItemLevel === 1
                                ? "0px"
                                : `${(prevItemLevel - 1) * 20}px`;
                        referenceItem = prevItem;
                        ui.item.attr("data-level", prevItemLevel);
                    }
                    ui.item.css("padding-left", padLevel);
                }

                // Update parent berdasarkan level
                const oldParentId = ui.item.attr("data-parent");
                let newParentId = referenceItem.attr("data-parent");
                ui.item.attr("data-parent", newParentId);

                // Check level ketika item referensi tidak expand
                (() => {
                    // Check apakah posisi drag ke bawah atau keatas
                    if (offset.top > ui.item.position().top) {
                        if (window.prevElemExpand == "false") {
                            const changeLevel = window.prevElemLevel;
                            const changeParent = window.prevElemParent;
                            ui.item.attr("data-level", changeLevel);
                            ui.item.attr("data-parent", changeParent);
                            // Hitung ulang padding
                            const padLevel =
                                changeLevel === 1
                                    ? "0px"
                                    : `${(changeLevel - 1) * 20}px`;
                            ui.item.css("padding-left", padLevel);
                        }
                    } else {
                        const newLevel = ui.item.attr("data-level");
                        const referenceName = splittedFormName(
                            referenceItem.attr("data-name")
                        );
                        const referenceParentItem = $(
                            `li[data-name='${referenceName
                                .slice(0, newLevel - 1)
                                .join("")}']`
                        );

                        // Cari root dari item referensi
                        const referenceRootItem = $(
                            `li[data-name='${referenceName[0]}']`
                        );

                        // Check apakah root expanded
                        const isRootExpanded =
                            referenceRootItem.attr("data-expanded");

                        if (ui.item.prev().is(":visible")) {
                            return;
                        }

                        let changeLevel;

                        if (isRootExpanded == "true") {
                            if (
                                referenceParentItem.attr("data-expanded") ==
                                "false"
                            ) {
                                // Cari parent yang tidak dihide (hanya ambil yang expand)
                                const referenceVisibleItem = referenceParentItem
                                    .prevAll()
                                    .filter(":visible")
                                    .first();
                                changeLevel =
                                    referenceVisibleItem.attr("data-level");
                                // Update parent
                                ui.item.attr(
                                    "data-parent",
                                    referenceVisibleItem.attr("data-parent")
                                );
                            } else {
                                changeLevel = referenceItem.attr("data-level");
                                // Update parent
                                ui.item.attr(
                                    "data-parent",
                                    referenceItem.attr("data-parent")
                                );
                            }
                        } else {
                            changeLevel = referenceRootItem.attr("data-level");
                            ui.item.attr(
                                "data-parent",
                                referenceRootItem.attr("data-parent")
                            );
                        }

                        // Update level item
                        ui.item.attr("data-level", changeLevel);

                        // Hitung ulang padding
                        const padLevel =
                            changeLevel === 1
                                ? "0px"
                                : `${(changeLevel - 1) * 20}px`;
                        ui.item.css("padding-left", padLevel);
                    }
                })();

                newParentId = ui.item.attr("data-parent");

                await recursiveSortChildLevel(
                    event,
                    ui.item,
                    parseInt(ui.item.attr("data-level"))
                );
                window.sortedParents = [];

                // Update order di level baru
                const level = ui.item.attr("data-level");
                // Update level value
                ui.item.find(".level").val(level);
                const withParentId =
                    level > 1 ? `[data-parent='${newParentId}']` : "";
                await new Promise(function (resolve) {
                    const elems = $(event.target).find(
                        `li[data-level='${level}']${withParentId}`
                    );

                    if (elems.length == 0) {
                        resolve(false);
                    }

                    elems.each(async function (i, item) {
                        if (level > 1) {
                            const parentId = $(item).attr("data-parent");
                            const parentName = $(`#${parentId}`).attr(
                                "data-name"
                            );
                            const sortedName = parentName + `[children][${i}]`;
                            updateItemAttributes(item, sortedName, level);
                        } else {
                            updateItemAttributes(
                                item,
                                generateSortedName(item, i, level),
                                level
                            );
                        }
                        resolve(await recursiveSortChild(event, item));
                    });
                });
                window.sortedParents = [];

                // Update order di level lama
                const withOldParentId =
                    oldLevel > 1 ? `[data-parent='${oldParentId}']` : "";
                await new Promise(function (resolve) {
                    const elems = $(event.target).find(
                        `li[data-level='${oldLevel}']${withOldParentId}`
                    );

                    if (elems.length == 0) {
                        resolve(false);
                    }

                    elems.each(async function (i, item) {
                        if (oldLevel > 1) {
                            const parentId = $(item).attr("data-parent");
                            const parentName = $(`#${parentId}`).attr(
                                "data-name"
                            );
                            const sortedName = parentName + `[children][${i}]`;
                            updateItemAttributes(item, sortedName, oldLevel);
                        } else {
                            updateItemAttributes(
                                item,
                                generateSortedName(item, i, oldLevel),
                                oldLevel
                            );
                        }
                        resolve(await recursiveSortChild(event, item));
                    });
                });
                window.sortedParents = [];

                window.prevElemLevel = null;
                window.prevElemParent = null;
                window.prevElemExpand = null;

                setTimeout(async () => {
                    if (window.sortedChild) {
                        // Menampilkan kembali children
                        const sortedName = ui.item.attr("data-name");
                        const isExpanded = ui.item.attr("data-expanded");

                        // Memindahkan children
                        window.sortedChild.new.insertAfter(ui.item);

                        await recursiveSortChild(event, ui.item);
                        window.sortedParents = [];

                        await recursiveSortChildLevel(
                            event,
                            ui.item,
                            parseInt(ui.item.attr("data-level"))
                        );
                        window.sortedParents = [];

                        let list = $(`li[data-name*='${sortedName}']`).not(
                            ui.item
                        );
                        if (list.length > 1) {
                            ui.item
                                .find(".expand-child")
                                .css("display", "flex");
                        }
                        if (isExpanded === "true") {
                            ui.item
                                .find(".icon-chevron-right")
                                .css("transform", "rotate(90deg)");
                            ui.item.attr("data-expanded", "true");
                            list.attr("data-expanded", "true");
                            list.find(".icon-chevron-right").css(
                                "transform",
                                "rotate(90deg)"
                            );
                            list.slideDown(100);
                        }
                        window.sortedChild = null;
                    }
                });
            },
        });

        $("#create-child").on("click", function () {
            addNewChild();
        });

        const editableListener = (isActive) => {
            if (isActive == true) {
                $(document)
                    .find(".hierarchy-box")
                    .on("mouseover", ".hierarchy-box_tree__items", function () {
                        const isHasChild =
                            $(document).find(
                                `li[data-parent='${$(this).attr("id")}']`
                            ).length > 0;
                        if (isHasChild) {
                            $(this)
                                .find(".expand-child")
                                .css("display", "flex");
                        } else {
                            $(this)
                                .find(".expand-child")
                                .css("display", "none");
                        }
                        $(this)
                            .find(".create-nested-child")
                            .css("display", "flex");
                        $(this).find(".delete-elem").css("display", "flex");
                    })
                    .on("mouseout", ".hierarchy-box_tree__items", function () {
                        $(this)
                            .find(".create-nested-child")
                            .css("display", "none");
                        $(this).find(".delete-elem").css("display", "none");
                    });
            } else {
                $(document)
                    .find(".hierarchy-box")
                    .off("mouseover", ".hierarchy-box_tree__items")
                    .off("mouseout", ".hierarchy-box_tree__items");
            }
        };

        editableListener(true);

        // Aksi
        $("#sort-tool").on("click", function () {
            const isActive = $(this).attr("data-active");
            if (isActive == "true") {
                $(".sortable").hide();
                $(this).removeAttr("data-active");
                $(this).attr("class", "btn btn_outline-danger btn_small");
                return;
            }
            $(".sortable").show();
            $(this).attr("data-active", "true");
            $(this).attr("class", "btn btn_outline-success btn_small");
        });

        $("#editable-tool").on("click", function () {
            const isActive = $(this).attr("data-active");
            if (isActive == "true") {
                editableListener(false);
                $(this).removeAttr("data-active");
                $(this).attr("class", "btn btn_outline-danger btn_small");
                return;
            }
            editableListener(true);
            $(this).attr("data-active", "true");
            $(this).attr("class", "btn btn_outline-success btn_small");
        });

        $(document)
            .find(".hierarchy-box")
            .on("click", ".delete-elem", function () {
                const deleteElem = $(this).parents(
                    ".hierarchy-box_tree__items"
                );
                const listDelete = $(
                    `li[data-name*='${deleteElem.attr("data-name")}']`
                );
                listDelete.slideUp(100, function () {
                    listDelete.remove();
                });
            });

        $(document)
            .find(".hierarchy-box")
            .on("click", ".create-nested-child", function () {
                const parentElem = $(this).parents(
                    ".hierarchy-box_tree__items"
                );
                const parentLevel = parentElem.find(".level").val();
                const parentFormName = parentElem.attr("data-name");

                addNewChild(
                    true,
                    parseInt(parentLevel) + 1,
                    parentFormName,
                    parentElem
                );
            });

        // Aksi expand
        $(document)
            .find(".hierarchy-box")
            .on("click", ".expand-child", function () {
                const elem = $(this).parents(".hierarchy-box_tree__items");
                const selfId = elem.attr("id");
                const sortedName = elem.attr("data-name");
                const isExpanded = elem.attr("data-expanded");
                if (isExpanded === "false") {
                    const listExpand = $(`li[data-parent*='${selfId}']`).not(
                        elem
                    );
                    listExpand.slideDown(100);
                    elem.attr("data-expanded", "true");
                    $(this)
                        .find(".icon-chevron-right")
                        .css("transform", "rotate(90deg)");
                } else {
                    const listExpand = $(`li[data-name*='${sortedName}']`).not(
                        elem
                    );
                    listExpand.slideUp(100);
                    elem.attr("data-expanded", "false");
                    listExpand.attr("data-expanded", "false");
                    listExpand
                        .find(".icon-chevron-right")
                        .css("transform", "rotate(0deg)");
                    $(this)
                        .find(".icon-chevron-right")
                        .css("transform", "rotate(0deg)");
                }
            });
    });

    async function recursiveSortChildLevel(event, elem, newLevel) {
        const elems = $(event.target).find(
            `li[data-parent='${$(elem).attr("id")}']`
        );
        if (elems.length == 0) {
            return;
        }

        return new Promise(function (resolve) {
            elems.each(async function (_, item) {
                if (window.sortedParents.includes($(item).attr("id")))
                    resolve(false);
                window.sortedParents.push($(item).attr("id"));
                const padLevel = `${newLevel * 20}px`;
                $(item).attr("data-level", newLevel + 1);
                $(item).css("padding-left", padLevel);
                resolve(
                    await recursiveSortChildLevel(event, item, newLevel + 1)
                );
            });
        });
    }

    async function recursiveSortChild(event, elem) {
        const elems = $(event.target).find(
            `li[data-parent='${$(elem).attr("id")}']`
        );
        if (elems.length == 0) {
            return;
        }

        const level = parseInt($(elem).attr("data-level")) + 1;

        return new Promise(function (resolve) {
            elems.each(async function (index) {
                if (window.sortedParents.includes($(this).attr("id")))
                    resolve(false);
                window.sortedParents.push($(this).attr("id"));

                if (level > 1) {
                    const parentId = $(this).attr("data-parent");
                    const parentName = $(`#${parentId}`).attr("data-name");
                    const sortedName = parentName + `[children][${index}]`;
                    updateItemAttributes(this, sortedName, level);
                } else {
                    updateItemAttributes(
                        this,
                        generateSortedName(this, index, level),
                        level
                    );
                }
                resolve(await recursiveSortChild(event, $(this)));
            });
        });
    }

    function updateItemAttributes(item, sortedName, level) {
        $(item).attr("data-name", sortedName);
        $(item).find(".level").val(level);
        $(item).find(".id").attr("name", `${sortedName}[id]`);
        $(item).find(".level").attr("name", `${sortedName}[level]`);
        $(item).find(".title").attr("name", `${sortedName}[title]`);
    }

    function generateSortedName(item, index, level) {
        let selfSplittedName = splittedFormName($(item).attr("data-name"));
        if (selfSplittedName.length > 1) {
            selfSplittedName = selfSplittedName.slice(level);
        }
        selfSplittedName[level - 1] = selfSplittedName[level - 1].replace(
            /\[(\d+)\]/g,
            `[${index}]`
        );
        selfSplittedName[level - 1] = selfSplittedName[level - 1].replace(
            "[children]",
            "children"
        );
        return selfSplittedName.join("");
    }

    function splittedFormName(input) {
        const pattern = /\w+\[\d+\]|\[\w+\]\[\d+\]/g;
        return input.match(pattern);
    }

    function addNewChild(
        isNested = false,
        level = 1,
        inputName = "",
        parentElem
    ) {
        const padLevel = level === 1 ? "0px" : `${(level - 1) * 20}px`;

        const templateForm = $(`
            <li class="hierarchy-box_tree__items" style="padding-left: ${padLevel}">
                <input type="text">
                <button type="button" class="save-child btn-child">
                    <span class="icon icon_default icon-document-check"></span>
                </button>
            </li>`);

        const formElem = templateForm;

        if (level === 1) {
            $(".hierarchy-box_tree").append(templateForm);
        } else {
            const isExpanded = parentElem.attr("data-expanded");
            if (isExpanded == "false") {
                parentElem.find(".expand-child").click();
            }
            const listElems = $(`li[data-name*='${inputName}']`);
            const lastElem = listElems.eq(listElems.length - 1);

            lastElem.after(templateForm);
        }

        formElem.find("input").focus();

        formElem.find(".save-child").on("click", function () {
            const value = formElem.find("input").val();
            let formName;

            let parentId = parentElem?.attr("id") ? parentElem?.attr("id") : "";
            let indexChild;
            let indexDefault;
            if (level === 1) {
                indexChild = $(`li[data-level="${level}"]`).length;
                formName = `children[${indexChild}]`;
            } else {
                indexChild = $(`li[data-parent='${parentId}']`).length;
                formName = `${inputName}[children][${indexChild}]`;
            }

            indexDefault = $(`.hierarchy-box_tree__items`).length;

            $(this).parent().remove();

            const template = $(`
                <li id="tr-${indexDefault}" class="hierarchy-box_tree__items" style="padding-left: ${padLevel}" 
                    data-name="${formName}" data-index="${indexDefault}" data-level="${level}" data-parent="${parentId}"
                    data-expanded="true">
                    <div class="section-left">
                        ${sortElem()}
                        <p class="item__title" style="top: 250px;">${value}</p> 
                        <input type="hidden" class="title" name="${formName}[title]" value="${value}"> 
                        <input type="hidden" class="level" name="${formName}[level]" value="${level}">   
                    </div>
                    <div class="section-right">
                        <button type="button" class="create-nested-child btn-child">
                            <span class="icon icon_default icon-plus-circle"></span>
                        </button>
                        <button type="button" class="delete-elem btn-child">
                            <span class="icon icon_default icon-trash"></span>
                        </button>  
                        <button type="button" class="expand-child btn-child">
                            <span class="icon icon_default icon-chevron-right" style="transform: rotate(90deg)"></span>
                        </button>  
                    </div>
                </li>`);

            if (level === 1) {
                $(".hierarchy-box_tree").append(template);
            } else {
                const listElems = $(`li[data-name*='${inputName}']`);
                const lastElem = listElems.eq(listElems.length - 1);

                lastElem.after(template);
            }

            $("#tree").sortable({
                refresh: true,
            });
        });
    }

    function sortElem() {
        const elem = `
            <div class="sortable" data-tooltip="Tahan dan lepas untuk memindahkan" data-placement="right">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18">
                    <path
                        d="M8.5 7C9.32843 7 10 6.32843 10 5.5C10 4.67157 9.32843 4 8.5 4C7.67157 4 7 4.67157 7 5.5C7 6.32843 7.67157 7 8.5 7ZM8.5 13.5C9.32843 13.5 10 12.8284 10 12C10 11.1716 9.32843 10.5 8.5 10.5C7.67157 10.5 7 11.1716 7 12C7 12.8284 7.67157 13.5 8.5 13.5ZM10 18.5C10 19.3284 9.32843 20 8.5 20C7.67157 20 7 19.3284 7 18.5C7 17.6716 7.67157 17 8.5 17C9.32843 17 10 17.6716 10 18.5ZM15.5 7C16.3284 7 17 6.32843 17 5.5C17 4.67157 16.3284 4 15.5 4C14.6716 4 14 4.67157 14 5.5C14 6.32843 14.6716 7 15.5 7ZM17 12C17 12.8284 16.3284 13.5 15.5 13.5C14.6716 13.5 14 12.8284 14 12C14 11.1716 14.6716 10.5 15.5 10.5C16.3284 10.5 17 11.1716 17 12ZM15.5 20C16.3284 20 17 19.3284 17 18.5C17 17.6716 16.3284 17 15.5 17C14.6716 17 14 17.6716 14 18.5C14 19.3284 14.6716 20 15.5 20Z">
                    </path>
                </svg>
            </div>
        `;

        return elem;
    }
};

initTree();
