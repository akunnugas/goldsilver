import { getAppUrl } from "./configs";
import Icons from "./icons";
import { getRatingStatus, invalidateRatingStatusCache, submitRating, updateRating } from "./rating";

class RatingWidget extends HTMLElement {
    public token: string;
    public applicationId: string;
    public moduleCode: string;
    private shadow: ShadowRoot;
    private ratings: {
        fitur: number;
        kemudahan: number;
        kenyamanan: number;
    } = {
        fitur: 0,
        kemudahan: 0,
        kenyamanan: 0,
    };
    private isSubmitting: boolean = false;
    /** Id rating yang sudah ada (untuk re-rate / ubah rating) */
    private existingRatingId: number | null = null;
    /** Data rating yang sudah ada (untuk prefill form saat re-rate) */
    private existingRating: {
        rating_fitur: number;
        rating_kemudahan: number;
        rating_kenyamanan: number;
        feedback?: string | null;
    } | null = null;
    /** Boleh buka panel re-rate (false saat masih cooldown 1 hari) */
    private canReRate: boolean = true;

    constructor() {
        super();
        this.token =
            this.getAttribute("token") ||
            (localStorage.getItem("_navigation__token") as string);
        this.applicationId =
            this.getAttribute("application-id") ||
            (localStorage.getItem("_navigation__application-id") as string);
        this.moduleCode =
            this.getAttribute("module-code") ||
            (localStorage.getItem("_navigation__module-code") as string);

        if (!this.moduleCode) {
            console.error("Rating: No module code provided");
            return;
        }

        if (!this.token || !this.applicationId) {
            console.error("Rating: Missing token or application ID");
            return;
        }

        this.shadow = this.attachShadow({ mode: "open" });
        this.init();
    }

    /**
     * Initialize rating widget
     * Floating: tampilkan ikon hanya jika belum rating ATAU can_re_rate (cooldown >= 1 hari).
     * Inline: selalu tampilkan trigger (slot) agar nav-rating tidak hilang; klik saat cooldown tampilkan pesan.
     */
    private async init(): Promise<void> {
        const placement = this.getAttribute("placement") || "floating";
        const isInline = placement === "inline";

        const isRatingEnabled = localStorage.getItem(`_rating_enabled_${this.moduleCode}`);
        if (isRatingEnabled === "false") {
            return;
        }

        const status = await getRatingStatus(this.moduleCode);

        localStorage.setItem(`_rating_enabled_${this.moduleCode}`, status?.is_rating_enabled ? "true" : "false");
        if (!status?.is_rating_enabled) {
            return;
        }

        this.canReRate = status?.can_re_rate ?? true;

        // Floating: sembunyikan saat sudah rating dan masih cooldown. Inline: tetap tampilkan trigger.
        if (!isInline && status.has_rated && !status.can_re_rate) {
            return;
        }

        if (status.has_rated && status.can_re_rate && status.rating) {
            this.existingRatingId = status.rating.id;
            this.existingRating = {
                rating_fitur: status.rating.rating_fitur,
                rating_kemudahan: status.rating.rating_kemudahan,
                rating_kenyamanan: status.rating.rating_kenyamanan,
                feedback: status.rating.feedback ?? null,
            };
        } else {
            this.existingRatingId = null;
            this.existingRating = null;
        }

        setTimeout(() => {
            this.renderIcon();
        }, 1000);
    }

