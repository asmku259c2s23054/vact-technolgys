<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>AutoEdge Development Board | VAct Technologies</title>
    <meta name="description" content="AutoEdge Development Board by VAct Technologies - STM32 Cortex-M4 based automotive embedded development board for professionals and students.">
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
    <link rel="stylesheet" href="vendor/slider/css/nivo-slider.css" type="text/css">
    <link rel="stylesheet" href="vendor/slider/css/preview.css" type="text/css" media="screen">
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
    
    <!-- Theme Color Override: #008FCA and #F88100 -->
    <style>
        /* Theme Color Variables */
        :root {
            --primary: #008FCA;
            --primary-dark: #0073a6;
            --primary-light: #e6f4fa;
            --secondary: #F88100;
            --secondary-dark: #e06e00;
            --secondary-light: #fff3e6;
            --gradient-primary: linear-gradient(135deg, #008FCA, #00b4db);
            --gradient-secondary: linear-gradient(135deg, #F88100, #ff9f3d);
            --gradient-accent: #F88100;
        }
        
        /* Override default theme elements */
        .inner-page-banner-area::before {
            background: linear-gradient(135deg, rgba(0, 143, 202, 0.85) 0%, rgba(248, 129, 0, 0.75) 100%);
        }
        
        .pagination-area h1 {
            color: #fff;
            font-weight: 700;
        }
        
        .pagination-area ul li a,
        .pagination-area ul li {
            color: #fff;
        }
        
        .pagination-area ul li a:hover {
            color: #F88100;
        }
        
        .title-default-left-bold-lowhight {
            font-size: 28px;
            font-weight: 700;
            color: #1e2a3e;
            border-left: 5px solid #008FCA;
            padding-left: 20px;
            margin: 20px 0;
        }
        
        .title-bar-high.news-comments li a {
            color: #5a6e7c;
        }
        
        .title-bar-high.news-comments li a i {
            color: #008FCA;
            margin-right: 5px;
        }
        
        .news-img-holder .news-date1 {
            background: var(--gradient-secondary);
        }
        
        .news-date1 li {
            background: #F88100;
            color: white;
        }
        
        /* Process Flow Steps */
        .process-step {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .process-step h4 {
            width: 50px;
            height: 50px;
            background: #F88100;
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-weight: 700;
            font-size: 20px;
        }
        
        .process-step p {
            font-weight: 600;
            color: #2c3e50;
            margin-top: 10px;
        }
        
        /* Feature Box Styling */
        .feature-box {
            background: white;
            border-radius: 20px;
            padding: 25px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            border: 1px solid #f0f0f0;
            margin-bottom: 20px;
        }
        
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.15);
            border-color: rgba(0,143,202,0.2);
        }
        
        .feature-box i {
            font-size: 42px;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 15px;
            display: inline-block;
        }
        
        .feature-box h4 {
            font-weight: 700;
            margin: 10px 0;
            color: #1e2a3e;
        }
        
        .feature-box p {
            color: #6c7a8a;
        }
        
        /* Table Styling */
        .table-bordered {
            border-radius: 16px;
            overflow: hidden;
        }
        
        .table-bordered th {
            background: #008FCA;
            color: white;
            border: none;
            padding: 12px;
        }
        
        .table-bordered td {
            background: #f9fafc;
            border-color: #e9ecef;
            padding: 12px;
            font-weight: 500;
        }
        
        /* Card Styling */
        .card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .card h4 {
            color: #008FCA;
            font-weight: 700;
        }
        
        /* Button Styles */
        .view-all-accent-btn {
            display: inline-block;
            background: #F88100;
            color: white;
            padding: 12px 32px;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
        }
        
        .view-all-accent-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            color: white;
            text-decoration: none;
            background: #F88100;
        }
        
        /* Alert Styling */
        .alert-light {
            background: var(--primary-light);
            border-left: 4px solid #008FCA;
            border-radius: 16px;
            color: #1e2a3e;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #008FCA10, #F8810010);
            border: none;
            border-radius: 24px;
            text-align: center;
        }
        
        /* Social Icons */
        .news-social {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .news-social li a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #f0f2f5;
            border-radius: 50%;
            color: #008FCA;
            transition: all 0.3s;
        }
        
        .news-social li a:hover {
            background: var(--gradient-accent);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Sidebar Styling */
        .sidebar-title {
            position: relative;
            font-size: 20px;
            font-weight: 700;
            color: #1e2a3e;
            margin-bottom: 25px;
            padding-bottom: 12px;
        }
        
        .sidebar-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: #F88100;
            border-radius: 3px;
        }
        
        .sidebar-categories {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-categories li {
            margin-bottom: 12px;
        }
        
        .sidebar-categories li a {
            color: #4a5c6c;
            display: block;
            padding: 8px 0;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar-categories li a:hover {
            color: #F88100;
            padding-left: 8px;
            text-decoration: none;
        }
        
        .form-control {
            border-radius: 50px;
            border: 1px solid #e0e5ec;
            padding: 12px 20px;
        }
        
        .form-control:focus {
            border-color: #008FCA;
            box-shadow: 0 0 0 3px rgba(0,143,202,0.1);
        }
        
        /* List Styling with theme icons */
        .news-details-page-inner ul:not(.news-social):not(.sidebar-categories) {
            list-style: none;
            padding-left: 0;
        }
        
        .news-details-page-inner ul:not(.news-social):not(.sidebar-categories) li {
            padding: 8px 0 8px 28px;
            position: relative;
        }
        
        .news-details-page-inner ul:not(.news-social):not(.sidebar-categories):not(.title-bar-high.news-comments) li:before {
            content: "\f00c";
            font-family: FontAwesome;
            position: absolute;
            left: 0;
            top: 8px;
            color: #008FCA;
            font-weight: bold;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .title-default-left-bold-lowhight {
                font-size: 22px;
            }
            .feature-box {
                padding: 15px;
            }
        }
        
        /* Training Card Special */
        .training-card {
            background: linear-gradient(135deg, #008FCA05, #F8810005);
            border-radius: 24px;
            padding: 30px;
            text-align: center;
        }
        
        .training-card h3 {
            color: #008FCA;
            font-weight: 700;
        }
        
        /* Process row */
        .process-row .col-md-3 {
            margin-bottom: 20px;
        }
        
        /* Banner override for existing classes */
        .inner-page-banner-area {
            position: relative;
        }
        
        .btn-primary-custom {
            background: #008FCA;
            border: none;
            border-radius: 40px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-primary-custom:hover {
            background: #F88100;
        }
    </style>
</head>

<body>

    <div id="wrapper">
        <?php include 'header.php'; ?>
        <!-- Products Hero Carousel -->
        <div class="products-hero-carousel owl-carousel owl-theme">
            <!-- Slide 1: Vending Machines -->
            <div class="services-section-padding bg-gradient-light" style="padding: 100px 0 60px;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 slide-animate-left" style="opacity: 0;">
                            <h4 style="color: #F88100; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Our Products</h4>
                            <h1 style="font-size: 3.5rem; font-weight: 900; color: #1e2a3e; margin-bottom: 20px; line-height: 1.2;">Vending Machines</h1>
                            <p class="lead text-muted mb-4">State-of-the-art automated solutions designed for reliability, efficiency, and ease of use.</p>
                            <ul style="list-style: none; padding-left: 0; font-size: 1.15rem; color: #2c3e50; font-weight: 500;">
                                <li style="margin-bottom: 15px; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #008FCA;"><i class="fa fa-tint" style="color: #008FCA; width: 25px; text-align: center; margin-right: 10px;"></i> Automatic Milk Vending Machine</li>
                                <li style="margin-bottom: 15px; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #F88100;"><i class="fa fa-flask" style="color: #F88100; width: 25px; text-align: center; margin-right: 10px;"></i> Automatic Oil Vending Machine</li>
                                <li style="margin-bottom: 15px; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #008FCA;"><i class="fa fa-glass" style="color: #008FCA; width: 25px; text-align: center; margin-right: 10px;"></i> Automatic Cool Drink Vending Machine</li>
                                <li style="margin-bottom: 15px; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #F88100;"><i class="fa fa-coffee" style="color: #F88100; width: 25px; text-align: center; margin-right: 10px;"></i> Automatic Coffee Vending Machine</li>
                            </ul>
                        </div>
                        <div class="col-md-6 slide-animate-right" style="opacity: 0;">
                            <div class="position-relative text-center mt-4 mt-md-0">
                                <img src="img/services/vending_machines_hero.png" alt="Smart Vending Machines" class="img-fluid" style="max-height: 550px; filter: drop-shadow(0 25px 40px rgba(0,0,0,0.2)); mix-blend-mode: multiply;">
                                <div class="position-absolute" style="top: 10%; right: 5%; width: 200px; height: 200px; background: rgba(0, 143, 202, 0.08); border-radius: 50%; z-index: -1;"></div>
                                <div class="position-absolute" style="bottom: 5%; left: 10%; width: 150px; height: 150px; background: rgba(248, 129, 0, 0.08); border-radius: 50%; z-index: -1;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2: Our Services -->
            <div class="services-section-padding bg-white" style="padding: 100px 0 60px;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 slide-animate-left" style="opacity: 0;">
                            <div class="position-relative text-center mb-4 mb-md-0">
                                <img src="img/services/device_drivers.png" alt="Embedded Systems & IoT" class="img-fluid" style="max-height: 450px; filter: drop-shadow(0 25px 40px rgba(0,0,0,0.2)); mix-blend-mode: multiply;">
                                <div class="position-absolute" style="top: 5%; left: 5%; width: 180px; height: 180px; background: rgba(248, 129, 0, 0.08); border-radius: 50%; z-index: -1;"></div>
                                <div class="position-absolute" style="bottom: 10%; right: 10%; width: 120px; height: 120px; background: rgba(0, 143, 202, 0.08); border-radius: 50%; z-index: -1;"></div>
                            </div>
                        </div>
                        <div class="col-md-6 slide-animate-right" style="opacity: 0;">
                            <h4 style="color: #008FCA; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Our Services</h4>
                            <h1 style="font-size: 2.8rem; font-weight: 900; color: #1e2a3e; margin-bottom: 20px; line-height: 1.2;">Embedded Systems | IoT | EV's & More</h1>
                            <p class="lead text-muted mb-4">Delivering robust, scalable, and intelligent hardware and software solutions across various domains.</p>
                            <ul style="list-style: none; padding-left: 0; font-size: 1.15rem; color: #2c3e50; font-weight: 500;">
                                <li style="margin-bottom: 15px; padding: 15px; background: #f8faff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #F88100;"><i class="fa fa-cogs" style="color: #F88100; width: 25px; text-align: center; margin-right: 10px;"></i> Industrial Automation & Control</li>
                                <li style="margin-bottom: 15px; padding: 15px; background: #f8faff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #008FCA;"><i class="fa fa-microchip" style="color: #008FCA; width: 25px; text-align: center; margin-right: 10px;"></i> Embedded Systems Development</li>
                                <li style="margin-bottom: 15px; padding: 15px; background: #f8faff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #F88100;"><i class="fa fa-tachometer" style="color: #F88100; width: 25px; text-align: center; margin-right: 10px;"></i> Fuel Monitoring Systems</li>
                                <li style="margin-bottom: 15px; padding: 15px; background: #f8faff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border-left: 4px solid #008FCA;"><i class="fa fa-globe" style="color: #008FCA; width: 25px; text-align: center; margin-right: 10px;"></i> Embedded Systems Offshore Outsourcing</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Concept to Product Development -->
            <div class="services-section-padding bg-gradient-light" style="padding: 100px 0 60px;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 slide-animate-left" style="opacity: 0;">
                            <h4 style="color: #F88100; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Concept to Product Development</h4>
                            <h1 style="font-size: 2.8rem; font-weight: 900; color: #1e2a3e; margin-bottom: 20px; line-height: 1.2;">Transform Ideas to Complete Product</h1>
                            <p class="lead text-muted mb-4" style="line-height: 1.8;">
                                VAct Technologies helps transform ideas to finished product after understanding the application needs and application requirements of the customer. 
                            </p>
                            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-left: 4px solid #008FCA;">
                                <p class="mb-0" style="font-size: 1.1rem; color: #2c3e50;">
                                    The team of designers gives shape to concepts keeping in mind factors such as <strong>functionality, practicability, reliability, and aesthetics</strong> of the product.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 slide-animate-right" style="opacity: 0;">
                            <div class="position-relative text-center mt-4 mt-md-0">
                                <img src="img/services/agile_planning_1777962080876.png" alt="Concept to Product Development" class="img-fluid" style="max-height: 450px; filter: drop-shadow(0 25px 40px rgba(0,0,0,0.2)); mix-blend-mode: multiply;">
                                <div class="position-absolute" style="top: 10%; right: 5%; width: 200px; height: 200px; background: rgba(0, 143, 202, 0.08); border-radius: 50%; z-index: -1;"></div>
                                <div class="position-absolute" style="bottom: 5%; left: 10%; width: 150px; height: 150px; background: rgba(248, 129, 0, 0.08); border-radius: 50%; z-index: -1;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4: VAct EmbCore Development Board -->
            <div class="services-section-padding bg-white" style="padding: 100px 0 60px;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 slide-animate-left" style="opacity: 0;">
                            <div class="position-relative text-center mb-4 mb-md-0">
                                <img src="img/services/testing_hil_1777963362104.png" alt="VAct EmbCore Development Board" class="img-fluid" style="max-height: 450px; filter: drop-shadow(0 25px 40px rgba(0,0,0,0.2)); mix-blend-mode: multiply;">
                                <div class="position-absolute" style="top: 5%; left: 5%; width: 180px; height: 180px; background: rgba(0, 143, 202, 0.08); border-radius: 50%; z-index: -1;"></div>
                                <div class="position-absolute" style="bottom: 10%; right: 10%; width: 120px; height: 120px; background: rgba(248, 129, 0, 0.08); border-radius: 50%; z-index: -1;"></div>
                            </div>
                        </div>
                        <div class="col-md-6 slide-animate-right" style="opacity: 0;">
                            <h4 style="color: #008FCA; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">VAct EmbCore Development Board</h4>
                            <h1 style="font-size: 2.8rem; font-weight: 900; color: #1e2a3e; margin-bottom: 20px; line-height: 1.2;">Program CAN | SPI | I2C | SD Card | USB</h1>
                            <p class="lead text-muted mb-4" style="line-height: 1.8;">
                                The VAct EmbCore Development Board is based on STM32F205, designed to provide a rich development environment on ARM Cortex M4 for learning Embedded Protocols like I2C, SPI, and UART.
                            </p>
                            <div style="background: #f8faff; padding: 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-left: 4px solid #F88100;">
                                <p class="mb-0" style="font-size: 1.1rem; color: #2c3e50;">
                                    The board can also be used for advanced data logging applications utilizing the integrated <strong>SD Card & USB options</strong>. It is fully compatible with STM32CubeIDE for seamless integration and accelerated learning.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- News Details Page Area Start Here -->
        <div class="news-details-page-area" style="padding: 60px 0;">
            <div class="container">
                <div class="row">

                    <!-- MAIN CONTENT -->
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-12">
                        <div class="row news-details-page-inner">
                            <div class="col-12">

                                <!-- IMAGE with theme badge -->
                                <div class="news-img-holder" style="position: relative; border-radius: 24px; overflow: hidden; margin-bottom: 25px;">
                                    <img src="img/news/13.jpg" class="img-responsive" alt="VAct AutoEdge Board" style="width: 100%;">
                                    
                                </div>

                                <!-- TITLE -->
                                <h2 class="title-default-left-bold-lowhight">
                                    VAct Auto Edge Development Board – Accelerate Your Embedded Systems Expertise!
                                </h2>

                                <!-- META with theme colors -->
                                <ul class="title-bar-high news-comments" style="margin-bottom: 25px; display: flex; gap: 20px; flex-wrap: wrap;">
                                    <li><a href="#"><i class="fa fa-user" style="color: #008FCA;"></i> VAct Technologies</a></li>
                                    <li><a href="#"><i class="fa fa-tags" style="color: #008FCA;"></i> Embedded Systems</a></li>
                                    <li><a href="#"><i class="fa fa-tachometer" style="color: #008FCA;"></i> Automotive</a></li>
                                </ul>

                                <!-- INTRO -->
                                <p style="font-size: 18px; line-height: 1.6; color: #2c3e50;">
                                    Arm® Cortex®-M4 MCU + FPU delivering 210DMIPS, up to 1MB Flash and 192+4KB RAM with rich peripherals.
                                </p>

                                <!-- PROCESS FLOW with enhanced styling -->
                                <div class="row text-center process-row" style="margin: 40px 0;">
                                    <div class="col-md-3 col-sm-6">
                                        <div class="process-step">
                                            <h4>01</h4>
                                            <p>Learn Basics</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="process-step">
                                            <h4>02</h4>
                                            <p>Practice</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="process-step">
                                            <h4>03</h4>
                                            <p>Build Projects</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="process-step">
                                            <h4>04</h4>
                                            <p>Get Placed</p>
                                        </div>
                                    </div>
                                </div>

                                <h3 style="color: #008FCA; font-weight: 700; margin-top: 20px;">Unlock the Future of Automotive Development</h3>
                                <p style="margin-bottom: 30px;">
                                    Designed for engineers, professionals, and students to gain real-world embedded system expertise.
                                </p>

                                <!-- FEATURE GRID updated -->
                                <div class="row text-center mb-4">
                                    <div class="col-md-4 col-sm-6">
                                        <div class="feature-box">
                                            <i class="fa fa-rocket"></i>
                                            <h4>High Performance</h4>
                                            <p>STM32 Cortex M4 MCU</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="feature-box">
                                            <i class="fa fa-exchange"></i>
                                            <h4>Multi Protocol</h4>
                                            <p>CAN, UART, SPI, I2C</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="feature-box">
                                            <i class="fa fa-cogs"></i>
                                            <h4>Real Projects</h4>
                                            <p>75+ Experiments</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- FEATURES LIST -->
                                <div class="row align-items-center mt-5 mb-5">
                                    <div class="col-md-7">
                                        <h3 style="color: #008FCA; font-weight: 700; margin-top: 10px;">Key Features</h3>
                                        <ul class="feature-list-premium">
                                            <li>RTC, ADC, I2C, SPI, CAN, PWM, UART, RS485</li>
                                            <li>SD Card & USB Support</li>
                                            <li>OLED Display via I2C</li>
                                            <li>FreeRTOS Stack with example projects</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-5 text-center wow fadeInRight" data-wow-delay="0.2s">
                                        <img src="img/services/embedded_features_mindmap.png" alt="Embedded Features Mindmap" class="img-fluid" style="max-height: 300px; mix-blend-mode: multiply;">
                                    </div>
                                </div>

                                <!-- WHY CHOOSE -->
                                <h3 class="mt-4" style="color: #F88100; font-weight: 700;">Why Choose VAct AutoEdge?</h3>
                                <p><strong style="color: #008FCA;">STM32 Power:</strong> High-performance processing with bare metal programming and RTOS support.</p>
                                <p><strong style="color: #008FCA;">Protocols:</strong> CAN & UDS automotive standards for real vehicle communication.</p>
                                <p><strong style="color: #008FCA;">Real Applications:</strong> Automotive, ADAS & Embedded Systems with industrial-grade reliability.</p>

                            </div>
                        </div>
                    </div>

                    <!-- SIDEBAR -->
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-12">
                        <div class="sidebar">

                            <div class="sidebar-box" style="margin-bottom: 30px;">
                                <div class="sidebar-box-inner">
                                    <h3 class="sidebar-title">Search</h3>
                                    <input placeholder="Search resources..." class="form-control" type="text">
                                </div>
                            </div>

                            <div class="sidebar-box" style="margin-bottom: 30px;">
                                <div class="sidebar-box-inner">
                                    <h3 class="sidebar-title">Categories</h3>
                                    <ul class="sidebar-categories">
                                        <li><a href="#">Embedded Systems</a></li>
                                        <li><a href="#">Automotive Electronics</a></li>
                                        <li><a href="#">IoT & Connectivity</a></li>
                                        <li><a href="#">AI & Edge Computing</a></li>
                                        <li><a href="#">RTOS Development</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Additional sidebar widget with theme -->
                            <div class="sidebar-box">
                                <div class="sidebar-box-inner">
                                    <h3 class="sidebar-title">Why AutoEdge?</h3>
                                    <div style="background: #f8faff; padding: 15px; border-radius: 16px;">
                                        <p><i class="fa fa-check-circle" style="color: #008FCA;"></i> Industry-ready curriculum</p>
                                        <p><i class="fa fa-check-circle" style="color: #F88100;"></i> 75+ hands-on experiments</p>
                                        <p><i class="fa fa-check-circle" style="color: #008FCA;"></i> Automotive CAN bus training</p>
                                        <p><i class="fa fa-check-circle" style="color: #F88100;"></i> Placement assistance</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- FULL WIDTH SECTIONS START HERE -->
                <div class="row mt-5">
                    <div class="col-12">
                        <!-- SPEC TABLE -->
                        <h3 style="color: #008FCA; font-weight: 700; margin-top: 30px;" class="text-center">Quick Specifications</h3>
                        <div class="table-responsive mb-5 mx-auto" style="max-width: 800px;">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th style="width: 40%;">Feature</th>
                                        <th>Specification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>MCU</strong></td>
                                        <td>STM32F405 (Cortex-M4)</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Flash</strong></td>
                                        <td>1MB</td>
                                    </tr>
                                    <tr>
                                        <td><strong>RAM</strong></td>
                                        <td>192+4KB</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Clock Speed</strong></td>
                                        <td>168 MHz</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Interfaces</strong></td>
                                        <td>CAN, UART, SPI, I2C, RS485</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- PROJECT CARDS -->
                        <h3 style="color: #F88100; font-weight: 700; margin-bottom: 30px;" class="text-center">High-End Projects</h3>
                        <div class="row" style="margin-bottom: 40px;">
                            <div class="col-md-3 col-sm-6">
                                <div class="card p-4 mb-4 text-center h-100">
                                    <h4 style="color: #008FCA;">ADAS System</h4>
                                    <p class="text-muted">Driver assistance system with ultrasonic & IR sensors.</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="card p-4 mb-4 text-center h-100">
                                    <h4 style="color: #008FCA;">Autonomous Vehicle</h4>
                                    <p class="text-muted">Self-driving prototype with path planning algorithms.</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="card p-4 mb-4 text-center h-100">
                                    <h4 style="color: #008FCA;">Edge AI Predictor</h4>
                                    <p class="text-muted">Predictive maintenance system using TensorFlow Lite.</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="card p-4 mb-4 text-center h-100">
                                    <h4 style="color: #008FCA;">V2X Communication</h4>
                                    <p class="text-muted">Vehicle-to-everything wireless communication system.</p>
                                </div>
                            </div>
                        </div>

                        <!-- TRAINING CARD with theme gradient -->
                        <div class="training-card shadow-lg" style="margin: 40px 0; padding: 50px;">
                            <h2 style="color: #008FCA; font-weight: 800;">🎓 Embedded Training Program</h2>
                            <p class="lead" style="margin: 20px auto; max-width: 800px;">Hands-on training with real-time automotive projects and industry mentorship. Master the skills needed for a career in automotive embedded systems.</p>
                            <a href="#" class="view-all-accent-btn px-5 py-3">Explore Course →</a>
                        </div>

                        <!-- TESTIMONIAL -->
                        <div class="alert alert-light shadow-sm" style="border-left: 5px solid #F88100; background: #fff8f0; padding: 25px 40px; border-radius: 16px; margin-bottom: 40px;">
                            <i class="fa fa-quote-left fa-2x mb-2" style="color: #F88100; display: block;"></i>
                            <p class="lead mb-2" style="font-style: italic; color: #2c3e50;">“Best board to learn CAN protocol and embedded systems practically. The documentation is excellent and support is quick!”</p>
                            <div>
                                <strong style="font-size: 1.1rem; color: #F88100;">- Student Feedback</strong>
                            </div>
                        </div>

                        <!-- CTA -->
                        <div class="alert alert-success shadow-lg mt-5" style="background: linear-gradient(135deg, #008FCA, #005a80); text-align: center; color: white; padding: 60px 20px; border-radius: 40px; border: none;">
                            <h2 style="color: white; font-weight: 800; margin-bottom: 20px;">🚀 Ready to Accelerate Your Career?</h2>
                            <p class="lead mb-4" style="opacity: 0.9;">Join hundreds of successful engineers who built their future with AutoEdge.</p>
                            <a href="#" class="view-all-accent-btn" style="background: white; color: #008FCA !important; padding: 15px 50px;">Enroll Today</a>
                        </div>

                        <!-- SOCIAL SHARE -->
                        <ul class="news-social justify-content-center mt-5">
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                            <li><a href="#"><i class="fa fa-envelope"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- News Page Area End Here -->
        
        <?php include 'footer.php'; ?>
    </div>
    
    <!-- All Scripts preserved -->
    <script src="js/jquery-2.2.4.min.js" type="text/javascript"></script>
    <script src="js/plugins.js" type="text/javascript"></script>
    <script src="js/bootstrap.min.js" type="text/javascript"></script>
    <script src="js/wow.min.js"></script>
    <script src="vendor/slider/js/jquery.nivo.slider.js" type="text/javascript"></script>
    <script src="vendor/slider/home.js" type="text/javascript"></script>
    <script src="vendor/OwlCarousel/owl.carousel.min.js" type="text/javascript"></script>
    <script src="js/jquery.meanmenu.min.js" type="text/javascript"></script>
    <script src="js/jquery.scrollUp.min.js" type="text/javascript"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/waypoints.min.js"></script>
    <script src="js/jquery.countdown.min.js" type="text/javascript"></script>
    <script src="js/isotope.pkgd.min.js" type="text/javascript"></script>
    <script src="js/jquery.magnific-popup.min.js" type="text/javascript"></script>
    <script src="js/jquery.gridrotator.js" type="text/javascript"></script>
    <script src="js/main.js" type="text/javascript"></script>
    
    <script>
        $(document).ready(function(){
            // Initialize Products Hero Carousel
            if($('.products-hero-carousel').length) {
                var productsCarousel = $('.products-hero-carousel');
                
                productsCarousel.owlCarousel({
                    loop: true,
                    margin: 0,
                    nav: false,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 6000,
                    items: 1
                });

                // Custom element-level animations during slide transitions
                productsCarousel.on('translate.owl.carousel', function(event) {
                    var $items = $(this).find('.owl-item');
                    $items.find('.slide-animate-left').removeClass('animated fadeInLeft').css('opacity', '0');
                    $items.find('.slide-animate-right').removeClass('animated fadeInRight').css('opacity', '0');
                });

                productsCarousel.on('translated.owl.carousel', function(event) {
                    var $active = $(this).find('.owl-item.active');
                    $active.find('.slide-animate-left').addClass('animated fadeInLeft').css('opacity', '1');
                    $active.find('.slide-animate-right').addClass('animated fadeInRight').css('opacity', '1');
                });
                
                // Trigger for the first slide on initial load
                setTimeout(function() {
                    var $active = productsCarousel.find('.owl-item.active');
                    $active.find('.slide-animate-left').addClass('animated fadeInLeft').css('opacity', '1');
                    $active.find('.slide-animate-right').addClass('animated fadeInRight').css('opacity', '1');
                }, 100);
            }

            // Smooth scroll for anchor links
            $('a[href*="#"]:not([href="#"])').on('click', function(e) {
                if (this.hash !== "" && $(this.hash).length) {
                    e.preventDefault();
                    var hash = this.hash;
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 80
                    }, 600);
                }
            });
        });
    </script>
</body>

</html>