import Toggle from "assets/toggle/Toggle.js";

export default class InPageNav {
    constructor() {
        this.inpagenav = document.getElementById("inpage_nav");
        this.inpagenavClose = document.getElementById("close_context_nav");

        this.init();
    }

    init() {
        this.inpagenavToggle = new Toggle({
            panel: this.inpagenav,
            initialState: "closed",
            closeOutside: true,
            closeEscape: true,

            onOpen: () => {
                this.inpagenav.classList.add("active");
            },

            onClose: () => {
                this.inpagenav.classList.remove("active");
            },
        });

        this.inpagenavClose?.addEventListener("click", () => {
            this.close();
        });
    }

    open() {
        this.inpagenavToggle?.open();
    }

    close() {
        this.inpagenavToggle?.close();
    }

    toggle() {
        this.inpagenavToggle?.toggle();
    }

    destroy() {
        this.inpagenavToggle?.destroy();
        this.inpagenavToggle = null;
        this.inpagenav.classList.remove("active");
    }
}