    /**
     * Render ikon floating untuk membuka rating (klik → tampil panel rating)
     */
    private renderIcon(): void {
        this.shadow.replaceChildren();

        const placement = this.getAttribute("placement") || "floating";
        const isInline = placement === "inline";

        const style = document.createElement("style");
        if (isInline) {
            // Inline mode: host app provides its own trigger/button inside <nav-rating>...</nav-rating>
            // We only wrap it with minimal styling, keep the inline trigger visible,
            // and render the rating panel as a floating container inside the shadow DOM.
            style.innerHTML = `
                @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
                :host {
                    position: static;
                    display: inline-block;
                    font-family: 'Poppins', sans-serif;
                    cursor: pointer;
                }

                .rating-widget-inline-container {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    z-index: 9999;
                    font-family: 'Poppins', sans-serif;
                }

                .rating-widget {
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                    padding: 24px;
                    max-width: 420px;
                    animation: slideInUp 0.3s ease-out;
                }

                @keyframes slideInUp {
                    from {
                        transform: translateY(100px);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }

                .rating-widget__header {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    margin-bottom: 20px;
                }

                .rating-widget__title {
                    font-size: 18px;
                    font-weight: 600;
                    color: #1F2937;
                    margin: 0;
                    flex: 1;
                }

                .rating-widget__close {
                    background: none;
                    border: none;
                    cursor: pointer;
                    padding: 4px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #6C737F;
                    transition: color 0.2s;
                }

                .rating-widget__close:hover {
                    color: #384250;
                }

                .rating-widget__description {
                    font-size: 14px;
                    color: #6C737F;
                    margin-bottom: 24px;
                    line-height: 1.5;
                }

                .rating-section {
                    margin-bottom: 20px;
                }

                .rating-section__label {
                    font-size: 14px;
                    font-weight: 500;
                    color: #384250;
                    margin-bottom: 8px;
                    display: block;
                }

                .rating-section__stars {
                    display: flex;
                    gap: 4px;
                }

                .star {
                    width: 32px;
                    height: 32px;
                    cursor: pointer;
                    transition: transform 0.2s;
                }

                .star:hover {
                    transform: scale(1.1);
                }

                .star svg {
                    width: 100%;
                    height: 100%;
                }

                .rating-widget__feedback {
                    margin-bottom: 20px;
                }
                .rating-widget__feedback-label {
                    font-size: 14px;
                    font-weight: 500;
                    color: #384250;
                    margin-bottom: 8px;
                    display: block;
                }
                .rating-widget__feedback-label-optional {
                    font-weight: 400;
                    color: #6C737F;
                }
                .rating-widget__feedback-textarea {
                    width: 100%;
                    min-height: 80px;
                    padding: 10px 12px;
                    border: 1px solid #E5E7EB;
                    border-radius: 8px;
                    font-size: 14px;
                    font-family: 'Poppins', sans-serif;
                    color: #1F2937;
                    resize: vertical;
                    box-sizing: border-box;
                }
                .rating-widget__feedback-textarea::placeholder {
                    color: #9CA3AF;
                }
                .rating-widget__feedback-textarea:focus {
                    outline: none;
                    border-color: #0F6AF5;
                    box-shadow: 0 0 0 2px rgba(15, 106, 245, 0.15);
                }

                .rating-widget__actions {
                    display: flex;
                    gap: 12px;
                    margin-top: 24px;
                }

                .rating-widget__button {
                    flex: 1;
                    padding: 12px 24px;
                    border-radius: 8px;
                    font-size: 14px;
                    font-weight: 500;
                    cursor: pointer;
                    transition: all 0.2s;
                    border: none;
                    font-family: 'Poppins', sans-serif;
                }

                .rating-widget__button--primary {
                    background: #0F6AF5;
                    color: white;
                }

                .rating-widget__button--primary:hover:not(:disabled) {
                    background: #0D5CD8;
                }

                .rating-widget__button--secondary {
                    background: #F3F4F6;
                    color: #384250;
                }

                .rating-widget__button--secondary:hover {
                    background: #E5E7EB;
                }

                .rating-widget__button:disabled {
                    opacity: 0.6;
                    cursor: not-allowed;
                }

                .rating-widget__message {
                    display: none;
                    padding: 10px 14px;
                    border-radius: 8px;
                    font-size: 13px;
                    line-height: 1.4;
                    margin-bottom: 16px;
                }
                .rating-widget__message.rating-widget__message--show {
                    display: block;
                    animation: ratingMessageIn 0.25s ease-out;
                }
                @keyframes ratingMessageIn {
                    from { opacity: 0; transform: translateY(-4px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .rating-widget__message--error {
                    background: #fef2f2;
                    color: #b91c1c;
                    border: 1px solid #fecaca;
                }
                .rating-widget__message--warning {
                    background: #fffbeb;
                    color: #b45309;
                    border: 1px solid #fde68a;
                }

                .rating-widget__success {
                    text-align: center;
                    padding: 20px;
                }

                .rating-widget__success-icon {
                    margin-bottom: 12px;
                }

                .rating-widget__success-message {
                    font-size: 16px;
                    font-weight: 500;
                    color: #0E9384;
                    margin: 0;
                }

                @keyframes ratingSuccessOut {
                    to {
                        opacity: 0;
                        transform: scale(0.92);
                    }
                }
                .rating-widget.rating-widget--success-out {
                    animation: ratingSuccessOut 0.4s ease-in forwards;
                    pointer-events: none;
                }

                .rating-widget__error {
                    text-align: center;
                    padding: 20px;
                }
                .rating-widget__error-icon {
                    margin-bottom: 12px;
                    color: #b91c1c;
                }
                .rating-widget__error-icon svg {
                    width: 48px;
                    height: 48px;
                }
                .rating-widget__error-message {
                    font-size: 16px;
                    font-weight: 500;
                    color: #b91c1c;
                    margin: 0;
                }
            `;
            this.shadow.appendChild(style);

            const slot = document.createElement("slot");
            this.shadow.appendChild(slot);

            this.onclick = (event: MouseEvent) => {
                const path = event.composedPath();
                const isInsideWidget = path.some(
                    (el) =>
                        el instanceof HTMLElement &&
                        el.classList.contains("rating-widget")
                );

                // Ignore clicks coming from inside the rating panel itself
                if (isInsideWidget) {
                    return;
                }

                event.preventDefault();
                this.openInlinePanel();
            };

            return;
        }

        // Floating mode (default): keep existing bubble + button behavior
        style.innerHTML = `
            @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
            :host {
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 9999;
                font-family: 'Poppins', sans-serif;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            @keyframes ratingTriggerIn {
                0% {
                    opacity: 0;
                    transform: scale(0.3) translateY(20px);
                }
                60% {
                    opacity: 1;
                    transform: scale(1.08) translateY(-4px);
                }
                100% {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                }
            }
            @keyframes ratingTooltipIn {
                from {
                    opacity: 0;
                    transform: translateX(8px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            @keyframes ratingTooltipOut {
                to {
                    opacity: 0;
                    transform: translateX(8px);
                }
            }
            .rating-widget-tooltip {
                max-width: 220px;
                padding: 10px 14px;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
                font-size: 13px;
                line-height: 1.45;
                color: #374151;
                animation: ratingTooltipIn 0.35s ease-out 0.2s forwards;
                opacity: 0;
                border: 1px solid #e5e7eb;
            }
            .rating-widget-tooltip.rating-widget-tooltip--out {
                animation: ratingTooltipOut 0.3s ease-in forwards;
                pointer-events: none;
            }
            .rating-widget-tooltip.rating-widget-tooltip--hidden {
                display: none;
            }
            .rating-widget-tooltip strong {
                color: #0F6AF5;
            }
            .rating-widget-trigger {
                width: 56px;
                height: 56px;
                border-radius: 50%;
                border: none;
                background: linear-gradient(135deg, #0F6AF5 0%, #0D5CD8 100%);
                color: #fff;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                box-shadow: 0 4px 14px rgba(15, 106, 245, 0.4);
                transition: transform 0.2s, box-shadow 0.2s;
                animation: ratingTriggerIn 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            }
            .rating-widget-trigger:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(15, 106, 245, 0.5);
            }
            .rating-widget-trigger svg {
                width: 28px;
                height: 28px;
            }
        `;
        this.shadow.appendChild(style);

        const tooltip = document.createElement("div");
        tooltip.className = "rating-widget-tooltip";
        tooltip.setAttribute("role", "status");
        tooltip.innerHTML = this.existingRatingId
            ? `<strong>Yuk beri rating lagi.</strong>`
            : `<strong>Yuk beri rating!</strong> Cuma sebentar.`;

        const trigger = document.createElement("button");
        trigger.className = "rating-widget-trigger";
        trigger.setAttribute("aria-label", "Beri rating modul");
        trigger.innerHTML = this.getStarSVG(1, true);
        trigger.addEventListener("click", () => this.openRatingPanel());

        this.shadow.appendChild(tooltip);
        this.shadow.appendChild(trigger);

        const tooltipShowDuration = 4000;
        const tooltipOutDuration = 300;
        setTimeout(() => {
            tooltip.classList.add("rating-widget-tooltip--out");
            setTimeout(() => {
                tooltip.classList.add("rating-widget-tooltip--hidden");
            }, tooltipOutDuration);
        }, tooltipShowDuration);
    }

