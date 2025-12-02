<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  
<head>
    <!-- Site Title-->
    <title>kglobal Capital</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="#assets/theme/petron/site/images/logo.png" type="image/x-icon">
    <!-- Stylesheets-->
    <link rel="stylesheet" type="text/css" href="http://fonts.googleapis.com/css?family=Open+Sans:400,700%7CExo+2:100,300,500,700,100italic,300italic%7CMontserrat:400,700">
    <link rel="stylesheet" href="assets/theme/petron/site/css/fonts.css">
    <link rel="stylesheet" href="assets/theme/petron/site/css/bootstrap.css">
    <link rel="stylesheet" href="assets/theme/petron/site/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Language Selector Styles */
        .language-selector {
            position: relative;
            display: inline-block;
            margin-left: 20px;
        }
        .language-btn {
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 5px 10px;
            font-size: 14px;
        }
        .language-dropdown {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 120px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            right: 0;
        }
        .language-dropdown a {
            color: black;
            padding: 8px 12px;
            text-decoration: none;
            display: block;
        }
        .language-dropdown a:hover {
            background-color: #f1f1f1;
        }
        .language-selector:hover .language-dropdown {
            display: block;
        }
        
        /* Product Slider Styles */
        .product-slider {
            background: #f8f9fa;
            padding: 30px 0;
            margin-bottom: 40px;
        }
        .product-slider h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 15px;
            transition: transform 0.3s;
            
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-image {
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
        }
        .product-image img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .product-info {
            padding: 15px;
        }
        .product-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .product-price {
            font-size: 18px;
            color: #b8860b;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .product-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            height: 60px;
            overflow: hidden;
        }
        .buy-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background: #b8860b;
            color: white;
            text-align: center;
            border-radius: 4px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .buy-btn:hover {
            background: #996515;
            color: white;
            text-decoration: none;
        }
        .slick-prev:before, .slick-next:before {
            color: #b8860b !important;
            font-size: 24px !important;
        }
        .slick-dots li button:before {
            color: #b8860b !important;
        }
    </style>
    <meta name="google-site-verification" content="mS389dkxEoO1bdRlGWBM9mBbsqTlP6i_merb9NWtDGE" />
</head>
<body>
    <div class="preloader">
      <div class="preloader-body">
        <div class="preloader-item">
          <div class="diamond"></div>
          <div class="diamond"></div>
          <div class="diamond"></div>
        </div>
      </div>
    </div>
    <div class="page">
      <!-- Product Slider Section -->
      <section class="product-slider">
        <div class="container">
          <h2 data-translate="featured_products">Featured Products</h2>
          <div class="products-carousel">
            <!-- Product 1 -->
            <div class="product-card">
              <div class="product-image">
                <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/product-featured-99.jpg" alt="Product 1">
              </div>
              <div class="product-info">
                <h3 class="product-title" data-translate="product1_title">Order Electronic device</h3>
                <div class="product-price">rwf199.99--<strike style="color: red; font-size: small;">$249.99</strike></div>
                <p class="product-description" data-translate="product1_desc">High-quality business suit for professional occasions. Available in multiple sizes and colors.</p>
                <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=1" class="buy-btn" data-translate="buy_now">Buy Now</a>
              </div>
            </div>
            
            <!-- Product 2 -->
            <div class="product-card">
              <div class="product-image">
                <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/product-featured-85.jpg" alt="Product 2">
              </div>
              <div class="product-info">
                <h3 class="product-title" data-translate="product2_title">Best Choice</h3>
                <div class="product-price">$149.99--<strike style="color: red; font-size: small;">$199.99</strike></div>
                <p class="product-description" data-translate="product2_desc">Genuine leather briefcase with multiple compartments for your business essentials.</p>
                <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=2" class="buy-btn" data-translate="buy_now">Buy Now</a>
              </div>
            </div>
            
            <!-- Product 3 -->
            <div class="product-card">
              <div class="product-image">
                <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/product-featured-95.jpg" alt="Product 3">
              </div>
              <div class="product-info">
                <h3 class="product-title" data-translate="product3_title">Best HeadSet </h3>
                <div class="product-price">$249.99--<strike style="color: red; font-size: small;">$299.99</strike></div>
                <p class="product-description" data-translate="product3_desc">Elegant timepiece with stainless steel band and sapphire crystal glass.</p>
                <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=3" class="buy-btn" data-translate="buy_now">Buy Now</a>
              </div>
            </div>
             <div class="product-card">
              <div class="product-image">
                <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/product-featured-98.jpg" alt="Product 1">
              </div>
              <div class="product-info">
                <h3 class="product-title" data-translate="product1_title">Premium Business Suit</h3>
                <div class="product-price">$199.99--<strike style="color: red; font-size: small;">$249.99</strike></div>
                <p class="product-description" data-translate="product1_desc">High-quality business suit for professional occasions. Available in multiple sizes and colors.</p>
                <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=1" class="buy-btn" data-translate="buy_now">Buy Now</a>
              </div>
            </div>
            
            <!-- Product 2 -->
            <div class="product-card">
              <div class="product-image">
                <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/product-featured-94.jpg" alt="Product 2">
              </div>
              <div class="product-info">
                <h3 class="product-title" data-translate="product2_title">WD Element</h3>
                <div class="product-price">$149.99--<span><strike style="color: red; font-size: small;">$199.99</strike></span></div>
                <p class="product-description" data-translate="product2_desc">Genuine leather briefcase with multiple compartments for your business essentials.</p>
                <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=2" class="buy-btn" data-translate="buy_now">Buy Now</a>
              </div>
            </div>
            
            <!-- Product 3 -->
            <div class="product-card">
              <div class="product-image">
                <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/slider-1.jpg" alt="Product 3">
              </div>
              <div class="product-info">
                <h3 class="product-title" data-translate="product3_title">Executive Watch</h3>
                <div class="product-price">$249.99--<strike style="color: red; font-size: small;">$299.99</strike></div>
                <p class="product-description" data-translate="product3_desc">Elegant timepiece with stainless steel band and sapphire crystal glass.</p>
                <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=3" class="buy-btn" data-translate="buy_now">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Page Header-->
      <header class="section page-header" id="home">
        <!-- RD Navbar-->
        <div class="rd-navbar-wrap">
          <nav class="rd-navbar rd-navbar-classic" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static" data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="40px" data-xl-stick-up-offset="40px" data-xxl-stick-up-offset="40px" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
            <div class="rd-navbar-main">
              <!-- RD Navbar Panel-->
              <div class="rd-navbar-panel">
                <!-- RD Navbar Toggle-->
                <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-outer"><span></span></button>
                <!-- RD Navbar Brand-->
                <div class="rd-navbar-brand">
                    <a class="rd-nav-link" href="#home">
                        <img class="brand-logo-dark" src="assets/theme/petron/site/images/logo1.jpg" style="height:100px; width: 100px;" alt="" width="75" height="8" srcset="#https://crystalcryptocoin.com/assets/theme/petron/site/images/logo-default-210x76.png 2x"/>
                    </a>
                </div>
              </div>
              <div class="rd-navbar-nav-outer">
                <!-- RD Navbar Nav-->
                <ul class="rd-navbar-nav">
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#home" data-translate="home">Home</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#aboutus" data-translate="about_us">About Us</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#themarket" data-translate="the_market">The Market</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#services" id="services" data-translate="our_services">Our Services</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#pack" data-translate="packages">Packages</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#contact" data-translate="contact">Contact</a>
                  </li>
                  <li class="rd-nav-item">
                   <div class="language-selector">
    <button class="language-btn" data-translate="language" style="background-color: yellowgreen;">
        Language <i class="fas fa-chevron-down"></i>
    </button>
    <div class="language-dropdown">
        <a href="#" onclick="changeLanguage('en')" data-translate="english">🇬🇧 English</a>
        <a href="#" onclick="changeLanguage('fr')" data-translate="french">🇫🇷 French</a>
        <a href="#" onclick="changeLanguage('rw')" data-translate="kinyarwanda">🇷🇼 Kinyarwanda</a>
    </div>
