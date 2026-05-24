<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">

    <!--====== Title ======-->
    <title>Sonic</title>

    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href={{ asset('/public/frontend/assets/images/favicon.png') }} type="image/png">

    <!--====== Animate CSS ======-->
    <link rel="stylesheet" href={{ asset('/public/frontend/assets/css/animate.css') }}>

    <!--====== lineicons CSS ======-->
    <link rel="stylesheet" href={{ asset('/public/frontend/assets/css/lineicons.css') }}>

    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href={{ asset('/public/frontend/assets/css/bootstrap.min.css') }}>

    <!--====== Default CSS ======-->
    <link rel="stylesheet" href={{ asset('/public/frontend/assets/css/default.css') }}>

    <!--====== Style CSS ======-->
    <link rel="stylesheet" href={{ asset('/public/frontend/assets/css/style.css') }}>

    <!-- Cairo font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
html, body {
    font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

/* ولو عايز تتأكد إن كل العناصر تاخد نفس الخط: */
body, button, input, textarea, select, span, h1, h2, h3, h4, h5, h6 {
    font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

.btn-download {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 260px;       /* عرض مريح للزر */
    white-space: nowrap;    /* مايفصلش الكلام على سطرين جوه الزر */
    text-align: center;
}

.btn-download i {
    font-size: 18px;
}

    </style>

</head>

<body>
    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== PRELOADER PART ENDS ======-->

    <!--====== HEADER PART START ======-->

    <header class="header-area">
        <div class="navbar-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="/">
                                <img src={{ asset('/public/frontend/assets/img/qarenly/logo2.png') }} alt="Sonic">
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item active">
                                        <a class="page-scroll" href="#home">الرئيسية</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#why">ليه سونيك؟</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#features">مميزات التطبيق</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#screenshots">صور التطبيق</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#pricing">الباقات</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#download">تحميل التطبيق</a>
                                    </li>
                                </ul>
                            </div> <!-- navbar collapse -->
                        </nav> <!-- navbar -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- navbar area -->

        <div id="home" class="header-hero bg_cover d-lg-flex align-items-center">

            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
            <div class="shape shape-6"></div>

            <div class="container">
                <div class="row align-items-center justify-content-center justify-content-lg-between">
                    <div class="col-lg-6 col-md-10">
                        <div class="header-hero-content text-right">
                            <h3 class="header-title wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.2s">
                                <span>تطبيق توصيل مخصص لـ</span> حدائق الأهرام
                            </h3>
                            <p class="text wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.6s">
                                سونيك يربط بين أصحاب المطاعم والمحلات داخل حدائق الأهرام
                                وبين الكباتن القريبين منهم، عشان كل شنطة توصل لعميلها
                                بسرعة وبنظام بدون وجع دماغ.
                            </p>
                            <ul class="d-flex justify-content-lg-start justify-content-center">
                                <li>
                                    <a href="#download" class="main-btn wow fadeInLeftBig" data-wow-duration="1.3s"
                                        data-wow-delay="0.8s">
                                        حمّل التطبيق الآن
                                    </a>
                                </li>
                            </ul>
                        </div> <!-- header hero content -->
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-10">
                        <div class="header-image">
                            <img src={{ asset('/public/frontend/assets/images/header-app.png') }} alt="Sonic App"
                                class="image wow fadeInRightBig" data-wow-duration="1.3s" data-wow-delay="0.5s">
                            <div class="image-shape wow fadeInRightBig" data-wow-duration="1.3s" data-wow-delay="0.8s">
                                <img src={{ asset('/public/frontend/assets/images/image-shape.svg') }} alt="shape">
                            </div>
                        </div> <!-- header image -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
            <div class="header-shape-1"></div> <!-- header shape -->
            <div class="header-shape-2">
                <img src={{ asset('/public/frontend/assets/images/header-shape-2.svg') }} alt="shape">
            </div> <!-- header shape -->
        </div> <!-- header hero -->
    </header>

    <!--====== HEADER PART ENDS ======-->

    <!--====== SERVICES PART START ======-->

    <section id="why" class="services-area pt-110 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-25">
                        <h3 class="title">ليه تختار تطبيق سونيك؟</h3>
                        <p class="text">
                            سونيك معمول مخصوص لأهل حدائق الأهرام: المورد يضيف الشنط ومكان
                            كل عميل بالعمارة والحرف، والسواق يستلم من نقطة واحدة ويخلص
                            كل جولته بأقل وقت ومجهود.
                        </p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-1 text-center mt-30 wow fadeInUpBig"
                        data-wow-duration="1.3s" data-wow-delay="0.2s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-layers"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">تصميم بسيط وواضح</a></h4>
                            <p class="text">
                                واجهة عربية بسيطة للمورد والسواق، تدخّل الطلب في ثواني
                                وتتابع حالته بدون تعقيد.
                            </p>
                        </div>
                    </div> <!-- single services -->
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-2 text-center mt-30 wow fadeInUpBig"
                        data-wow-duration="1.3s" data-wow-delay="0.4s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-layout"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">سهل على الكل</a></h4>
                            <p class="text">
                                المورد يضيف الشنط بالعمارة والحرف بس، والسواق يشوف الجولة
                                بتاعته مرتّبة وجاهزة على طول.
                            </p>
                        </div>
                    </div> <!-- single services -->
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-3 text-center mt-30 wow fadeInUpBig"
                        data-wow-duration="1.3s" data-wow-delay="0.6s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-bolt"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">توصيل أسرع</a></h4>
                            <p class="text">
                                كل الأوردرات داخل حدائق الأهرام، فالمسافة قريبة
                                والشنط بتوصل للعميل في وقت قصير.
                            </p>
                        </div>
                    </div> <!-- single services -->
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-4 text-center mt-30 wow fadeInUpBig"
                        data-wow-duration="1.3s" data-wow-delay="0.8s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-protection"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">نظام واضح وآمن</a></h4>
                            <p class="text">
                                كل طلب له كود، وحالة، وتوقيتات استلام وتسليم، علشان تبقى
                                شايف كل حاجة ومتابع الشغل لحظة بلحظة.
                            </p>
                        </div>
                    </div> <!-- single services -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>


    <!--====== SERVICES PART ENDS ======-->

    <!--====== ABOUT PART START ======-->

    <section id="about" class="about-area pt-70 pb-120">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-image mt-50 wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.5s">
                        <div class="about-shape"></div>
                        <img class="app" src={{ asset('/public/frontend/assets/images/about-app.png') }}
                            alt="تطبيق سونيك">
                    </div> <!-- about image -->
                </div>
                <div class="col-lg-6">
                    <div class="about-content mt-50 wow fadeInRightBig text-right" data-wow-duration="1.3s"
                        data-wow-delay="0.5s">
                        <div class="section-title">
                            <h3 class="title">تطبيق سونيك للموردين والسائقين</h3>
                            <p class="text">
                                سونيك هو نظام بسيط لإدارة توصيل الطلبات داخل حدائق الأهرام.
                                صاحب المطعم أو المحل يضيف الشنط ومكان كل عميل بالحرف ورقم
                                العمارة، والسائق يستلم من نقطة واحدة ويكمّل الجولة من غير
                                لخبطة في العناوين أو مكالمات كتير.
                            </p>
                        </div> <!-- section title -->
                        <a href="#download" class="main-btn">
                            تعرّف على سونيك وابدأ الاستخدام
                        </a>
                    </div> <!-- about content -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>


    <!--====== ABOUT PART ENDS ======-->


    <!--====== DOWNLOAD PART START ======-->

    <section id="download" class="download-area pt-70 pb-40">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-6 col-md-9">
                <div class="download-image mt-50 wow fadeInRightBig"
                     data-wow-duration="1.3s" data-wow-delay="0.2s">
                    <img class="image"
                         src={{ asset('/public/frontend/assets/images/download-app.png') }}
                         alt="تحميل تطبيق سونيك">

                    <div class="download-shape-1"></div>
                    <div class="download-shape-2">
                        <img class="svg"
                             src={{ asset('/public/frontend/assets/images/download-shape.svg') }}
                             alt="shape">
                    </div>
                </div> <!-- download image -->
            </div>
            <div class="col-lg-6">
                <div class="download-content mt-45 wow fadeInLeftBig text-right"
                     data-wow-duration="1.3s" data-wow-delay="0.5s">
                    <h3 class="download-title">حمّل التطبيق وابدأ استخدام سونيك</h3>
                    <p class="text">
                        سونيك متوفر كتطبيقين منفصلين:
                        تطبيق للموردين لإضافة الشنط والطلبات، وتطبيق للسائقين
                        لاستلام الجولات وتسليم الطلبات للعمّال داخل حدائق الأهرام.
                        حاليًا التطبيق متاح كملف <strong>APK لأجهزة أندرويد فقط</strong>
                        عبر روابط مباشرة من جوجل درايف.
                    </p>

                    <ul class="list-unstyled mt-3 d-flex flex-column flex-md-row justify-content-center justify-content-lg-start">
    <li class="mb-2 mb-md-0 ml-md-2 mr-4 ml-4">
        <a class="main-btn btn-download"
           href="https://drive.google.com/file/d/14i9AzmYuE8QPtMgtxMEnu44tP7Wq3682/view?usp=sharing"
           target="_blank" rel="noopener">
            <i class="lni lni-briefcase ml-2 mr-1 ml-1"></i>
            <span>تحميل تطبيق المورد </span>
        </a>
    </li>
    <li>
        <a class="main-btn btn-download"
           href="https://drive.google.com/file/d/1apGtgTjqX8G9D8D6XWEGFLaN7hsTZX59/view?usp=sharing"
           target="_blank" rel="noopener">
            <i class="lni lni-car-alt ml-2  mr-1 ml-1"></i>
            <span>تحميل تطبيق السائق </span>
        </a>
    </li>
</ul>


                    <p class="text small mt-3 text-muted">
                        بعد التحميل، قد تحتاج لتفعيل خيار تثبيت التطبيقات من مصادر غير معروفة
                        على جهاز أندرويد قبل تثبيت ملف الـ APK.
                    </p>
                </div> <!-- download content -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>




    <!--====== DOWNLOAD PART ENDS ======-->

    <!--====== PART START ======-->

    <footer id="footer" class="footer-area">

        <div class="footer-shape shape-1"></div>
        <div class="footer-shape shape-2"></div>
        <div class="footer-shape shape-3"></div>
        <div class="footer-shape shape-4"></div>
        <div class="footer-shape shape-5"></div>
        <div class="footer-shape shape-6"></div>
        <div class="footer-shape shape-7"></div>
        {{-- <div class="footer-shape shape-8">
            <img class="svg" src={{ asset('/public/frontend/assets/images/footer-shape.svg') }} alt="Shape">
        </div> --}}

        <div class="footer-widget pt-30 pb-80">
            <div class="container">
                <div class="row">
                    {{-- عن سونيك --}}
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-about mt-50 wow fadeIn" data-wow-duration="1.3s" data-wow-delay="0.2s">
                            <a class="logo" href="#">
                                <img src={{ asset('/public/frontend/assets/img/qarenly/logo2.png') }} alt="Sonic">
                            </a>
                            <p class="text">
                                سونيك هو تطبيق لإدارة وتوصيل الطلبات داخل حدائق الأهرام،
                                يربط بين المطاعم والمحلات والكباتن، ويخلّي كل شنطة تمشي
                                في مسار واضح من المورد للعميل.
                            </p>
                            <ul class="social">
                                <li><a href="#"><i class="lni lni-facebook"></i></a></li>
                                <li><a href="#"><i class="lni lni-twitter"></i></a></li>
                                <li><a href="#"><i class="lni lni-instagram"></i></a></li>
                                <li><a href="#"><i class="lni lni-linkedin"></i></a></li>
                            </ul>
                        </div> <!-- footer about -->
                    </div>

                    {{-- روابط سريعة + دعم --}}
                    <div class="col-lg-5 col-md-6">
                        <div class="footer-link d-flex flex-wrap justify-content-lg-between">
                            <div class="footer-link-wrapper mt-45 wow fadeIn" data-wow-duration="1.3s"
                                data-wow-delay="0.4s">
                                <div class="footer-title">
                                    <h4 class="title">روابط سريعة</h4>
                                </div>
                                <ul class="link">
                                    <li><a href="#home">الرئيسية</a></li>
                                    <li><a href="#why">ليه سونيك؟</a></li>
                                    <li><a href="#features">مميزات التطبيق</a></li>
                                    <li><a href="#pricing">الباقات</a></li>
                                    <li><a href="#download">تحميل التطبيق</a></li>
                                </ul>
                            </div> <!-- footer link wrapper -->

                            <div class="footer-link-wrapper mt-45 wow fadeIn" data-wow-duration="1.3s"
                                data-wow-delay="0.6s">
                                <div class="footer-title">
                                    <h4 class="title">الدعم</h4>
                                </div>
                                <ul class="link">
                                    <li><a href="#">الأسئلة الشائعة</a></li>
                                    <li><a href="#">سياسة الخصوصية</a></li>
                                    <li><a href="#">الشروط والأحكام</a></li>
                                    <li><a href="#">مركز المساعدة</a></li>
                                    <li><a href="#">تواصل معنا</a></li>
                                </ul>
                            </div> <!-- footer link wrapper -->
                        </div> <!-- footer link -->
                    </div>

                    {{-- تواصل معنا --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-contact mt-45 wow fadeIn" data-wow-duration="1.3s" data-wow-delay="0.8s">
                            <div class="footer-title">
                                <h4 class="title">تواصل معنا</h4>
                            </div>
                            <ul class="contact-list">
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text">
                                                <i class="lni lni-phone"></i>
                                                01061921197
                                            </p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text">
                                                <a href="mailto:info@sonic-app.com">
                                                    <i class="lni lni-envelope"></i>
                                                    info@sonic-app.com
                                                </a>
                                            </p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text">
                                                <a href="#">
                                                    <i class="lni lni-world"></i>
                                                    www.sonic-app.com
                                                </a>
                                            </p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text">
                                                <i class="lni lni-map"></i>
                                                حدائق الأهرام – الجيزة، مصر
                                            </p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                            </ul> <!-- contact list -->
                        </div> <!-- footer contact -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- footer widget -->

        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="copyright d-sm-flex justify-content-between">
                            <div class="copyright-text text-center">
                                <p class="text mb-0">
                                    مبني على قالب من
                                    <a rel="nofollow" href="https://uideck.com">UIdeck</a>
                                </p>
                            </div> <!-- copyright text -->

                            <div class="copyright-privacy text-center">
                                <a href="#">الإبلاغ عن مشكلة</a>
                            </div> <!-- copyright privacy -->
                        </div> <!-- copyright -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- footer copyright -->
    </footer>

    <!--====== PART ENDS ======-->

    <!--====== BACK TOP TOP PART START ======-->

    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>

    <!--====== BACK TOP TOP PART ENDS ======-->

    <!--====== PART START ======-->

    <!--
    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-lg-"></div> 
            </div>
        </div>
    </section>
-->

    <!--====== PART ENDS ======-->





    <!--====== Jquery js ======-->
    <script src={{ asset('/public/frontend/assets/js/vendor/jquery-1.12.4.min.js') }}></script>
    <script src={{ asset('/public/frontend/assets/js/vendor/modernizr-3.7.1.min.js') }}></script>

    <!--====== Bootstrap js ======-->
    <script src={{ asset('/public/frontend/assets/js/popper.min.js') }}></script>
    <script src={{ asset('/public/frontend/assets/js/bootstrap.min.js') }}></script>


    <!--====== WOW js ======-->
    <script src={{ asset('/public/frontend/assets/js/wow.min.js') }}></script>


    <!--====== Scrolling Nav js ======-->
    <script src={{ asset('/public/frontend/assets/js/jquery.easing.min.js') }}></script>
    <script src={{ asset('/public/frontend/assets/js/scrolling-nav.js') }}></script>

    <!--====== Main js ======-->
    <script src={{ asset('/public/frontend/assets/js/main.js') }}></script>

</body>

</html>