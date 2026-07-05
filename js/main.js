// make navbar solid on scroll
const header = document.querySelector('.page-header__nav');

window.onscroll = () => {
    if (pageYOffset > 500) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
};
