<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en">
<!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Galactic eSports and Gaming HTML5 Template">
    <meta name="author" content="ThemeEaster">

    <title><?= esc($title) ?></title>

    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('template/html/assets/') ?>img/favicon.png">

    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/animate.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/fontawesome.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/line-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/odometer.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/venobox.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/keyframe-animation.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/swiper.min.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/header.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/blog.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/shop.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/elements.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/main.css">
    <link rel="stylesheet" href="<?= base_url('template/html/assets/') ?>css/responsive.css">

</head>

<body>
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->

    <div class="site-preloader">
        <div class="spinner"></div>
    </div>
    <!--site preloader-->

    <header class="header">
        <div class="primary-header">
            <div class="container">
                <div class="primary-header-inner">
                    <div class="header-logo">
                        <a href="<?= site_url('/') ?>">
                            <img class="logo" src="<?= base_url('template/html/assets/') ?>img/logo.png" alt="Logo">
                        </a>
                    </div><!-- /.header-logo -->
                    <div class="header-menu-wrap">
                        <ul class="nav-menu">
                            <li class="active"><a href="<?= site_url('/') ?>">Home</a>
                                <ul>
                                    <li><a href="<?= site_url('/') ?>">Home Default</a></li>
                                    <li><a href="index-2.html">Home eSports</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Tournament</a>
                                <ul>
                                    <li><a href="<?= site_url('tournaments') ?>">Upcoming Matches</a></li>
                                    <li><a href="stream-schedule.html">Stream Schedule</a></li>
                                    <li><a href="match-details.html">Match Details</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Pages</a>
                                <ul>
                                    <li><a href="about.html">About Us</a></li>
                                    <li><a href="our-gamers.html">Our Gamers</a></li>
                                    <li><a href="sponsors.html">Sponsors</a></li>
                                    <li><a href="faq-page.html">Help &amp; Faq's</a></li>
                                    <li><a href="404.html">404 Error</a></li>
                                </ul>
                            </li>
                            <li><a href="shop.html">Shop</a>
                                <ul>
                                    <li><a href="shop.html">Shop Grid</a></li>
                                    <li><a href="shop-details.html">Shop Details</a></li>
                                    <li><a href="cart.html">Add to Cart Page</a></li>
                                    <li><a href="checkout.html">Checkout Page</a></li>
                                </ul>
                            </li>
                            <li><a href="blog-grid.html">Blog</a>
                                <ul>
                                    <li><a href="blog-grid.html">Grid Layout</a></li>
                                    <li><a href="blog-classic.html">Classic Layout</a></li>
                                    <li><a href="blog-details.html">Blog Details</a></li>
                                </ul>
                            </li>
                            <li><a href="<?= site_url('login') ?>">Contact</a></li>
                        </ul>
                    </div><!-- /.header-menu-wrap -->
                    <div class="header-right">
                        <div class="search-icon dl-search-icon"><i class="las la-search"></i></div>
                        <a class="default-btn" href="<?= site_url('login') ?>">เข้าสู่ระบบ</a>
                        <!-- Burger menu -->
                        <div class="mobile-menu-icon">
                            <div class="burger-menu">
                                <div class="line-menu line-half first-line"></div>
                                <div class="line-menu"></div>
                                <div class="line-menu line-half last-line"></div>
                            </div>
                        </div>
                    </div><!-- /.header-right -->
                </div><!-- /.primary-header-one-inner -->
            </div>
        </div><!-- /.primary-header -->
    </header><!-- /.site-header-->

    <div id="popup-search-box">
        <div class="box-inner-wrap d-flex align-items-center">
            <form id="form" action="#" method="get" role="search">
                <input id="popup-search" type="text" name="s" placeholder="Type keywords here...">
                <button id="popup-search-button" type="submit" name="submit"><i class="las la-search"></i></button>
            </form>
        </div>
    </div><!-- /#popup-search-box -->

    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h4>Enjoy The Games</h4>
                <h1>Epic Games Made For<br> True Gamers!</h1>
                <div class="btn-group">
                    <a href="<?= site_url('login') ?>" class="default-btn">เข้าสู่ระบบ</a>
                    <a data-autoplay="true" data-vbtype="video" href="https://www.youtube.com/watch?v=tv7LfFeamsc" class="dl-video-popup play-btn">
                        <svg enable-background="new 0 0 41.999 41.999" version="1.1" viewBox="0 0 41.999 41.999" xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36.068,20.176l-29-20C6.761-0.035,6.363-0.057,6.035,0.114C5.706,0.287,5.5,0.627,5.5,0.999v40  c0,0.372,0.206,0.713,0.535,0.886c0.146,0.076,0.306,0.114,0.465,0.114c0.199,0,0.397-0.06,0.568-0.177l29-20  c0.271-0.187,0.432-0.494,0.432-0.823S36.338,20.363,36.068,20.176z M7.5,39.095V2.904l26.239,18.096L7.5,39.095z">
                            </path>
                        </svg>
                        <div class="ripple"></div>
                    </a>
                </div>
                <div class="hero-element">
                    <img src="<?= base_url('template/html/assets/') ?>img/game-charecters.png" alt="thumb">
                    <div class="shape-wrap">
                        <div class="shape shape-1"></div>
                        <div class="shape shape-2"></div>
                        <div class="shape shape-3"></div>
                        <div class="shape shape-4"></div>
                    </div>
                    <div class="shape-wrap right">
                        <div class="shape shape-1"></div>
                        <div class="shape shape-2"></div>
                        <div class="shape shape-3"></div>
                        <div class="shape shape-4"></div>
                    </div>
                </div><!-- /.hero-element -->
            </div>
        </div>
        <div class="gradiant-border"></div>
    </section>
    <!--/.hero-section  -->

    
    <section class="matches-section padding">
        <div class="container">
            <div class="section-heading mb-40 text-center wow fade-in-bottom" data-wow-delay="200ms">
                <h3>รายการแข่งขัน</h3>
                <h2>ทัวร์นาเมนต์ที่ <span>เปิดรับสมัคร</span></h2>
                <p>เข้าร่วมการแข่งขันและชิงความเป็นหนึ่งในโลกอีสปอร์ต</p>
            </div>
            <ul class="upcoming-matches">
                <?php foreach ($tournaments as $t): ?>
                <li class="matches-list">
                    <div class="participate-team wow fade-in-left" data-wow-delay="200ms">
                        <img src="<?= base_url('template/html/assets/img/team-logo-1.png') ?>" alt="team">
                        <h3><a href="<?= site_url('tournaments/' . $t['Tournament_id']) ?>"><?= esc($t['name']) ?></a></h3>
                        <div class="match-info"><?= esc($t['game_name']) ?> | Level <?= esc($t['level'] ?? 1) ?></div>
                    </div>
                    <div class="match-time">
                        <h3><?= date('H:i', strtotime($t['start_at'])) ?> <span><?= date('d M Y', strtotime($t['start_at'])) ?></span></h3>
                        <ul class="watch-btn">
                            <li><a href="<?= site_url('tournaments/' . $t['Tournament_id']) ?>" class="default-btn" style="padding: 10px 20px; font-size: 14px;">ดูรายละเอียด</a></li>
                        </ul>
                    </div>
                    <div class="participate-team oponent wow fade-in-right" data-wow-delay="200ms">
                        <h3><a href="<?= site_url('tournaments/' . $t['Tournament_id']) ?>"><?= esc($t['competition_type'] === 'team' ? 'ทีม' : 'เดี่ยว') ?></a></h3>
                        <div class="match-info">เปิดรับสมัครถึง <?= date('d M Y', strtotime($t['registration_close_at'])) ?></div>
                        <img src="<?= base_url('template/html/assets/img/team-logo-2.png') ?>" alt="team">
                    </div>
                </li>
                <?php endforeach; ?>
                <?php if (empty($tournaments)): ?>
                <li class="matches-list text-center" style="color: #fff; padding: 20px;">
                    <p>ยังไม่มีรายการแข่งขันที่เปิดรับสมัครในขณะนี้</p>
                </li>
                <?php endif; ?>
            </ul>
            
            <div class="text-center mt-4">
                <a href="<?= site_url('tournaments') ?>" class="default-btn">ดูรายการแข่งขันทั้งหมด</a>
            </div>
        </div>
    </section>


    <section class="watch-live-section padding-bottom">
        <div class="container">
            <div class="section-heading mb-40 text-center wow fade-in-bottom" data-wow-delay="200ms">
                <h3>Watch The Gameplay</h3>
                <h2>Watch Live <span>Streaming</span></h2>
                <p>Our success in creating business solutions is due in large part <br>to our talented and highly
                    committed team.</p>
            </div>
            <div class="carousel-wrap">
                <div class="watch-carousel swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/video-thumb-1.jpg" alt="thumb">
                            <a data-autoplay="true" data-vbtype="video" href="https://www.youtube.com/watch?v=tv7LfFeamsc" class="dl-video-popup play-btn">
                                <svg enable-background="new 0 0 41.999 41.999" version="1.1" viewBox="0 0 41.999 41.999" xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M36.068,20.176l-29-20C6.761-0.035,6.363-0.057,6.035,0.114C5.706,0.287,5.5,0.627,5.5,0.999v40  c0,0.372,0.206,0.713,0.535,0.886c0.146,0.076,0.306,0.114,0.465,0.114c0.199,0,0.397-0.06,0.568-0.177l29-20  c0.271-0.187,0.432-0.494,0.432-0.823S36.338,20.363,36.068,20.176z M7.5,39.095V2.904l26.239,18.096L7.5,39.095z">
                                    </path>
                                </svg>
                                <div class="ripple"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/video-thumb-2.jpg" alt="thumb">
                            <a data-autoplay="true" data-vbtype="video" href="https://www.youtube.com/watch?v=tv7LfFeamsc" class="dl-video-popup play-btn">
                                <svg enable-background="new 0 0 41.999 41.999" version="1.1" viewBox="0 0 41.999 41.999" xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M36.068,20.176l-29-20C6.761-0.035,6.363-0.057,6.035,0.114C5.706,0.287,5.5,0.627,5.5,0.999v40  c0,0.372,0.206,0.713,0.535,0.886c0.146,0.076,0.306,0.114,0.465,0.114c0.199,0,0.397-0.06,0.568-0.177l29-20  c0.271-0.187,0.432-0.494,0.432-0.823S36.338,20.363,36.068,20.176z M7.5,39.095V2.904l26.239,18.096L7.5,39.095z">
                                    </path>
                                </svg>
                                <div class="ripple"></div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/video-thumb-3.jpg" alt="thumb">
                            <a data-autoplay="true" data-vbtype="video" href="https://www.youtube.com/watch?v=tv7LfFeamsc" class="dl-video-popup play-btn">
                                <svg enable-background="new 0 0 41.999 41.999" version="1.1" viewBox="0 0 41.999 41.999" xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M36.068,20.176l-29-20C6.761-0.035,6.363-0.057,6.035,0.114C5.706,0.287,5.5,0.627,5.5,0.999v40  c0,0.372,0.206,0.713,0.535,0.886c0.146,0.076,0.306,0.114,0.465,0.114c0.199,0,0.397-0.06,0.568-0.177l29-20  c0.271-0.187,0.432-0.494,0.432-0.823S36.338,20.363,36.068,20.176z M7.5,39.095V2.904l26.239,18.096L7.5,39.095z">
                                    </path>
                                </svg>
                                <div class="ripple"></div>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Carousel Arrows -->
                <div class="swiper-nav swiper-next"><i class="las la-long-arrow-alt-right"></i></div>
                <div class="swiper-nav swiper-prev"><i class="las la-long-arrow-alt-left"></i></div>
            </div>
        </div>
    </section><!-- /.watch-live-section -->

    <section class="team-section padding-bottom">
        <div class="container">
            <div class="section-heading text-center mb-40 wow fade-in-bottom" data-wow-delay="200ms">
                <h3>Our Gammers</h3>
                <h2>Meet Our <span>Gamers</span></h2>
                <p>Our success in creating business solutions is due in large part <br>to our talented and highly
                    committed team.</p>
            </div>
            <div class="outside-spacing">
                <div class="team-carousel">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="team-item">
                                <div class="team-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/team-1.png" alt="thumb">
                                    <div class="shape-wrap">
                                        <div class="shape shape-1"></div>
                                        <div class="shape shape-2"></div>
                                        <div class="shape shape-3"></div>
                                        <div class="shape shape-4"></div>
                                    </div>
                                </div>
                                <div class="team-content">
                                    <span class="whte-shape"></span>
                                    <h3><a href="#">Brandon Larned</a></h3>
                                    <h4>Overwatch</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-item">
                                <div class="team-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/team-2.png" alt="thumb">
                                    <div class="shape-wrap">
                                        <div class="shape shape-1"></div>
                                        <div class="shape shape-2"></div>
                                        <div class="shape shape-3"></div>
                                        <div class="shape shape-4"></div>
                                    </div>
                                </div>
                                <div class="team-content">
                                    <span class="whte-shape"></span>
                                    <h3><a href="#">Félix Lengyel</a></h3>
                                    <h4>Valorant</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-item">
                                <div class="team-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/team-3.png" alt="thumb">
                                    <div class="shape-wrap">
                                        <div class="shape shape-1"></div>
                                        <div class="shape shape-2"></div>
                                        <div class="shape shape-3"></div>
                                        <div class="shape shape-4"></div>
                                    </div>
                                </div>
                                <div class="team-content">
                                    <span class="whte-shape"></span>
                                    <h3><a href="#">Sasha Hostyn</a></h3>
                                    <h4>StarCraft II</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-item">
                                <div class="team-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/team-4.png" alt="thumb">
                                    <div class="shape-wrap">
                                        <div class="shape shape-1"></div>
                                        <div class="shape shape-2"></div>
                                        <div class="shape shape-3"></div>
                                        <div class="shape shape-4"></div>
                                    </div>
                                </div>
                                <div class="team-content">
                                    <span class="whte-shape"></span>
                                    <h3><a href="#">Zaqueri Black</a></h3>
                                    <h4>Call of Duty</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="team-item">
                                <div class="team-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/team-5.png" alt="thumb">
                                    <div class="shape-wrap">
                                        <div class="shape shape-1"></div>
                                        <div class="shape shape-2"></div>
                                        <div class="shape shape-3"></div>
                                        <div class="shape shape-4"></div>
                                    </div>
                                </div>
                                <div class="team-content">
                                    <span class="whte-shape"></span>
                                    <h3><a href="#">Fredrik Johanson</a></h3>
                                    <h4>Counter Strike</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Carousel Arrows -->
                    <div class="swiper-nav swiper-next"><i class="las la-long-arrow-alt-right"></i></div>
                    <div class="swiper-nav swiper-prev"><i class="las la-long-arrow-alt-left"></i></div>
                </div>
            </div>
        </div>
    </section> <!-- /.team-section -->

    <section class="contact-section padding-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 sm-padding">
                    <div class="section-heading">
                        <h3>Send Us a Mail</h3>
                        <h2>Join Us As a Super Fans and Get all <span>the Benefits</span></h2>
                        <p>Our success in creating business solutions is due in large part <br>to our talented and
                            highly committed team.</p>
                        <a href="<?= site_url('login') ?>" class="default-btn">Join Our Team <span></span></a>
                    </div>
                </div>
                <div class="col-md-6 sm-padding">
                    <div class="contact-form ml-40">
                        <form action="contact.php" method="post" id="ajax_contact" class="form-horizontal">
                            <div class="contact-form-group">
                                <div class="form-field">
                                    <input type="text" id="contact_name" name="contact_name" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="form-field">
                                    <input type="email" id="contact_email" name="contact_email" class="form-control" placeholder="Email" required>
                                </div>
                                <div class="form-field message">
                                    <textarea id="message" name="message" cols="30" rows="4" class="form-control" placeholder="Message" required></textarea>
                                </div>
                                <div class="form-field">
                                    <button id="submit" class="default-btn" type="submit">Send
                                        Massage<span></span></button>
                                </div>
                            </div>
                            <div id="form-messages" class="alert" role="alert"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /.contact-section -->

    <div class="sponsor-section padding-bottom">
        <div class="container">
            <div class="outside-spacing">
                <div class="sponsor-carousel">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/client-1.png" alt="client">
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/client-2.png" alt="client">
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/client-3.png" alt="client">
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/client-4.png" alt="client">
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/client-5.png" alt="client">
                        </div>
                        <div class="swiper-slide">
                            <img src="<?= base_url('template/html/assets/') ?>img/client-6.png" alt="client">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.sponsor-section -->

    <section class="shop-section padding-bottom">
        <div class="container">
            <div class="section-heading mb-40 text-center wow fade-in-bottom" data-wow-delay="200ms">
                <h3>Online Gaming Shop</h3>
                <h2>Explore Our <span>Gears</span></h2>
                <p>Our success in creating business solutions is due in large part <br>to our talented and highly
                    committed team.</p>
            </div>
            <div class="outside-spacing">
                <div class="shop-carousel">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="product-card">
                                <div class="product-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/product-1.png" alt="img">
                                    <a href="#" class="badge in-stock">In Stock</a>
                                    <a href="cart.html" class="default-btn">Add To Cart</a>
                                </div>
                                <div class="product-info">
                                    <div class="product-inner">
                                        <ul class="category">
                                            <li><a href="#">Steering</a></li>
                                        </ul>
                                        <ul class="rating">
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                        </ul>
                                    </div>
                                    <h3><a href="shop-details.html">Steering Wheel</a></h3>
                                    <h4 class="price">$69.00</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="product-card">
                                <div class="product-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/product-2.png" alt="img">
                                    <a href="#" class="badge hot">Hot</a>
                                    <a href="cart.html" class="default-btn">Add To Cart</a>
                                </div>
                                <div class="product-info">
                                    <div class="product-inner">
                                        <ul class="category">
                                            <li><a href="#">Mouse</a></li>
                                        </ul>
                                        <ul class="rating">
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                        </ul>
                                    </div>
                                    <h3><a href="shop-details.html">Fantech Mouse</a></h3>
                                    <h4 class="price">$49.00</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="product-card">
                                <div class="product-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/product-3.png" alt="img">
                                    <a href="#" class="badge sale">-70%</a>
                                    <a href="cart.html" class="default-btn">Add To Cart</a>
                                </div>
                                <div class="product-info">
                                    <div class="product-inner">
                                        <ul class="category">
                                            <li><a href="#">Console</a></li>
                                        </ul>
                                        <ul class="rating">
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                        </ul>
                                    </div>
                                    <h3><a href="shop-details.html">Targus Console</a></h3>
                                    <h4 class="price">$39.00</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="product-card">
                                <div class="product-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/product-4.png" alt="img">
                                    <a href="#" class="badge hot">Hot</a>
                                    <a href="cart.html" class="default-btn">Add To Cart</a>
                                </div>
                                <div class="product-info">
                                    <div class="product-inner">
                                        <ul class="category">
                                            <li><a href="#">Controller</a></li>
                                        </ul>
                                        <ul class="rating">
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                        </ul>
                                    </div>
                                    <h3><a href="shop-details.html">Xbox Controller</a></h3>
                                    <h4 class="price">$19.00</h4>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="product-card">
                                <div class="product-thumb">
                                    <img src="<?= base_url('template/html/assets/') ?>img/product-5.png" alt="img">
                                    <a href="#" class="badge out-stock">Out Of Stock</a>
                                    <a href="cart.html" class="default-btn">Add To Cart</a>
                                </div>
                                <div class="product-info">
                                    <div class="product-inner">
                                        <ul class="category">
                                            <li><a href="#">Chair</a></li>
                                        </ul>
                                        <ul class="rating">
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                            <li><i class="las la-star"></i></li>
                                        </ul>
                                    </div>
                                    <h3><a href="shop-details.html">Ergonomic Chair</a></h3>
                                    <h4 class="price">$39.00</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Carousel Arrows -->
                    <div class="swiper-nav swiper-next"><i class="las la-long-arrow-alt-right"></i></div>
                    <div class="swiper-nav swiper-prev"><i class="las la-long-arrow-alt-left"></i></div>
                </div>
            </div>
        </div>
    </section><!-- /.shop-section -->

    <section class="blog-section">
        <div class="container">
            <div class="section-heading mb-40 text-center wow fade-in-bottom" data-wow-delay="200ms">
                <h3>What's on our mind</h3>
                <h2>News and <span>Headlines</span></h2>
                <p>Our success in creating business solutions is due in large part <br>to our talented and highly
                    committed team.</p>
            </div>
            <div class="row grid-post">
                <div class="col-lg-4 col-md-6 padding-15 wow fade-in-bottom" data-wow-delay="300ms">
                    <div class="post-card">
                        <div class="post-thumb">
                            <img src="<?= base_url('template/html/assets/') ?>img/post-1.jpg" alt="post">
                            <a href="blog-classic.html" class="post-category">Business</a>
                        </div>
                        <div class="post-content-wrap">
                            <ul class="post-meta">
                                <li><i class="las la-calendar"></i>Jan 01 2022</li>
                                <li><i class="las la-user"></i>Elliot Alderson</li>
                            </ul>
                            <div class="post-content">
                                <h3><a href="blog-details.html">How to start initiating an startup in few days.</a></h3>
                                <p>Financial experts support or help you to to find out which way you can raise your
                                    funds more...</p>
                                <a href="blog-details.html" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 padding-15 wow fade-in-bottom" data-wow-delay="400ms">
                    <div class="post-card">
                        <div class="post-thumb">
                            <img src="<?= base_url('template/html/assets/') ?>img/post-2.jpg" alt="post">
                            <a href="blog-classic.html" class="post-category">Startup</a>
                        </div>
                        <div class="post-content-wrap">
                            <ul class="post-meta">
                                <li><i class="las la-calendar"></i>Jan 01 2022</li>
                                <li><i class="las la-user"></i>Elliot Alderson</li>
                            </ul>
                            <div class="post-content">
                                <h3><a href="blog-details.html">Financial experts support help you to find out.</a></h3>
                                <p>Financial experts support or help you to to find out which way you can raise your
                                    funds more...</p>
                                <a href="blog-details.html" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 padding-15 wow fade-in-bottom" data-wow-delay="500ms">
                    <div class="post-card">
                        <div class="post-thumb">
                            <img src="<?= base_url('template/html/assets/') ?>img/post-3.jpg" alt="post">
                            <a href="blog-classic.html" class="post-category">Finance</a>
                        </div>
                        <div class="post-content-wrap">
                            <ul class="post-meta">
                                <li><i class="las la-calendar"></i>Jan 01 2022</li>
                                <li><i class="las la-user"></i>Elliot Alderson</li>
                            </ul>
                            <div class="post-content">
                                <h3><a href="blog-details.html">Innovative business all over the world.</a></h3>
                                <p>Financial experts support or help you to to find out which way you can raise your
                                    funds more...</p>
                                <a href="blog-details.html" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--blog-section-->

    <footer class="footer-section">
        <div class="container">
            <div class="row footer-items">
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="footer-item">
                        <a class="brand" href="<?= site_url('/') ?>"><img src="<?= base_url('template/html/assets/') ?>img/logo.png" alt="logo"></a>
                        <p>Our success in creating business solutions is due in large part to our talented and highly
                            committed team.</p>
                        <ul class="social-list">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="footer-item footer-list">
                        <div class="widget-title">
                            <h3>Usefull Links</h3>
                        </div>
                        <ul class="footer-links">
                            <li><a href="<?= site_url('tournaments') ?>">Tournaments</a></li>
                            <li><a href="faq-page.html">Help Center</a></li>
                            <li><a href="about.html">Privacy and Policy</a></li>
                            <li><a href="about.html">Terms of Use</a></li>
                            <li><a href="<?= site_url('login') ?>">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="footer-item">
                        <div class="widget-title">
                            <h3>Contact Us</h3>
                        </div>
                        <ul class="footer-contact">
                            <li><span>Location:</span>153 Williamson Plaza, Maggieberg, MT 09514</li>
                            <li><span>Join Us:</span>Info@YourGmail24.com</li>
                            <li><span>Phone:</span>+1 (062) 109-9222</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="footer-item subscribe-wrap">
                        <div class="widget-title">
                            <h3>Newsletter Signup</h3>
                        </div>
                        <form action="#" class="subscribe-form">
                            <input class="form-control" type="email" name="email" placeholder="Your Email" required="">
                            <input type="hidden" name="action" value="mailchimpsubscribe">
                            <button class="submit">Subscribe Now</button>
                            <div class="clearfix"></div>
                            <div id="subscribe-result">
                                <div class="subscription-success"></div>
                                <div class="subscription-error"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-wrap">
            <div class="container">
                <p>© <span id="currentYear"></span> ThemeEaster All Rights Reserved.</p>
            </div>
        </div>
        <!--copyright-wrap-->
    </footer>
    <!--footer-section-->

    <div id="scrollup">
        <button id="scroll-top" class="scroll-to-top hover-target"><i class="las la-arrow-up"></i></button>
    </div>
    <!--scrollup-->

    <!--jQuery Lib-->
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/jquary-3.6.0.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/jquery.ajaxchimp.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/bootstrap.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/popper.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/odometer.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/waypoints.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/venobox.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/swiper.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/smooth-scroll.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/vendor/wow.min.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/contact.js"></script>
    <script src="<?= base_url('template/html/assets/') ?>js/main.js"></script>

</body>

</html>
