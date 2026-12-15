import Toggle from "assets/toggle/Toggle.js";

export default class Sidebar extends EventTarget {
  constructor() {
    super();

    this.sidebar = document.getElementById("sidebar");
    this.sidebarClose = document.getElementById("sidebar_close");

    this.sidebarToggle = null;
    this.toggles = [];

    this.init();
    this.initItems();
  }

  init() {
    this.sidebarToggle = new Toggle({
      panel: this.sidebar,
      initialState: "closed",
      closeOutside: true,
      closeEscape: true,

      onOpen: () => {
        this.sidebar.classList.add("active");
      },

      onClose: () => {
        this.sidebar.classList.remove("active");
        this.dispatchEvent(new Event("sidebarClosed"));
      },
    });

    this.sidebarClose?.addEventListener("click", () => {
      this.close();
    });
  }

  initItems() {
    const items = this.sidebar.querySelectorAll(".item.collapsible");

    items.forEach((item) => {
      const trigger = item.querySelector(":scope > a");
      const panel = item.querySelector(":scope > .navigation");

      if (!trigger || !panel) return;

      const toggle = new Toggle({
        trigger,
        panel,
        initialState: item.classList.contains("active") ? "open" : "closed",
        closeOutside: false,
        closeEscape: false,

        onOpen: () => item.classList.add("active"),
        onClose: () => item.classList.remove("active"),
      });

      this.toggles.push(toggle);
    });
  }

  open() {
    this.sidebarToggle?.open();
  }

  close() {
    this.sidebarToggle?.close();
  }

  toggle() {
    this.sidebarToggle?.toggle();
  }

  destroy() {
    this.sidebarToggle?.destroy();
    this.sidebarToggle = null;

    this.toggles.forEach((toggle) => toggle.destroy());
    this.toggles = [];

    this.sidebar.classList.remove("active");
  }
}