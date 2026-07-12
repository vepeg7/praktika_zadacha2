const header = document.querySelector('.page-header__nav');

window.onscroll = () => {
    if (pageYOffset > 60) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
};

const links = document.querySelectorAll('a[href^="#"]');
links.forEach(link => {
    link.onclick = (e) => {
        const id = link.getAttribute('href');
        if (id.length < 2) return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        window.scrollTo({ top: target.offsetTop - 70, behavior: 'smooth' });
    };
});

const tabs = document.querySelectorAll('.menu__tab');
const items = document.querySelectorAll('.menu__item');
const max = 21;
items.forEach((item, i) => {
    if (i >= max) item.style.display = 'none';
});
tabs.forEach(tab => {
    tab.onclick = () => {
        const cat = tab.getAttribute('data-category');
        tabs.forEach(t => t.classList.remove('menu__tab--active'));
        tab.classList.add('menu__tab--active');
        items.forEach((item, i) => {
            const show = cat === 'all' ? i < max : item.getAttribute('data-category') === cat;
            item.style.display = show ? '' : 'none';
        });
    };
});

document.querySelectorAll('form').forEach(form => {
    form.onsubmit = (e) => {
        e.preventDefault();
        alert('Thanks! Your request has been sent.');
        form.reset();
    };
});