    /**
     * Buka panel rating (floating default, dipanggil saat ikon floating diklik)
     */
    private openRatingPanel(): void {
        this.render();
    }

    /**
     * Buka panel rating untuk mode inline.
     * Panel ditampilkan sebagai container floating di dalam shadow DOM,
     * sementara trigger inline (konten di dalam <nav-rating>) tetap ada di tempatnya.
     */
    private openInlinePanel(): void {
        // Hapus panel inline sebelumnya jika ada, lalu buat ulang
        const existing = this.shadow.querySelector(
            ".rating-widget-inline-container"
        ) as HTMLElement | null;
        if (existing) {
            existing.remove();
        }

        if (this.existingRating) {
            this.ratings = {
                fitur: this.existingRating.rating_fitur,
                kemudahan: this.existingRating.rating_kemudahan,
                kenyamanan: this.existingRating.rating_kenyamanan,
            };
        }

        const container = document.createElement("div");
        container.className = "rating-widget-inline-container";

        const widget = document.createElement("div");
        widget.className = "rating-widget";

        // Header
        const header = document.createElement("div");
        header.className = "rating-widget__header";

        const title = document.createElement("h3");
        title.className = "rating-widget__title";
        title.textContent = this.existingRatingId ? "Beri Rating Lagi Modul" : "Beri Rating Modul";

        const closeBtn = document.createElement("button");
        closeBtn.className = "rating-widget__close";
        closeBtn.innerHTML = Icons.xMark();
        closeBtn.addEventListener("click", () => this.dismiss());

        header.appendChild(title);
        header.appendChild(closeBtn);

        // Description
        const description = document.createElement("p");
        description.className = "rating-widget__description";
        description.textContent =
            "Bantu kami meningkatkan kualitas dengan memberikan rating pada aspek berikut:";

        // Rating sections
        const ratingSections = document.createElement("div");

        // Rating 1: Kelengkapan & Kesesuaian Fitur
        const section1 = this.createRatingSection(
            "Kelengkapan & Kesesuaian Fitur",
            "Apakah fitur yang tersedia sudah lengkap dan sesuai kebutuhan kerja kampus?",
            "fitur"
        );
        ratingSections.appendChild(section1);

        // Rating 2: Kemudahan Digunakan
        const section2 = this.createRatingSection(
            "Kemudahan Digunakan",
            "Apakah modul mudah dipahami, dipelajari, dan digunakan oleh user?",
            "kemudahan"
        );
        ratingSections.appendChild(section2);

        // Rating 3: Kenyamanan & Stabilitas
        const section3 = this.createRatingSection(
            "Kenyamanan & Stabilitas Penggunaan",
            "Apakah modul stabil, responsif, dan nyaman dipakai tanpa gangguan?",
            "kenyamanan"
        );
        ratingSections.appendChild(section3);

        // Feedback (opsional)
        const feedbackWrap = document.createElement("div");
        feedbackWrap.className = "rating-widget__feedback";
        const feedbackLabel = document.createElement("label");
        feedbackLabel.className = "rating-widget__feedback-label";
        feedbackLabel.htmlFor = "rating-widget-feedback";
        feedbackLabel.innerHTML =
            'Feedback <span class="rating-widget__feedback-label-optional">(opsional)</span>';
        const feedbackTextarea = document.createElement("textarea");
        feedbackTextarea.id = "rating-widget-feedback";
        feedbackTextarea.className = "rating-widget__feedback-textarea";
        feedbackTextarea.placeholder =
            "Tambahkan saran atau komentar Anda...";
        feedbackTextarea.setAttribute("rows", "3");
        if (this.existingRating?.feedback) {
            feedbackTextarea.value = this.existingRating.feedback;
        }
        feedbackWrap.appendChild(feedbackLabel);
        feedbackWrap.appendChild(feedbackTextarea);

        // Actions
        const actions = document.createElement("div");
        actions.className = "rating-widget__actions";

        const laterBtn = document.createElement("button");
        laterBtn.className =
            "rating-widget__button rating-widget__button--secondary";
        laterBtn.textContent = "Nanti";
        laterBtn.addEventListener("click", () => this.dismiss());

        const submitBtn = document.createElement("button");
        submitBtn.className =
            "rating-widget__button rating-widget__button--primary";
        submitBtn.textContent = this.existingRatingId ? "Perbarui Rating" : "Kirim Rating";
        submitBtn.addEventListener("click", () => this.handleSubmit());

        actions.appendChild(laterBtn);
        actions.appendChild(submitBtn);

        const messageEl = document.createElement("div");
        messageEl.className = "rating-widget__message";
        messageEl.setAttribute("aria-live", "polite");

        widget.appendChild(header);
        widget.appendChild(description);
        widget.appendChild(ratingSections);
        widget.appendChild(feedbackWrap);
        widget.appendChild(messageEl);
        widget.appendChild(actions);

        container.appendChild(widget);
        this.shadow.appendChild(container);
    }

