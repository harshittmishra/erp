import Toggle from "assets/toggle/Toggle.js";

export default class QuickAccess {
    constructor() {
        this.quickAccess = document.getElementById("quick_access");
        this.init();
    }

    init() {
        this.quickAccessToggle = new Toggle({
            panel: this.quickAccess,
            initialState: "closed",
            closeOutside: true,
            closeEscape: true,

            onOpen: () => {
                this.quickAccess.classList.add("active");
            },

            onClose: () => {
                this.quickAccess.classList.remove("active");
            },
        });
    }

    open() {
        this.quickAccessToggle?.open();
    }

    close() {
        this.quickAccessToggle?.close();
    }

    toggle() {
        this.quickAccessToggle?.toggle();
    }

    destroy() {
        this.quickAccessToggle?.destroy();
        this.quickAccessToggle = null;
        this.quickAccess.classList.remove("active");
    }
}