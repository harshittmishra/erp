export default class DashboardLayout {
  constructor({ sidebar, topbar, quickaccess }) {
    this.sidebar = sidebar;
    this.topbar = topbar;
    this.quickAccess = quickaccess;

    this.initSidebarToggle();
  }

  initSidebarToggle() {
    this.sidebar.sidebarToggle.setIgnoreOutside([
      this.topbar.sidebarToggle,
      this.quickAccess.quickAccess
    ]);

    this.quickAccess.quickAccessToggle.setIgnoreOutside([
      this.topbar.sidebarToggle,
      this.sidebar.sidebar,
    ]);

    this.sidebar.addEventListener("sidebarClosed", () => {
      this.quickAccess.close();
    });

    this.topbar.initSidebarToggle(() => {
      this.sidebar.toggle();
      this.quickAccess.toggle();
    });
  }
}