    /**
     * Render rating widget (panel lengkap)
     */
    private render(): void {
        this.shadow.replaceChildren();

        const style = document.createElement("style");
        style.innerHTML = `
            @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
            
            :host {
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 9999;
                font-family: 'Poppins', sans-serif;
            }

            .rating-widget {
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                padding: 24px;
                max-width: 420px;
                animation: slideInUp 0.3s ease-out;
            }

            @keyframes slideInUp {
                from {
                    transform: translateY(100px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .rating-widget__header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 20px;
            }

            .rating-widget__title {
                font-size: 18px;
                font-weight: 600;
                color: #1F2937;
                margin: 0;
                flex: 1;
            }

            .rating-widget__close {
                background: none;
                border: none;
                cursor: pointer;
                padding: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6C737F;
                transition: color 0.2s;
            }

            .rating-widget__close:hover {
                color: #384250;
            }

            .rating-widget__description {
                font-size: 14px;
                color: #6C737F;
                margin-bottom: 24px;
                line-height: 1.5;
            }

            .rating-section {
                margin-bottom: 20px;
            }

            .rating-section__label {
                font-size: 14px;
                font-weight: 500;
                color: #384250;
                margin-bottom: 8px;
                display: block;
            }

            .rating-section__stars {
                display: flex;
                gap: 4px;
            }

            .star {
                width: 32px;
                height: 32px;
                cursor: pointer;
                transition: transform 0.2s;
            }

            .star:hover {
                transform: scale(1.1);
            }

            .star svg {
                width: 100%;
                height: 100%;
            }

            .rating-widget__feedback {
                margin-bottom: 20px;
            }
            .rating-widget__feedback-label {
                font-size: 14px;
                font-weight: 500;
                color: #384250;
                margin-bottom: 8px;
                display: block;
            }
            .rating-widget__feedback-label-optional {
                font-weight: 400;
                color: #6C737F;
            }
            .rating-widget__feedback-textarea {
                width: 100%;
                min-height: 80px;
                padding: 10px 12px;
                border: 1px solid #E5E7EB;
                border-radius: 8px;
                font-size: 14px;
                font-family: 'Poppins', sans-serif;
                color: #1F2937;
                resize: vertical;
                box-sizing: border-box;
            }
            .rating-widget__feedback-textarea::placeholder {
                color: #9CA3AF;
            }
            .rating-widget__feedback-textarea:focus {
                outline: none;
                border-color: #0F6AF5;
                box-shadow: 0 0 0 2px rgba(15, 106, 245, 0.15);
            }

            .rating-widget__actions {
                display: flex;
                gap: 12px;
                margin-top: 24px;
            }

            .rating-widget__button {
                flex: 1;
                padding: 12px 24px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
                border: none;
                font-family: 'Poppins', sans-serif;
            }

            .rating-widget__button--primary {
                background: #0F6AF5;
                color: white;
            }

            .rating-widget__button--primary:hover:not(:disabled) {
                background: #0D5CD8;
            }

            .rating-widget__button--secondary {
                background: #F3F4F6;
                color: #384250;
            }

            .rating-widget__button--secondary:hover {
                background: #E5E7EB;
            }

            .rating-widget__button:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .rating-widget__message {
                display: none;
                padding: 10px 14px;
                border-radius: 8px;
                font-size: 13px;
                line-height: 1.4;
                margin-bottom: 16px;
            }
            .rating-widget__message.rating-widget__message--show {
                display: block;
                animation: ratingMessageIn 0.25s ease-out;
            }
            @keyframes ratingMessageIn {
                from { opacity: 0; transform: translateY(-4px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .rating-widget__message--error {
                background: #fef2f2;
                color: #b91c1c;
                border: 1px solid #fecaca;
            }
            .rating-widget__message--warning {
                background: #fffbeb;
                color: #b45309;
                border: 1px solid #fde68a;
            }

            .rating-widget__success {
                text-align: center;
                padding: 20px;
            }

            .rating-widget__success-icon {
                margin-bottom: 12px;
            }

            .rating-widget__success-message {
                font-size: 16px;
                font-weight: 500;
                color: #0E9384;
                margin: 0;
            }

            @keyframes ratingSuccessOut {
                to {
                    opacity: 0;
                    transform: scale(0.92);
                }
            }
            .rating-widget.rating-widget--success-out {
                animation: ratingSuccessOut 0.4s ease-in forwards;
                pointer-events: none;
            }

            .rating-widget__error {
                text-align: center;
                padding: 20px;
            }
            .rating-widget__error-icon {
                margin-bottom: 12px;
                color: #b91c1c;
            }
            .rating-widget__error-icon svg {
                width: 48px;
                height: 48px;
            }
            .rating-widget__error-message {
                font-size: 16px;
                font-weight: 500;
                color: #b91c1c;
                margin: 0;
            }
        `;

        this.shadow.appendChild(style);

        if (this.existingRating) {
            this.ratings = {
                fitur: this.existingRating.rating_fitur,
                kemudahan: this.existingRating.rating_kemudahan,
                kenyamanan: this.existingRating.rating_kenyamanan,
            };
        }

        const widget = document.createElement("div");
        widget.className = "rating-widget";

        // Header
        const header = document.createElement("div");
        header.className = "rating-widget__header";

        const title = document.createElement("h3");
        title.className = "rating-widget__title";
        title.textContent = this.existingRatingId ? "Beri Rating Lagi Modul" : "Beri Rating Modul";

        const closeBtn = document.createElement("button");
        closeBtn.className = "rating-widget__close";
        closeBtn.innerHTML = Icons.xMark();
        closeBtn.addEventListener("click", () => this.dismiss());

        header.appendChild(title);
        header.appendChild(closeBtn);

        // Description
        const description = document.createElement("p");
        description.className = "rating-widget__description";
        description.textContent =
            "Bantu kami meningkatkan kualitas dengan memberikan rating pada aspek berikut:";

        // Rating sections
        const ratingSections = document.createElement("div");

        // Rating 1: Kelengkapan & Kesesuaian Fitur
        const section1 = this.createRatingSection(
            "Kelengkapan & Kesesuaian Fitur",
            "Apakah fitur yang tersedia sudah lengkap dan sesuai kebutuhan kerja kampus?",
            "fitur"
        );
        ratingSections.appendChild(section1);

        // Rating 2: Kemudahan Digunakan
        const section2 = this.createRatingSection(
            "Kemudahan Digunakan",
            "Apakah modul mudah dipahami, dipelajari, dan digunakan oleh user?",
            "kemudahan"
        );
        ratingSections.appendChild(section2);

        // Rating 3: Kenyamanan & Stabilitas
        const section3 = this.createRatingSection(
            "Kenyamanan & Stabilitas Penggunaan",
            "Apakah modul stabil, responsif, dan nyaman dipakai tanpa gangguan?",
            "kenyamanan"
        );
        ratingSections.appendChild(section3);

        // Feedback (opsional)
        const feedbackWrap = document.createElement("div");
        feedbackWrap.className = "rating-widget__feedback";
        const feedbackLabel = document.createElement("label");
        feedbackLabel.className = "rating-widget__feedback-label";
        feedbackLabel.htmlFor = "rating-widget-feedback";
        feedbackLabel.innerHTML = 'Feedback <span class="rating-widget__feedback-label-optional">(opsional)</span>';
        const feedbackTextarea = document.createElement("textarea");
        feedbackTextarea.id = "rating-widget-feedback";
        feedbackTextarea.className = "rating-widget__feedback-textarea";
        feedbackTextarea.placeholder = "Tambahkan saran atau komentar Anda...";
        feedbackTextarea.setAttribute("rows", "3");
        if (this.existingRating?.feedback) {
            feedbackTextarea.value = this.existingRating.feedback;
        }
        feedbackWrap.appendChild(feedbackLabel);
        feedbackWrap.appendChild(feedbackTextarea);

        // Actions
        const actions = document.createElement("div");
        actions.className = "rating-widget__actions";

        const laterBtn = document.createElement("button");
        laterBtn.className = "rating-widget__button rating-widget__button--secondary";
        laterBtn.textContent = "Nanti";
        laterBtn.addEventListener("click", () => this.dismiss());

        const submitBtn = document.createElement("button");
        submitBtn.className = "rating-widget__button rating-widget__button--primary";
        submitBtn.textContent = this.existingRatingId ? "Perbarui Rating" : "Kirim Rating";
        submitBtn.addEventListener("click", () => this.handleSubmit());

        actions.appendChild(laterBtn);
        actions.appendChild(submitBtn);

        const messageEl = document.createElement("div");
        messageEl.className = "rating-widget__message";
        messageEl.setAttribute("aria-live", "polite");

        widget.appendChild(header);
        widget.appendChild(description);
        widget.appendChild(ratingSections);
        widget.appendChild(feedbackWrap);
        widget.appendChild(messageEl);
        widget.appendChild(actions);

        this.shadow.appendChild(widget);
    }

