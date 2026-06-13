<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <?php
    // Dynamic Meta Tags based on current page
    $page = basename($_SERVER['PHP_SELF'], '.php');
    
    $meta_titles = [
        'index' => 'R2Win - Leading WhatsApp, SMS & Chatbot Automation Provider',
        'about' => 'About R2Win – Leading WhatsApp, SMS & Chatbot Automation Provider',
        'contact' => 'Contact R2Win – WhatsApp, SMS & Chatbot Solutions Provider',
        'whatsapp-chat-bot' => 'WhatsApp Chat Bot - R2Win Digital Communication Solutions',
        'qr-code-backed-gamification' => 'QR Code Backed Gamification - R2Win',
        'channel-partner-engagement' => 'Channel Partner Engagement - R2Win',
        'retailrevive-pro' => 'RetailRevive Pro - R2Win',
        'career' => 'Careers at R2Win - Join Our Team'
    ];
    
    $meta_descriptions = [
        'index' => 'R2Win offers transactional WhatsApp, SMS, and custom chatbot solutions to automate customer interactions and enhance business communication.',
        'about' => 'Learn more about R2Win, a trusted provider of transactional WhatsApp, SMS, and customized chatbot solutions designed to simplify customer communication and boost business automation.',
        'contact' => 'Get in touch with R2Win for transactional WhatsApp, SMS, and custom chatbot solutions. Fast onboarding, scalable automation, and expert support.',
        'whatsapp-chat-bot' => 'Engage customers on WhatsApp with R2Win\'s automated chat bot solutions for seamless customer communication.',
        'qr-code-backed-gamification' => 'Revolutionary QR code gamification for lead generation and customer engagement.',
        'channel-partner-engagement' => 'Streamline partner management with R2Win\'s channel partner engagement platform.',
        'retailrevive-pro' => 'Revitalize retail customer relationships with comprehensive engagement solutions.',
        'career' => 'Explore career opportunities at R2Win and join our innovative team.'
    ];
    
    $title = isset($meta_titles[$page]) ? $meta_titles[$page] : 'R2Win - Digital Communication Solutions';
    $description = isset($meta_descriptions[$page]) ? $meta_descriptions[$page] : 'R2Win provides advanced digital communication solutions for businesses.';
    ?>
    <meta name="description" content="<?php echo $description; ?>">
    <meta name="keywords" content="WhatsApp Business API, SMS messaging, chatbot automation, transactional messaging, customer engagement, R2Win">
    <meta name="author" content="R2Win">
    <!-- Page Title -->
    <title><?php echo $title; ?></title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
    <link href="css/all.min.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="css/mousecursor.css">
    <!-- Main Custom Css -->
    <link href="css/custom.css" rel="stylesheet" media="screen">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="images/loader.svg" alt=""></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Header Start -->
    <header class="main-header">
        <div class="header-sticky">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <!-- Logo Start -->
                    <a class="navbar-brand" href="./">
                        <img src="images/logo.png" alt="Logo" class="img-fluid" style="max-width: 30%;">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                                <!-- <li class="nav-item submenu"><a class="nav-link" href="./">Home</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="index.html">Home - Main</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#">Home -
                                                Image</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#">Home -
                                                Slider</a></li>
                                    </ul>
                                </li> -->

                                

                                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                               
                                <li class="nav-item submenu"><a class="nav-link" href="#">Products</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="whatsapp-chat-bot.php">WhatsApp Chat Bot</a></li>
                                        <li class="nav-item"><a class="nav-link" href="qr-code-backed-gamification.php">QR Code Backed Gamification</a></li>
                                        <li class="nav-item"><a class="nav-link" href="channel-partner-engagement.php">Channel Partner Engagement</a></li>
                                        <li class="nav-item"><a class="nav-link" href="retailrevive-pro.php">RetailRevive Pro</a></li>
                                    </ul>
                                </li>
                                 <li class="nav-item"><a class="nav-link" href="career.php">Career</a></li>
                                <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                            </ul>
                        </div>

                        <!-- Header Social Box Start -->
                        <div class="header-social-box d-inline-flex">
                            <!-- Header Social Links Start -->
                            <div class="header-social-links">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                </ul>
                            </div>
                            <!-- Header Social Links End -->

                            <!-- Header Btn Start -->
                            <div class="header-btn">
                                <!-- Toggle Button trigger modal Start -->
                                <button class="btn btn-popup" type="button" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><img
                                        src="images/header-btn-dot.svg" alt=""></button>
                                <!-- Toggle Button trigger modal End -->

                                <!-- Header Sidebar Start -->
                                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight">
                                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                        aria-label="Close"></button>

                                    <div class="offcanvas-body">
                                        <!-- Header Contact Box Start -->
                                        <div class="header-contact-box">
                                            <div class="icon-box">
                                                <img src="images/icon-phone-accent.svg" alt="">
                                            </div>
                                            <div class="header-contact-box-content">
                                                <h3>phone</h3>
                                                <p>+91 97936 71444</p>
                                            </div>
                                        </div>
                                        <!-- Header Contact Box End -->

                                        <!-- Header Contact Box Start -->
                                        <div class="header-contact-box">
                                            <div class="icon-box">
                                                <img src="images/icon-mail-accent.svg" alt="">
                                            </div>
                                            <div class="header-contact-box-content">
                                                <h3>email</h3>
                                                <p>info@r2win.com</p>
                                            </div>
                                        </div>
                                        <!-- Header Contact Box End -->

                                        <!-- Header Contact Box Start -->
                                        <div class="header-contact-box">
                                            <div class="icon-box">
                                                <img src="images/icon-location-accent.svg" alt="">
                                            </div>
                                            <div class="header-contact-box-content">
                                                <h3>address</h3>
                                                <p>R2Win Digital Pvt Limited, 2nd Floor, Galaxy Business Park, Sushil Marg, Block A, Industrial Area, Sector 62, Noida, UP - 201309</p>
                                            </div>
                                        </div>
                                        <!-- Header Contact Box End -->

                                        <!-- Header Social Links Start -->
                                        <div class="header-social-links sidebar-social-links">
                                            <h3>stay connected</h3>
                                            <ul>
                                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                            </ul>
                                        </div>
                                        <!-- Header Social Links End -->
                                    </div>
                                </div>
                                <!-- Header Sidebar End -->
                            </div>
                            <!-- Header Btn End -->
                        </div>
                        <!-- Header Social Box End -->
                    </div>
                    <!-- Main Menu End -->
                    <div class="navbar-toggle"></div>
                </div>
            </nav>
            <div class="responsive-menu"></div>
        </div>
    </header>
    <!-- Header End -->