</div>
                  </li>
                  <li class="rd-nav-item"><a class="button button-primary" href="office/login.php" data-translate="login" style="height: 25px;">LOGIN</a>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
        </div>
      </header>

      <!-- Slider-->
      <section class="section bg-gray-800">
        <div class="slick-group-slider bg-gray-700">
          <div class="carousel-parent-outer">
            <svg class="carousel-parent-shape" width="1216px" height="625px" viewBox="0 0 1216 625" preserveAspectRatio="none">
              <path fill-rule="evenodd" d="M-0.000,311.382 C-0.000,311.382 62.999,372.037 102.727,273.078 C118.498,233.793 168.280,306.657 186.342,249.138 C203.245,195.310 231.848,195.447 246.067,143.801 C266.856,68.285 291.661,3.867 310.569,0.159 C341.089,-5.826 374.891,182.287 422.852,134.224 C468.160,88.821 511.245,170.842 535.135,177.317 C545.468,180.117 579.312,194.321 613.972,189.287 C635.941,186.097 655.397,155.251 678.475,172.529 C726.537,208.512 730.880,342.989 781.202,397.567 C807.168,425.730 831.757,373.189 862.428,356.869 C890.078,342.156 923.937,365.255 946.043,356.869 C975.409,345.727 998.875,341.716 1015.324,294.624 C1027.442,259.931 1032.880,184.101 1048.770,155.771 C1068.789,120.077 1110.838,156.070 1129.996,129.436 C1169.461,74.571 1216.000,43.251 1216.000,43.251 L1216.000,624.999 L-0.000,624.999 L-0.000,311.382 Z"></path>
            </svg>
            <div class="parallax-scene parallax-scene-js" data-scalar-x="5" data-scalar-y="10">
              <div class="layer-1">
                <div class="layer" data-depth=".55"><img src="#assets/theme/petron/site/images/logo.png" alt="" width="424" height="427"/>
                </div>
              </div>
              <div class="layer-2">
                <div class="layer" data-depth=".25"><img src="#assets/theme/petron/site/images/logo.png" alt="" width="424" height="427"/>
                </div>
              </div>
              <div class="layer-3">
                <div class="layer" data-depth=".2"><img src="#assets/theme/petron/site/images/logo.png" alt="" width="424" height="427"/>
                </div>
              </div>
              <div class="layer-4">
                <div class="layer" data-depth=".25"><img src="#assets/theme/petron/site/images/logo.png" alt="" width="424" height="427"/>
                </div>
              </div>
            </div>
            <div class="slick-slider carousel-parent" data-arrows="true" data-loop="true" data-autoplay="true" data-dots="true" data-swipe="true" data-items="1" data-fade="true" data-child="#slider-child-carousel" data-for="#slider-child-carousel">
              <div>
                <div class="slick-slide-caption">
                  <h6 data-translate="platform_name">Kglobal Capital Intelligence Platform</h6>
                  <h1 data-translate="network_title">Entrepreneurs Mastermind Network</h1>
                  <h3 class="decoration-heading-1" data-translate="future_is_now">Future Is Now</h3>
                  <p data-translate="network_description">The Entrepreneurs mastermind Network is a group of Entreprenuers that have putted the efforts together for the purpose of personal development and business expansion from helping each others through Mentorship, Advice, Marketing, and Financial Support.</p>
                  <div class="slick-slide-caption__footer"><a class="button button-primary" href="office/register.php" data-translate="register">Register</a></div>
                </div>
              </div>
              <div>
                <div class="slick-slide-caption">
                  <h6 data-translate="platform_name">Kglobal Capital Intelligence Platform</h6>
                  <h1 data-translate="ikimina_title">Ikimina Online</h1>
                  <h3 class="decoration-heading-1" data-translate="business_24h">Your business is 24 hours</h3>
                  <p data-translate="ikimina_description">Gives you opportunity to connect with new people and grow financially together while saving and accessing quick and easy loan & having financial support in case of emergance and difficulity and for growth.</p>
                  <div class="slick-slide-caption__footer"><a class="button button-primary" href="office/login.php" data-translate="your_login">Your LOGIN</a></div>
                </div>
              </div>
              <div>
                <div class="slick-slide-caption">
                  <h6 data-translate="platform_name">Kglobal Capital Intelligence Platform</h6>
                  <h1 data-translate="capacity_title">Capacity Building</h1>
                  <h3 class="decoration-heading-1" data-translate="mentorship">mentorship</h3>
                  <p data-translate="capacity_description">capacity building is essential for the growth and success of any business. Entrepreneurs need access to resources, support, and expertise to thrive in today's competitive market.</p>
                  <div class="slick-slide-caption__footer"><a class="button button-primary" href="office/register.php" data-translate="be_part">Be part of it</a></div>
                </div>
              </div>
              <div>
                <div class="slick-slide-caption">
                  <h6 data-translate="ecommerce_platform">E-commerce Platform</h6>
                  <h1 data-translate="global_shop">Global Shop</h1>
                  <h3 class="decoration-heading-1" data-translate="buy_sell">Buy And Sell</h3>
                  <p data-translate="global_shop_desc">You Have An Opportunities To Integrate With GLOBAL SHOP By Buying Your Desirable Product And Selling For Profit.</p>
                  <div class="slick-slide-caption__footer"><a class="button button-primary" href="office/eCommerceSite-PHP/eCommerceSite-PHP/" data-translate="visit_now">Visite Now</a></div>
                </div>
              </div>
            </div>
          </div>
          <div class="slick-slider carousel-child" id="slider-child-carousel" data-for=".carousel-parent" data-arrows="false" data-loop="true" data-dots="false" data-swipe="false" data-fade="true" data-items="1" data-slide-to-scroll="1">
            <div class="item" style="background-image: url(assets/theme/petron/site/images/cfg.jpg);"></div>
            <div class="item" style="background-image: url(assets/theme/petron/site/images/cfge.jpg);"></div>
            <div class="item" style="background-image: url(assets/theme/petron/site/images/slider-slide-1.jpg);"></div>
            <div class="item" style="background-image: url(assets/theme/petron/site/images/slider-slide-2.jpg);"></div>
          </div>
        </div>
      </section>

      <!-- Welcome-->
      <section class="section section-md bg-white" id="aboutus">
          <h6 class="wow fadeInUpSmall" align="center"><b data-translate="about">About</b> <span style="color: brown;" data-translate="us">Us</span> </h6><br>
        <div class="container">
          <div class="row row-50 justify-content-center flex-md-row-reverse align-items-center">
            <div class="col-md-10 col-lg-6">
              <p class="text-initial-letter"><span style="color: brown;">K</span><span data-translate="about_text1">global capital is a company established to help people create wealth through ikimina online and mastermind network platform.</span></p>
              <p data-translate="about_text2">We are a company established to help people create wealth through ikimina online and mastermind network platform. Those looking for a solid business to park your funds for the benefit of those united into the avenue, we present here some information about ikimina online and mastermind network and how they can add to your existing portfolio with the hope that it would get you interested. Our company is one of the fastest growing companies worldwide. We accept our members around the globe for Stability Company. Our company is an advisory firm in capacity building, marketing and online E-commerce with the objective of aggressive growth. Our company's mission is the provision of qualitative, competitive and absolutely legal services on the territory of Rwanda and different countries of the world, that's why the work of branches in various places are strictly organized.</p>
              <p><b><a href="https://crystalforexglobal.com/Crystal Forex Global.pdf" target="_blank" data-translate="download_presentation">Download Our Business Presentation</a></b></p>

              <div class="divider-modern"></div>
              <div class="group group-middle"><a class="button button-primary" href="office/register.php" data-translate="be_part">Be part of it</a><a class="button button-default-outline" href="office/login.php" data-translate="back_office">Back Office</a></div>
            </div>
            <div class="col-md-10 col-lg-6">
              <div class="image-group-1"><img class="wow fadeIn" src="assets/theme/petron/site/images/slider-slide-1.jpg" alt="" width="399" height="307"/>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- How it works-->
      <section class="section section-lg bg-white text-center">
        <div class="container container-md-smaller">
          <div class="row justify-content-center">
            <div class="col-sm-10 col-md-12">
              <h6 class="wow fadeInUpSmall" data-translate="intelligence_platform">Intelligence Platform</h6>
              <h2 class="wow fadeInUpSmall" data-wow-delay=".1s"><span class="d-inline-block" style="max-width: 570px;" data-translate="advantages_title">Advantages of being a part of The Ikimina online platform</span></h2>
            </div>
          </div>

          <ul class="list-steps">
            <li class="list-steps__item wow fadeInLeftSmall" data-wow-delay=".1s">
              <div class=""><p style="font-size: 60px; color: rgb(139, 138, 136);">01</p></div>
              <div class="list-steps__item-divider"></div>
              <div class="list-steps__item-main">
                <h4 data-translate="easy_loans">Easy and quick loans</h4>
                <p data-translate="easy_loans_desc">with ikimina online you get access to a quick loan just on your phone without any delay</p>
              </div>
            </li>
            <li class="list-steps__item wow fadeInLeftSmall" data-wow-delay=".2s">
              <div class=""><p style="font-size: 60px; color: rgb(139, 138, 136);">02</p></div>
              <div class="list-steps__item-divider"></div>
              <div class="list-steps__item-main">
                <h4 data-translate="financial_support">Financial support</h4>
                <p data-translate="financial_support_desc">this is the best part of all because we set a side some finances from our members and donants to support our members in the time of struggles,difficulities, emergence and for the growth to those with briliant ideas and in need of capital.</p>
              </div>
            </li>
            <li class="list-steps__item wow fadeInLeftSmall" data-wow-delay=".3s">
              <div class=""><p style="font-size: 60px; color: rgb(139, 138, 136);">03</p></div>
              <div class="list-steps__item-divider"></div>
              <div class="list-steps__item-main">
                <h4 data-translate="agent_program">Agent program</h4>
                <p data-translate="agent_program_desc">The agent program is an organized process in which members can become agent earn money and get rewarded for spreading the word and support our members.</p>
              </div>
            </li>
          </ul>
          <ul class="list-steps">
            <li class="list-steps__item wow fadeInLeftSmall" data-wow-delay=".1s">
              <div class=""><p style="font-size: 60px; color: rgb(139, 138, 136);">04</p></div>
              <div class="list-steps__item-divider"></div>
              <div class="list-steps__item-main">
                <h4 data-translate="instant_deposits">Instant Deposits</h4>
                <p data-translate="instant_deposits_desc">Every time a deposit is made in your name, your account is updated according the value of the deposit made without any delay or hassle, you are the Boss!</p>
              </div>
            </li>
            <li class="list-steps__item wow fadeInLeftSmall" data-wow-delay=".2s">
              <div class=""><p style="font-size: 60px; color: rgb(139, 138, 136);">05</p></div>
              <div class="list-steps__item-divider"></div>
              <div class="list-steps__item-main">
                <h4 data-translate="instant_transfers">Instant transfers</h4>
                <p data-translate="instant_transfers_desc">Every time you request a transfer, Money is sent to your mobile money account instantly within 24hours.</p>
              </div>
            </li>
            <li class="list-steps__item wow fadeInLeftSmall" data-wow-delay=".3s">
              <div class=""><p style="font-size: 60px; color: rgb(139, 138, 136);">06</p></div>
              <div class="list-steps__item-divider"></div>
              <div class="list-steps__item-main">
                <h4 data-translate="competitive_rates">Competitive rates</h4>
                <p data-translate="competitive_rates_desc">We provide the best rates for loan and saving returns, unlike many financial management society companies that promise to double your money and steal what's yours. Avoid such risky ventures And work with us.</p>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <!-- Most Popular Guides-->
      <section class="section parallax-container section-md bg-gray-700 section-overlay-3 text-center" data-parallax-img="https://CrystalCryptoCoin.com/assets/theme/petron/site/images/features-parallax-1.jpg" id="themarket">
        <div class="parallax-content">
          <div class="container">
            <h6 data-translate="our_market">OUR MARKET</h6>
            <h2 data-translate="why_join">Why <strong>join</strong> the Entrepreneurs Mastermind Network?</h2>
            <p data-translate="join_reasons">access to finance, networking opportunity with like minded people, strategic saving opportunity for your business growth, access to professional marketing strategy,consultancy and mentorship, access to entrepreneurial conferences,workshops and summit , etc.</p>
            <!-- Bootstrap collapse-->
            <div class="card-group-custom card-group-line" id="accordion-guide" role="tablist" aria-multiselectable="true">
              <div class="row row-5 justify-content-center">
                <div class="col-sm-10 col-lg-6">
                  <!-- Bootstrap card-->
                  <article class="card card-custom card-line">
                    <div class="card-header" id="accordion-guideHeading1" role="tab">
                      <div class="card-title"><a role="button" data-toggle="collapse" data-parent="#accordion-guide" href="#accordion-guideCollapse1" aria-controls="accordion-guideCollapse1" aria-expanded="true"><span data-translate="access_funds">Access to funds</span><div class="card-arrow"></div></a>
                      </div>
                    </div>
                    <div class="collapse show" id="accordion-guideCollapse1" role="tabpanel" aria-labelledby="accordion-guideHeading1">
                      <div class="card-body">
                        <p data-translate="access_funds_desc">through mastermind network we connect you with pontetial investors and available funding companies for your business venture.</p>
                      </div>
                    </div>
                  </article>
                  <!-- Bootstrap card-->
                  <article class="card card-custom card-line">
                    <div class="card-header" id="accordion-guideHeading2" role="tab">
                      <div class="card-title"><a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion-guide" href="#accordion-guideCollapse2" aria-controls="accordion-guideCollapse2"><span data-translate="access_loan">Access to loan</span><div class="card-arrow"></div></a>
                      </div>
                    </div>
                    <div class="collapse" id="accordion-guideCollapse2" role="tabpanel" aria-labelledby="accordion-guideHeading2">
                      <div class="card-body">
                        <p data-translate="access_loan_desc">in our mastermind network we provide loan to support you in scaling up your business.</p>
                      </div>
                    </div>
                  </article>
                  <!-- Bootstrap card-->
                  <article class="card card-custom card-line">
                    <div class="card-header" id="accordion-guideHeading3" role="tab">
                      <div class="card-title"><a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion-guide" href="#accordion-guideCollapse3" aria-controls="accordion-guideCollapse3"><span data-translate="financial_support">Financial support</span><div class="card-arrow"></div></a>
                      </div>
                    </div>
                    <div class="collapse" id="accordion-guideCollapse3" role="tabpanel" aria-labelledby="accordion-guideHeading3">
                      <div class="card-body">
                        <p data-translate="financial_support_desc2">this is a program designed to support our members financially incase they are almost bankcrupt and to those with briliant ideas for their business expansion inorder to keep making great impact and this money comes from the members within and donants who are willing to support entrepreneurs.</p>
                      </div>
                    </div>
                  </article>
                </div>
                <div class="col-sm-10 col-lg-6">
                  <!-- Bootstrap card-->
                  <article class="card card-custom card-line">
                    <div class="card-header" id="accordion-guideHeading4" role="tab">
                      <div class="card-title"><a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion-guide" href="#accordion-guideCollapse4" aria-controls="accordion-guideCollapse4"><span data-translate="business_education">Business Education</span><div class="card-arrow"></div></a>
                      </div>
                    </div>
                    <div class="collapse" id="accordion-guideCollapse4" role="tabpanel" aria-labelledby="accordion-guideHeading4">
                      <div class="card-body">
                        <p data-translate="business_education_desc">We help our members acquire all the skills, knowledge and mindset needed for them to thrive and succeed in the world of entrepreneurship through conferences, summits, workshops, mentorship and partnership with education hubs for entrepreneurs.</p>
                      </div>
                    </div>
                  </article>

                  <article class="card card-custom card-line">
                    <div class="card-header" id="accordion-guideHeading5" role="tab">
                      <div class="card-title"><a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion-guide" href="#accordion-guideCollapse5" aria-controls="accordion-guideCollapse5"><span data-translate="networking_opp">Networking Opportunities</span><div class="card-arrow"></div></a>
                      </div>
                    </div>
                    <div class="collapse" id="accordion-guideCollapse5" role="tabpanel" aria-labelledby="accordion-guideHeading5">
                      <div class="card-body">
                        <p data-translate="networking_opp_desc">By joining entrepreneurs mastermind network you tap into a wide network of like minded people, investors, mentors, and industry expert.</p>
                      </div>
                    </div>
                  </article>
                </div>
              </div>
              <a class="button button-primary" href="office/register.php" data-translate="register">Register</a>
            </div>
          </div>
        </div>
      </section>

      <!-- Packs-->
      <section class="section section-md bg-white text-center" id="pack">
        <div class="container">
          <h6 data-translate="group_packages">Group Packages</h6>
          <h2 data-translate="become_member">Become a <strong>member of</strong> Ikimina Online</h2>
          <p data-translate="select_package">Select the package that suits you best!</p>
          <div class="row row-50">
            <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group1">Starter Group 500rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
           <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group2">Medium Group 1000rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
            <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group3">Special Group 2000rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
            <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group4">VIP Level1 5000rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
            <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group5">VIP Level2 10000rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
            <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group6">VVIP Group 20000rwf </h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
            <div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group7">Executive Group 50000rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
			<div class="col-lg-4">
              <!-- Profile Modern-->
              <article class="profile-modern">
                <figure class="profile-modern__figure"><img src="assets/theme/petron/site/images/barril25.jpg" alt="" width="342" height="303"/>
                </figure>
                <div class="profile-modern__main">
                  <div class="profile-modern__inset">
                    <h4 class="profile-modern__name" data-translate="group8">Platinum Group 100000rwf</h4>
                  </div>
                  <p align="center">
                    <a class="button button-primary" align="center" href="office/register.php" data-translate="register">Register</a></p>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Fechamento-->
      <section class="section bg-gray-100 slider-group_testimonials" id="contact">
        <div class="slick-slider carousel-child wow fadeIn" id="child-carousel" data-for=".carousel-parent" data-arrows="false" data-loop="true" data-autoplay="true" data-dots="false" data-swipe="false" data-fade="true" data-swiper="true" data-items="1" align="center">
          <div class="item"><img src="assets/theme/petron/site/images/home-testimonials-2-744x623.jpg" alt="" width="744" height="623"/>
          </div>
        </div>
        <div class="container">
          <div class="row justify-content-end">
            <div class="col-md-8 col-lg-7">
              <h2><strong data-translate="do_you_want">Do you want to</strong> <span data-translate="change">change</span>?</h2>
              <div class="slick-slider carousel-parent" data-arrows="false" data-loop="false" data-dots="true" data-swipe="false" data-items="1" data-fade="true" data-child="#child-carousel" data-for="#child-carousel">
                <div class="item">
                  <blockquote class="quote-classic">
                    <div class="quote-classic__text">
                      <p data-translate="depends_on_you">Only depends on you!<br><span data-translate="fight_to_be">Fight to be your best version. The future is now!</span></p>
                      <h2><strong data-translate="welcome">Welcome!</strong></h2>
                    </div>
                  </blockquote>
                </div>
              </div>
            </div>
          </div>
        </div>
        <p class="text-extra-large" style="font-size: 80px; margin-left: 200px;">KGLOBAL CAPITAL</p>
      </section>
        
      <!-- Page Footer-->
      <footer class="section footer-classic context-dark">
        <div class="container">
          <div class="footer-classic__main">
            <div class="row row-50">
              <div class="col-lg-6">
                <div class="unit unit-spacing-sm flex-column flex-sm-row align-items-sm-center">
                  <div class="unit-left"><a class="brand" href="index-2.html"><img class="brand-logo-dark" src="assets/theme/petron/site/images/logo1.jpg" alt="" width="105" height="38" srcset="https://petronpay.com/assets/theme/petron/site/images/logo-default-210x76.png 2x"/><img class="brand-logo-light" src="assets/theme/petron/site/images/logo1.jpg" style="border-radius: 50%; height: 70px; width: 70px;" alt="" width="105" height="38" srcset="#https://petronpay.com/assets/theme/petron/site/images/logo-inverse-210x76.png 2x"/></a>
                  </div>
                  <div class="unit-body">
                    <p><span style="max-width: 380px;">Kigali - RWANDA</span></p>
                  </div>
                </div>
                <div class="group group-lg group-middle">
                  <p class="large" data-translate="connect_networks">Connect to our networks</p>
                  <div class="group-item">
                    <ul class="list-inline list-inline-sm">
                      <li><a target="_blank" class="icon icon-lg link-default fa fa-youtube" href="https://www.youtube.com/channel/UCFmE-IhGk53pLiXBCyJ02jA"></a></li>
                      <li><a target="_blank" class="icon icon-lg link-default fa fa-instagram" href="https://www.instagram.com/johnny_mrgrant/"></a></li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="box-inset-3">
                  
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="footer-classic__aside">
            <div class="list-wrap">
              <ul class="list-nav">
                <li><a class="rd-nav-link" href="#home" data-translate="home">Home</a></li>
                <li><a class="rd-nav-link" href="#aboutus" data-translate="about_us">About Us</a></li>
                <li><a class="rd-nav-link" href="#themarket" data-translate="the_market">The Market</a></li>
                <li><a class="rd-nav-link" href="#pack" data-translate="pack">Pack</a></li>
              </ul>
            </div>
            <div class="list-wrap">
              <ul class="list-bordered">
                <li>
                  <!-- Rights-->
                  <p class="rights"><span>&copy;&nbsp;</span><span class="copyright-year"></span><span>&nbsp;</span><span>Kglobal Capital</span><span>.&nbsp;</span></p>
                </li>
                <li><a href="#cdn-cgi/l/email-protection.html#aad9dfdadac5d8deeadacfded8c5c4dacbd384c9c5c7"><span class="__cf_email__">info@kglobalcapital.com</span></a></li>
              </ul>
            </div>
          </div>
        </div>
      </footer>

    </div>

    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"></div>
    <!-- Javascript-->
    <script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="assets/theme/petron/site/js/core.min.js"> </script>
    <script src="assets/theme/petron/site/js/script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script>
        // Language translations
        const translations = {
            en: {
                // Navigation
                home: "Home",
                about_us: "About Us",
                the_market: "The Market",
                our_services: "Our Services",
                packages: "Packages",
                contact: "Contact",
                login: "LOGIN",
                language: "Language",
                english: "🇬🇧 English",
                french: "🇫🇷 French",
                kinyarwanda: "🇷🇼 Kinyarwanda",
                
                // Product slider
                featured_products: "Featured Products",
                product1_title: "Order Electronic Device",
                product1_desc: "High-quality business suit for professional occasions. Available in multiple sizes and colors.",
                product2_title: "Best Choice",
                product2_desc: "Genuine leather briefcase with multiple compartments for your business essentials.",
                product3_title: "Best HeaderSet",
                product3_desc: "Elegant timepiece with stainless steel band and sapphire crystal glass.",
                buy_now: "Buy Now",
                
                // Main slider
                platform_name: "Kglobal Capital Intelligence Platform",
                network_title: "Entrepreneurs Mastermind Network",
                future_is_now: "Future Is Now",
                network_description: "The Entrepreneurs mastermind Network is a group of Entreprenuers that have putted the efforts together for the purpose of personal development and business expansion from helping each others through Mentorship, Advice, Marketing, and Financial Support.",
                register: "Register",
                ikimina_title: "Ikimina Online",
                business_24h: "Your business is 24 hours",
                ikimina_description: "Gives you opportunity to connect with new people and grow financially together while saving and accessing quick and easy loan & having financial support in case of emergance and difficulity and for growth.",
                your_login: "Your LOGIN",
                capacity_title: "Capacity Building",
                mentorship: "mentorship",
                capacity_description: "capacity building is essential for the growth and success of any business. Entrepreneurs need access to resources, support, and expertise to thrive in today's competitive market.",
                be_part: "Be part of it",
                ecommerce_platform: "E-commerce Platform",
                global_shop: "Global Shop",
                buy_sell: "Buy And Sell",
                global_shop_desc: "You Have An Opportunities To Integrate With GLOBAL SHOP By Buying Your Desirable Product And Selling For Profit.",
                visit_now: "Visite Now",
                
                // About section
                about: "About",
                us: "Us",
                about_text1: "global capital is a company established to help people create wealth through ikimina online and mastermind network platform.",
                about_text2: "We are a company established to help people create wealth through ikimina online and mastermind network platform. Those looking for a solid business to park your funds for the benefit of those united into the avenue, we present here some information about ikimina online and mastermind network and how they can add to your existing portfolio with the hope that it would get you interested. Our company is one of the fastest growing companies worldwide. We accept our members around the globe for Stability Company. Our company is an advisory firm in capacity building, marketing and online E-commerce with the objective of aggressive growth. Our company's mission is the provision of qualitative, competitive and absolutely legal services on the territory of Rwanda and different countries of the world, that's why the work of branches in various places are strictly organized.",
                download_presentation: "Download Our Business Presentation",
                back_office: "Back Office",
                
                // Advantages section
                intelligence_platform: "Intelligence Platform",
                advantages_title: "Advantages of being a part of The Ikimina online platform",
                easy_loans: "Easy and quick loans",
                easy_loans_desc: "with ikimina online you get access to a quick loan just on your phone without any delay",
                financial_support: "Financial support",
                financial_support_desc: "this is the best part of all because we set a side some finances from our members and donants to support our members in the time of struggles,difficulities, emergence and for the growth to those with briliant ideas and in need of capital.",
                agent_program: "Agent program",
                agent_program_desc: "The agent program is an organized process in which members can become agent earn money and get rewarded for spreading the word and support our members.",
                instant_deposits: "Instant Deposits",
                instant_deposits_desc: "Every time a deposit is made in your name, your account is updated according the value of the deposit made without any delay or hassle, you are the Boss!",
                instant_transfers: "Instant transfers",
                instant_transfers_desc: "Every time you request a transfer, Money is sent to your mobile money account instantly within 24hours.",
                competitive_rates: "Competitive rates",
                competitive_rates_desc: "We provide the best rates for loan and saving returns, unlike many financial management society companies that promise to double your money and steal what's yours. Avoid such risky ventures And work with us.",
                
                // Market section
                our_market: "OUR MARKET",
                why_join: "Why join the Entrepreneurs Mastermind Network?",
                join_reasons: "access to finance, networking opportunity with like minded people, strategic saving opportunity for your business growth, access to professional marketing strategy,consultancy and mentorship, access to entrepreneurial conferences,workshops and summit , etc.",
                access_funds: "Access to funds",
                access_funds_desc: "through mastermind network we connect you with pontetial investors and available funding companies for your business venture.",
                access_loan: "Access to loan",
                access_loan_desc: "in our mastermind network we provide loan to support you in scaling up your business.",
                financial_support_desc2: "this is a program designed to support our members financially incase they are almost bankcrupt and to those with briliant ideas for their business expansion inorder to keep making great impact and this money comes from the members within and donants who are willing to support entrepreneurs.",
                business_education: "Business Education",
                business_education_desc: "We help our members acquire all the skills, knowledge and mindset needed for them to thrive and succeed in the world of entrepreneurship through conferences, summits, workshops, mentorship and partnership with education hubs for entrepreneurs.",
                networking_opp: "Networking Opportunities",
                networking_opp_desc: "By joining entrepreneurs mastermind network you tap into a wide network of like minded people, investors, mentors, and industry expert.",
                
                // Packages section
                group_packages: "Group Packages",
                become_member: "Become a member of Ikimina Online",
                select_package: "Select the package that suits you best!",

                //groups 
                group1: "Starter Group 500 rwf",
                group2: "Medium Group 1000 rwf",
                group3: "Special Group 2000 rwf",
                group4: "VIP Level1 5000 rwf",
                group5: "VIP Level2 10000 rwf",
                group6: "VVIP Group 20000 rwf", 
                group7: "Executive Group 50000 rwf",
                group8: "Platinum Group 100000 rwf",

                // Closing section
                do_you_want: "Do you want to",
                change: "change?",
                depends_on_you: "Only depends on you!",
                fight_to_be: "Fight to be your best version. The future is now!",
                welcome: "Welcome!",
                
                // Footer
                connect_networks: "Connect to our networks"
            },
            fr: {
                // Navigation
                home: "Accueil",
                about_us: "À propos de nous",
                the_market: "Le Marché",
                our_services: "Nos Services",
                packages: "Forfaits",
                contact: "Contact",
                login: "CONNEXION",
                language: "Langue",
                english: "Anglais",
                french: "Français",
                kinyarwanda: "Kinyarwanda",
                
                // Product slider
                featured_products: "Produits en vedette",
                product1_title: "Costume d'affaires premium",
                product1_desc: "Costume d'affaires de haute qualité pour les occasions professionnelles. Disponible en plusieurs tailles et couleurs.",
                product2_title: "Mallette en cuir",
                product2_desc: "Mallette en cuir véritable avec plusieurs compartiments pour vos essentiels professionnels.",
                product3_title: "Montre exécutive",
                product3_desc: "Élégante montre avec bracelet en acier inoxydable et verre saphir.",
                buy_now: "Acheter maintenant",
                
                // Main slider
                platform_name: "Plateforme d'Intelligence Kglobal Capital",
                network_title: "Réseau de Mastermind des Entrepreneurs",
                future_is_now: "Le Futur est Maintenant",
                network_description: "Le Réseau de Mastermind des Entrepreneurs est un groupe d'entrepreneurs qui ont uni leurs efforts dans le but de développement personnel et d'expansion des affaires en s'aidant mutuellement grâce au Mentorat, aux Conseils, au Marketing et au Soutien Financier.",
                register: "S'inscrire",
                ikimina_title: "Ikimina en Ligne",
                business_24h: "Votre entreprise est ouverte 24h/24",
                ikimina_description: "Vous offre l'opportunité de vous connecter avec de nouvelles personnes et de grandir financièrement ensemble tout en épargnant et en accédant à des prêts rapides et faciles et en bénéficiant d'un soutien financier en cas d'urgence, de difficulté et pour la croissance.",
                your_login: "Votre CONNEXION",
                capacity_title: "Renforcement des Capacités",
                mentorship: "mentorat",
                capacity_description: "le renforcement des capacités est essentiel pour la croissance et le succès de toute entreprise. Les entrepreneurs ont besoin d'accéder à des ressources, à un soutien et à une expertise pour prospérer dans le marché concurrentiel d'aujourd'hui.",
                be_part: "Faites-en partie",
                ecommerce_platform: "Plateforme E-commerce",
                global_shop: "Boutique Globale",
                buy_sell: "Acheter et Vendre",
                global_shop_desc: "Vous avez la possibilité de vous intégrer à la BOUTIQUE GLOBALE en achetant vos produits désirés et en les revendant pour un profit.",
                visit_now: "Visitez maintenant",
                
                // About section
                about: "À propos",
                us: "de nous",
                about_text1: "global capital est une entreprise créée pour aider les gens à créer de la richesse grâce à la plateforme en ligne ikimina et au réseau de mastermind.",
                about_text2: "Nous sommes une entreprise créée pour aider les gens à créer de la richesse grâce à la plateforme en ligne ikimina et au réseau de mastermind. Ceux qui cherchent une entreprise solide pour placer leurs fonds au bénéfice de ceux qui sont unis dans cette avenue, nous présentons ici des informations sur ikimina en ligne et le réseau de mastermind et comment ils peuvent compléter votre portefeuille existant avec l'espoir que cela vous intéressera. Notre entreprise est l'une des entreprises à la croissance la plus rapide au monde. Nous acceptons nos membres dans le monde entier pour la Société de Stabilité. Notre entreprise est un cabinet de conseil en renforcement des capacités, marketing et commerce électronique en ligne avec pour objectif une croissance agressive. La mission de notre entreprise est de fournir des services qualitatifs, compétitifs et absolument légaux sur le territoire du Rwanda et dans différents pays du monde, c'est pourquoi le travail des succursales dans divers endroits est strictement organisé.",
                download_presentation: "Télécharger notre présentation d'entreprise",
                back_office: "Back Office",
                
                // Advantages section
                intelligence_platform: "Plateforme d'Intelligence",
                advantages_title: "Avantages de faire partie de la plateforme en ligne Ikimina",
                easy_loans: "Prêts faciles et rapides",
                easy_loans_desc: "avec ikimina en ligne, vous avez accès à un prêt rapide juste sur votre téléphone sans aucun retard",
                financial_support: "Soutien financier",
                financial_support_desc: "c'est la meilleure partie de tout parce que nous mettons de côté des finances de nos membres et des donateurs pour soutenir nos membres en cas de difficultés, d'urgences et pour la croissance de ceux qui ont des idées brillantes et ont besoin de capital.",
                agent_program: "Programme d'agent",
                agent_program_desc: "Le programme d'agent est un processus organisé dans lequel les membres peuvent devenir agents, gagner de l'argent et être récompensés pour diffuser le message et soutenir nos membres.",
                instant_deposits: "Dépôts instantanés",
                instant_deposits_desc: "Chaque fois qu'un dépôt est effectué en votre nom, votre compte est mis à jour en fonction de la valeur du dépôt effectué sans aucun retard ou tracas, vous êtes le Patron!",
                instant_transfers: "Transferts instantanés",
                instant_transfers_desc: "Chaque fois que vous demandez un transfert, l'argent est envoyé sur votre compte mobile money instantanément dans les 24 heures.",
                competitive_rates: "Taux compétitifs",
                competitive_rates_desc: "Nous offrons les meilleurs taux pour les prêts et les rendements de l'épargne, contrairement à de nombreuses sociétés de gestion financière qui promettent de doubler votre argent et volent ce qui est à vous. Évitez ces entreprises risquées et travaillez avec nous.",
                
                // Market section
                our_market: "NOTRE MARCHÉ",
                why_join: "Pourquoi rejoindre le Réseau de Mastermind des Entrepreneurs?",
                join_reasons: "accès au financement, opportunité de réseautage avec des personnes partageant les mêmes idées, opportunité d'épargne stratégique pour la croissance de votre entreprise, accès à une stratégie marketing professionnelle, conseil et mentorat, accès à des conférences, ateliers et sommets entrepreneuriaux, etc.",
                access_funds: "Accès aux fonds",
                access_funds_desc: "grâce au réseau de mastermind, nous vous connectons avec des investisseurs potentiels et des sociétés de financement disponibles pour votre projet d'entreprise.",
                access_loan: "Accès aux prêts",
                access_loan_desc: "dans notre réseau de mastermind, nous fournissons des prêts pour vous soutenir dans le développement de votre entreprise.",
                financial_support_desc2: "c'est un programme conçu pour soutenir financièrement nos membres en cas de quasi-faillite et pour ceux qui ont des idées brillantes pour l'expansion de leur entreprise afin de continuer à avoir un grand impact, et cet argent provient des membres eux-mêmes et des donateurs qui sont prêts à soutenir les entrepreneurs.",
                business_education: "Éducation commerciale",
                business_education_desc: "Nous aidons nos membres à acquérir toutes les compétences, connaissances et état d'esprit nécessaires pour prospérer et réussir dans le monde de l'entrepreneuriat grâce à des conférences, des sommets, des ateliers, du mentorat et des partenariats avec des centres d'éducation pour entrepreneurs.",
                networking_opp: "Opportunités de réseautage",
                networking_opp_desc: "En rejoignant le réseau de mastermind des entrepreneurs, vous accédez à un large réseau de personnes partageant les mêmes idées, d'investisseurs, de mentors et d'experts du secteur.",
                
                // Packages section
                group_packages: "Forfaits de Groupe",
                become_member: "Devenez membre de Ikimina en Ligne",
                select_package: "Sélectionnez le forfait qui vous convient le mieux!",
                
                // Closing section
                do_you_want: "Voulez-vous",
                change: "changer?",
                depends_on_you: "Ça ne dépend que de vous!",
                fight_to_be: "Battez-vous pour être votre meilleure version. Le futur est maintenant!",
                welcome: "Bienvenue!",
                
                // Footer
                connect_networks: "Connectez-vous à nos réseaux"
            },
            rw: {
                // Navigation
                home: "Ahabanza",
                about_us: "Ibyerekeye twe",
                the_market: "Isoko",
                our_services: "Serivisi zacu",
                packages: "Amapaki",
                contact: "Twandikire",
                login: "Kwinjira",
                language: "Ururimi",
                english: "Icyongereza",
                french: "Igifaransa",
                kinyarwanda: "Ikinyarwanda",
                
                // Product slider
                featured_products: "Ibicuruzwa byihariye",
                product1_title: "Isuti y'ubucuruzi y'icyamamare",
                product1_desc: "Isuti y'ubucuruzi y'icyamamare y'umwimerere mwiza. Ihari mu mubare n'amabara atandukanye.",
                product2_title: "Igikapu cy'uruhu",
                product2_desc: "Igikapu cy'uruhu rw'ukuri gifite ibice bitandukanye by'ibintu byawe by'ubucuruzi.",
                product3_title: "Ishusho y'abakuru",
                product3_desc: "Ishusho y'icyamamare ifite umugozi w'icyuma kidahwema n'ibikoresho bya sapphire.",
                buy_now: "Gura nonaha",
                
                // Main slider
                platform_name: "Ikigo cya Kglobal Capital Platform",
                network_title: "Urwego rw'Abacuruzi Mastermind",
                future_is_now: "Igihe Kiri Imbere",
                network_description: "Urwego rw'Abacuruzi Mastermind ni itsinda ry'Abacuruzi bashyize hamwe imbaraga zabo ku buryo bwo kwiyubakira no kwagura ubucuruzi bwo kubafasha kubana n'abandi binyuze mu Kwigisha, Inama, Kwamamaza, no Gufasha ku buryo bw'amafaranga.",
                register: "Iyandikishe",
                ikimina_title: "Ikimina ku rubuga",
                business_24h: "Ubucuruzi bwawe ni amasaha 24",
                ikimina_description: "Iha ubushobozi bwo guhuza n'abantu bashya no kuraba amafaranga hamwe mugihe wibika no kubona inguzanyo yihuse kandi yoroshye no kugira ubufasha bw'amafaranga mugihe cy'ibibazo n'ingorane no kubakira abo bafite imyizerere myiza no gukenera amafaranga.",
                your_login: "WINJIRA",
                capacity_title: "Kubaka Ubushobozi",
                mentorship: "ubuyobozi",
                capacity_description: "kubaka ubushobozi ni ngombwa kubyo kubaka no gutsinda ubucuruzi bwose. Abacuruzi bakeneye kubona ibikoresho, ubufasha, n'ubumenyi bwihariye kugirango bashobore kugera ku isoko ry'ubu.",
                be_part: "Kora uruhare",
                ecommerce_platform: "E-commerce Platform",
                global_shop: "Iduka ry'Isi",
                buy_sell: "Gura no Kugurisha",
                global_shop_desc: "Ufite amahirwe yo guhuza na IDUKA RY'ISI ukagura ibicuruzwa ushaka ukabigurisha ku nyungu.",
                visit_now: "Sura nonaha",
                
                // About section
                about: "Ibyerekeye",
                us: "twe",
                about_text1: "Kglobal capital ni sosiyete yashinzwe gufasha abantu kubaka ubutunzi binyuze kuri ikimina ku rubuga no kuri urwego rw'abacuruzi.",
                about_text2: "Turi sosiyete yashinzwe gufasha abantu kubaka ubutunzi binyuze kuri ikimina ku rubuga no kuri urwego rw'abacuruzi. Abashaka ubucuruzi burambye bwo kubika amafaranga yabo ku bw'inyungu z'abantu bahuje mu nzira, twatangira hano amakuru yerekeye ikimina ku rubuga no kuri urwego rw'abacuruzi n'uburyo bwo kongera ibyo ufite mu byo ushobora kugira ngo bikugireho umwete. Sosiyete yacu ni imwe mu masosiyete yihuta cyane kw'isi. Twemera abanyamuryango bacu hirya no hino ku isi kuri Sosiyete y'Amajyambere. Sosiyete yacu ni koperative y'ubujyanama mu kubaka ubushobozi, kwamamaza no kuri e-commerce ifite intego yo kwagura neza. Intego ya sosiyete yacu ni ugutanga serivisi zihambaye, zirushanwa kandi ziri ku ruhande rw'amategeko ku Rwanda no mu mahanga atandukanye, ni yo mpamvu akazi k'ibiro byacu mu bihugu bitandukanye bikorwa neza.",
                download_presentation: "Kuramo ibyerekeye sosiyete yacu",
                back_office: "Inyuma y'ibiro",
                
                // Advantages section
                intelligence_platform: "Ikigo cy'Ubushobozi",
                advantages_title: "Inyungu zo kuba umwe mu banyamuryango ba Ikimina ku rubuga",
                easy_loans: "Inguzanyo zihuse kandi zoroshye",
                easy_loans_desc: "ukoresheje ikimina ku rubuga ubona inguzanyo zihuse kuri telefoni yawe utagira igihe cyo gutegereza",
                financial_support: "Ubufasha bw'amafaranga",
                financial_support_desc: "iki ni cyo cya kabiri cyiza cyose kuko dushyiraho amafaranga ava mu banyamuryango bacu no mu batanga ubufasha kugirango dufasha abanyamuryango bacu mugihe cy'ibibazo, ingorane, ibyihutirwa no kubakira abo bafite imyizerere myiza no gukenera amafaranga.",
                agent_program: "Porogaramu ya Agent",
                agent_program_desc: "Porogaramu ya Agent ni gahunda yateguweho abanyamuryango bashobora kuba agent bakagura amafaranga bakazahabwa ibihembo binyuze mu kwamamaza ijambo no gufasha abanyamuryango bacu.",
                instant_deposits: "Kwishyura byihuse",
                instant_deposits_desc: "Burigihe wishyura kuri konti yawe, konti yawe irasubizwaho ibyo wishyuye utagira igihe cyo gutegereza cyangwa ibibazo, uri we Mwami!",
                instant_transfers: "Kohereza byihuse",
                instant_transfers_desc: "Burigihe usaba kohereza, Amafaranga yoherezwa kuri konte yawe ya mobile money byihuse mumasaha 24.",
                competitive_rates: "Ingengo zihambaye",
                competitive_rates_desc: "Tanga ingengo nziza zo kwishyura inguzanyo no kubika amafaranga, utandukanye n'amasosiyete menshi yo kuyobora amafaranga asezerana ko azagutera inshuro ebyiri maze akakwiba ibyawe. Irengagize ibyo bikorwa by'amakosa unakorere hamwe natwe.",
                
                // Market section
                our_market: "ISOKO RYACU",
                why_join: "Kuki wifuza kwinjira mu rwego rw'Abacuruzi Mastermind?",
                join_reasons: "kubona amafaranga, amahirwe yo guhuza n'abantu bafite imyumvire nkawe, amahirwe yo kubika amafaranga mu buryo bwo kwagura ubucuruzi bwawe, kubona inama z'ubucuruzi, ubujyanama n'ubuyobozi, kubona inama, amahugurwa n'amasomo y'ubucuruzi, n'ibindi.",
                access_funds: "Kubona amafaranga",
                access_funds_desc: "binyuze kuri urwego rw'abacuruzi duhuza n'abashoramari bashoboka kandi amasosiyete afite amafaranga yo gufasha ubucuruzi bwawe.",
                access_loan: "Kubona inguzanyo",
                access_loan_desc: "muri urwego rwacu rw'abacuruzi, turaha inguzanyo zo gufasha mu kwagura ubucuruzi bwawe.",
                financial_support_desc2: "iyi ni porogaramu yateguweho gufasha abanyamuryango bacu ku mafaranga mugihe bari hafi yo kugwa no kubakira abo bafite imyizerere myiza yo kwagura ubucuruzi bwabo kugirango bakomeze gukora ibintu byiza, kandi aya mafaranga ava mu banyamuryango bacu no mu batanga ubufasha bafite umwete wo gufasha abacuruzi.",
                business_education: "Amasomo y'ubucuruzi",
                business_education_desc: "Dufasha abanyamuryango bacu kubona ubumenyi, ubushobozi n'imyumvire iboneye kugirango bashobore gutsinda mu rwego rw'ubucuruzi binyuze mu nama, amahugurwa, ubujyanama n'ubufatanye n'ibigo by'amashuri y'abacuruzi.",
                networking_opp: "Amahirwe yo guhuza n'abandi",
                networking_opp_desc: "Mwinjira mu rwego rw'abacuruzi, uhuza n'abantu bafite imyumvire nkawe, abashoramari, abayobozi n'abahanga mu rwego.",
                
                // Packages section
                group_packages: "Amapaki y'Itsinda",
                become_member: "Kuba umwe mu banyamuryango ba Ikimina ku rubuga",
                select_package: "Hitamo ipaki ikwiriye!",
                
                //groups 
                group1: "Itsinda Ry'Abatangizi-500 rwf",
                group2: "Itsinda Ry'Abishoboye 1000 rwf",
                group3: "Itsinda Ry'Abakire 2000 rwf ",
                group4: "Itsinda Ry'Abaherwe1 5000 rwf ",
                group5: "Itsinda Ry'Abaherwe2 10000 rwf ",
                group6: "Itsinda Ry'Abadasanzwe 20000 rwf ", 
                group7: "Itsinda Ry'Indashyikirwa 50000 rwf ",
                group8: "Itsinda Ry'umwihariko 100000 rwf ",
                // Closing section
                do_you_want: "Wifuza", 
                change: "guhindura?",
                depends_on_you: "Biri ku wowe gusa!",
                fight_to_be: "Irwanya kuba wewe mwiza. Igihe kiri imbere!",
                welcome: "Murakaza neza!",
                
                // Footer
                connect_networks: "Twandikire kuri twe"
            }
        };

        // Function to change language
        function changeLanguage(lang) {
            // Set the language in localStorage
            localStorage.setItem('language', lang);
            
            // Update all elements with data-translate attribute
            document.querySelectorAll('[data-translate]').forEach(element => {
                const key = element.getAttribute('data-translate');
                if (translations[lang] && translations[lang][key]) {
                    element.textContent = translations[lang][key];
                }
            });
            
            // Update the language button text
            const languageBtn = document.querySelector('.language-btn');
            if (languageBtn) {
                languageBtn.textContent = translations[lang]['language'] + ' ' + '↓';
            }
            
            // Update the HTML lang attribute
            document.documentElement.lang = lang;
        }

        // Initialize language on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Check for saved language preference
            const savedLang = localStorage.getItem('language') || 'en';
            
            // Set the language
            changeLanguage(savedLang);
            
            // Initialize product slider
            $('.products-carousel').slick({
                dots: true,
                infinite: true,
                speed: 300,
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
        });
    </script>
    <script src="../widgets.bitcoin.com/widget.js"></script>

    
    <!-- Add this right before the closing </body> tag in index.php -->