    /**
     * Tampilkan pesan di dalam .rating-widget (menggantikan alert)
     */
    private showWidgetMessage(message: string, type: "error" | "warning" = "error"): void {
        const el = this.shadow.querySelector(".rating-widget__message") as HTMLElement;
        if (!el) return;
        el.textContent = message;
        el.className = `rating-widget__message rating-widget__message--${type} rating-widget__message--show`;
    }

    /**
     * Create rating section
     */
    private createRatingSection(
        label: string,
        description: string,
        key: "fitur" | "kemudahan" | "kenyamanan"
    ): HTMLDivElement {
        const section = document.createElement("div");
        section.className = "rating-section";

        const labelEl = document.createElement("label");
        labelEl.className = "rating-section__label";
        labelEl.textContent = label;

        const starsContainer = document.createElement("div");
        starsContainer.className = "rating-section__stars";

        for (let i = 1; i <= 5; i++) {
            const star = document.createElement("div");
            star.className = "star";
            star.setAttribute("data-rating", i.toString());
            star.setAttribute("data-key", key);
            star.innerHTML = this.getStarSVG(i, this.ratings[key] >= i);
            star.addEventListener("click", () => this.setRating(key, i));
            star.addEventListener("mouseenter", () => this.hoverStar(key, i));
            star.addEventListener("mouseleave", () => this.updateStars(key));
            starsContainer.appendChild(star);
        }

        section.appendChild(labelEl);
        section.appendChild(starsContainer);

        return section;
    }

