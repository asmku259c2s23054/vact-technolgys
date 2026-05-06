<!doctype html>
<html class="no-js" lang="">


<!-- Mirrored from www.radiustheme.com/demo/html/academics/academics/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Apr 2026 09:22:24 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Design Develop, Prototype Manufacturing IoT Embedded products.</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/main.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="css/animate.min.css">
    <!-- Font-awesome CSS-->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Owl Caousel CSS -->
    <link rel="stylesheet" href="vendor/OwlCarousel/owl.carousel.min.css">
    <link rel="stylesheet" href="vendor/OwlCarousel/owl.theme.default.min.css">
    <!-- Main Menu CSS -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- nivo slider CSS -->
    <link rel="stylesheet" href="vendor/slider/css/nivo-slider.css" type="text/css" />
    <link rel="stylesheet" href="vendor/slider/css/preview.css" type="text/css" media="screen" />
    <!-- Datetime Picker Style CSS -->
    <link rel="stylesheet" href="css/jquery.datetimepicker.css">
    <!-- Magic popup CSS -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    <!-- Switch Style CSS -->
    <link rel="stylesheet" href="css/hover-min.css">
    <!-- ReImageGrid CSS -->
    <link rel="stylesheet" href="css/reImageGrid.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Modernizr Js -->
    <script src="js/modernizr-2.8.3.min.js"></script>
</head>