<div id="chat-container">
    <button id="chat-toggle-btn" class="chat-toggle-btn">
        <i class="fas fa-comments"></i> Chat
    </button>
    
    <div id="chat-box" class="chat-box">
        <div class="chat-header">
            <h4>Live Chat Support</h4>
            <button id="chat-close-btn" class="chat-close-btn">&times;</button>
        </div>
        <div class="chat-messages" id="chat-messages">
            <!-- Messages will appear here -->
        </div>
        <form id="chat-form" class="chat-form">
            <div class="form-group" id="name-field">
                <input type="text" id="chat-name" class="form-control" placeholder="Your name (optional)">
            </div>
            <div class="form-group">
                <textarea id="chat-message" class="form-control" placeholder="Type your message..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Send</button>
        </form>
    </div>
</div>

<style>
    /* Chat Styles */
    #chat-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }
    
    .chat-toggle-btn {
        background-color: #b8860b;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px 20px;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .chat-toggle-btn:hover {
        background-color: #996515;
    }
    
    .chat-box {
        display: none;
        width: 350px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        overflow: hidden;
    }
    
    .chat-header {
        background-color: #b8860b;
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .chat-header h4 {
        margin: 0;
        font-size: 18px;
    }
    
    .chat-close-btn {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
    }
    
    .chat-messages {
        height: 300px;
        overflow-y: auto;
        padding: 15px;
        background: #f9f9f9;
    }
    
    .message {
        margin-bottom: 10px;
        padding: 8px 12px;
        border-radius: 5px;
        max-width: 80%;
        font-size: 14px;
    }
    
    .user-message {
        background-color: #e3f2fd;
        margin-left: auto;
        border-right: 3px solid #2196F3;
    }
    
    .admin-message {
        background-color: #f1f1f1;
        margin-right: auto;
        border-left: 3px solid #607d8b;
    }
    
    .message-time {
        font-size: 11px;
        color: #777;
        margin-top: 5px;
        text-align: right;
    }
    
    .chat-form {
        padding: 15px;
    }
    
    .form-group {
        margin-bottom: 10px;
    }
    
    #chat-message {
        height: 80px;
        resize: none;
    }
