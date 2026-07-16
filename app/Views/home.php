<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hungry People</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tenor+Sans&family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body>

<header class="page-header" id="home">
    <nav class="navbar navbar-expand-lg navbar-dark page-header__nav">
        <div class="container">
            <a href="#home" class="navbar-brand d-lg-none"><img src="images/sign.svg" width="52" alt=""></a>

            <button class="navbar-toggler" data-toggle="collapse" data-target="#nav" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav nav__left">
                    <li class="nav-item"><a href="#home" class="nav-link active">Home</a></li>
                    <li class="nav-item"><a href="#about" class="nav-link">About</a></li>
                    <li class="nav-item"><a href="#team" class="nav-link">Team</a></li>
                    <li class="nav-item"><a href="#booking" class="nav-link">Booking</a></li>
                </ul>

                <a href="#home" class="navbar-brand nav__logo d-none d-lg-block"><img src="images/sign.svg" alt=""></a>

                <ul class="navbar-nav nav__right">
                    <li class="nav-item"><a href="#menu" class="nav-link">Menu</a></li>
                    <li class="nav-item"><a href="#gallery" class="nav-link">Galerie</a></li>
                    <li class="nav-item"><a href="#events" class="nav-link">Events</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
                    <li class="nav-item" id="authLink"><a href="#" class="nav-link" data-toggle="modal" data-target="#authModal">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="hero__inner">
            <a href="#about" class="scroll-down"><i class="fas fa-chevron-down"></i></a>

            <div class="socials">
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>

            <div class="schedule"><span>Mon - Fri: 8PM - 10PM, Sat - Sun: 8PM - 3AM</span></div>

            <p class="hero__sub">Restaurant</p>
            <h1>Hungry People</h1>
            <div class="hero__line"></div>

            <div class="hero__btns">
                <a href="#booking" class="btn btn--gold">Book Table</a>
                <a href="#about" class="btn btn--ghost">Explore</a>
            </div>
        </div>
    </div>
</header>

<section class="about" id="about">
    <div class="container">
        <div class="about__row">
            <div class="about__text">
                <h2 id="aboutTitle"></h2>
                <div class="line"></div>
                <p id="aboutLead"></p>
                <p id="aboutText"></p>
            </div>
            <div class="about__media">
                <div class="about__pic">
                    <img id="aboutPic" src="" alt="" style="width: 100%">
                    <span class="about__frame"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="team" id="team">
    <div class="container">
        <div class="team__row">
            <div class="team__media">
                <div class="team__pic">
                    <img id="teamPic" src="" alt="" style="width: 100%">
                    <span class="team__frame"></span>
                </div>
            </div>
            <div class="team__text">
                <h2 id="teamTitle"></h2>
                <div class="line"></div>
                <p id="teamLead"></p>
                <p id="teamText"></p>
            </div>
        </div>
    </div>
</section>

<section class="booking" id="booking">
    <div class="container">
        <div class="booking__row">
            <div class="booking__text">
                <h2>Book a Table</h2>
                <div class="line"></div>
                <form class="booking__form" id="bookingForm">
                    <div class="row">
                        <div class="col-sm-6 booking__field"><input class="booking__input" type="text" name="name" placeholder="Name" required></div>
                        <div class="col-sm-6 booking__field"><input class="booking__input" type="email" name="email" placeholder="Email" required></div>
                        <div class="col-sm-6 booking__field"><input class="booking__input" type="tel" name="phone" placeholder="Phone"></div>
                        <div class="col-sm-6 booking__field"><input class="booking__input" type="number" name="people" placeholder="People" min="1"></div>
                        <div class="col-sm-6 booking__field"><input class="booking__input" type="date" name="date"></div>
                        <div class="col-sm-6 booking__field"><input class="booking__input" type="time" name="time"></div>
                    </div>
                    <button type="submit" class="btn btn--gold booking__btn">Book Now</button>
                </form>
            </div>
            <div class="booking__media">
                <div class="booking__pic">
                    <img src="images/booking.jpg" alt="" style="width: 100%">
                    <span class="booking__frame"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="specialties" id="specialties">
    <div class="container">
        <p class="specialties__label">Specialties</p>
        <div class="specialties__slider" id="specSlider"></div>
    </div>
</section>