<body>

    <div id="wrapper">
        <?php include 'header.php'; ?>

        <!-- Inner Page Banner Area Start Here -->
        <div class="inner-page-banner-area" style="background-image: url('img/banner/5.jpg');">
            <div class="container">
                <div class="pagination-area">
                    <h1>Testimonials</h1>
                    <ul>
                        <li><a href="index.php">Home</a> /</li>
                        <li>Testimonials</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- News and Event Area Start Here -->
        <div class="news-event-area">
            <div class="container">
                <div class="row">

                    <!-- LEFT SIDE (VIDEO) -->
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 event-inner-area">
                        <h2 class="title-default-left">Student Testimonial Videos</h2>

                        <div id="videoContainer" class="video-area2 overlay-video bg-common-style"
                            style="background-image: url('img/banner/2.jpg');">

                            <div class="video-content">
                                <a id="mainVideo"
                                    class="play-btn popup-youtube"
                                    href="https://www.youtube.com/watch?v=yjQQd2YWgT8">
                                    <i class="fa fa-play" aria-hidden="true"></i>
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 news-inner-area">
                        <h2 class="title-default-left">Student Testimonials</h2>

                        <ul class="news-wrapper news-wrapper-responsive">

                            <li class="news-item active"
                                data-video="https://www.youtube.com/watch?v=yjQQd2YWgT8"
                                data-img="img/banner/2.jpg">

                                <div class="news-img-holder">
                                    <a href="#"><img src="img/students/student1.jpg" class="img-responsive" style="width: 100px !important;"></a>
                                </div>
                                <div class="news-content-holder">
                                    <h3><a href="#">Arun Kumar</a></h3>
                                    <div class="post-date">Embedded Engineer</div>
                                    <p>“VAct training helped me land my first job in embedded systems.”</p>
                                </div>
                            </li>

                            <li class="news-item"
                                data-video="https://www.youtube.com/watch?v=BlbqWNLspqU"
                                data-img="img/banner/3.jpg">

                                <div class="news-img-holder">
                                    <a href="#"><img src="img/students/student2.jpg" class="img-responsive" style="width: 100px !important;"></a>
                                </div>
                                <div class="news-content-holder">
                                    <h3><a href="#">Priya Sharma</a></h3>
                                    <div class="post-date">IoT Developer</div>
                                    <p>“The IoT course gave me real-world exposure.”</p>
                                </div>
                            </li>

                            <li class="news-item"
                                data-video="https://www.youtube.com/watch?v=iMmOC_FMXh8"
                                data-img="img/banner/4.jpg">

                                <div class="news-img-holder">
                                    <a href="#"><img src="img/students/student3.jpg" class="img-responsive" style="width: 100px !important;"></a>
                                </div>
                                <div class="news-content-holder">
                                    <h3><a href="#">Rahul Verma</a></h3>
                                    <div class="post-date">Automotive Engineer</div>
                                    <p>“Excellent training with real-time projects.”</p>
                                </div>
                            </li>

                        </ul>

                    </div>

                </div>
            </div>
        </div>
        <!-- News and Event Area End Here -->
        <script>
            document.querySelectorAll('.news-item').forEach(function(item) {

                item.addEventListener('click', function(e) {
                    e.preventDefault();

                    let videoUrl = this.getAttribute('data-video');
                    let bgImage = this.getAttribute('data-img');

                    // Update video link
                    let mainVideo = document.getElementById('mainVideo');
                    mainVideo.setAttribute('href', videoUrl);

                    // Update background
                    document.getElementById('videoContainer').style.backgroundImage = "url('" + bgImage + "')";

                    // Active class
                    document.querySelectorAll('.news-item').forEach(li => li.classList.remove('active'));
                    this.classList.add('active');

                    // 🔥 RE-INIT POPUP (VERY IMPORTANT)
                    if (typeof $ !== "undefined") {
                        $('.popup-youtube').magnificPopup('destroy');
                        $('.popup-youtube').magnificPopup({
                            type: 'iframe'
                        });
                    }
                });

            });
        </script>
        <!-- Students Say Area Start Here -->
        <div class="students-say-area">
            <h2 class="title-default-center">Google Reviews</h2>
            <div class="container">
                <div class="rc-carousel" data-loop="true" data-items="2" data-margin="30" data-autoplay="false" data-autoplay-timeout="10000" data-smart-speed="2000" data-dots="true" data-nav="false" data-nav-speed="false" data-r-x-small="1" data-r-x-small-nav="false"
                    data-r-x-small-dots="true" data-r-x-medium="2" data-r-x-medium-nav="false" data-r-x-medium-dots="true" data-r-small="2" data-r-small-nav="false" data-r-small-dots="true" data-r-medium="2" data-r-medium-nav="false" data-r-medium-dots="true"
                    data-r-large="2" data-r-large-nav="false" data-r-large-dots="true">
                    <div class="single-item">
                        <div class="single-item-wrapper">
                            <div class="profile-img-wrapper">
                                <a href="#" class="profile-img"><img class="profile-img-responsive img-circle" src="img/students/1.jpg" alt="Testimonial"></a>
                            </div>
                            <div class="tlp-tm-content-wrapper">
                                <h3 class="item-title"><a href="#">Divya Nair</a></h3>
                                <span class="item-designation">student</span>
                                <ul class="rating-wrapper">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                                <div class="item-content">
                                    Amazing experience! The trainers focus on practical knowledge which makes learning very effective.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="single-item-wrapper">
                            <div class="profile-img-wrapper">
                                <a href="#" class="profile-img"><img class="profile-img-responsive img-circle" src="img/students/2.jpg" alt="Testimonial"></a>
                            </div>
                            <div class="tlp-tm-content-wrapper">
                                <h3 class="item-title"><a href="#">Karthik Raj</a></h3>
                                <span class="item-designation">Software Engineer</span>
                                <ul class="rating-wrapper">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star-half-o"></i></li>
                                </ul>
                                <div class="item-content">
                                    Training is industry-oriented. Helped me switch my career into embedded systems successfully.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="single-item-wrapper">
                            <div class="profile-img-wrapper">
                                <a href="#" class="profile-img"><img class="profile-img-responsive img-circle" src="img/students/1.jpg" alt="Testimonial"></a>
                            </div>
                            <div class="tlp-tm-content-wrapper">
                                <h3 class="item-title"><a href="#">Sneha Iyer</a></h3>
                                <span class="item-designation">ECE Graduate</span>
                                <ul class="rating-wrapper">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star-o"></i></li>
                                </ul>
                                <div class="item-content">
                                    Good place to start your embedded career. Friendly environment and well-structured syllabus.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="single-item-wrapper">
                            <div class="profile-img-wrapper">
                                <a href="#" class="profile-img"><img class="profile-img-responsive img-circle" src="img/students/2.jpg" alt="Testimonial"></a>
                            </div>
                            <div class="tlp-tm-content-wrapper">
                                <h3 class="item-title"><a href="#">Rahul Verma</a></h3>
                                <span class="item-designation">Automotive Engineer</span>
                                <ul class="rating-wrapper">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                                <div class="item-content">
                                    Excellent training institute with real-time project exposure. Highly recommended for freshers.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="single-item-wrapper">
                            <div class="profile-img-wrapper">
                                <a href="#" class="profile-img"><img class="profile-img-responsive img-circle" src="img/students/1.jpg" alt="Testimonial"></a>
                            </div>
                            <h3 class="item-title"><a href="#">Priya Sharma</a></h3>
                            <span class="item-designation">IoT Developer</span>
                            <ul class="rating-wrapper">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star-half-o"></i></li>
                            </ul>
                            <div class="item-content">
                                Great learning experience! Trainers are very supportive and explain concepts clearly with hands-on sessions.
                            </div>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="single-item-wrapper">
                            <div class="profile-img-wrapper">
                                <a href="#" class="profile-img"><img class="profile-img-responsive img-circle" src="img/students/2.jpg" alt="Testimonial"></a>
                            </div>
                            <div class="tlp-tm-content-wrapper">
                                <h3 class="item-title"><a href="#">Arun Kumar</a></h3>
                                <span class="item-designation">Embedded Engineer</span>
                                <ul class="rating-wrapper">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                                <div class="item-content">
                                    One of the best institutes for embedded systems. Practical training and real-time projects helped me secure my job quickly.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Students Say Area End Here -->
        <?php include 'footer.php'; ?>
    </div>
    <!-- Main Body Area End Here -->
    <!-- jquery-->
    <script src="js/jquery-2.2.4.min.js" type="text/javascript"></script>
    <!-- Plugins js -->
    <script src="js/plugins.js" type="text/javascript"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap.min.js" type="text/javascript"></script>
    <!-- WOW JS -->
    <script src="js/wow.min.js"></script>
    <!-- Nivo slider js -->
    <script src="vendor/slider/js/jquery.nivo.slider.js" type="text/javascript"></script>
    <script src="vendor/slider/home.js" type="text/javascript"></script>
    <!-- Owl Cauosel JS -->
    <script src="vendor/OwlCarousel/owl.carousel.min.js" type="text/javascript"></script>
    <!-- Meanmenu Js -->
    <script src="js/jquery.meanmenu.min.js" type="text/javascript"></script>
    <!-- Srollup js -->
    <script src="js/jquery.scrollUp.min.js" type="text/javascript"></script>
    <!-- jquery.counterup js -->
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/waypoints.min.js"></script>
    <!-- Countdown js -->
    <script src="js/jquery.countdown.min.js" type="text/javascript"></script>
    <!-- Isotope js -->
    <script src="js/isotope.pkgd.min.js" type="text/javascript"></script>
    <!-- Magic Popup js -->
    <script src="js/jquery.magnific-popup.min.js" type="text/javascript"></script>
    <!-- Gridrotator js -->
    <script src="js/jquery.gridrotator.js" type="text/javascript"></script>
    <!-- Custom Js -->
    <script src="js/main.js" type="text/javascript"></script>
</body>


<!-- Mirrored from www.radiustheme.com/demo/html/academics/academics/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Apr 2026 09:25:40 GMT -->

</html>