const API = 'index.php?route=api/';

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

$.get(API + 'static/about', (d) => {
    $('#aboutTitle').text(d.title);
    $('#aboutLead').text(d.subtitle);
    $('#aboutText').text(d.text);
    $('#aboutPic').attr('src', 'images/' + d.image);
}, 'json');

$.get(API + 'static/team', (d) => {
    $('#teamTitle').text(d.title);
    $('#teamLead').text(d.subtitle);
    $('#teamText').text(d.text);
    $('#teamPic').attr('src', 'images/' + d.image);
}, 'json');

$.get(API + 'specialities', (list) => {
    let html = '';
    list.forEach(s => {
        html += '<div class="specialties__slide">' +
            '<div class="specialties__media">' +
                '<div class="specialties__pic">' +
                    '<img src="images/' + s.image + '" alt="">' +
                    '<span class="specialties__frame"></span>' +
                '</div>' +
            '</div>' +
            '<div class="specialties__text">' +
                '<h3 class="specialties__name">' + s.title + '</h3>' +
                '<div class="specialties__line"></div>' +
                '<p class="specialties__lead">' + s.subtitle + '</p>' +
                '<p class="specialties__desc">' + s.text + '</p>' +
            '</div>' +
        '</div>';
    });
    $('#specSlider').html(html).slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        rows: 0,
        arrows: false,
        dots: true,
        fade: true,
        autoplay: true,
        autoplaySpeed: 4000
    });
}, 'json');

const drawMenu = (list) => {
    let html = '';
    list.forEach(m => {
        html += '<div class="menu__item">' +
            '<div class="menu__row">' +
                '<span class="menu__name">' + m.title + '</span>' +
                '<span class="menu__dots"></span>' +
                '<span class="menu__price">' + m.price + '</span>' +
            '</div>' +
            '<p class="menu__desc">' + m.subtitle + '</p>' +
        '</div>';
    });
    $('#menuGrid').html(html);
};

$.get(API + 'menu', drawMenu, 'json');

const tabs = document.querySelectorAll('.menu__tab');
tabs.forEach(tab => {
    tab.onclick = () => {
        const cat = tab.getAttribute('data-category');
        tabs.forEach(t => t.classList.remove('menu__tab--active'));
        tab.classList.add('menu__tab--active');
        $.get(API + 'menu/' + cat, drawMenu, 'json');
    };
});

$.get(API + 'static/events', (list) => {
    let html = '';
    list.forEach((ev, i) => {
        const mirror = i === 1;
        html += '<div class="events__card' + (mirror ? ' events__card--left' : '') + '">' +
            '<div class="events__photo" style="background-image: url(images/' + ev.image + ')"></div>' +
            '<div class="events__bar events__bar--' + (mirror ? 'bottom' : 'top') + '"><span>' + ev.title + '</span></div>' +
            '<span class="events__frame"></span>' +
        '</div>';
    });
    $('#eventsGrid').html(html);
}, 'json');

$.get(API + 'auth/check', (r) => {
    if (r.status === 'ok') {
        $('#authLink').html('<a href="#" class="nav-link" id="logoutLink">Logout</a>');
    }
}, 'json');

$(document).on('click', '#logoutLink', function (e) {
    e.preventDefault();
    $.get(API + 'auth/logout', () => location.reload());
});

$('#bookingForm').on('submit', function (e) {
    e.preventDefault();
    $.post(API + 'booking', $(this).serialize(), function (r) {
        alert(r.msg);
        if (r.status == 'ok') $('#bookingForm')[0].reset();
    }, 'json');
});

$('#contactForm').on('submit', function (e) {
    e.preventDefault();
    $.post(API + 'contact', $(this).serialize(), function (r) {
        alert(r.msg);
        if (r.status == 'ok') $('#contactForm')[0].reset();
    }, 'json');
});

$('#registerForm').on('submit', function (e) {
    e.preventDefault();
    if ($(this).find('[name=password]').val() !== $(this).find('[name=password2]').val()) {
        alert('Passwords do not match');
        return;
    }
    $.post(API + 'auth/signup', $(this).serialize(), function (r) {
        alert(r.msg);
        if (r.status == 'ok') $('#authTabs a[href="#signin"]').tab('show');
    }, 'json');
});

$('#loginForm').on('submit', function (e) {
    e.preventDefault();
    $.post(API + 'auth/signin', $(this).serialize(), function (r) {
        if (r.status == 'ok') { location.reload(); } else { alert(r.msg); }
    }, 'json');
});

$('#loginForm .auth__forgot').on('click', function (e) {
    e.preventDefault();
    $('#loginForm').hide();
    $('#forgotForm').show();
});

$('#backToLogin').on('click', function (e) {
    e.preventDefault();
    $('#forgotForm').hide();
    $('#loginForm').show();
});

$('#forgotForm').on('submit', function (e) {
    e.preventDefault();
    $.post(API + 'auth/forgot', $(this).serialize(), function (r) {
        alert(r.msg);
        if (r.status == 'ok') {
            $('#forgotForm').hide();
            $('#loginForm').show();
        }
    }, 'json');
});
