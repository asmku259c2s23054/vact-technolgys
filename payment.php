<!DOCTYPE html>
<html class="no-js" lang="en">


<!-- Mirrored from www.radiustheme.com/demo/html/academics/academics/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Apr 2026 09:22:24 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>VAct Technologies | Secure Payment Portal — Embedded Courses & Products</title>
    <meta name="description" content="VAct Technologies Payment Portal - Secure payment gateway for Automotive Embedded Courses, AutoEdge Boards, and IoT Products.">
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
    <style>
        /* Payment Portal Additional Styles - keeps existing theme, adds payment UI */
        :root {
            --vact-orange: #F88100;
            --vact-blue: #008FCA;
            --vact-dark: #1E2A3A;
        }

        .courses-fee {
            font-size: 14px !important;
            color: white !important;
            padding-top: 6px !important;
        }

        .payment-header-glow {
            background: linear-gradient(135deg, #fef9f0 0%, #fff7eb 100%);
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 2rem;
            border-left: 6px solid var(--vact-orange);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .payment-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .payment-method-tab {
            cursor: pointer;
            transition: 0.2s;
            border-radius: 60px;
            padding: 12px 20px;
            margin: 0 6px 12px 0;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-weight: 600;
        }

        .payment-method-tab.active,
        .payment-method-tab:hover {
            background: var(--vact-orange);
            color: white;
            border-color: var(--vact-orange);
        }

        .payment-method-tab.active i,
        .payment-method-tab:hover i {
            color: white;
        }

        .fee-table {
            background: #fef9f0;
            border-radius: 24px;
            padding: 1rem;
        }

        .fee-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 16px;
            border-bottom: 1px solid #ffe1b3;
            font-size: 0.95rem;
        }

        .fee-row:last-child {
            border-bottom: none;
        }

        .badge-gst {
            background: #eef2ff;
            color: #1e40af;
            font-weight: 600;
            border-radius: 40px;
            padding: 5px 12px;
            font-size: 0.75rem;
        }

        .qr-placeholder {
            background: white;
            border-radius: 24px;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .qr-code-sim {
            background: #fff;
            width: 180px;
            height: 180px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd;
            border-radius: 20px;
            background-image: repeating-linear-gradient(45deg, #00000010 0px, #00000010 2px, transparent 2px, transparent 8px);
        }

        .office-card {
            background: white;
            border-radius: 20px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
            border-left: 4px solid var(--vact-blue);
        }

        .office-card:hover {
            transform: translateX(4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .btn-pay-now {
            background: var(--vact-orange);
            border: none;
            padding: 14px 32px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
            transition: 0.2s;
            width: 100%;
        }

        .btn-pay-now:hover {
            background: #e06e00;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -10px rgba(248, 129, 0, 0.4);
        }

        .method-content {
            display: none;
            animation: fadeIn 0.3s;
        }

        .method-content.active-method {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .map-tab-btn {
            cursor: pointer;
            padding: 8px 20px;
            border-radius: 40px;
            background: #f1f5f9;
            border: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .map-tab-btn.active-map {
            background: var(--vact-orange);
            color: white;
        }

        .map-container {
            display: none;
        }

        .map-container.active-map-container {
            display: block;
        }

        .divider-custom {
            width: 60px;
            height: 3px;
            background: var(--vact-orange);
            margin: 1rem 0;
        }

        @media (max-width: 768px) {
            .payment-method-tab {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <div id="wrapper">
        <?php include 'header.php'; ?>

        <!-- Inner Page Banner Area (Keep same style as careers) -->
        <div class="inner-page-banner-area" style="background-image: url('img/banner/5.jpg');">
            <div class="container">
                <div class="pagination-area">
                    <h1>Secure Payment Portal</h1>
                    <ul>
                        <li><a href="index.php">Home</a> /</li>
                        <li>Payment Portal</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Payment Portal Main Content -->
        <div class="contact-us-page2-area" style="padding: 50px 0;">
            <div class="container">
                <!-- Welcome & Info Header -->
                <div class="payment-header-glow">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="title-default-left-bold" style="color:#1e2a3a;">Welcome to VAct Technologies Payment Portal</h2>
                            <p class="mt-2" style="font-size: 1.1rem;">We are happy to know that you are interested in our <strong>PRODUCTS/SERVICES</strong>. Please visit our <a href="#" style="color:#F88100;">Terms & Conditions</a> to know more.</p>
                            <div class="divider-custom"></div>
                            <p><i class="fa fa-shield" aria-hidden="true"></i> 100% Secure Transaction | Instant Payment Confirmation</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge-gst"><i class="fa fa-credit-card"></i> 18% GST applicable</span>
                        </div>
                    </div>
                </div>

                <div class="row g-5">
                    <!-- Left Column: Payment Methods -->
                    <div class="col-xl-7 col-lg-7">
                        <div class="payment-card p-4 p-lg-5">
                            <h3 class="title-default-left title-bar-high" style="font-size: 1.8rem;">Select Payment Method</h3>
                            <p class="text-muted mb-4">Below are the charges that will be debited extra while you pay through Online/Digital Mode</p>

                            <!-- Payment Gateway Charges Summary -->
                            <div class="fee-table mb-4">
                                <h5><i class="fa fa-institution"></i> Payment Gateway Charges (excl. GST)</h5>
                                <div class="fee-row"><span>💳 Credit Card</span> <span><strong>2.50%</strong></span></div>
                                <div class="fee-row"><span>💳 Debit Card (Rupay)</span> <span><strong>0.50%</strong></span></div>
                                <div class="fee-row"><span>💳 Debit Card (Other)</span> <span><strong>1.10%</strong></span></div>
                                <div class="fee-row"><span>🏦 Net Banking (ICICI & HDFC)</span> <span><strong>1.55%</strong></span></div>
                                <div class="fee-row"><span>🏦 Net Banking (All Others)</span> <span><strong>1.35%</strong></span></div>
                                <div class="fee-row"><span>📱 Wallets</span> <span><strong>1.75%</strong></span></div>
                                <div class="fee-row"><span>🇮🇳 UPI / QR Code</span> <span><strong>0.50%</strong></span></div>
                                <div class="fee-row"><span>💳 Credit Card EMI</span> <span><strong>2.50%</strong></span></div>
                                <div class="fee-row bg-white mt-2" style="background:#fff8f0;"><span><i class="fa fa-gavel"></i> <strong>18% GST Extra on Every Transaction</strong></span> <span><strong>+18%</strong></span></div>
                            </div>

                            <!-- Method Tabs (Buttons) -->
                            <div class="mb-4 d-flex flex-wrap">
                                <div class="payment-method-tab active" data-method="upi">
                                    <i class="fa fa-mobile fa-lg"></i> UPI / QR Code
                                </div>
                                <div class="payment-method-tab" data-method="card">
                                    <i class="fa fa-credit-card"></i> Credit / Debit Card
                                </div>
                                <div class="payment-method-tab" data-method="netbanking">
                                    <i class="fa fa-university"></i> Net Banking
                                </div>
                                <div class="payment-method-tab" data-method="emi">
                                    <i class="fa fa-calendar"></i> Credit Card EMI
                                </div>
                            </div>

                            <!-- UPI / QR Section -->
                            <div id="method-upi" class="method-content active-method">
                                <div class="row align-items-center">
                                    <div class="col-md-5 text-center">
                                        <div class="qr-placeholder">
                                            <div class="qr-code-sim">
                                                <i class="fa fa-qrcode" style="font-size: 80px; color:#F88100;"></i>
                                            </div>
                                            <p><strong>Scan to Pay</strong></p>
                                            <div class="bg-light p-2 rounded-pill">
                                                <small><i class="fa fa-google"></i> vact@icici | <i class="fa fa-phone"></i> 7871909590@paytm</small>
                                            </div>
                                            <div class="mt-2">
                                                <span class="badge badge-success">UPI ID: vacttech@okhdfcbank</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <h5><i class="fa fa-qrcode text-primary-orange"></i> Pay via UPI / QR Code</h5>
                                        <p>Scan any UPI app (Google Pay, PhonePe, Paytm, BHIM) using QR code or use VPA ID: <strong>vact.autoedge@icici</strong></p>
                                        <div class="alert alert-warning mt-2">
                                            <i class="fa fa-info-circle"></i> UPI charges: <strong>0.50%</strong> + 18% GST applicable on convenience fee.
                                        </div>
                                        <div class="input-group mt-3">
                                            <input type="text" class="form-control" placeholder="Enter UTR / Transaction ID (Optional)" id="utrNum">
                                            <button class="btn btn-outline-primary" type="button" id="notifyPayBtn">Notify Payment</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Credit/Debit Card Section -->
                            <div id="method-card" class="method-content">
                                <div class="p-3">
                                    <h5><i class="fa fa-credit-card"></i> Card Payment</h5>
                                    <form id="cardPaymentForm">
                                        <div class="mb-3">
                                            <label>Card Number</label>
                                            <input type="text" class="form-control" placeholder="1234 5678 9012 3456" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3"><label>Expiry (MM/YY)</label><input type="text" class="form-control" placeholder="MM/YY"></div>
                                            <div class="col-md-6 mb-3"><label>CVV</label><input type="password" class="form-control" placeholder="***"></div>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="saveCard">
                                            <label class="form-check-label">Save card for future payments</label>
                                        </div>
                                        <button type="button" class="btn-pay-now" id="simulateCardPay">Pay Now (Demo)</button>
                                        <p class="text-muted small mt-2">🔒 Secure gateway | 2.5% (Credit) / 0.5%-1.1% (Debit) + GST</p>
                                    </form>
                                </div>
                            </div>

                            <!-- Net Banking -->
                            <div id="method-netbanking" class="method-content">
                                <h5><i class="fa fa-university"></i> Net Banking</h5>
                                <select class="form-select mb-3" id="bankSelect">
                                    <option>State Bank of India (SBI)</option>
                                    <option>ICICI Bank (1.55% + GST)</option>
                                    <option>HDFC Bank (1.55% + GST)</option>
                                    <option>Axis Bank</option>
                                    <option>Other Banks (1.35% + GST)</option>
                                </select>
                                <button type="button" class="btn-pay-now" id="netbankingPayBtn">Proceed to Bank</button>
                            </div>

                            <!-- EMI Section -->
                            <div id="method-emi" class="method-content">
                                <h5><i class="fa fa-calendar-check-o"></i> Credit Card EMI</h5>
                                <p>Convert your purchase into easy EMIs. Available for all major credit cards (HDFC, ICICI, SBI, Axis).</p>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label>Select Tenure</label>
                                        <select class="form-select">
                                            <option>3 Months</option>
                                            <option>6 Months</option>
                                            <option>9 Months</option>
                                            <option>12 Months</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label>Card Issuer</label>
                                        <select class="form-select">
                                            <option>HDFC Bank</option>
                                            <option>ICICI Bank</option>
                                            <option>SBI Card</option>
                                            <option>Axis Bank</option>
                                        </select>
                                    </div>
                                </div>
                                <button class="btn-pay-now mt-2" id="emiPayBtn">Pay with EMI →</button>
                                <div class="alert alert-info mt-3"><i class="fa fa-info-circle"></i> Processing fee 2.50% + GST applicable. T&amp;C apply.</div>
                            </div>

                            <div class="text-center mt-4 pt-2 border-top">
                                <!-- Pay Now Button (Global) -->
                                <button class="btn-pay-now mt-4" id="globalPayNow"><i class="fa fa-arrow-right"></i> PAY NOW </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Office Locations, Dual Maps, Enquiry Form -->
                    <div class="col-xl-5 col-lg-5">
                        <div class="payment-card p-4">
                            <!-- Office Locations -->
                            <div class="office-locations-section">
                                <h5 class="title-default-left" style="font-size: 1.3rem;"><i class="fa fa-location-arrow"></i> Office Locations</h5>

                                <!-- Chennai Office -->
                                <div class="office-card">
                                    <i class="fa fa-building-o" style="color:#008FCA;"></i>
                                    <strong>Chennai:</strong>
                                    <span>The Hive L3 VR Chennai, Anna Nagar West, Chennai, Tamil Nadu 600040</span>
                                    <div class="mt-2">
                                        <a href="https://maps.app.goo.gl/jC9C27yCZL2bAEG59" target="_blank" class="btn btn-sm btn-link" style="color:#F88100; padding-left:0;">
                                            <i class="fa fa-map-marker"></i> Google Maps →
                                        </a>
                                    </div>
                                </div>

                                <!-- Coimbatore Office -->
                                <div class="office-card">
                                    <i class="fa fa-building-o" style="color:#008FCA;"></i>
                                    <strong>Coimbatore:</strong>
                                    <span>145 Saradha Mill Road, Sundarapuram Post, Coimbatore-641024</span>
                                    <div class="mt-2">
                                        <a href="https://maps.app.goo.gl/qHmbmyCoGvfG3BGk8" target="_blank" class="btn btn-sm btn-link" style="color:#F88100; padding-left:0;">
                                            <i class="fa fa-map-marker"></i> Google Maps →
                                        </a>
                                    </div>
                                </div>

                                <!-- Phone Support -->
                                <div class="office-card mt-3">
                                    <i class="fa fa-phone-square" style="color:#008FCA;"></i>
                                    <strong>Phone Support:</strong>
                                    <span>+91 7871909590 | +91 9600100882</span><br>
                                    <small class="text-muted">Mon-Sat: 9AM - 7PM</small>
                                </div>
                            </div>

                            <!-- Dual Map Section - Chennai & Coimbatore Tabs -->
                            <div class="map-section mt-5">
                                <h5 class="title-default-left" style="font-size: 1.1rem;"><i class="fa fa-map"></i> Locate Us</h5>
                                <div class="d-flex gap-2 mb-3">
                                    <button class="map-tab-btn active-map" id="chennaiMapTab">📍 Chennai Office</button>
                                    <button class="map-tab-btn" id="coimbatoreMapTab">📍 Coimbatore Office</button>
                                </div>
                                
                                <!-- Chennai Map -->
                                <div id="chennai-map" class="map-container active-map-container mt-4" style="border-radius: 20px; overflow: hidden; height: 250px;">
                                    <iframe 
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.706727429987!2d80.210543!3d13.082680!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5265d0c0b0f9e7%3A0x7b5c8e2f1a3b9c4d!2sVR%20Chennai%2C%20Anna%20Nagar%20West!5e0!3m2!1sen!2sin!4v1699999999999!5m2!1sen!2sin" 
                                        width="100%" 
                                        height="250" 
                                        style="border:0; display: block;" 
                                        allowfullscreen="" 
                                        loading="lazy" 
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                                
                                <!-- Coimbatore Map -->
                                <div id="coimbatore-map" class="map-container" style="border-radius: 20px; overflow: hidden; height: 250px;">
                                    <iframe 
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.123456789012!2d76.956543!3d10.987654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859af2f971a6b%3A0x2f1c8e3e5a7b9c4d!2s145%2C%20Saradha%20Mill%20Rd%2C%20Sundarapuram%2C%20Coimbatore!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                                        width="100%" 
                                        height="250" 
                                        style="border:0; display: block;" 
                                        allowfullscreen="" 
                                        loading="lazy" 
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                                <div class="text-center mt-2">
                                    <small class="text-muted" id="mapLocationLabel">📍 Chennai Office (Main Center)</small>
                                </div>
                            </div>

                            <!-- Contact/Enquiry Form -->
                            <div class="enquiry-form-section mt-4">
                                <h5 class="title-default-left" style="font-size: 1.1rem;"><i class="fa fa-envelope-o"></i> Quick Enquiry</h5>
                                <form id="quick-enquiry-form" class="mt-3">
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Your Name *" required id="enq-name">
                                    </div>
                                    <div class="mb-3">
                                        <input type="email" class="form-control" placeholder="Email Address *" required id="enq-email">
                                    </div>
                                    <div class="mb-3">
                                        <input type="tel" class="form-control" placeholder="Phone Number" id="enq-phone">
                                    </div>
                                    <div class="mb-3">
                                        <select class="form-select" id="enq-subject">
                                            <option value="Course Enquiry">Course Enquiry</option>
                                            <option value="Product Purchase">Product Purchase (AutoEdge Board)</option>
                                            <option value="Corporate Training">Corporate Training</option>
                                            <option value="Support">Technical Support</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <textarea class="form-control" rows="3" placeholder="Your Message..." id="enq-message"></textarea>
                                    </div>
                                    <button type="submit" class="btn-pay-now" style="background:#F88100; border:none; padding:12px; width:100%; border-radius:40px; color:white; font-weight:600;">
                                        <i class="fa fa-paper-plane"></i> Send Message
                                    </button>
                                </form>
                                <div id="form-feedback" class="mt-2 text-center"></div>
                            </div>

                          
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </div>

    <!-- Scripts (unchanged from original plus custom dynamic payment simulation) -->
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
        // Method Toggle Logic
        $('.payment-method-tab').on('click', function() {
            var method = $(this).data('method');
            $('.payment-method-tab').removeClass('active');
            $(this).addClass('active');
            $('.method-content').removeClass('active-method');
            if (method === 'upi') {
                $('#method-upi').addClass('active-method');
                updateGatewayForMethod('upi');
            } else if (method === 'card') {
                $('#method-card').addClass('active-method');
                updateGatewayForMethod('card');
            } else if (method === 'netbanking') {
                $('#method-netbanking').addClass('active-method');
                updateGatewayForMethod('netbanking');
            } else if (method === 'emi') {
                $('#method-emi').addClass('active-method');
                updateGatewayForMethod('emi');
            }
        });

        // Function to update Gateway charges (dummy)
        function updateGatewayForMethod(methodType) {
            console.log("Gateway updated for:", methodType);
        }

        $('#simulateCardPay, #globalPayNow, #netbankingPayBtn, #emiPayBtn').on('click', function(e) {
            e.preventDefault();
            alert(`✅ Payment Initiated! (Demo) Amount will be processed via secure gateway.\n\nFor support contact: +91 7871909590`);
        });

        $('#notifyPayBtn').on('click', function() {
            let utr = $('#utrNum').val();
            if (utr) alert(`Thank you! We received UTR: ${utr}. Payment confirmation within 2 hours.`);
            else alert(`Please share UTR / Screenshot to accounts@vacttech.com for manual confirmation.`);
        });

        // Dual Map Toggle Functionality
        $('#chennaiMapTab').on('click', function() {
            $('#chennaiMapTab').addClass('active-map');
            $('#coimbatoreMapTab').removeClass('active-map');
            $('#chennai-map').addClass('active-map-container');
            $('#coimbatore-map').removeClass('active-map-container');
            $('#mapLocationLabel').text('📍 Chennai Office (Main Center)');
        });

        $('#coimbatoreMapTab').on('click', function() {
            $('#coimbatoreMapTab').addClass('active-map');
            $('#chennaiMapTab').removeClass('active-map');
            $('#coimbatore-map').addClass('active-map-container');
            $('#chennai-map').removeClass('active-map-container');
            $('#mapLocationLabel').text('📍 Coimbatore Office (Sundarapuram)');
        });

        // Enquiry Form Submission
        document.getElementById('quick-enquiry-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('enq-name').value;
            const email = document.getElementById('enq-email').value;
            if (name && email) {
                document.getElementById('form-feedback').innerHTML = '<div class="alert alert-success">✅ Thank you! Our team will contact you shortly.</div>';
                this.reset();
                setTimeout(() => {
                    document.getElementById('form-feedback').innerHTML = '';
                }, 5000);
            } else {
                document.getElementById('form-feedback').innerHTML = '<div class="alert alert-danger">⚠️ Please fill required fields.</div>';
            }
        });
    </script>
</body>


<!-- Mirrored from www.radiustheme.com/demo/html/academics/academics/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Apr 2026 09:25:40 GMT -->

</html>