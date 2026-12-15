export default class Toggle {
  constructor({
    panel,
    trigger = null,
    initialState = "closed",
    closeOutside = true,
    closeEscape = true,
    stateAttr = "data-state",
    onOpen = null,
    onClose = null,
  }) {
    if (!panel) {
      throw new Error("Toggle requires a panel.");
    }

    if (!["open", "closed"].includes(initialState)) {
      throw new Error('initialState must be "open" or "closed".');
    }

    if (typeof closeOutside !== "boolean" || typeof closeEscape !== "boolean") {
      throw new Error("closeOutside and closeEscape must be booleans.");
    }

    if (
      typeof stateAttr !== "string" ||
      !stateAttr.trim() ||
      stateAttr.toLowerCase() === "aria-expanded"
    ) {
      throw new Error("Invalid stateAttr.");
    }

    if (
      (onOpen !== null && typeof onOpen !== "function") ||
      (onClose !== null && typeof onClose !== "function")
    ) {
      throw new Error("Callbacks must be functions or null.");
    }

    this.panelEl = this.getElement(panel, "panel");
    this.triggerEl = trigger ? this.getElement(trigger, "trigger") : null;

    if (this.triggerEl === this.panelEl) {
      throw new Error("Trigger and panel cannot be the same element.");
    }

    this.stateAttr = stateAttr;
    this.closeOutside = closeOutside;
    this.closeEscape = closeEscape;
    this.ignoreOutside = [];

    this.onOpen = onOpen;
    this.onClose = onClose;
    this.destroyed = false;

    this.originalState = this.panelEl.getAttribute(stateAttr);
    this.originalExpanded = this.triggerEl?.getAttribute("aria-expanded");

    this.handleClick = this.handleClick.bind(this);
    this.handleKeydown = this.handleKeydown.bind(this);

    this.setState(initialState, false);

    if (this.triggerEl || closeOutside) {
      document.addEventListener("click", this.handleClick);
    }

    if (closeEscape) {
      document.addEventListener("keydown", this.handleKeydown);
    }
  }

  setIgnoreOutside(elements) {

    if (!Array.isArray(elements)) {
      throw new Error("ignoreOutside must be an array.");
    }

    this.ignoreOutside = elements.flatMap((element) => {
      // Direct DOM element
      if (element instanceof Element) {
        return [element];
      }

      // CSS selector
      if (typeof element === "string") {
        return Array.from(document.querySelectorAll(element));
      }

      throw new Error(
        "ignoreOutside items must be DOM elements or CSS selectors."
      );
    });

    // Remove duplicates
    this.ignoreOutside = [...new Set(this.ignoreOutside)];

    return this;
  }

  isIgnoredTarget(target) {
    return this.ignoreOutside.some((element) =>
      element.contains(target)
    );
  }

  getElement(element, name) {
    const el =
      typeof element === "string" ? document.querySelector(element) : element;

    if (!(el instanceof Element)) {
      throw new Error(`Toggle ${name} must be a valid DOM Element.`);
    }

    return el;
  }

  setState(state, callback = true) {
    if (this.destroyed) return this;

    const isOpen = state === "open" || state === true;
    const wasOpen = this.isOpen();

    this.panelEl.setAttribute(this.stateAttr, isOpen ? "open" : "closed");

    if (this.triggerEl) {
      this.triggerEl.setAttribute("aria-expanded", String(isOpen));
    }

    if (wasOpen !== isOpen && callback) {
      (isOpen ? this.onOpen : this.onClose)?.(this);
    }

    return this;
  }

  open() {
    return this.setState("open");
  }

  close() {
    return this.setState("closed");
  }

  toggle() {
    return this.setState(this.isOpen() ? "closed" : "open");
  }

  isOpen() {
    return this.panelEl.getAttribute(this.stateAttr) === "open";
  }

  handleClick(event) {
    if (this.destroyed) return;

    const target = event.target;

    if (!(target instanceof Node)) return;

    if (this.triggerEl?.contains(target)) {
      this.toggle();
      return;
    }

    if (
      this.closeOutside &&
      !this.panelEl.contains(target) &&
      !this.triggerEl?.contains(target) &&
      !this.isIgnoredTarget(target)
    ) {
      this.close();
    }
  }

  handleKeydown(event) {
    if (this.closeEscape && event.key === "Escape" && this.isOpen()) {
      this.close();
    }
  }

  destroy() {
    if (this.destroyed) return;

    document.removeEventListener("click", this.handleClick);
    document.removeEventListener("keydown", this.handleKeydown);

    if (this.originalState === null) {
      this.panelEl.removeAttribute(this.stateAttr);
    } else {
      this.panelEl.setAttribute(this.stateAttr, this.originalState);
    }

    if (this.triggerEl) {
      if (this.originalExpanded === null) {
        this.triggerEl.removeAttribute("aria-expanded");
      } else {
        this.triggerEl.setAttribute("aria-expanded", this.originalExpanded);
      }
    }

    this.destroyed = true;
  }
}