</style>

<script>
$(document).ready(function() {
    // Toggle chat box
    $('#chat-toggle-btn').click(function() {
        $('#chat-box').toggle();
        if ($('#chat-box').is(':visible')) {
            $('#chat-message').focus();
        }
    });
    
    $('#chat-close-btn').click(function() {
        $('#chat-box').hide();
    });
    
    // Handle chat form submission
    $('#chat-form').submit(function(e) {
        e.preventDefault();
        
        const name = $('#chat-name').val() || 'Guest';
        const message = $('#chat-message').val().trim();
        
        if (message === '') return;
        
        // Add user message to chat
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        $('#chat-messages').append(`
            <div class="message user-message">
                <div class="message-text">${message}</div>
                <div class="message-time">${name} • ${timestamp}</div>
            </div>
        `);
        
        // Clear input
        $('#chat-message').val('');
        
        // Scroll to bottom
        $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);
        
        // Send to server (AJAX)
        $.ajax({
            url: 'submit_chat.php',
            type: 'POST',
            data: {
                name: name,
                message: message
            },
            success: function(response) {
                // Optional: Handle response if needed
            },
            error: function() {
                console.log('Error sending message');
            }
        });
    });
    
    // Check for new messages periodically (every 5 seconds)
    setInterval(function() {
        $.ajax({
            url: 'get_chat_messages.php',
            type: 'GET',
            success: function(response) {
                const messages = JSON.parse(response);
                messages.forEach(msg => {
                    // Check if message already exists
                    if (!$(`[data-message-id="${msg.id}"]`).length) {
                        const timestamp = new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        const sender = msg.is_admin_reply ? 'Admin' : (msg.name || 'Guest');
                        
                        $('#chat-messages').append(`
                            <div class="message ${msg.is_admin_reply ? 'admin-message' : 'user-message'}" data-message-id="${msg.id}">
                                <div class="message-text">${msg.message}</div>
                                <div class="message-time">${sender} • ${timestamp}</div>
                            </div>
                        `);
                        
                        // Scroll to bottom if chat is open
                        if ($('#chat-box').is(':visible')) {
                            $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);
                        }
                    }
                });
            }
        });
    }, 5000);
});
</script>
</body>
</html>