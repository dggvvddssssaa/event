<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<!-- Mirrored from modinatheme.com/html/evantbiz-html/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 05:49:54 GMT -->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="modinatheme">
    <meta name="description" content="Evantbiz - Conference & Events HTML Template">
    <!-- ======== Page title ============ -->
    <title>Evantbiz - Conference & Events HTML Template</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false, // Dòng này sẽ tắt việc reset style mặc định
            }
        }
    </script>
    <!--<< Favicon >>-->
    <link rel="shortcut icon" href="assets/img/favicon.svg">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!--<< Font Awesome.css >>-->
    <link rel="stylesheet" href="assets/css/font-awesome.css">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <!--<< Odometer.css >>-->
    <link rel="stylesheet" href="assets/css/odometer.css">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!--<< DatePicker.css >>-->
    <link rel="stylesheet" href="assets/css/datepickerboot.css">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="assets/css/main.css">
    <!--<< Style.css >>-->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="TRUONG" class="letters-loading">
                    TRUONG
                </span>
                <span data-text-preloader="THANH" class="letters-loading">
                    THANH
                </span>
                <span data-text-preloader="EVENT" class="letters-loading">
                    EVENT
                </span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back To Top start -->
    <button id="back-top" class="back-to-top">
        <i class="fas fa-long-arrow-up"></i>
    </button>


    <!-- Header Section Start -->
    <!-- <header id="header-sticky" class="header-section header-1 header-2">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="header-left">
                        <a href="index.html" class="header-logo-21">
                            <img src="assets/img/logo/black-logo.svg" alt="logo-img">
                        </a>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        <div class="mean__menu-wrapper">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul>
                                        <li class="has-dropdown menu-thumb">
                                            <a href="index.html">
                                                Home
                                                <i class="fas fa-chevron-down"></i>
                                            </a>
                                            <ul class="submenu has-homemenu">
                                                <li>
                                                    <div class="homemenu-items">
                                                        <div class="row gx-4 row-cols-2 row-cols-md-2 row-cols-xl-4">
                                                            <div class="col homemenu">
                                                                <div class="homemenu-thumb">
                                                                    <img src="assets/img/header/home-1.jpg" alt="img">
                                                                    <div class="demo-button">
                                                                        <a href="index.html" class="theme-btn">
                                                                            Demo Page
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="homemenu-content text-center">
                                                                    <h4 class="homemenu-title">
                                                                        <a href="index.html">
                                                                            Home 01
                                                                        </a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                            <div class="col homemenu">
                                                                <div class="homemenu-thumb mb-15">
                                                                    <img src="assets/img/header/home-2.jpg" alt="img">
                                                                    <div class="demo-button">
                                                                        <a href="index-2.html" class="theme-btn">
                                                                            Demo Page
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="homemenu-content text-center">
                                                                    <h4 class="homemenu-title">
                                                                        <a href="index-2.html">
                                                                            Home 02
                                                                        </a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                            <div class="col homemenu">
                                                                <div class="homemenu-thumb mb-15">
                                                                    <img src="assets/img/header/home-3.jpg" alt="img">
                                                                    <div class="demo-button">
                                                                        <a href="index-3.html" class="theme-btn">
                                                                            Demo Page
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="homemenu-content text-center">
                                                                    <h4 class="homemenu-title">
                                                                        <a href="index-3.html">
                                                                            Home 03
                                                                        </a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                            <div class="col homemenu">
                                                                <div class="homemenu-thumb mb-15">
                                                                    <img src="assets/img/header/home-4.jpg" alt="img">
                                                                    <div class="demo-button">
                                                                        <a href="index-4.html" class="theme-btn">
                                                                            Demo Page
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="homemenu-content text-center">
                                                                    <h4 class="homemenu-title">
                                                                        <a href="index-4.html">
                                                                            Home 04
                                                                        </a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="has-dropdown active d-xl-none">
                                            <a href="index.html" class="border-none">
                                                Home
                                            </a>
                                            <ul class="submenu">
                                                <li><a href="index.html">Home 01</a></li>
                                                <li><a href="index-2.html">Home 02</a></li>
                                                <li><a href="index-3.html">Home 03</a></li>
                                                <li><a href="index-4.html">Home 04</a></li>
                                            </ul>
                                        </li>
                                        <li class="has-dropdown">
                                            <a href="news-details.html">
                                                Pages
                                                <i class="fas fa-chevron-down"></i>
                                            </a>
                                            <ul class="submenu">
                                                <li>
                                                    <a href="about.html">About Us</a>
                                                </li>
                                                <li><a href="event-gallery.html">EVENT GALLERY</a></li>
                                                <li><a href="sponsor.html">OUR SPONSORS</a></li>
                                                <li><a href="event-venue.html">EVENT VENUE</a></li>
                                                <li><a href="pricing.html">Pricing Plan</a></li>
                                                <li><a href="faq.html">Our Faq</a></li>
                                                <li><a href="404.html">404 Error</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="speakar-details.html">
                                                Speakers
                                                <i class="fas fa-chevron-down"></i>
                                            </a>
                                            <ul class="submenu">
                                                <li><a href="speakar.html">Speaker</a></li>
                                                <li><a href="speakar-details.html">Speaker Details</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="schedule.html">
                                                schedule
                                            </a>
                                        </li>
                                        <li>
                                            <a href="news.html">
                                                Blog
                                                <i class="fas fa-chevron-down"></i>
                                            </a>
                                            <ul class="submenu">
                                                <li><a href="news.html">Blog</a></li>
                                                <li><a href="news-details.html">Blog Details</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="contact.html">
                                                Contact Us
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <a href="contact.html" class="theme-btn style-2">Join Forum <i class="fas fa-long-arrow-right"></i></a>
                        <div class="header-search">
                            <button class="d-flex align-items-center search-toggle"><i class="far fa-search"></i></button>
                        </div>
                        <div class="header__hamburger d-xl-block my-auto">
                            <div class="sidebar__toggle">
                                <i class="fal fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header> -->
    <?php include './include/header.php'; ?>
    <!-- header Search Section Start -->
    <!-- <div class="header-search-bar d-flex align-items-center">
        <button class="search-close">×</button>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="search-bar">
                        <div class="contact-form-box contact-search-form-box">
                            <form action="#">
                                <input type="email" placeholder="Search here...">
                                <button type="submit"><i class="far fa-search"></i></button>
                            </form>
                            <p>Type above and press Enter to search. Press Close to cancel.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Hero Section Start -->
    <section class="hero-section hero-2 fix bg-cover" style="background-image: url(assets/img/hero/hero-bg-2.jpg);">
        <div class="container-fluid">
            <a href="contact.html" class="circle-box wow fadeInUp" data-wow-delay=".5s">
                <span>
                    <span class="icon">
                        <i class="fas fa-long-arrow-right"></i>
                    </span>
                    Get a Demo
                </span>
            </a>
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <div class="hero-content">
                        <span class="wow fadeInUp" data-wow-delay=".3s">HỘI NGHỊ & HỘI THẢO</span>
                        <h1 class="wow fadeInUp" data-wow-delay=".5s">
                            Tổ chức hội nghị chuyên nghiệp
                        </h1>
                        <ul class="hero-meta wow fadeInUp" data-wow-delay=".3s">
                            <li>
                                <i class="flaticon-calendar"></i>
                                23-25 APR 2025
                            </li>
                            <li>
                                <i class="flaticon-placeholder"></i>
                                5th Street, 21st Floor, NY, USa
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-image">
                        <img src="assets/img/hero/hero-image.png" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- business-conference Section Start -->
    <section class="business-conference-section section-padding fix">
        <div class="shape-1 float-bob-y">
            <img src="assets/img/event/star.png" alt="img">
        </div>
        <div class="shape-2 float-bob-x">
            <img src="assets/img/event/cross.png" alt="img">
        </div>
        <div class="shape-3 float-bob-y">
            <img src="assets/img/event/line.png" alt="img">
        </div>
        <div class="container">
            <div class="business-conference-wrapper">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="business-conference-item">
                            <div class="section-title text-center">
                                <h2 class="text-anim">
                                    GIẢI PHÁP CÔNG NGHỆ & QUẢN LÝ SỰ KIỆN TOÀN DIỆN 2025
                                </h2>
                            </div>
                            <p class="wow fadeInUp" data-wow-delay=".5s">
                                Chào mừng đến với Trường Thành Event – Đơn vị tiên phong cung cấp giải pháp công nghệ sự kiện tối ưu. Chúng tôi mang đến hệ thống Check-in QR Code, Face ID, Minigame và phần mềm quản lý khách mời chuyên nghiệp, giúp doanh nghiệp nâng tầm trải nghiệm sự kiện và vận hành hiệu quả.
                            </p>
                            <div class="event-button">
                                <a href="sponsor.html" class="theme-btn style-2 wow fadeInUp" data-wow-delay=".3s">Đăng Ký Tư Vấn<i class="fas fa-long-arrow-right"></i></a>
                                <a href="contact.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">Xem Giải Pháp<i class="fas fa-long-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="counter-wrapper">
                <div class="counter-item wow fadeInUp" data-wow-delay=".3s">
                    <div class="icon">
                        <i class="flaticon-hand"></i>
                    </div>
                    <div class="content">
                        <h2><span class="odometer" data-count="930">00</span>+</h2>
                        <p>
                            KHÁCH HÀNG TIN DÙNG
                        </p>
                    </div>
                </div>
                <div class="counter-item wow fadeInUp" data-wow-delay=".5s">
                    <div class="icon bg-2">
                        <i class="flaticon-servers"></i>
                    </div>
                    <div class="content">
                        <h2><span class="odometer" data-count="80">00</span>+</h2>
                        <p>
                            SỰ KIỆN ĐÃ TRIỂN KHAI
                        </p>
                    </div>
                </div>
                <div class="counter-item wow fadeInUp" data-wow-delay=".7s">
                    <div class="icon bg-3">
                        <i class="flaticon-event"></i>
                    </div>
                    <div class="content">
                        <h2><span class="odometer" data-count="10">00</span>+</h2>
                        <p>
                            NĂM KINH NGHIỆM
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vedio-bg Section Start -->
    <div class="vedio-bg-section-2 fix">
        <div class="container-fluid">
            <div class="vedio-wrapper-2 image-pllx fix bg-cover" style="background-image: url(assets/img/cta/video-bg-2.jpg);">
                <div class="video">
                    <a href="https://www.youtube.com/watch?v=cRXm1p-CNyk" class="video-btn ripple video-popup">
                        <i class="fas fa-play"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Event-shedule Section Start -->
    <section class="event-shedule-section-2 fix section-padding py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="section-title text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Tính năng vượt trội cho hội nghị</h2>
                <p class="text-gray-500 mt-2">Giải pháp toàn diện cho sự kiện của bạn</p>
            </div>

            <div class="event-shedule-wrapper-2">
                <div class="tab-content">
                    <div id="thumb1" class="tab-pane fade show active">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">

                            <div class="group bg-[#F0F4FF] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full wow fadeInUp" data-wow-delay=".2s">
                                <div class="relative h-64 w-full overflow-hidden">
                                    <img src="assets/img/event/event-13.jpg" alt="img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 bg-[#90F4C3] text-gray-800 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                                        Quản lý khách mời
                                    </span>
                                </div>
                                <div class="p-8 flex-1 flex flex-col">
                                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="schedule.html">Hệ thống đăng ký & RSVP</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-6">Hệ thống đăng ký online, gửi thiệp mời tự động và theo dõi RSVP real-time.</p>

                                    <div class="mt-auto pt-6 border-t border-gray-200/60">
                                        <ul class="space-y-2">
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Đăng ký online dễ dàng
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Gửi thiệp mời tự động
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Theo dõi RSVP real-time
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Phân loại khách VIP
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="group bg-[#F0F4FF] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full wow fadeInUp" data-wow-delay=".3s">
                                <div class="relative h-64 w-full overflow-hidden">
                                    <img src="assets/img/How-to-create-the-ideal-B2B-Event-Dashboard_.jpg" alt="img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 bg-[#90F4C3] text-gray-800 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                                        Quản lý chương trình
                                    </span>
                                </div>
                                <div class="p-8 flex-1 flex flex-col">
                                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="schedule.html">Quản lý nội dung & Diễn giả</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-6">Lên lịch diễn giả, quản lý nội dung và điều phối thời gian chuyên nghiệp.</p>

                                    <div class="mt-auto pt-6 border-t border-gray-200/60">
                                        <ul class="space-y-2">
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Lịch trình chi tiết
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Quản lý diễn giả
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Điều phối thời gian
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Thông báo tự động
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="group bg-[#F0F4FF] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full wow fadeInUp" data-wow-delay=".4s">
                                <div class="relative h-64 w-full overflow-hidden">
                                    <img src="assets/img/66e8419308a8ff936a063b87_AD_4nXfhMYzHAChks-KiqnjJSRvYrglDqfWkjLVNk-LNbW4sgOCDmIC6d4aw_sFCmI7JXQ_TNwGfLqdcsk-iKEEqWCU6BV4aeSGnANTmCNEjRvR-t4nByMMmio5OaydFtKQnXvbQ7UYwDBkCyr-UDk5dfJuCNR0e.jpeg" alt="img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 bg-[#90F4C3] text-gray-800 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                                        Check-in thông minh
                                    </span>
                                </div>
                                <div class="p-8 flex-1 flex flex-col">
                                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="schedule.html">Quét QR & In thẻ tự động</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-6">Quét QR code nhanh chóng, in thẻ đeo tự động và thống kê real-time.</p>

                                    <div class="mt-auto pt-6 border-t border-gray-200/60">
                                        <ul class="space-y-2">
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Quét QR code nhanh
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Check in bằng khuôn mặt
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> In thẻ đeo tự động
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Kiểm soát an ninh
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="group bg-[#F0F4FF] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full wow fadeInUp" data-wow-delay=".5s">
                                <div class="relative h-64 w-full overflow-hidden">
                                    <img src="assets/img/event_data_dashboard.png" alt="img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 bg-[#90F4C3] text-gray-800 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                                        Phát trực tiếp
                                    </span>
                                </div>
                                <div class="p-8 flex-1 flex flex-col">
                                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="schedule.html">Livestream & Tương tác</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-6">Livestream chất lượng cao, tương tác với khán giả online và lưu trữ video.</p>

                                    <div class="mt-auto pt-6 border-t border-gray-200/60">
                                        <ul class="space-y-2">
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Livestream HD
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Tương tác online
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Lưu trữ video
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Chia sẻ đa nền tảng
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="group bg-[#F0F4FF] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full wow fadeInUp" data-wow-delay=".6s">
                                <div class="relative h-64 w-full overflow-hidden">
                                    <img src="assets/img/Event-Management-Dashboard-Illustration-1.webp" alt="img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 bg-[#90F4C3] text-gray-800 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                                        Báo cáo thống kê
                                    </span>
                                </div>
                                <div class="p-8 flex-1 flex flex-col">
                                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="schedule.html">Phân tích dữ liệu & ROI</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-6">Phân tích dữ liệu chi tiết, đánh giá hiệu quả và báo cáo sau sự kiện.</p>

                                    <div class="mt-auto pt-6 border-t border-gray-200/60">
                                        <ul class="space-y-2">
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Thống kê tham dự
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Phân tích engagement
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Báo cáo chi tiết
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> ROI measurement
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="group bg-[#F0F4FF] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full wow fadeInUp" data-wow-delay=".7s">
                                <div class="relative h-64 w-full overflow-hidden">
                                    <img src="assets/img/ho-tro-duoc-su-dung-trong-nhieu-truong-hop-ngu-canh-khac-nhau.png" alt="img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 bg-[#90F4C3] text-gray-800 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                                        Hỗ trợ 24/7
                                    </span>
                                </div>
                                <div class="p-8 flex-1 flex flex-col">
                                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="schedule.html">Đội ngũ kỹ thuật hỗ trợ</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-6">Đội ngũ kỹ thuật hỗ trợ suốt quá trình sự kiện, đảm bảo mọi thứ diễn ra suôn sẻ.</p>

                                    <div class="mt-auto pt-6 border-t border-gray-200/60">
                                        <ul class="space-y-2">
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Hỗ trợ kỹ thuật
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Giám sát real-time
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Xử lý sự cố nhanh
                                            </li>
                                            <li class="flex items-center gap-3 text-gray-700 font-medium text-sm">
                                                <i class="fas fa-check-circle text-green-500"></i> Backup system
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ferature-conference Section Start -->
    <section class="ferature-conference-section section-padding pt-0 fix">
        <div class="container">
            <div class="feature-conference-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="feature-conference-content">
                            <div class="section-title">
                                <h2 class="text-anim">
                                    TRƯỜNG THÀNH EVENT - ĐƠN VỊ TỔ CHỨC SỰ KIỆN CHUYÊN NGHIỆP UY TÍN
                                </h2>
                                <p class="mt-4 mt-mb-0 wow fadeInUp" data-wow-delay=".5s">
                                    Chào mừng đến với Trường Thành Event, đối tác tin cậy cho mọi sự kiện của bạn. Chúng tôi cung cấp dịch vụ tổ chức sự kiện trọn gói, chuyên nghiệp từ ý tưởng đến triển khai, đảm bảo thành công vượt trội và để lại ấn tượng sâu sắc.
                                </p>
                            </div>
                            <div class="coming-soon-timer mb-0">
                                <div class="timer-content wow fadeInUp" data-wow-delay=".2s">
                                    <h3 id="day">00</h3>
                                    <p>Days</p>
                                </div>
                                <div class="timer-content style-2 wow fadeInUp" data-wow-delay=".4s">
                                    <h3 id="hour">00</h3>
                                    <p>Hours</p>
                                </div>
                                <div class="timer-content style-3 wow fadeInUp" data-wow-delay=".6s">
                                    <h3 id="min">00</h3>
                                    <p>Minutes</p>
                                </div>
                                <div class="timer-content style-4 wow fadeInUp" data-wow-delay=".8s">
                                    <h3 id="sec">00</h3>
                                    <p>Seconds</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="feature-conference-image">
                            <img src="assets/img/feature/02.jpg" alt="img" class="wow img-custom-anim-right">
                            <div class="feature-conference-image-2 wow img-custom-anim-left">
                                <img src="assets/img/feature/01.jpg" alt="img">
                            </div>
                            <a href="contact.html" class="circle-box">
                                <span>
                                    <span class="icon">
                                        <i class="fas fa-long-arrow-right"></i>
                                    </span>
                                    Tư Vấn Ngay
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gradient-to-br from-[#F8FAFC] to-[#E2E8F0]" style="background-image: url(assets/img/speakar/speakar-bg.jpg);">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 wow fadeInUp">
                <h2 class="text-4xl text-white font-bold text-[#1A1A1A] mb-4">Quy trình tổ chức hội nghị</h2>
                <p class="text-xl text-white max-w-3xl mx-auto">Quy trình 4 bước được tối ưu hóa để đảm bảo hội nghị diễn ra thành công hoàn hảo</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 wow fadeInUp">
                <div class="relative">
                    <div class="hidden lg:block absolute top-16 left-full w-8 h-0.5 bg-gradient-to-r from-gray-300 to-gray-200 z-0"></div>
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 relative z-10">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-[#FF6B6B] to-[#FF8E8E] rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ri-lightbulb-line text-white text-2xl"></i>
                            </div>
                            <div class="text-3xl font-bold text-gray-300 mb-2">1</div>
                            <h3 class="text-xl text-[#1A1A1A] mb-3">Lên kế hoạch</h3>
                            <p class="text-[#666666] text-sm">Tư vấn và thiết kế kế hoạch chi tiết cho hội nghị</p>
                        </div>
                        <ul class="space-y-2">
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Xác định mục tiêu sự kiện</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Lên kế hoạch chi tiết</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Thiết kế chương trình</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Chuẩn bị nội dung</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="relative">
                    <div class="hidden lg:block absolute top-16 left-full w-8 h-0.5 bg-gradient-to-r from-gray-300 to-gray-200 z-0"></div>
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 relative z-10">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-[#4ECDC4] to-[#44A08D] rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ri-settings-line text-white text-2xl"></i>
                            </div>
                            <div class="text-3xl font-bold text-gray-300 mb-2">2</div>
                            <h3 class="text-xl text-[#1A1A1A] mb-3">Chuẩn bị</h3>
                            <p class="text-[#666666] text-sm">Thiết lập hệ thống và chuẩn bị mọi thứ cần thiết</p>
                        </div>
                        <ul class="space-y-2">
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Thiết lập hệ thống</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Chuẩn bị thiết bị</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Test kỹ thuật</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Đào tạo nhân viên</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="relative">
                    <div class="hidden lg:block absolute top-16 left-full w-8 h-0.5 bg-gradient-to-r from-gray-300 to-gray-200 z-0"></div>
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 relative z-10">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-[#667eea] to-[#764ba2] rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ri-play-line text-white text-2xl"></i>
                            </div>
                            <div class="text-3xl font-bold text-gray-300 mb-2">3</div>
                            <h3 class="text-xl text-[#1A1A1A] mb-3">Thực hiện</h3>
                            <p class="text-[#666666] text-sm">Vận hành sự kiện với sự giám sát chặt chẽ</p>
                        </div>
                        <ul class="space-y-2">
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Check-in khách mời</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Điều phối chương trình</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Hỗ trợ kỹ thuật</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Giám sát real-time</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="relative">
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 relative z-10">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-[#f093fb] to-[#f5576c] rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ri-bar-chart-line text-white text-2xl"></i>
                            </div>
                            <div class="text-3xl font-bold text-gray-300 mb-2">4</div>
                            <h3 class="text-xl text-[#1A1A1A] mb-3">Đánh giá</h3>
                            <p class="text-[#666666] text-sm">Phân tích kết quả và báo cáo chi tiết</p>
                        </div>
                        <ul class="space-y-2">
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Thu thập feedback</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Phân tích dữ liệu</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Báo cáo kết quả</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-[#AF49E5] rounded-full flex-shrink-0"></div>
                                <span class="text-sm text-[#666666]">Đề xuất cải thiện</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="text-center mt-12 wow fadeInUp ">
                <div class="bg-white p-8 rounded-2xl shadow-lg max-w-2xl mx-auto">
                    <h3 class="text-2xl text-[#1A1A1A] mb-4">Cam kết chất lượng</h3>
                    <p class="text-[#666666] mb-6">Chúng tôi cam kết mang đến trải nghiệm hội nghị hoàn hảo với sự hỗ trợ chuyên nghiệp từ khâu lên kế hoạch đến thực hiện và đánh giá kết quả.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button class="bg-[#AF49E5] text-white px-6 py-3 rounded-full font-medium hover:bg-[#4624AF] transition-colors whitespace-nowrap cursor-pointer">Tư vấn miễn phí</button>
                        <button class="border border-[#0066FF] text-[#AF49E5] px-6 py-3 rounded-full font-medium hover:bg-[#AF49E5] hover:text-white transition-colors whitespace-nowrap cursor-pointer">Xem case study</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Marquee Section Start -->
    <div class="marquee-section section-padding marque-bg">
        <div class="mycustom-marque">
            <div class="scrolling-wrap style-2">
                <div class="comm">
                    <div></div>
                    <div class="cmn-textslide"><img src="assets/img/marque/01.png" alt="img"> TRUONG</div>
                    <div class="cmn-textslide"><img src="assets/img/marque/02.png" alt="img"> THANH</div>
                    <div class="cmn-textslide"><img src="assets/img/marque/03.png" alt="img"> EVENT</div>
                </div>
                <div class="comm">
                    <div></div>
                    <div class="cmn-textslide"><img src="assets/img/marque/01.png" alt="img"> TRUONG</div>
                    <div class="cmn-textslide"><img src="assets/img/marque/02.png" alt="img"> THANH</div>
                    <div class="cmn-textslide"><img src="assets/img/marque/03.png" alt="img"> EVENT</div>
                </div>
                <div class="comm">
                    <div></div>
                    <div class="cmn-textslide"><img src="assets/img/marque/01.png" alt="img"> TRUONG</div>
                    <div class="cmn-textslide"><img src="assets/img/marque/02.png" alt="img"> THANH</div>
                    <div class="cmn-textslide"><img src="assets/img/marque/03.png" alt="img"> EVENT</div>
                </div>
            </div>
        </div>
    </div>
    <section class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-4 lg:px-8">

            <div class="text-center mb-16 max-w-3xl mx-auto wow fadeInUp">
                <span class="text-blue-600 font-bold tracking-wider uppercase text-sm mb-2 block">Why Choose Us</span>
                <h2 class="text-4xl lg:text-5xl  text-gray-900 mb-6 leading-tight">
                    Lợi ích vượt trội cho hội nghị
                </h2>
                <p class="text-lg text-gray-500 leading-relaxed">
                    Nâng cao hiệu quả tổ chức và mang lại trải nghiệm tuyệt vời cho khách tham dự thông qua các giải pháp tối ưu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-24 wow fadeInUp">

                <div class="group p-8 bg-white rounded-xl border border-gray-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] hover:shadow-[0_20px_50px_-10px_rgba(0,0,0,0.15)] transition-all duration-300 hover:-translate-y-2 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-blue-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>

                    <div class="relative w-20 h-20 mx-auto mb-6 bg-blue-50 rounded-full flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                        <i class="ri-time-line text-4xl text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h2 class="text-4xl text-gray-900 mb-2 counter">80%</h2>
                    <h3 class="text-lg text-gray-800 mb-3">Tiết kiệm thời gian</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Tự động hóa quy trình đăng ký và check-in nhanh chóng.</p>
                </div>

                <div class="group p-8 bg-white rounded-xl border border-gray-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] hover:shadow-[0_20px_50px_-10px_rgba(0,0,0,0.15)] transition-all duration-300 hover:-translate-y-2 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-cyan-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>

                    <div class="relative w-20 h-20 mx-auto mb-6 bg-cyan-50 rounded-full flex items-center justify-center group-hover:bg-cyan-500 transition-colors duration-300">
                        <i class="ri-money-dollar-circle-line text-4xl text-cyan-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h2 class="text-4xl text-gray-900 mb-2 counter">60%</h2>
                    <h3 class="text-lg text-gray-800 mb-3">Giảm chi phí</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Tối ưu hóa nguồn lực và giảm chi phí vận hành sự kiện.</p>
                </div>

                <div class="group p-8 bg-white rounded-xl border border-gray-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] hover:shadow-[0_20px_50px_-10px_rgba(0,0,0,0.15)] transition-all duration-300 hover:-translate-y-2 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-pink-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>

                    <div class="relative w-20 h-20 mx-auto mb-6 bg-pink-50 rounded-full flex items-center justify-center group-hover:bg-pink-500 transition-colors duration-300">
                        <i class="ri-user-heart-line text-4xl text-pink-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h2 class="text-4xl text-gray-900 mb-2 counter">95%</h2>
                    <h3 class="text-lg text-gray-800 mb-3">Tăng hài lòng</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Nâng cao trải nghiệm và ấn tượng cho khách tham dự.</p>
                </div>

                <div class="group p-8 bg-white rounded-xl border border-gray-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] hover:shadow-[0_20px_50px_-10px_rgba(0,0,0,0.15)] transition-all duration-300 hover:-translate-y-2 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-purple-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>

                    <div class="relative w-20 h-20 mx-auto mb-6 bg-purple-50 rounded-full flex items-center justify-center group-hover:bg-purple-500 transition-colors duration-300">
                        <i class="ri-bar-chart-line text-4xl text-purple-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h2 class="text-4xl text-gray-900 mb-2 counter">90%</h2>
                    <h3 class="text-lg text-gray-800 mb-3">Hiệu quả cao</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Đạt được các mục tiêu KPI đề ra của hội nghị.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center wow fadeInUp">

                <div class="order-2 lg:order-1">
                    <div class="mb-8">
                        <span class="text-blue-600 font-bold tracking-wider uppercase text-sm mb-2 inline-block bg-blue-50 px-3 py-1 rounded-full">Technology</span>
                        <h3 class="text-3xl md:text-4xl text-gray-900 mt-4 mb-6 leading-tight">
                            Công nghệ tiên tiến cho <br class="hidden md:block"> hội nghị hiện đại
                        </h3>
                        <p class="text-gray-500 mb-8">
                            Chúng tôi tích hợp những công nghệ mới nhất để đảm bảo sự kiện của bạn không chỉ chuyên nghiệp mà còn dẫn đầu xu hướng.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex group">
                            <div class="flex-shrink-0 mr-5">
                                <div class="w-14 h-14 rounded-xl bg-white border border-gray-100 shadow-md flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                                    <i class="ri-robot-line text-2xl text-blue-600 group-hover:text-white transition-colors"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-xl text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Công nghệ AI hỗ trợ</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Chatbot tư vấn 24/7, phân tích dữ liệu thông minh và đề xuất tối ưu hóa.</p>
                            </div>
                        </div>

                        <div class="flex group">
                            <div class="flex-shrink-0 mr-5">
                                <div class="w-14 h-14 rounded-xl bg-white border border-gray-100 shadow-md flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                                    <i class="ri-links-line text-2xl text-blue-600 group-hover:text-white transition-colors"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-xl text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Tích hợp đa nền tảng</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Kết nối CRM, Email Marketing và Social Media để tối đa hóa hiệu quả.</p>
                            </div>
                        </div>

                        <div class="flex group">
                            <div class="flex-shrink-0 mr-5">
                                <div class="w-14 h-14 rounded-xl bg-white border border-gray-100 shadow-md flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                                    <i class="ri-shield-check-line text-2xl text-blue-600 group-hover:text-white transition-colors"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-xl text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Bảo mật cao</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Bảo mật đa lớp, mã hóa dữ liệu và tuân thủ chuẩn quốc tế.</p>
                            </div>
                        </div>

                        <div class="flex group">
                            <div class="flex-shrink-0 mr-5">
                                <div class="w-14 h-14 rounded-xl bg-white border border-gray-100 shadow-md flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                                    <i class="ri-global-line text-2xl text-blue-600 group-hover:text-white transition-colors"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-xl text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Hỗ trợ đa ngôn ngữ</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Giao diện và nội dung linh hoạt, phù hợp hội nghị quốc tế.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2 relative pl-0 lg:pl-10">
                    <div class="absolute -right-4 -bottom-4 w-2/3 h-2/3 pattern-dots opacity-40 -z-10"></div>

                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="https://readdy.ai/api/search-image?query=futuristic%20conference%20technology%20setup%20with%20holographic%20displays%2C%20AI%20interfaces%2C%20smart%20screens%20showing%20real-time%20data%20analytics%2C%20modern%20blue%20lighting%2C%20professional%20business%20environment&width=600&height=500&seq=conference-tech&orientation=landscape"
                            alt="Công nghệ hội nghị"
                            class="w-full h-auto transform hover:scale-105 transition-transform duration-700">

                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-sm p-4 rounded-xl shadow-lg max-w-xs border-l-4 border-blue-600 animate-bounce-slow">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="ri-ai-generate text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide">System Status</p>
                                    <p class="text-lg font-bold text-gray-900">AI Active</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-blue-600 rounded-full opacity-10 blur-2xl"></div>
                </div>

            </div>
        </div>
    </section>
    <section class="py-24 bg-gray-50 bg-pattern relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

        <div class="container mx-auto px-4 relative z-10 wow fadeInUp">

            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm mb-2 block">Testimonials</span>
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Khách hàng tin tưởng</h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto rounded-full mb-6"></div>
                <p class="text-lg text-gray-500 max-w-2xl mx-auto">
                    Hơn 500 hội nghị thành công với sự hài lòng cao từ khách hàng, khẳng định chất lượng và uy tín.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
                <div class="group bg-white p-10 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border-b-4 border-transparent hover:border-blue-600 relative">
                    <div class="absolute top-6 right-8 text-gray-100 group-hover:text-blue-50 transition-colors duration-300">
                        <i class="ri-double-quotes-r text-6xl"></i>
                    </div>

                    <div class="flex text-yellow-400 mb-6 relative z-10">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                    </div>

                    <p class="text-gray-600 italic mb-8 leading-relaxed relative z-10">
                        "Trường Thành Event đã giúp chúng tôi tổ chức thành công hội nghị công nghệ với hơn 2000 khách mời. Hệ thống check-in thông minh rất ấn tượng."
                    </p>

                    <div class="flex items-center pt-6 border-t border-gray-100">
                        <img alt="Nguyễn Văn Minh" class="w-14 h-14 rounded-full object-cover mr-4 ring-2 ring-blue-100 group-hover:ring-blue-500 transition-all" src="https://readdy.ai/api/search-image?query=professional%20Vietnamese%20business%20executive%20man%20in%20formal%20suit%20smiling%20confidently%20in%20modern%20office%20setting%20with%20clean%20background&width=80&height=80&seq=testimonial-conference1&orientation=squarish">
                        <div>
                            <h4 class="text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Nguyễn Văn Minh</h4>
                            <p class="text-sm text-gray-500">GĐ Điều hành - <span class="text-blue-600 font-medium">FPT</span></p>
                        </div>
                    </div>
                </div>

                <div class="group bg-white p-10 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border-b-4 border-transparent hover:border-blue-600 relative">
                    <div class="absolute top-6 right-8 text-gray-100 group-hover:text-blue-50 transition-colors duration-300">
                        <i class="ri-double-quotes-r text-6xl"></i>
                    </div>

                    <div class="flex text-yellow-400 mb-6 relative z-10">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                    </div>

                    <p class="text-gray-600 italic mb-8 leading-relaxed relative z-10">
                        "Dịch vụ tuyệt vời! Đội ngũ rất chuyên nghiệp và hệ thống quản lý hiện đại. Hội nghị ra mắt sản phẩm diễn ra suôn sẻ và thu hút báo chí."
                    </p>

                    <div class="flex items-center pt-6 border-t border-gray-100">
                        <img alt="Trần Thị Lan Anh" class="w-14 h-14 rounded-full object-cover mr-4 ring-2 ring-blue-100 group-hover:ring-blue-500 transition-all" src="https://readdy.ai/api/search-image?query=professional%20Vietnamese%20business%20woman%20in%20elegant%20attire%20smiling%20warmly%20in%20contemporary%20office%20environment%20with%20clean%20minimalist%20background&width=80&height=80&seq=testimonial-conference2&orientation=squarish">
                        <div>
                            <h4 class="text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Trần Thị Lan Anh</h4>
                            <p class="text-sm text-gray-500">TP Marketing - <span class="text-blue-600 font-medium">Vingroup</span></p>
                        </div>
                    </div>
                </div>

                <div class="group bg-white p-10 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border-b-4 border-transparent hover:border-blue-600 relative">
                    <div class="absolute top-6 right-8 text-gray-100 group-hover:text-blue-50 transition-colors duration-300">
                        <i class="ri-double-quotes-r text-6xl"></i>
                    </div>

                    <div class="flex text-yellow-400 mb-6 relative z-10">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                    </div>

                    <p class="text-gray-600 italic mb-8 leading-relaxed relative z-10">
                        "Hệ thống báo cáo thống kê real-time giúp chúng tôi theo dõi hiệu quả chính xác. Tỷ lệ tham dự đạt 95%, feedback rất tích cực."
                    </p>

                    <div class="flex items-center pt-6 border-t border-gray-100">
                        <img alt="Lê Hoàng Nam" class="w-14 h-14 rounded-full object-cover mr-4 ring-2 ring-blue-100 group-hover:ring-blue-500 transition-all" src="https://readdy.ai/api/search-image?query=distinguished%20Vietnamese%20business%20leader%20man%20with%20glasses%20in%20premium%20business%20suit%20smiling%20professionally%20in%20luxury%20office%20space%20with%20bright%20clean%20background&width=80&height=80&seq=testimonial-conference3&orientation=squarish">
                        <div>
                            <h4 class="text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Lê Hoàng Nam</h4>
                            <p class="text-sm text-gray-500">Chủ tịch HĐQT - <span class="text-blue-600 font-medium">Techcombank</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mb-12">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm mb-2 block">Our Portfolio</span>
                <h3 class="text-3xl lg:text-4xl font-bold text-gray-900">Dự án tiêu biểu</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="relative overflow-hidden h-56">
                        <img alt="Hội nghị Công nghệ" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" src="https://readdy.ai/api/search-image?query=large%20technology%20conference%20with%20hundreds%20of%20attendees%2C%20modern%20auditorium%20with%20LED%20screens%2C%20professional%20lighting%2C%20business%20networking%20atmosphere&width=300&height=200&seq=case-study1&orientation=landscape">
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="absolute top-4 left-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wide">Technology</span>
                    </div>

                    <div class="p-6">
                        <h4 class="text-xl text-gray-900 mb-4 group-hover:text-blue-600 transition-colors line-clamp-1">Hội nghị Công nghệ Quốc gia 2024</h4>

                        <div class="grid grid-cols-3 gap-2 border-t border-gray-100 pt-4">
                            <div class="text-center border-r border-gray-100">
                                <i class="ri-user-voice-line text-blue-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Khách mời</span>
                                <span class="font-bold text-gray-800">2,500</span>
                            </div>
                            <div class="text-center border-r border-gray-100">
                                <i class="ri-time-line text-blue-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Thời lượng</span>
                                <span class="font-bold text-gray-800">3 Ngày</span>
                            </div>
                            <div class="text-center">
                                <i class="ri-thumb-up-line text-blue-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Hài lòng</span>
                                <span class="font-bold text-gray-800">98%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="relative overflow-hidden h-56">
                        <img alt="Hội thảo Bất động sản" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" src="https://readdy.ai/api/search-image?query=real%20estate%20investment%20seminar%20with%20professional%20speakers%20on%20stage%2C%20elegant%20conference%20room%20setup%2C%20business%20audience%20in%20formal%20attire&width=300&height=200&seq=case-study2&orientation=landscape">
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="absolute top-4 left-4 bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wide">Seminar</span>
                    </div>

                    <div class="p-6">
                        <h4 class="text-xl text-gray-900 mb-4 group-hover:text-blue-600 transition-colors line-clamp-1">Hội thảo Đầu tư Bất động sản</h4>

                        <div class="grid grid-cols-3 gap-2 border-t border-gray-100 pt-4">
                            <div class="text-center border-r border-gray-100">
                                <i class="ri-user-voice-line text-purple-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Khách mời</span>
                                <span class="font-bold text-gray-800">800</span>
                            </div>
                            <div class="text-center border-r border-gray-100">
                                <i class="ri-time-line text-purple-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Thời lượng</span>
                                <span class="font-bold text-gray-800">1 Ngày</span>
                            </div>
                            <div class="text-center">
                                <i class="ri-thumb-up-line text-purple-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Hài lòng</span>
                                <span class="font-bold text-gray-800">96%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="relative overflow-hidden h-56">
                        <img alt="Hội nghị Y khoa" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" src="https://readdy.ai/api/search-image?query=medical%20conference%20with%20doctors%20and%20healthcare%20professionals%2C%20modern%20conference%20hall%20with%20medical%20equipment%20displays%2C%20professional%20healthcare%20setting&width=300&height=200&seq=case-study3&orientation=landscape">
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="absolute top-4 left-4 bg-teal-500 text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wide">Medical</span>
                    </div>

                    <div class="p-6">
                        <h4 class="text-xl text-gray-900 mb-4 group-hover:text-blue-600 transition-colors line-clamp-1">Hội nghị Y khoa Châu Á</h4>

                        <div class="grid grid-cols-3 gap-2 border-t border-gray-100 pt-4">
                            <div class="text-center border-r border-gray-100">
                                <i class="ri-user-voice-line text-teal-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Khách mời</span>
                                <span class="font-bold text-gray-800">1,200</span>
                            </div>
                            <div class="text-center border-r border-gray-100">
                                <i class="ri-time-line text-teal-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Thời lượng</span>
                                <span class="font-bold text-gray-800">2 Ngày</span>
                            </div>
                            <div class="text-center">
                                <i class="ri-thumb-up-line text-teal-500 text-lg mb-1 block"></i>
                                <span class="text-xs text-gray-500 block">Hài lòng</span>
                                <span class="font-bold text-gray-800">97%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- News Section Start -->
    <section class="news-section-2 marque-bg section-padding fix">
        <div class="left-shape">
            <img src="assets/img/news/star.png" alt="img">
        </div>
        <div class="right-shape">
            <img src="assets/img/news/shape-1.png" alt="img">
        </div>
        <div class="container">
            <div class="section-title-area">
                <div class="section-title text-anim">
                    <h2>
                        TIN TỨC & GÓC NHÌN CHUYÊN GIA
                    </h2>
                </div>
                <a href="news.html" class="theme-btn theme-btn-2 wow fadeInUp" data-wow-delay=".5s">Xem Tất Cả<i class="fas fa-long-arrow-right"></i></a>
            </div>
            <div class="row">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="news-card-items-2">
                        <div class="news-image">
                            <img src="assets/img/news/news-4.jpg" alt="">
                        </div>
                        <div class="news-content">
                            <ul class="news-meta">
                                <li>
                                    <i class="far fa-calendar-minus"></i>
                                    24 Tháng 5, 2025
                                </li>
                                <li>
                                    Công Nghệ
                                </li>
                            </ul>
                            <h3>
                                <a href="news-details.html">
                                    Xu hướng chuyển đổi số: Ứng dụng AI trong phân tích dữ liệu khách mời sự kiện.
                                </a>
                            </h3>
                        </div>
                    </div>
                    <div class="news-card-items-2">
                        <div class="news-image">
                            <img src="assets/img/news/news-6.jpg" alt="">
                        </div>
                        <div class="news-content">
                            <ul class="news-meta">
                                <li>
                                    <i class="far fa-calendar-minus"></i>
                                    21 Tháng 5, 2025
                                </li>
                                <li>
                                    Giải Pháp
                                </li>
                            </ul>
                            <h3>
                                <a href="news-details.html">
                                    Top 5 tính năng cần có của một phần mềm Check-in sự kiện chuyên nghiệp.
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="news-card-items-2">
                        <div class="news-image">
                            <img src="assets/img/news/news-5.jpg" alt="">
                        </div>
                        <div class="news-content">
                            <ul class="news-meta">
                                <li>
                                    <i class="far fa-calendar-minus"></i>
                                    18 Tháng 5, 2025
                                </li>
                                <li>
                                    Quản Trị
                                </li>
                            </ul>
                            <h3>
                                <a href="news-details.html">
                                    Giải bài toán quản lý ngân sách và chi phí phát sinh cho Event Manager.
                                </a>
                            </h3>
                        </div>
                    </div>
                    <div class="news-card-items-2">
                        <div class="news-image">
                            <img src="assets/img/news/news-7.jpg" alt="">
                        </div>
                        <div class="news-content">
                            <ul class="news-meta">
                                <li>
                                    <i class="far fa-calendar-minus"></i>
                                    15 Tháng 5, 2025
                                </li>
                                <li>
                                    Sự Kiện
                                </li>
                            </ul>
                            <h3>
                                <a href="news-details.html">
                                    Tự động hóa quy trình gửi Email Marketing và vé mời QR Code.
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cta Section Start -->
    <section class="cta-section-2 section-padding pt-0 fix">
        <div class="container">
            <div class="cta-bg-wrapper bg-cover" style="background-image: url(assets/img/cta/cta-bg-1.jpg);">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="cta-content">
                            <div class="setion-title">
                                <h2 class="text-white text-anim">
                                    TRẢI NGHIỆM CÔNG NGHỆ QUẢN LÝ SỰ KIỆN 4.0
                                </h2>
                                <p class="mt-3 mt-mb-0 text-white wow fadeInUp" data-wow-delay=".5s">
                                    Đừng để việc vận hành thủ công kìm hãm sự phát triển của bạn. Khám phá ngay giải pháp phần mềm toàn diện giúp tối ưu chi phí, tiết kiệm thời gian và nâng cao trải nghiệm khách mời.
                                </p>
                            </div>
                            <a href="contact.html" class="theme-btn wow fadeInUp" data-wow-delay=".7s">Nhận Tư Vấn<i class="fas fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section Start -->
    <section class="contact-section fix">
        <div class="container">
            <div class="contact-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="map-items">
                            <div class="googpemap">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.387933924!2d105.801!3d21.017!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zU-G7kSAxNiBuZ8O1IDQyIFRydW5nIEjDsmEsIEPhuqd1IEdp4bqleSwgSMOgIE7hu5lp!5e0!3m2!1svi!2s!4v1700000000000!5m2!1svi!2s"
                                    width="600"
                                    height="450"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="contact-content">
                            <div class="section-title mb-0">
                                <h2 class="text-anim">
                                    KẾT NỐI VỚI TRƯỜNG THÀNH EVENT
                                </h2>
                                <p class="mt-3 wow fadeInUp" data-wow-delay=".5s">
                                    Chào mừng bạn đến với Trường Thành Event. Chúng tôi luôn sẵn sàng lắng nghe và biến ý tưởng sự kiện của bạn thành hiện thực. Hãy ghé thăm văn phòng của chúng tôi để trải nghiệm dịch vụ tổ chức hội nghị, hội thảo chuyên nghiệp và tận tâm nhất.
                                </p>
                                <div class="contact-list wow fadeInUp" data-wow-delay=".3s">
                                    <ul class="list">
                                        <li>
                                            <i class="flaticon-calendar"></i>
                                            Thứ 2 - Thứ 7
                                        </li>
                                        <li>
                                            <i class="flaticon-time"></i>
                                            08:00 - 17:30
                                        </li>
                                    </ul>
                                    <ul class="list">
                                        <li>
                                            <i class="flaticon-placeholder"></i>
                                            Số 16 ngõ 42, Trung Hòa, Cầu Giấy, Hà Nội
                                        </li>
                                    </ul>
                                </div>
                                <div class="contact-button wow fadeInUp" data-wow-delay=".5s">
                                    <a href="contact.html" class="theme-btn">Liên Hệ Ngay<i class="fas fa-long-arrow-right"></i></a>
                                    <div class="client-info">
                                        <img src="assets/img/Avatar.png" alt="img">
                                        <h6>
                                            <span>5k+</span>Khách hàng đã tin tưởng <br> hợp tác
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Instagram Banner Section Start -->
    <div class="instagram-banner fix section-padding pb-0">
        <div class="instagram-wrapper">
            <div class="swiper instagram-banner-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/01.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/02.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/03.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/04.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/05.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/06.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/07.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/12.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/08.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/09.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/10.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="instagram-banner-items">
                            <div class="banner-image">
                                <img src="assets/img/instagram/11.jpg" alt="insta-img">
                                <a href="https://instagram.com/" class="icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section Start -->
    <?php include './include/footer.php'; ?>
    <!--<< All JS Plugins >>-->
    <!--<< All JS Plugins >>-->
    <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!--<< Bootstrap Js >>-->
    <script src="assets/js/gsap.js"></script>
    <script src="assets/js/gsap-scroll-to-plugin.js"></script>
    <script src="assets/js/gsap-scroll-smoother.js"></script>
    <script src="assets/js/gsap-scroll-trigger.js"></script>
    <script src="assets/js/gsap-split-text.js"></script>
    <script src="assets/js/split-type.min.js"></script>
    <!--<< Nice Select Js >>-->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!--<< Odometer Js >>-->
    <script src="assets/js/odometer.min.js"></script>
    <!--<< Appear Js >>-->
    <script src="assets/js/jquery.appear.min.js"></script>
    <!--<< Datepicker Js >>-->
    <script src="assets/js/bootstrap-datepicker.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!--<< MeanMenu Js >>-->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!--<< Wow Animation Js >>-->
    <script src="assets/js/wow.min.js"></script>
    <!--<< Main.js >>-->
    <script src="assets/js/main.js"></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"90f7972af14a48b4add7da2b74f5d675","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>

<!-- Mirrored from modinatheme.com/html/evantbiz-html/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 05:50:07 GMT -->

</html>