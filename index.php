<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  
<head>
    <!-- Site Title-->
    <title>kglobal Capital</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="shortcut icon" href="office/images/logo1.jpg"  style="height: 100px; width:100px;"/>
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
         /* Contact Section Styles */
  .contact-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    height: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  
  .contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  }
  
  .contact-icon {
    width: 70px;
    height: 70px;
    background: rgba(184, 134, 11, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: #b8860b;
    font-size: 24px;
  }
  
  .contact-card h4 {
    color: #333;
    margin-bottom: 15px;
    font-weight: 600;
  }
  
  .contact-card p {
    color: #666;
    margin-bottom: 15px;
  }
  
  .btn-link {
    color: #b8860b;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s;
  }
  
  .btn-link:hover {
    color: #996515;
    text-decoration: underline;
  }
  
  .contact-form-container, .contact-map-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    height: 100%;
  }
  
  .form-title {
    color: #333;
    margin-bottom: 25px;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
  }
  
  .form-title:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 3px;
    background: #b8860b;
  }
  
  .contact-form .form-control {
    height: 50px;
    border-radius: 5px;
    border: 1px solid #e1e1e1;
    margin-bottom: 20px;
  }
  
  .contact-form textarea.form-control {
    height: auto;
  }
  
  .map-responsive {
    overflow: hidden;
    padding-bottom: 56.25%;
    position: relative;
    height: 0;
    border-radius: 8px;
    overflow: hidden;
  }
  
  .map-responsive iframe {
    left: 0;
    top: 0;
    height: 100%;
    width: 100%;
    position: absolute;
  }
  
  .social-links {
    text-align: center;
  }
  
  .social-links h4 {
    color: #333;
    margin-bottom: 15px;
    font-weight: 600;
  }
  
  .social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #f5f5f5;
    border-radius: 50%;
    color: #333;
    margin: 0 5px;
    transition: all 0.3s;
  }
  
  .social-icon:hover {
    background: #b8860b;
    color: white;
    transform: translateY(-3px);
  }
  /* Services Section Styles */
  .service-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    height: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 1px solid #eee;
  }
  
  .service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  }
  
  .service-icon {
    width: 70px;
    height: 70px;
    background: rgba(184, 134, 11, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: #b8860b;
    font-size: 30px;
    transition: all 0.3s;
  }
  
  .service-card:hover .service-icon {
    background: #b8860b;
    color: white;
    transform: rotateY(180deg);
  }
  
  .service-title {
    color: #333;
    margin-bottom: 15px;
    font-weight: 600;
    text-align: center;
    font-size: 20px;
  }
  
  .service-desc {
    color: #666;
    margin-bottom: 20px;
    text-align: center;
    min-height: 60px;
  }
  
  .service-features {
    margin-bottom: 25px;
  }
  
  .service-features ul {
    list-style: none;
    padding-left: 0;
  }
  
  .service-features li {
    position: relative;
    padding-left: 25px;
    margin-bottom: 10px;
    color: #555;
    font-size: 14px;
  }
  
  .service-features li:before {
    content: "\f00c";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    left: 0;
    color: #b8860b;
  }
  
  .service-link {
    display: block;
    text-align: center;
    color: #b8860b;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s;
    padding: 10px;
    border: 1px solid #b8860b;
    border-radius: 5px;
  }
  
  .service-link:hover {
    background: #b8860b;
    color: white;
    text-decoration: none;
  }
  
  /* Animation for service cards */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .wow.fadeInUp {
    animation-name: fadeInUp;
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
            <?php
            // Connect to the eCommerce database
            $ecom_db = new PDO('mysql:host=localhost;dbname=ecommerceweb', 'root', '');
            
            // Get featured products
            $stmt = $ecom_db->prepare("SELECT * FROM tbl_product WHERE p_is_featured=1 AND p_is_active=1 LIMIT 8");
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($products as $product) {
                // Calculate average rating
                $rating_stmt = $ecom_db->prepare("SELECT AVG(rating) as avg_rating FROM tbl_rating WHERE p_id=?");
                $rating_stmt->execute([$product['p_id']]);
                $rating = $rating_stmt->fetch(PDO::FETCH_ASSOC);
                $avg_rating = $rating['avg_rating'] ? round($rating['avg_rating'] * 2) / 2 : 0;
                
                // Generate star ratings
                $stars = '';
                if ($avg_rating > 0) {
                    $full_stars = floor($avg_rating);
                    $half_star = ($avg_rating - $full_stars) >= 0.5;
                    $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
                    
                    for ($i = 0; $i < $full_stars; $i++) {
                        $stars .= '<i class="fas fa-star"></i>';
                    }
                    if ($half_star) {
                        $stars .= '<i class="fas fa-star-half-alt"></i>';
                    }
                    for ($i = 0; $i < $empty_stars; $i++) {
                        $stars .= '<i class="far fa-star"></i>';
                    }
                }
            ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="office/eCommerceSite-PHP/eCommerceSite-PHP/assets/uploads/<?php echo htmlspecialchars($product['p_featured_photo']); ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>">
                </div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['p_name']); ?></h3>
                    <div class="product-price">
                        RWF<?php echo number_format($product['p_current_price'], 2); ?>
                        <?php if ($product['p_old_price'] > 0): ?>
                        <strike style="color: red; font-size: small;">RWF<?php echo number_format($product['p_old_price'], 2); ?></strike>
                        <?php endif; ?>
                    </div>
                    <?php if ($stars): ?>
                    <div class="rating"><?php echo $stars; ?></div>
                    <?php endif; ?>
                    <?php if ($product['p_qty'] == 0): ?>
                        <div class="out-of-stock">Out Of Stock</div>
                    <?php else: ?>
                        <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/product.php?id=<?php echo $product['p_id']; ?>" class="buy-btn" data-translate="buy_now">Buy Now</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php } ?>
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
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#aboutus" data-translate="about_us">About Us </a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="office/eCommerceSite-PHP/eCommerceSite-PHP/" data-translate="the_market">The Market</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#services" data-translate="our_services">Our Services</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#ikimina" data-translate="packages">Packages</a>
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
  <!-- Our Services Section -->
<section class="section section-md bg-gray-100" id="services">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <h6 class="section-subtitle wow fadeInUp" data-translate="our_services">Our Services</h6>
        <h2 class="section-title wow fadeInUp" data-wow-delay="0.1s" data-translate="what_we_offer">What We Offer</h2>
        <p class="wow fadeInUp" data-wow-delay="0.2s" data-translate="services_desc">We provide comprehensive solutions to help entrepreneurs grow their businesses and achieve financial success.</p>
      </div>
    </div>
    
    <div class="row row-30">
      <!-- Service 1: Ikimina Online Society -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
        <div class="service-card">
          <div class="service-icon">
            <i class="fas fa-hand-holding-usd"></i>
          </div>
          <h3 class="service-title" data-translate="ikimina_service">Ikimina Online Society</h3>
          <p class="service-desc" data-translate="ikimina_service_desc">A digital savings and loan platform that enables members to pool resources, access quick loans, and receive financial support in times of need.</p>
          <div class="service-features">
            <ul>
              <li data-translate="ikimina_feature1">Group savings with flexible contributions</li>
              <li data-translate="ikimina_feature2">Quick loan access</li>
              <li data-translate="ikimina_feature3">Emergency financial support</li>
              <li data-translate="ikimina_feature4">24/7 online access</li>
            </ul>
          </div>
          <a href="#ikimina" class="service-link" data-translate="learn_more">Learn More</a>
        </div>
      </div>
      
      <!-- Service 2: Mastermind Network -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
        <div class="service-card">
          <div class="service-icon">
            <i class="fas fa-users"></i>
          </div>
          <h3 class="service-title" data-translate="mastermind_service">Mastermind Network</h3>
          <p class="service-desc" data-translate="mastermind_service_desc">An exclusive community of entrepreneurs collaborating to share knowledge, resources, and opportunities for mutual growth.</p>
          <div class="service-features">
            <ul>
              <li data-translate="mastermind_feature1">Networking with like-minded entrepreneurs</li>
              <li data-translate="mastermind_feature2">Access to investors and funding</li>
              <li data-translate="mastermind_feature3">Business mentorship</li>
              <li data-translate="mastermind_feature4">Collaborative opportunities</li>
            </ul>
          </div>
          <a href="#master" class="service-link" data-translate="learn_more">Learn More</a>
        </div>
      </div>
      
      <!-- Service 3: E-commerce -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
        <div class="service-card">
          <div class="service-icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <h3 class="service-title" data-translate="ecommerce_service">Kglobal Online Shop</h3>
          <p class="service-desc" data-translate="ecommerce_service_desc">A comprehensive e-commerce platform offering quality products and business opportunities for resellers.</p>
          <div class="service-features">
            <ul>
              <li data-translate="ecommerce_feature1">Wide range of products</li>
              <li data-translate="ecommerce_feature2">Affiliate marketing program</li>
              <li data-translate="ecommerce_feature3">Dropshipping opportunities</li>
              <li data-translate="ecommerce_feature4">Secure payment options</li>
            </ul>
          </div>
          <a href="office/eCommerceSite-PHP/eCommerceSite-PHP/" class="service-link" data-translate="visit_shop">Visit Shop</a>
        </div>
      </div>
      
      <!-- Service 4: Digital Marketing -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
        <div class="service-card">
          <div class="service-icon">
            <i class="fas fa-bullhorn"></i>
          </div>
          <h3 class="service-title" data-translate="marketing_service">Digital Marketing & Web Development</h3>
          <p class="service-desc" data-translate="marketing_service_desc">Professional digital solutions to establish and grow your online presence effectively.</p>
          <div class="service-features">
            <ul>
              <li data-translate="marketing_feature1">Website design & development</li>
              <li data-translate="marketing_feature2">SEO & social media marketing</li>
              <li data-translate="marketing_feature3">Branding & graphic design</li>
              <li data-translate="marketing_feature4">Content creation</li>
            </ul>
          </div>
          <a href="#contact" class="service-link" data-translate="get_quote">Get a Quote</a>
        </div>
      </div>
      
      <!-- Service 5: Business Training -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
        <div class="service-card">
          <div class="service-icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <h3 class="service-title" data-translate="training_service">Business Training & Consultancy</h3>
          <p class="service-desc" data-translate="training_service_desc">Practical training programs and expert consultancy to help you start and grow your business.</p>
          <div class="service-features">
            <ul>
              <li data-translate="training_feature1">Entrepreneurship workshops</li>
              <li data-translate="training_feature2">Financial management training</li>
              <li data-translate="training_feature3">Business plan development</li>
              <li data-translate="training_feature4">One-on-one mentoring</li>
            </ul>
          </div>
          <a href="#contact" class="service-link" data-translate="enroll_now">Enroll Now</a>
        </div>
      </div>
      
      <!-- Service 6: More Services -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
        <div class="service-card">
          <div class="service-icon">
            <i class="fas fa-lightbulb"></i>
          </div>
          <h3 class="service-title" data-translate="more_services">More Services</h3>
          <p class="service-desc" data-translate="more_services_desc">Discover additional services tailored to meet your business needs and goals.</p>
          <div class="service-features">
            <ul>
              <li data-translate="more_feature1">Business registration assistance</li>
              <li data-translate="more_feature2">Market research</li>
              <li data-translate="more_feature3">Investment opportunities</li>
              <li data-translate="more_feature4">Custom solutions</li>
            </ul>
          </div>
          <a href="#contact" class="service-link" data-translate="contact_us">Contact Us</a>
        </div>
      </div>
    </div>
  </div>
</section>

      <!-- How it works-->
      <section class="section section-lg bg-white text-center" >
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
      <section class="section parallax-container section-md bg-gray-700 section-overlay-3 text-center" data-parallax-img="https://CrystalCryptoCoin.com/assets/theme/petron/site/images/features-parallax-1.jpg" id="master">
        <div class="parallax-content">
          <div class="container">
            <h6 data-translate="">Mastermind Network</h6>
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
      <section class="section section-md bg-white text-center" id="ikimina">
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
      <!-- Contact Section -->
<section class="section bg-gray-100" id="contact">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 text-center">
        <h6 class="section-subtitle wow fadeInUp" data-translate="get_in_touch">Get in Touch</h6>
        <h2 class="section-title wow fadeInUp" data-wow-delay="0.1s" data-translate="contact_us">Contact Us</h2>
        <p class="wow fadeInUp" data-wow-delay="0.2s" data-translate="contact_desc">Have questions or need assistance? Our team is ready to help you with any inquiries about our services, packages, or partnerships.</p>
      </div>
    </div>
    
    <div class="row mt-5">
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="contact-card">
          <div class="contact-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <h4 data-translate="our_location">Our Location</h4>
          <p>Kigali, Rwanda</p>
          <a href="https://maps.google.com/?q=Kigali,Rwanda" target="_blank" class="btn-link" data-translate="view_map">View on Map</a>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
        <div class="contact-card">
          <div class="contact-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <h4 data-translate="email_us">Email Us</h4>
          <p>info@kglobalcapital.com</p>
          <a href="mailto:info@kglobalcapital.com" class="btn-link" data-translate="send_email">Send Email</a>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="contact-card">
          <div class="contact-icon">
            <i class="fas fa-phone-alt"></i>
          </div>
          <h4 data-translate="call_us">Call Us</h4>
          <p>+250 791 893 939</p>
          <p>+250 795 196 480</p>
          <a href="tel:+250791893939" class="btn-link" data-translate="call_now">Call Now</a>
        </div>
      </div>
    </div>
    
    <div class="row mt-5">
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
        <div class="contact-form-container">
          <h3 class="form-title" data-translate="send_message">Send us a message</h3>
          <form id="contactForm" class="contact-form">
            <div class="form-group">
              <input type="text" class="form-control" id="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
              <input type="email" class="form-control" id="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" id="subject" placeholder="Subject" required>
            </div>
            <div class="form-group">
              <textarea class="form-control" id="message" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block" data-translate="send_message_btn">Send Message</button>
          </form>
          <div id="formSuccess" class="alert alert-success mt-3" style="display:none;"></div>
        </div>
      </div>
      
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="contact-map-container">
          <h3 class="form-title" data-translate="find_us">Find us on map</h3>
          <div class="map-responsive">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.495335993548!2d30.05880581475393!3d-1.9535379985700413!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMcKwNTcnMTIuNyJTIDMwwrAwMyczMi4wIkU!5e0!3m2!1sen!2srw!4v1620000000000!5m2!1sen!2srw" 
                    width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
          <div class="social-links mt-3">
            <h4 data-translate="follow_us">Follow Us</h4>
            <a href="https://www.youtube.com/channel/UCFmE-IhGk53pLiXBCyJ02jA" target="_blank" class="social-icon"><i class="fab fa-youtube"></i></a>
            <a href="https://www.instagram.com/johnny_mrgrant/" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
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
                <li class="rd-nav-item"><a class="rd-nav-link" href="#home" data-translate="home">Home</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#aboutus" data-translate="about_us">About Us </a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="office/eCommerceSite-PHP/eCommerceSite-PHP/" data-translate="the_market">The Market</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#services" data-translate="our_services">Our Services</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#ikimina" data-translate="packages">Packages</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link" href="#contact" data-translate="contact">Contact</a>
                  </li>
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
                connect_networks: "Connect to our networks",

                //services
                 our_services: "Our Services",
      what_we_offer: "What We Offer",
      services_desc: "We provide comprehensive solutions to help entrepreneurs grow their businesses and achieve financial success.",
      ikimina_service: "Ikimina Online Society",
      ikimina_service_desc: "A digital savings and loan platform that enables members to pool resources, access quick loans, and receive financial support in times of need.",
      ikimina_feature1: "Group savings with flexible contributions",
      ikimina_feature2: "Quick loan access",
      ikimina_feature3: "Emergency financial support",
      ikimina_feature4: "24/7 online access",
      mastermind_service: "Mastermind Network",
      mastermind_service_desc: "An exclusive community of entrepreneurs collaborating to share knowledge, resources, and opportunities for mutual growth.",
      mastermind_feature1: "Networking with like-minded entrepreneurs",
      mastermind_feature2: "Access to investors and funding",
      mastermind_feature3: "Business mentorship",
      mastermind_feature4: "Collaborative opportunities",
      ecommerce_service: "Kglobal Online Shop",
      ecommerce_service_desc: "A comprehensive e-commerce platform offering quality products and business opportunities for resellers.",
      ecommerce_feature1: "Wide range of products",
      ecommerce_feature2: "Affiliate marketing program",
      ecommerce_feature3: "Dropshipping opportunities",
      ecommerce_feature4: "Secure payment options",
      marketing_service: "Digital Marketing & Web Development",
      marketing_service_desc: "Professional digital solutions to establish and grow your online presence effectively.",
      marketing_feature1: "Website design & development",
      marketing_feature2: "SEO & social media marketing",
      marketing_feature3: "Branding & graphic design",
      marketing_feature4: "Content creation",
      training_service: "Business Training & Consultancy",
      training_service_desc: "Practical training programs and expert consultancy to help you start and grow your business.",
      training_feature1: "Entrepreneurship workshops",
      training_feature2: "Financial management training",
      training_feature3: "Business plan development",
      training_feature4: "One-on-one mentoring",
      more_services: "More Services",
      more_services_desc: "Discover additional services tailored to meet your business needs and goals.",
      more_feature1: "Business registration assistance",
      more_feature2: "Market research",
      more_feature3: "Investment opportunities",
      more_feature4: "Custom solutions",
      learn_more: "Learn More",
      visit_shop: "Visit Shop",
      get_quote: "Get a Quote",
      enroll_now: "Enroll Now",
      contact_us: "Contact Us",
       get_in_touch: "Get in Touch",
        contact_us: "Contact Us",
        contact_desc: "Have questions or need assistance? Our team is ready to help you with any inquiries about our services, packages, or partnerships.",
        our_location: "Our Location",
        view_map: "View on Map",
        email_us: "Email Us",
        send_email: "Send Email",
        call_us: "Call Us",
        call_now: "Call Now",
        send_message: "Send us a message",
        send_message_btn: "Send Message",
        find_us: "Find us on map",
        follow_us: "Follow Us"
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
                connect_networks: "Connectez-vous à nos réseaux",
                 our_services: "Nos Services",
      what_we_offer: "Ce Que Nous Offrons",
      services_desc: "Nous fournissons des solutions complètes pour aider les entrepreneurs à développer leurs entreprises et à réussir financièrement.",
      ikimina_service: "Société Ikimina en Ligne",
      ikimina_service_desc: "Une plateforme numérique d'épargne et de prêt permettant aux membres de mettre en commun des ressources, d'accéder à des prêts rapides et de recevoir un soutien financier en cas de besoin.",
      ikimina_feature1: "Épargne collective avec contributions flexibles",
      ikimina_feature2: "Accès rapide aux prêts",
      ikimina_feature3: "Soutien financier d'urgence",
      ikimina_feature4: "Accès en ligne 24h/24",
      mastermind_service: "Réseau Mastermind",
      mastermind_service_desc: "Une communauté exclusive d'entrepreneurs collaborant pour partager des connaissances, des ressources et des opportunités de croissance mutuelle.",
      mastermind_feature1: "Réseautage avec des entrepreneurs partageant les mêmes idées",
      mastermind_feature2: "Accès aux investisseurs et au financement",
      mastermind_feature3: "Mentorat commercial",
      mastermind_feature4: "Opportunités de collaboration",
      ecommerce_service: "Boutique en Ligne Kglobal",
      ecommerce_service_desc: "Une plateforme e-commerce complète offrant des produits de qualité et des opportunités commerciales pour les revendeurs.",
      ecommerce_feature1: "Large gamme de produits",
      ecommerce_feature2: "Programme de marketing d'affiliation",
      ecommerce_feature3: "Opportunités de dropshipping",
      ecommerce_feature4: "Options de paiement sécurisées",
      marketing_service: "Marketing Digital & Développement Web",
      marketing_service_desc: "Solutions numériques professionnelles pour établir et développer efficacement votre présence en ligne.",
      marketing_feature1: "Conception et développement de sites web",
      marketing_feature2: "SEO et marketing sur les réseaux sociaux",
      marketing_feature3: "Image de marque et conception graphique",
      marketing_feature4: "Création de contenu",
      training_service: "Formation Commerciale & Conseil",
      training_service_desc: "Programmes de formation pratiques et conseils d'experts pour vous aider à démarrer et développer votre entreprise.",
      training_feature1: "Ateliers d'entrepreneuriat",
      training_feature2: "Formation en gestion financière",
      training_feature3: "Élaboration de plans d'affaires",
      training_feature4: "Mentorat individuel",
      more_services: "Plus de Services",
      more_services_desc: "Découvrez des services supplémentaires adaptés à vos besoins et objectifs commerciaux.",
      more_feature1: "Aide à l'enregistrement des entreprises",
      more_feature2: "Étude de marché",
      more_feature3: "Opportunités d'investissement",
      more_feature4: "Solutions personnalisées",
      learn_more: "En Savoir Plus",
      visit_shop: "Visiter la Boutique",
      get_quote: "Obtenir un Devis",
      enroll_now: "S'Inscrire Maintenant",
      contact_us: "Nous Contacter",
        get_in_touch: "Contactez-nous",
        contact_us: "Nous Contacter",
        contact_desc: "Des questions ou besoin d'aide? Notre équipe est prête à vous aider pour toute demande concernant nos services, forfaits ou partenariats.",
        our_location: "Notre Adresse",
        view_map: "Voir sur la carte",
        email_us: "Envoyez-nous un email",
        send_email: "Envoyer un email",
        call_us: "Appelez-nous",
        call_now: "Appeler maintenant",
        send_message: "Envoyez-nous un message",
        send_message_btn: "Envoyer le message",
        find_us: "Trouvez-nous sur la carte",
        follow_us: "Suivez-nous"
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
                connect_networks: "Twandikire kuri twe",

                //services
                 our_services: "Serivisi zacu",
      what_we_offer: "Ibyo Dutanga",
      services_desc: "Tanga ibisubizo byuzuye kugirango dufasha abacuruzi kwagura ubucuruzi bwabo no kugera ku budatsinda.",
      ikimina_service: "Ikimina ku rubuga",
      ikimina_service_desc: "Ikigo cy'ubwikorezi no kwishyura kuri interineti kibafasha guhuza imari, kubona inguzanyo zihuse no kubona ubufasha bw'amafaranga mugihe cy'ibibazo.",
      ikimina_feature1: "Kwibika hamwe n'abandi",
      ikimina_feature2: "Kubona inguzanyo zihuse",
      ikimina_feature3: "Ubufasha bw'amafaranga mu bihe by'ibibazo",
      ikimina_feature4: "Kugera kuri interineti buri gihe",
      mastermind_service: "Urwego rw'Abacuruzi",
      mastermind_service_desc: "Umuryango wihariye w'abacuruzi bashyira hamwe ubumenyi, imikoreshereze n'amahirwe yo kwagurana.",
      mastermind_feature1: "Guhuza n'abandi bacuruzi",
      mastermind_feature2: "Kubona abashoramari n'amafaranga",
      mastermind_feature3: "Kwigishwa ubucuruzi",
      mastermind_feature4: "Amahirwe yo gukorana",
      ecommerce_service: "Iduka rya Kglobal ku rubuga",
      ecommerce_service_desc: "Ikigo cy'ubucuruzi ku rubuga gitanga ibicuruzwa byiza n'amahirwe y'ubucuruzi kubagurisha.",
      ecommerce_feature1: "Ibicuruzwa byinshi",
      ecommerce_feature2: "Porogaramu yo kwamamaza ibicuruzwa",
      ecommerce_feature3: "Amahirwe yo kugurisha abandi",
      ecommerce_feature4: "Uburyo bwo kwishyura bukeye",
      marketing_service: "Kwamamaza no Kubaka Urubuga",
      marketing_service_desc: "Ibisubizo bya interineti by'umwuga kugirango wagure isoko yawe ku rubuga.",
      marketing_feature1: "Kubaka no guteza imbere urubuga",
      marketing_feature2: "Kwandika ibicuruzwa neza kuri Google",
      marketing_feature3: "Guhanga ikimenyetso cy'ubucuruzi",
      marketing_feature4: "Gukora ibyanditswe by'ubucuruzi",
      training_service: "Amahugurwa n'Inama z'Ubucuruzi",
      training_service_desc: "Amahugurwa n'inama z'abahanga zo gufasha gutangira no kwagura ubucuruzi bwawe.",
      training_feature1: "Amasomo y'ubucuruzi",
      training_feature2: "Amahugurwa yo kuyobora amafaranga",
      training_feature3: "Gukora gahunda y'ubucuruzi",
      training_feature4: "Kwigishwa umwe ku mwe",
      more_services: "Izindi Serivisi",
      more_services_desc: "Menya izindi serivisi zihuzwa n'ibyo ushaka no kugera ku ntego zawe.",
      more_feature1: "Gufasha kwiyandikisha ubucuruzi",
      more_feature2: "Gukora ubushakashatsi ku isoko",
      more_feature3: "Amahirwe yo gushora imari",
      more_feature4: "Ibisubizo bijyanye n'ibyo ushaka",
      learn_more: "Menya Birenzeho",
      visit_shop: "Sura Iduka",
      get_quote: "Saba Igiciro",
      enroll_now: "Iyandikishe Nonaha",
      contact_us: "Twandikire",
       get_in_touch: "Twandikire",
        contact_us: "Twandikire",
        contact_desc: "Ufite ibibazo cyangwa ukeneye ubufasha? Itsinda ryacu rihagaze kugufasha mubibazo icyo ari cyo cyose bijyanye n'ibikorwa byacu, amapaki, cyangwa ubufatanye.",
        our_location: "Aho turi",
        view_map: "Reba kuri karte",
        email_us: "Tumere email",
        send_email: "Kohereza email",
        call_us: "Duhamagare",
        call_now: "Hamagara nonaha",
        send_message: "Tumere ubutumwa",
        send_message_btn: "Kohereza ubutumwa",
        find_us: "Dusangire kuri karte",
        follow_us: "Dukurikire"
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
        <i class="fas fa-comments"></i> <span data-translate="chat">Chat</span>
    </button>
    
    <div id="chat-box" class="chat-box">
        <div class="chat-header">
            <h4 data-translate="live_support">Live Support</h4>
            <button id="chat-close-btn" class="chat-close-btn">&times;</button>
        </div>
        <div class="chat-messages" id="chat-messages">
            <!-- Messages will appear here -->
        </div>
        <form id="chat-form" class="chat-form">
            <div class="form-group" id="name-field">
                <input type="text" id="chat-name" class="form-control" placeholder="Your name (optional)" data-translate="your_name">
            </div>
            <div class="form-group">
                <textarea id="chat-message" class="form-control" placeholder="Type your message..." required data-translate="type_message"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block" data-translate="send">Send</button>
        </form>
    </div>
</div>
<style>
    /* Chat Styles */
/* Enhanced Chat Styles */
#chat-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    font-family: 'Open Sans', sans-serif;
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
    transition: all 0.3s ease;
}

.chat-toggle-btn:hover {
    background-color: #996515;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.chat-box {
    display: none;
    width: 350px;
    max-width: 90vw;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    overflow: hidden;
    flex-direction: column;
    height: 500px;
    max-height: 80vh;
}

.chat-header {
    background-color: #b8860b;
    color: white;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.chat-header h4 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.chat-close-btn {
    background: none;
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background 0.2s;
}

.chat-close-btn:hover {
    background: rgba(255,255,255,0.2);
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    background: #f9f9f9;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.message {
    margin-bottom: 10px;
    padding: 10px 15px;
    border-radius: 18px;
    max-width: 85%;
    font-size: 14px;
    line-height: 1.4;
    position: relative;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}

.user-message {
    background-color: #e3f2fd;
    margin-left: auto;
    border-bottom-right-radius: 4px;
    color: #0d47a1;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.bot-message {
    background-color: white;
    margin-right: auto;
    border-bottom-left-radius: 4px;
    color: #333;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    border-left: 4px solid #b8860b;
}

.message-time {
    font-size: 11px;
    color: #777;
    margin-top: 5px;
    text-align: right;
}

.chat-form {
    padding: 15px;
    background: white;
    border-top: 1px solid #eee;
}

.form-group {
    margin-bottom: 10px;
}

#chat-message {
    width: 100%;
    height: 80px;
    resize: none;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    font-size: 14px;
    transition: border 0.3s;
}

#chat-message:focus {
    outline: none;
    border-color: #b8860b;
    box-shadow: 0 0 0 2px rgba(184,134,11,0.2);
}