<section class="menu" id="menu">
    <div class="container">
        <h2 class="menu__title">Delicious Menu</h2>
        <div class="line"></div>
        <p class="menu__sub">Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestiae culpa eum nemo eius, dicta soluta.</p>

        <div class="menu__tabs">
            <button class="menu__tab" data-category="pizza">Pizza</button>
            <button class="menu__tab" data-category="beer">Beer</button>
            <button class="menu__tab" data-category="wine">Wine</button>
            <button class="menu__tab" data-category="desert">Desert</button>
            <button class="menu__tab" data-category="soupe">Soupe</button>
            <button class="menu__tab" data-category="drinks">Drinks</button>
            <button class="menu__tab" data-category="pasta">Pasta</button>
        </div>

        <div class="menu__grid" id="menuGrid"></div>
    </div>
</section>

<section class="events" id="events">
    <div class="container">
        <h2 class="events__title">Private Events</h2>
        <div class="line"></div>
        <div class="events__grid" id="eventsGrid"></div>
    </div>
</section>

<section class="gallery" id="gallery">
    <div class="gallery__item"><img src="images/gallery-1.png" alt=""></div>
    <div class="gallery__item"><img src="images/gallery-2.png" alt=""></div>
    <div class="gallery__item"><img src="images/gallery-3.png" alt=""></div>
    <div class="gallery__item"><img src="images/gallery-4.png" alt=""></div>
</section>

<section class="contact" id="contact">
    <div class="container">
        <h2 class="contact__title">Contact</h2>
        <div class="line"></div>
        <p class="contact__sub">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis at velit maximus, molestie est a.</p>
        <form class="contact__form" id="contactForm">
            <div class="row">
                <div class="col-md-4 contact__field"><input class="contact__input" type="text" name="name" placeholder="Name" required></div>
                <div class="col-md-4 contact__field"><input class="contact__input" type="email" name="email" placeholder="Email" required></div>
                <div class="col-md-4 contact__field"><input class="contact__input" type="tel" name="phone" placeholder="Phone"></div>
                <div class="col-12 contact__field"><textarea class="contact__input contact__input--area" name="message" placeholder="Message"></textarea></div>
            </div>
            <button type="submit" class="btn btn--gold contact__btn">Send Message</button>
        </form>
        <div class="contact__info">
            <span><i class="fas fa-map-marker-alt"></i> 5th London Boulevard, U.K.</span>
            <span><i class="fas fa-phone"></i> +40 729 131 637 / +40 726 458 782</span>
            <span><i class="fas fa-envelope"></i> office@hungrypeople.com</span>
        </div>
    </div>
</section>

<footer class="footer" id="map">
    <div class="footer__map"><iframe src="https://yandex.ru/map-widget/v1/?ll=37.617635%2C55.755814&z=15&pt=37.617635,55.755814,pm2rdm" width="100%" height="420" frameborder="0"></iframe></div>
    <div class="footer__bar">&copy; Copyright Hungry People 2019</div>
</footer>

<div class="modal fade" id="authModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content auth">
            <div class="auth__head">
                <ul class="nav nav-tabs" id="authTabs">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#signin">Sign in</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#signup">Sign up</a></li>
                </ul>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <h3 class="auth__title">Login</h3>
                <div class="tab-content">
                    <div class="tab-pane active" id="signin">
                        <form id="loginForm">
                            <input class="auth__input" type="email" name="email" placeholder="Email" required>
                            <input class="auth__input" type="password" name="password" placeholder="Password" required>
                            <div class="auth__row">
                                <a href="#" class="auth__forgot">Forgot Password</a>
                                <button type="submit" class="btn btn--gold">Sign in</button>
                            </div>
                        </form>
                        <form id="forgotForm" style="display:none">
                            <p class="auth__hint">Enter your email and we will send a reset link</p>
                            <input class="auth__input" type="email" name="email" placeholder="Email" required>
                            <div class="auth__row">
                                <a href="#" class="auth__forgot" id="backToLogin">Back</a>
                                <button type="submit" class="btn btn--gold">Send</button>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane" id="signup">
                        <form id="registerForm">
                            <label class="auth__label">Full Name</label>
                            <input class="auth__input" type="text" name="name">
                            <label class="auth__label">Email address</label>
                            <input class="auth__input" type="email" name="email" required>
                            <label class="auth__label">Password</label>
                            <input class="auth__input" type="password" name="password" required>
                            <label class="auth__label">Confirm Password</label>
                            <input class="auth__input" type="password" name="password2" required>
                            <label class="auth__label">Mobile Number</label>
                            <input class="auth__input" type="tel" name="phone">
                            <div class="text-right">
                                <button type="submit" class="btn btn--gold">Sign up</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
