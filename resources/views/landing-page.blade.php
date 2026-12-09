
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CAAC | Cavaliers Agarwood Agriculture Cooperative</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --caac-green: #06452B;
            --caac-dark: #03351F;
            --caac-leaf: #145C38;
            --caac-gold: #D5A52C;
            --caac-cream: #F7F3E5;
            --caac-muted: #738276;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #253C2B;
            background: white;
        }

        a {
            text-decoration: none;
        }

        /* TOP BAR */

        .top-bar {
            background: var(--caac-green);
            color: white;
            padding: 8px 6%;
            font-size: 12px;
        }

        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-content i {
            margin-right: 6px;
            color: var(--caac-gold);
        }

        .social-links a {
            color: white;
            margin-left: 12px;
        }

        /* NAVBAR */

        .navbar {
            min-height: 75px;
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--caac-green);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border: 2px solid var(--caac-gold);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
        }

        .brand h2 {
            font-size: 23px;
            font-weight: 800;
        }

        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            font-size: 12px;
            font-weight: 600;
            color: #344638;
        }

        .nav-links a:hover {
            color: var(--caac-leaf);
        }

        .nav-links .login-btn {
            background: var(--caac-green);
            color: white;
            padding: 11px 23px;
            border-radius: 25px;
        }

        .nav-links .login-btn:hover {
            background: var(--caac-dark);
        }

        .menu-toggle {
            display: none;
            border: none;
            background: none;
            color: var(--caac-green);
            font-size: 25px;
            cursor: pointer;
        }

        /* HERO BANNER */

        .hero {
            height: 350px;
            background:
                linear-gradient(
                    90deg,
                    rgba(3, 53, 31, 0.75),
                    rgba(3, 53, 31, 0.15)
                ),
                url('../images/caac-hero.jpg');

            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 12%;
            position: relative;
        }

        .hero-content {
            max-width: 480px;
            color: white;
        }

        .hero-content h1 {
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero-content h1 span {
            color: var(--caac-gold);
        }

        .hero-line {
            width: 55px;
            height: 3px;
            background: var(--caac-gold);
            margin-bottom: 17px;
        }

        .hero-content p {
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 23px;
            color: #F1F4EA;
        }

        .read-more {
            display: inline-block;
            border: 1px solid white;
            padding: 9px 22px;
            color: white;
            font-size: 12px;
            transition: 0.3s;
        }

        .read-more:hover {
            background: var(--caac-gold);
            border-color: var(--caac-gold);
            color: var(--caac-dark);
        }

        /* HERO ARROWS */

        .hero-arrows {
            position: absolute;
            right: 8%;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            gap: 4px;
        }

        .hero-arrows button {
            width: 35px;
            height: 35px;
            border: none;
            background: var(--caac-green);
            color: white;
            font-size: 17px;
            cursor: pointer;
        }

        .hero-arrows button:hover {
            background: var(--caac-gold);
            color: var(--caac-dark);
        }

        /* FEATURE CARDS */

        .features-wrapper {
            padding: 0 6%;
            margin-top: -28px;
            position: relative;
            z-index: 5;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            box-shadow: 0 8px 20px rgba(6,69,43,0.12);
        }

        .feature-card {
            padding: 25px 17px;
            text-align: center;
            color: white;
            background: #6BAF3F;
            min-height: 170px;
            transition: 0.3s;
        }

        .feature-card:nth-child(2) {
            background: #78BA4C;
        }

        .feature-card:nth-child(3) {
            background: #83C653;
        }

        .feature-card:nth-child(4) {
            background: #91D360;
        }

        .feature-card:hover {
            filter: brightness(0.94);
        }

        .feature-card i {
            font-size: 30px;
            display: block;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            font-size: 13px;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 11px;
            line-height: 1.6;
            min-height: 52px;
        }

        .feature-card a {
            display: inline-block;
            color: white;
            border: 1px solid rgba(255,255,255,0.7);
            border-radius: 20px;
            padding: 6px 17px;
            font-size: 9px;
            margin-top: 8px;
        }

        .feature-card a:hover {
            background: white;
            color: var(--caac-green);
        }

        /* WHAT WE OFFER */

        .offer-section {
            padding: 65px 8%;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 25px;
            color: #303B32;
            font-weight: 700;
        }

        .title-line {
            width: 45px;
            height: 3px;
            background: var(--caac-gold);
            margin: 12px auto;
        }

        .section-title p {
            color: var(--caac-muted);
            font-size: 13px;
        }

        .offer-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: center;
        }

        .offer-image img {
            width: 100%;
            border-radius: 5px;
        }

        .offer-details h2 {
            font-size: 25px;
            color: var(--caac-green);
            margin-bottom: 15px;
        }

        .offer-details p {
            color: var(--caac-muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .offer-item {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 17px;
        }

        .offer-item i {
            font-size: 23px;
            color: var(--caac-green);
        }

        .offer-item h4 {
            font-size: 14px;
            color: var(--caac-green);
        }

        .offer-item small {
            color: var(--caac-muted);
            font-size: 11px;
        }

        /* ADVOCACY SECTION */

        .advocacy-section {
            background: var(--caac-cream);
            padding: 65px 8%;
        }

        .advocacy-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .advocacy-card {
            background: white;
            padding: 25px;
            border-bottom: 3px solid var(--caac-gold);
        }

        .advocacy-card i {
            font-size: 28px;
            color: var(--caac-green);
        }

        .advocacy-card h3 {
            font-size: 15px;
            color: var(--caac-green);
            margin: 12px 0;
        }

        .advocacy-card p {
            font-size: 12px;
            line-height: 1.7;
            color: var(--caac-muted);
        }

        /* CTA */

        .cta-section {
            background: var(--caac-green);
            padding: 50px 8%;
            text-align: center;
            color: white;
        }

        .cta-section h2 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .cta-section p {
            font-size: 13px;
            margin-bottom: 22px;
            color: #E4EBDD;
        }

        .cta-section a {
            display: inline-block;
            background: var(--caac-gold);
            color: var(--caac-dark);
            padding: 12px 25px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
        }

        /* FOOTER */

        .footer {
            background: var(--caac-dark);
            color: white;
            padding: 35px 8% 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .footer h3 {
            color: var(--caac-gold);
            margin-bottom: 12px;
        }

        .footer p,
        .footer a {
            font-size: 12px;
            line-height: 1.9;
            color: #DCE6DC;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
        }

        .footer a:hover {
            color: var(--caac-gold);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            text-align: center;
            margin-top: 25px;
            padding-top: 18px;
            font-size: 11px;
            color: #C7D2C8;
        }

        /* RESPONSIVE */

        @media(max-width: 768px) {

            .top-content {
                justify-content: center;
            }

            .social-links {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: white;
                padding: 15px 6%;
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .nav-links.show {
                display: flex;
            }

            .hero {
                height: 340px;
                padding: 0 7%;
            }

            .hero-content h1 {
                font-size: 30px;
            }

            .hero-arrows {
                right: 5%;
                top: auto;
                bottom: 15px;
                transform: none;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .offer-content {
                grid-template-columns: 1fr;
            }

            .advocacy-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-content {
                flex-wrap: wrap;
            }
        }

        @media(max-width: 480px) {

            .brand h2 {
                font-size: 19px;
            }

            .brand small {
                font-size: 7px;
            }

            .feature-card {
                padding: 20px 10px;
            }

            .advocacy-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                flex-direction: column;
            }
        }

    </style>
</head>

<body>

    {{-- TOP BAR --}}

    <div class="top-bar">
        <div class="top-content">

            <div>
                <i class="bi bi-tree"></i>
                PEOPLE • TREES • FOOD • A BRIGHTER TOMORROW
            </div>

            <div class="social-links">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-envelope"></i></a>
            </div>

        </div>
    </div>


    {{-- NAVIGATION --}}

    <nav class="navbar">

        <a href="#home" class="brand">

            <div class="brand-icon">
                <i class="bi bi-tree-fill"></i>
            </div>

            <div>
                <h2>CAAC</h2>
                <small>CAVALIERS AGARWOOD AGRICULTURE COOPERATIVE</small>
            </div>

        </a>

        <button class="menu-toggle" onclick="toggleMenu()">
            <i class="bi bi-list"></i>
        </button>

        <div class="nav-links" id="navLinks">

            <a href="#home">HOME</a>
            <a href="#about">ABOUT</a>
            <a href="#what-we-do">WHAT WE DO</a>
            <a href="#advocacy">ADVOCACY</a>
            <a href="#contact">CONTACT</a>

            <a href="{{ url('/login') }}" class="login-btn">
                LOGIN
            </a>

        </div>

    </nav>


    {{-- HERO BANNER --}}

    <section class="hero" id="home">

        <div class="hero-content">

            <h1>
                Growing a Better
                <span>Tomorrow</span>
            </h1>

            <div class="hero-line"></div>

            <p>
                Poverty is just a mask. Behind every Filipino
                is greater potential. Through agriculture,
                opportunities, and cooperation, we can build
                a brighter future together.
            </p>

            <a href="#about" class="read-more">
                Read More
            </a>

        </div>

        <div class="hero-arrows">

            <button onclick="changeSlide(-1)">
                <i class="bi bi-chevron-left"></i>
            </button>

            <button onclick="changeSlide(1)">
                <i class="bi bi-chevron-right"></i>
            </button>

        </div>

    </section>


    {{-- FEATURE CARDS --}}

    <section class="features-wrapper">

        <div class="features">

            <div class="feature-card">

                <i class="bi bi-people"></i>

                <h3>EMPOWER PEOPLE</h3>

                <p>
                    Developing skills, talents, and
                    opportunities for every Filipino.
                </p>

                <a href="#what-we-do">READ MORE</a>

            </div>

            <div class="feature-card">

                <i class="bi bi-tree"></i>

                <h3>GROW TREES</h3>

                <p>
                    Supporting agarwood agriculture
                    and sustainable tree growing.
                </p>

                <a href="#what-we-do">READ MORE</a>

            </div>

            <div class="feature-card">

                <i class="bi bi-basket"></i>

                <h3>PRODUCE FOOD</h3>

                <p>
                    Promoting agricultural development
                    and sustainable food production.
                </p>

                <a href="#what-we-do">READ MORE</a>

            </div>

            <div class="feature-card">

                <i class="bi bi-graph-up-arrow"></i>

                <h3>BUILD PROSPERITY</h3>

                <p>
                    Creating opportunities for a
                    better and brighter tomorrow.
                </p>

                <a href="#what-we-do">READ MORE</a>

            </div>

        </div>

    </section>


    {{-- WHAT WE OFFER --}}

    <section class="offer-section" id="about">

        <div class="section-title">

            <h2>WHAT WE OFFER</h2>

            <div class="title-line"></div>

            <p>
                Building opportunities through agriculture,
                education, and community development.
            </p>

        </div>

        <div class="offer-content">

            <div class="offer-image">

                <img
                    src="{{ asset('images/caac-campaign.webp') }}"
                    alt="CAAC Advocacy Campaign">

            </div>

            <div class="offer-details" id="what-we-do">

                <h2>
                    Together We Grow.
                    Together We Prosper.
                </h2>

                <p>
                    Cavaliers Agarwood Agriculture Cooperative
                    believes that poverty is not permanent.
                    Every Filipino has the potential to achieve
                    a better life through opportunities,
                    training, agriculture, and cooperation.
                </p>

                <div class="offer-item">

                    <i class="bi bi-tree"></i>

                    <div>
                        <h4>Agricultural Development</h4>
                        <small>
                            Promoting sustainable agriculture and tree growing.
                        </small>
                    </div>

                </div>

                <div class="offer-item">

                    <i class="bi bi-mortarboard"></i>

                    <div>
                        <h4>Training and Education</h4>
                        <small>
                            Developing knowledge and individual capabilities.
                        </small>
                    </div>

                </div>

                <div class="offer-item">

                    <i class="bi bi-people"></i>

                    <div>
                        <h4>Community Development</h4>
                        <small>
                            Strengthening communities through cooperation.
                        </small>
                    </div>

                </div>

                <div class="offer-item">

                    <i class="bi bi-graph-up-arrow"></i>

                    <div>
                        <h4>Economic Opportunities</h4>
                        <small>
                            Expanding opportunities for sustainable prosperity.
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- ADVOCACY --}}

    <section class="advocacy-section" id="advocacy">

        <div class="section-title">

            <h2>OUR ADVOCACY</h2>

            <div class="title-line"></div>

            <p>
                Poverty may be the condition today,
                but it does not have to be the destiny tomorrow.
            </p>

        </div>

        <div class="advocacy-grid">

            <div class="advocacy-card">

                <i class="bi bi-link-45deg"></i>

                <h3>Poverty Is Not Permanent</h3>

                <p>
                    It is a condition that can be changed.
                </p>

            </div>

            <div class="advocacy-card">

                <i class="bi bi-person-check"></i>

                <h3>Every Filipino Has Potential</h3>

                <p>
                    Poverty may hide skills, talents,
                    determination, and dreams.
                </p>

            </div>

            <div class="advocacy-card">

                <i class="bi bi-flower1"></i>

                <h3>Opportunity Creates Growth</h3>

                <p>
                    Agriculture, training, technology,
                    and investment can create opportunities.
                </p>

            </div>

            <div class="advocacy-card">

                <i class="bi bi-people-fill"></i>

                <h3>Collective Action</h3>

                <p>
                    Working together creates greater
                    opportunities for everyone.
                </p>

            </div>

            <div class="advocacy-card">

                <i class="bi bi-bar-chart-line"></i>

                <h3>Transformation Is Possible</h3>

                <p>
                    A better and more prosperous future
                    is possible through cooperation.
                </p>

            </div>

            <div class="advocacy-card">

                <i class="bi bi-globe-asia-australia"></i>

                <h3>A Brighter Tomorrow</h3>

                <p>
                    Together for a prosperous,
                    sustainable, and brighter Philippines.
                </p>

            </div>

        </div>

    </section>


    {{-- CALL TO ACTION --}}

    <section class="cta-section">

        <h2>Be Part of CAAC</h2>

        <p>
            Together We Grow. Together We Prosper.
            Join us in building a brighter tomorrow.
        </p>

        <a href="{{ route('registration') }}">
            BECOME A MEMBER
        </a>

    </section>


    {{-- FOOTER --}}

    <footer class="footer" id="contact">

        <div class="footer-content">

            <div>
                <h3>CAAC</h3>

                <p>
                    Cavaliers Agarwood Agriculture Cooperative
                </p>

                <p>
                    PEOPLE • TREES • FOOD • A BRIGHTER TOMORROW
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>

                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#what-we-do">What We Do</a>
                    <a href="#advocacy">Advocacy</a>
                </div>
            </div>

            <div>
                <h3>Account</h3>

                <div class="footer-links">
                    <a href="{{ url('/login') }}">Login</a>
                    <a href="{{ route('registration') }}">Register</a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">

            &copy; {{ date('Y') }}
            Cavaliers Agarwood Agriculture Cooperative.

            All Rights Reserved.

            <br><br>

            Together We Grow. Together We Prosper.

        </div>

    </footer>


    {{-- JAVASCRIPT --}}

    <script>

        function toggleMenu() {

            document.getElementById('navLinks')
                .classList.toggle('show');

        }

        // Hero banner slides

        const slides = [
            {
                title: 'Growing a Better',
                highlight: 'Tomorrow',
                description: 'Poverty is just a mask. Behind every Filipino is greater potential. Through agriculture, opportunities, and cooperation, we can build a brighter future together.'
            },
            {
                title: 'Agriculture',
                highlight: 'Transforms Lives',
                description: 'Through sustainable agriculture, training, and investment, we can create opportunities and strengthen our communities.'
            },
            {
                title: 'Together We Grow.',
                highlight: 'Together We Prosper.',
                description: 'As a cooperative, we bring people together to achieve shared goals and build a prosperous future.'
            }
        ];

        let currentSlide = 0;

        function changeSlide(direction) {

            currentSlide =
                (currentSlide + direction + slides.length)
                % slides.length;

            const slide = slides[currentSlide];

            document.querySelector('.hero-content h1').innerHTML =
                slide.title + ' <span>' + slide.highlight + '</span>';

            document.querySelector('.hero-content p').textContent =
                slide.description;

        }

        document.querySelectorAll('#navLinks a').forEach(link => {

            link.addEventListener('click', () => {

                document.getElementById('navLinks')
                    .classList.remove('show');

            });

        });

    </script>

</body>
</html>