#chat-form button[type="submit"] {
    background-color: #b8860b;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    transition: background 0.3s;
}

#chat-form button[type="submit"]:hover {
    background-color: #996515;
}

/* Typing indicator */
.typing-indicator {
    display: flex;
    padding: 10px 15px;
    background: white;
    border-radius: 18px;
    margin-bottom: 10px;
    width: fit-content;
    border-bottom-left-radius: 4px;
    align-items: center;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    border-left: 4px solid #b8860b;
}

.typing-indicator span {
    height: 8px;
    width: 8px;
    background: #666;
    border-radius: 50%;
    display: inline-block;
    margin: 0 3px;
    animation: typing 1s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0% { transform: translateY(0); opacity: 0.4; }
    50% { transform: translateY(-3px); opacity: 1; }
    100% { transform: translateY(0); opacity: 0.4; }
}

/* Responsive adjustments */
@media (max-width: 480px) {
    #chat-container {
        bottom: 10px;
        right: 10px;
    }
    
    .chat-box {
        width: 90vw;
        height: 70vh;
    }
    
    .chat-toggle-btn {
        padding: 10px 15px;
        font-size: 14px;
    }
}
</style>

<script>
// Replace the existing chat JavaScript with this:

// Enhanced Chatbot Implementation
// Enhanced Chatbot Functionality
$(document).ready(function() {
    // Toggle chat box
    $('#chat-toggle-btn').click(function() {
        $('#chat-box').toggle();
        if ($('#chat-box').is(':visible')) {
            $('#chat-message').focus();
            loadInitialGreeting();
        }
    });
    
    $('#chat-close-btn').click(function() {
        $('#chat-box').hide();
    });
    
    // Load initial greeting
    function loadInitialGreeting() {
        const greetings = [
            "Hello! How can I help you today?",
            "Welcome to Kglobal Capital support. What can I assist you with?",
            "Hi there! What questions do you have about our services?"
        ];
        const randomGreeting = greetings[Math.floor(Math.random() * greetings.length)];
        
        // Display greeting after a short delay
        setTimeout(() => {
            addBotMessage(randomGreeting);
            
            // Follow up with a question after another delay
            setTimeout(() => {
                const followUps = [
                    "Are you looking for information about our Ikimina Online services?",
                    "Would you like to know more about our membership packages?",
                    "Can I help you with registration or account questions?"
                ];
                const randomFollowUp = followUps[Math.floor(Math.random() * followUps.length)];
                addBotMessage(randomFollowUp);
            }, 2000);
        }, 1000);
    }
    
    // Handle chat form submission
    $('#chat-form').submit(function(e) {
        e.preventDefault();
        
        const name = $('#chat-name').val() || 'Guest';
        const message = $('#chat-message').val().trim();
        
        if (message === '') return;
        
        // Add user message to chat immediately
        addUserMessage(message, name);
        
        // Clear input
        $('#chat-message').val('');
        
        // Show typing indicator
        showTypingIndicator();
        
        // Send to server and get response after a short delay (simulating processing)
        setTimeout(() => {
            $.ajax({
                url: 'chatbot_ai.php',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify({ message: message }),
                success: function(response) {
                    removeTypingIndicator();
                    
                    // Simulate typing delay for each character
                    const responseText = response.response;
                    let displayedText = '';
                    let i = 0;
                    
                    const typingInterval = setInterval(() => {
                        if (i < responseText.length) {
                            displayedText += responseText.charAt(i);
                            $('.message.bot-message').last().find('.message-text').text(displayedText);
                            i++;
                        } else {
                            clearInterval(typingInterval);
                            
                            // Sometimes follow up with another question
                            if (Math.random() > 0.7) { // 30% chance
                                setTimeout(() => {
                                    const followUpQuestions = [
                                        "Does this answer your question?",
                                        "Is there anything else I can help with?",
                                        "Would you like more details about this topic?",
                                        "Can I assist you with anything else today?"
                                    ];
                                    const randomQuestion = followUpQuestions[Math.floor(Math.random() * followUpQuestions.length)];
                                    addBotMessage(randomQuestion);
                                }, 1500);
                            }
                        }
                    }, 20); // Adjust typing speed here
                },
                error: function() {
                    removeTypingIndicator();
                    addBotMessage("I'm having trouble connecting to our servers. Please try again later or contact support directly.");
                }
            });
        }, 1000); // Delay before sending to simulate "thinking"
    });
    
    // Helper functions
    function addUserMessage(message, name) {
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        $('#chat-messages').append(`
            <div class="message user-message">
                <div class="message-text">${message}</div>
                <div class="message-time">${name} • ${timestamp}</div>
            </div>
        `);
        scrollChatToBottom();
    }
    
    function addBotMessage(message) {
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        $('#chat-messages').append(`
            <div class="message bot-message">
                <div class="message-text">${message}</div>
                <div class="message-time">Kglobal Support • ${timestamp}</div>
            </div>
        `);
        scrollChatToBottom();
    }
    
    function showTypingIndicator() {
        $('#chat-messages').append(`
            <div class="typing-indicator" id="typing-indicator">
                <span></span>
                <span></span>
                <span></span>
            </div>
        `);
        scrollChatToBottom();
    }
    
    function removeTypingIndicator() {
        $('#typing-indicator').

remove();
    }
    
    function scrollChatToBottom() {
        const chatMessages = $('#chat-messages');
        chatMessages.scrollTop(chatMessages[0].scrollHeight);
    }
    
    // Auto-focus message input when chat opens
    $('#chat-toggle-btn').click(function() {
        setTimeout(() => {
            $('#chat-message').focus();
        }, 300);
    });
    
    // Allow sending message with Enter key (but allow Shift+Enter for new lines)
    $('#chat-message').keypress(function(e) {
        if (e.which === 13 && !e.shiftKey) {
            e.preventDefault();
            $('#chat-form').submit();
        }
    });
});
</script>
</body>
</html>