export default class user {
    constructor({ inpagenav }) {
        this.inpagenav = inpagenav;
        this.contextNavToggle = document.getElementById('contextNavToggle');

        this.initInpageToggle();
    }

    initInpageToggle() {
        this.inpagenav.inpagenavToggle.setIgnoreOutside([
            this.contextNavToggle,
        ]);

        this.contextNavToggle.addEventListener('click', () => {
            this.inpagenav.toggle();
        });
    }
}