    /**
     * Get star SVG
     */
    private getStarSVG(rating: number, filled: boolean): string {
        const fill = filled ? "#FFB800" : "none";
        const stroke = filled ? "#FFB800" : "#D1D5DB";

        return `
            <svg viewBox="0 0 24 24" fill="${fill}" stroke="${stroke}" stroke-width="1.5">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
            </svg>
        `;
    }

    /**
     * Set rating
     */
    private setRating(key: "fitur" | "kemudahan" | "kenyamanan", value: number): void {
        this.ratings[key] = value;
        this.updateStars(key);
    }

    /**
     * Hover star
     */
    private hoverStar(key: "fitur" | "kemudahan" | "kenyamanan", value: number): void {
        const stars = this.shadow.querySelectorAll(
            `.star[data-key="${key}"]`
        ) as NodeListOf<HTMLElement>;

        stars.forEach((star, index) => {
            const rating = index + 1;
            const filled = rating <= value;
            star.innerHTML = this.getStarSVG(rating, filled);
        });
    }

    /**
     * Update stars display
     */
    private updateStars(key: "fitur" | "kemudahan" | "kenyamanan"): void {
        const stars = this.shadow.querySelectorAll(
            `.star[data-key="${key}"]`
        ) as NodeListOf<HTMLElement>;

        stars.forEach((star, index) => {
            const rating = index + 1;
            const filled = rating <= this.ratings[key];
            star.innerHTML = this.getStarSVG(rating, filled);
        });
    }

    /**
     * Handle submit
     */
    private async handleSubmit(): Promise<void> {
        // Validate all ratings are filled
        if (
            this.ratings.fitur === 0 ||
            this.ratings.kemudahan === 0 ||
            this.ratings.kenyamanan === 0
        ) {
            this.showWidgetMessage("Mohon lengkapi semua rating sebelum mengirim.", "warning");
            return;
        }

        if (this.isSubmitting) {
            return;
        }

        this.isSubmitting = true;

        const submitBtn = this.shadow.querySelector(
            ".rating-widget__button--primary"
        ) as HTMLButtonElement;
        submitBtn.disabled = true;
        submitBtn.textContent = this.existingRatingId ? "Memperbarui..." : "Mengirim...";

        const feedbackEl = this.shadow.querySelector("#rating-widget-feedback") as HTMLTextAreaElement;
        const feedback = feedbackEl ? feedbackEl.value.trim() : "";

        const isUpdate = this.existingRatingId !== null;
        const primaryBtnLabel = isUpdate ? "Perbarui Rating" : "Kirim Rating";

        try {
            const response = isUpdate
                ? await updateRating(
                      this.existingRatingId!,
                      this.ratings.fitur,
                      this.ratings.kemudahan,
                      this.ratings.kenyamanan,
                      feedback || undefined
                  )
                : await submitRating(
                      this.moduleCode,
                      this.ratings.fitur,
                      this.ratings.kemudahan,
                      this.ratings.kenyamanan,
                      feedback || undefined
                  );

            if (response?.status === 201 || response?.status === 200) {
                this.canReRate = false;
                const data = response?.data;
                if (data && typeof data.id === "number") {
                    this.existingRatingId = data.id;
                    this.existingRating = {
                        rating_fitur: data.rating_fitur ?? this.ratings.fitur,
                        rating_kemudahan: data.rating_kemudahan ?? this.ratings.kemudahan,
                        rating_kenyamanan: data.rating_kenyamanan ?? this.ratings.kenyamanan,
                        feedback: feedback ? feedback : (data.feedback ?? null),
                    };
                }
                this.showSuccess();
                localStorage.setItem(`_rating_rated_${this.moduleCode}`, "true");
                await invalidateRatingStatusCache(this.moduleCode);
            } else if (response?.status === 409) {
                this.showError("Anda sudah memberikan rating pada modul ini.");
            } else if (response?.status === 429) {
                this.showError("Anda dapat mengubah rating setelah 1 hari dari rating terakhir.");
            } else {
                this.showError("Terjadi kesalahan saat mengirim rating. Silakan coba lagi.");
            }
        } catch (error) {
            console.error("Rating submission error:", error);
            this.showError("Terjadi kesalahan saat mengirim rating. Silakan coba lagi.");
        } finally {
            this.isSubmitting = false;
        }
    }

    /**
     * Tampilkan pesan error secara prominent (seperti success), lalu kembalikan ke form setelah beberapa detik.
     */
    private showError(message: string): void {
        const widget = this.shadow.querySelector(".rating-widget") as HTMLElement;
        if (!widget) return;

        const placement = this.getAttribute("placement") || "floating";
        const isInline = placement === "inline";

        widget.innerHTML = `
            <div class="rating-widget__error">
                <div class="rating-widget__error-icon">
                    ${Icons.errorIcon()}
                </div>
                <p class="rating-widget__error-message">${message}</p>
            </div>
        `;

        const showDuration = 2500;
        setTimeout(() => {
            if (isInline) {
                this.openInlinePanel();
            } else {
                this.render();
            }
        }, showDuration);
    }

    /**
     * Show success message
     * Inline: tutup panel dan kembali ke trigger (nav-rating tetap ada). Floating: remove widget.
     */
    private showSuccess(): void {
        const widget = this.shadow.querySelector(".rating-widget") as HTMLElement;
        if (!widget) return;

        const placement = this.getAttribute("placement") || "floating";
        const isInline = placement === "inline";

        widget.innerHTML = `
            <div class="rating-widget__success">
                <div class="rating-widget__success-icon">
                    ${Icons.successIcon()}
                </div>
                <p class="rating-widget__success-message">
                    Terima kasih atas rating Anda!
                </p>
            </div>
        `;

        const showDuration = 2500;
        const outDuration = 400;

        setTimeout(() => {
            widget.classList.add("rating-widget--success-out");
            setTimeout(() => {
                if (isInline) {
                    this.shadow.replaceChildren();
                    this.renderIcon();
                } else {
                    this.remove();
                }
            }, outDuration);
        }, showDuration);
    }

    /**
     * Dismiss rating widget (tutup panel, kembali ke ikon)
     */
    private dismiss(): void {
        this.renderIcon();
    }
}

export default RatingWidget;
