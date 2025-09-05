<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Maharlika Fine DIning</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="../../../landing-page/assets/img/favicon.png" rel="icon">
  <link href="../../../landing-page/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Satisfy:wght@400&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../../landing-page/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../../landing-page/assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Delicious
  * Template URL: https://bootstrapmade.com/delicious-free-restaurant-bootstrap-theme/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-end justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-phone d-flex align-items-center d-none d-lg-block"><span>+1 5589 55488 55</span></i>
          <i class="bi bi-clock ms-4 d-none d-lg-flex align-items-center"><span>Mon-Sat: 11:00 AM - 23:00 PM</span></i>
        </div>
        <a href="#book-a-table" class="cta-btn">Book a table</a>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="welcome.blade.php" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <img src="../../../landing-page/assets/img/typescript-logo.png" alt="">
          <h1 class="sitename"><span class="description-title"> Maharlika</span></h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#menu">Menu</a></li>
            <li><a href="#specials">Specials</a></li>
            <li><a href="#events">Events</a></li>
            <li><a href="#chefs">Chefs</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#contact">Contact</a></li>
            <li>
              <a href="" onclick="event.preventDefault(); getElementById('logout-form').submit();">
                Logout
              </a>
              <form id="logout-form" method="POST" action="{{route('logout')}}">
              @csrf
            </form>
            </li>
            
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-item active">
          <img src="../../../landing-page/assets/img/hero-carousel/hero-carousel-1.jpg" alt="">
          <div class="carousel-container">
           
            <h2 class="hero-carousel-1-restaurant-name"><span>Maharlika</span></h2>
            <p>Maharlika Fine Dining is a culinary homage to the elegance of Filipino heritage. In every dish, we honor the soul of the Filipino table—its warmth, complexity, and shared history. Our mission is to preserve, reinterpret, and celebrate Filipino cuisine as a world-class culinary experience.</p>
            <div>
              <a href="#menu" class="btn-get-started">Our Menu</a>
              <a href="#book-a-table" class="btn-get-started">Book a table</a>
            </div>
          </div>
        </div><!-- End Carousel Item -->
        <div class="carousel-item">
          <img src="../../../landing-page/assets/img/hero-carousel/hero-carousel-2.jpg" alt="">
          <div class="carousel-container">
            <h2>Rooted in <span>Royalty</span></h2>
            <p>Since opening our doors in 2015, Maharlika Fine Dining has remained steadfast in its mission: to celebrate Filipino heritage through the lens of world-class cuisine. We are inspired by the word "Maharlika"—a title once given to the noble warrior class of pre-colonial Philippines. That same spirit of pride, refinement, and courage drives our kitchen every day.</p>
            <div>
              <a href="#menu" class="btn-get-started">Our Menu</a>
              <a href="#book-a-table" class="btn-get-started">Book a table</a>
            </div>
          </div>
        </div><!-- End Carousel Item -->

        <div class="carousel-item">
          <img src="../../../landing-page/assets/img/hero-carousel/hero-carousel-3.jpg" alt="">
          <div class="carousel-container">
            <h2></span>Elevated in <span>Taste.</h2>
              <p>At Maharlika, we don’t just serve meals—we curate culinary narratives, guided by tradition, artistry, and emotion.</p>
              <div>
              <a href="#menu" class="btn-get-started">Our Menu</a>
              <a href="#book-a-table" class="btn-get-started">Book a table</a>
            </div>
          </div>
        </div><!-- End Carousel Item -->

        <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
          <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

        <ol class="carousel-indicators"></ol>

      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section light-background">

      <div class="container">

        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
            <img src="../../../landing-page/assets/img/about.jpg" class="img-fluid" alt="">
            <a href="https://youtu.be/gIV5nPbH0As?si=gxDTu9kqoKspYh0U" class="glightbox pulsating-play-btn"></a>
          </div>
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>A Dining Experience Rooted in Filipino Culinary History</h3>
            <p class="fst-italic">
             At Maharlika Fine Dining, we don’t just serve meals—we honor centuries of Filipino culinary tradition through refined, modern expression.
            </p>
            <ul>
              <li><i class="bi bi-check2-all"></i> <span>Name inspired by the noble class of pre-colonial Philippines—the Maharlika—whose legacy of pride, honor, and rich food culture continues to inspire our cuisine.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>From ancient recipes passed down by generations to Spanish-era dishes reinterpreted with artistry, each plate tells a story of Filipino resilience and celebration.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Our ingredients are carefully selected from local communities and indigenous farms—ensuring every flavor remains authentic to its roots.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Led by Executive Chef MJ Alfeche, our kitchen brings together traditional wisdom and modern innovation, drawing from historical research and regional flavors.</span></li>

            </ul>
            <p>
              Every visit to Maharlika is a journey back in time—one that pays homage to our culinary ancestors while shaping a new chapter for Filipino fine dining.
            </p>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="why-us section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Why Us</h2>
        <div><span>Why choose</span> <span class="description-title">Maharlika</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-item">
              <span>01</span>
              <h4><a href="" class="stretched-link">Culinary Heritage Reimagined</a></h4>
              <p>We honor the soul of Filipino cuisine by elevating time-honored recipes into refined culinary masterpieces—bridging the past and present in every dish.</p>
            </div>
          </div><!-- Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card-item">
              <span>02</span>
              <h4><a href="" class="stretched-link">Artisan Ingredients, Locally Sourced</a></h4>
              <p>We work closely with Filipino farmers, fisherfolk, and artisans to bring the freshest local produce, heirloom grains, and regional delicacies straight to your plate.</p>
            </div>
          </div><!-- Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card-item">
              <span>03</span>
              <h4><a href="" class="stretched-link">Royal Service & Atmosphere</a></h4>
              <p>Inspired by pre-colonial nobility, our dining experience embodies elegance, grace, and heartfelt Filipino hospitality—from service to ambiance.</p>
            </div>
          </div><!-- Card Item -->

        </div>

      </div>

    </section><!-- /Why Us Section -->

    <!-- Menu Section -->
    <section id="menu" class="menu section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Menu</h2>
        <div><span>Check Our Tasty</span> <span class="description-title">Menu</span></div>
      </div><!-- End Section Title -->

      <div class="container isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul class="menu-filters isotope-filters">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-appetizers">Appetizers</li>
              <li data-filter=".filter-mains">Mains</li>
              <li data-filter=".filter-desserts">Desserts</li>
              <li data-filter=".filter-drinks">Drinks</li>

            </ul>
          </div>
        </div><!-- Menu Filters -->

        <div class="row isotope-container" data-aos="fade-up" data-aos-delay="200">

          <div class="col-lg-6 menu-item isotope-item filter-appetizers">
            <img src="../../../landing-page/assets/img/menu/sinigang-de-mar.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Sinigang de Mar</a><span>₱395.00</span>
            </div>
            <div class="menu-ingredients">
              Tamarind consommé with sous-vide prawns, heirloom tomato pearls, micro-kangkong, and gabi espuma.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-drinks">
            <img src="../../../landing-page/assets/img/menu/barako-espresso-martini.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Barako Espresso Martini</a><span>₱420.00</span>
            </div>
            <div class="menu-ingredients">
              A bold twist using Batangas barako coffee, vodka, and coconut liqueur.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-mains">
            <img src="../../../landing-page/assets/img/menu/duck-confit.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Adobo Duck Confit</a><span>₱1,280.00</span>
            </div>
            <div class="menu-ingredients">
            Slow-cooked duck leg in native garlic-vinegar glaze, adlai risotto, and soy jus reduction.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-mains">
            <img src="../../../landing-page/assets/img/menu/kare-kare-de-maharlika.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Kare-Kare de Maharlika</a><span>₱1,350.00</span>
            </div>
            <div class="menu-ingredients">
            Crisp pork belly with peanut-cashew cream, heirloom vegetables, and bagoong foam.
            </div>
          </div><!-- Menu Item -->
          <div class="col-lg-6 menu-item isotope-item filter-mains">
            <img src="../../../landing-page/assets/img/menu/inasal-glazed salmon.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Inasal Glazed Salmon</a><span>₱1,150.00</span>
            </div>
            <div class="menu-ingredients">
            Annatto-marinated salmon with charred coconut cream, bamboo rice cake, and pickled papaya.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-appetizers">
            <img src="../../../landing-page/assets/img/menu/laing-arancini.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Laing Arancini</a><span>₱360.00</span>
            </div>
            <div class="menu-ingredients">
              Crispy rice balls filled with creamy taro leaves stewed in coconut milk and chili, served with lemongrass aioli.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-desserts">
            <img src="../../../landing-page/assets/img/menu/ube-mille-feuille.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Ube Mille-Feuille</a><span>₱420.00</span>
            </div>
            <div class="menu-ingredients">
              Layers of ube mousse, flaky pastry, macapuno cream, and 24k gold dust.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-drinks">
            <img src="../../../landing-page/assets/img/menu/calamansi-basil-spritz.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Calamansi Basil Spritz</a><span> ₱250.00</span>
            </div>
            <div class="menu-ingredients">
              Refreshing local citrus, fresh basil, soda, and house-blended syrup.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-appetizers">
            <img src="../../../landing-page/assets/img/menu/tinapa-pate-on-pandesal-crisp.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Tinapa Pâté on Pandesal Crisp</a><span> ₱340</span>
            </div>
            <div class="menu-ingredients">
             Smoked fish mousse, calamansi gel, and pickled shallots on a toasted pandesal chip.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-desserts">
            <img src="../../../landing-page/assets/img/menu/deconstructed-halo-halo.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Deconstructed Halo-Halo</a><span>₱550.00</span>
            </div>
            <div class="menu-ingredients">
              Shaved milk ice quenelle, leche flan gel, sago pearls, jackfruit compote, and saba chips.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-desserts">
            <img src="../../../landing-page/assets/img/menu/calamansi-meringue-tart.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Calamansi Meringue Tart</a><span> ₱395.00</span>
            </div>
            <div class="menu-ingredients">
              Zesty calamansi curd, cashew crust, torched meringue, and mango coulis.
            </div>
          </div><!-- Menu Item -->

          <div class="col-lg-6 menu-item isotope-item filter-drinks">
            <img src="../../../landing-page/assets/img/menu/taho-cream-fizz.png" class="menu-img" alt="">
            <div class="menu-content">
              <a href="#">Taho Cream Fizz</a><span>₱280.00</span>
            </div>
            <div class="menu-ingredients">
              Silken soy foam with arnibal, sago pearls, and vanilla soda.
            </div>
          </div><!-- Menu Item -->

        </div><!-- Menu Container -->

      </div>

    </section><!-- /Menu Section -->

    <!-- Specials Section -->
    <section id="specials" class="specials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Specials</h2>
        <div><span>Check Our</span> <span class="description-title">Specials</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#specials-tab-1">Sinuglaw Tartare</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-2">Bulalo Ossobuco</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-3">Pinais na Lobster</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-4">Palabok Royale</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-5">Tamarind Glazed Short Rib</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-9 mt-4 mt-lg-0">
            <div class="tab-content">
              <div class="tab-pane active show" id="specials-tab-1">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Sinuglaw Tartare</h3>
                    <p class="fst-italic">₱795.00</p>
                    <p><strong>A harmonious blend of land and sea.</strong> This innovative tartare features fresh tuna ceviche brightened with a zesty calamansi vinaigrette, perfectly complemented by the smoky crunch of grilled pork belly crisps. A delicate ginger foam adds an aromatic finish.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/sinuglaw-tartare.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-2">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Bulalo Ossobuco</h3>
                    <p class="fst-italic">₱1,450.00</p>
                    <p><Strong>Our elevated take on a Filipino classic. </Strong>Tender Batangas beef shank, slow-braised in its rich native broth, offers a melt-in-your-mouth experience. It's served with luscious marrow, a velvety truffle kamote mash, and a vibrant annatto jus.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/bulalo-ossobuco.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-3">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Pinais na Lobster</h3>
                    <p class="fst-italic">₱1,980.00</p>
                    <p><strong>An exquisite ode to coastal flavors. </strong>A succulent lobster tail is delicately steamed in banana leaves with rich coconut milk, fragrant lemongrass, and a hint of chili. This show-stopping dish is accompanied by aromatic turmeric rice.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/pinais-na-lobster.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-4">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Palabok Royale</h3>
                    <p class="fst-italic">₱1,280</p>
                    <p><strong>A regal interpretation of a beloved Filipino noodle dish. </strong>Delicate sotanghon noodles are bathed in a luxurious crab fat sauce, adorned with crispy shrimp crisps, striking squid ink tuile, and a perfectly soft-boiled quail egg.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/palabok-royale.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-5">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Tamarind Glazed Short Rib</h3>
                    <p class="fst-italic">₱1,350.00</p>
                    <p><strong>Indulge in the rich and tangy flavors of this masterpiece. </strong>Tender beef ribs are slow-cooked to perfection and coated in a delightful sampalok (tamarind) glaze. It's served alongside a nutritious malunggay mash and a savory adobo jus.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/tamarind-glazed-short-rib.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Specials Section -->

    <!-- Events Section -->
    <section id="events" class="events section">

      <img class="slider-bg" src="../../../landing-page/assets/img/events-bg.jpg" alt="" data-aos="fade-in">

      <div class="container">

        <div class="swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/events-slider-1.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Milestone Celebrations (Birthday Gatherings)</h3>
                  <div class="price">
                    <p><span>Starting from ₱2,500.00 per person</span></p>
                  </div>
                  <p class="fst-italic">
                    Celebrate life's precious moments with unparalleled elegance at Maharlika. Our "Milestone Celebrations" offer a refined setting for birthdays, anniversaries, and other significant personal achievements. We promise a meticulously crafted experience, featuring exquisite Filipino-inspired cuisine and an ambiance designed to honor your special occasion with sophistication and grace.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span><strong>Capacity:</strong> Up to 80 guests for a seated dinner.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Customizable multi-course menus featuring Maharlika's signature dishes.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Dedicated event planner to personalize your celebration.</span></li>
                  </ul>
                  <p>
                    Every year is a noble chapter; celebrate it in style at Maharlika.
                  </p>
                </div>
              </div>
            </div><!-- End Slider item -->

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/events-slider-2.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Eternal Vows (Wedding Receptions)</h3>
                  <div class="price">
                    <p><span>Starting from ₱2,500.00 per person</span></p>
                  </div>
                  <p class="fst-italic">
                    Begin your journey together with a celebration steeped in history and romance. "Eternal Vows" offers a breathtaking setting for your wedding reception, where centuries of Filipino heritage meet modern elegance. Let us craft a culinary masterpiece and an ambiance of unparalleled sophistication for your special day, creating cherished memories that will last a lifetime.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span><strong>Capacity: </strong>Up to 150 guests for a standing reception; 100 for a seated dinner.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Luxurious custom menus designed by Executive Chef MJ alfeche.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Exquisite decor and floral arrangements reflecting Filipino artistry.</span></li>
                  </ul>
                  <p>
                    Where every love story finds its timeless beginning.
                  </p>
                </div>
              </div>
            </div><!-- End Slider item -->

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/events-slider-3.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>The Heritage Gathering (Family & Friends Reunions)</h3>
                  <div class="price">
                    <p><span>Starting from ₱2,000.00 per person</span></p>
                  </div>
                  <p class="fst-italic">
                      Reconnect with loved ones in a truly regal fashion with "The Heritage Gathering." Whether welcoming family from afar or simply bringing cherished friends together, our exclusive dining experience provides the perfect backdrop for rekindling bonds. Indulge in a feast that celebrates shared heritage and new memories, all within Maharlika's distinguished setting.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span><strong>Capacity: </strong>Up to 60 guests for a private dining experience.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Flexible menu options, from shared platters to individual fine dining courses.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Opportunity to curate a personalized program for your group.</span></li>
                  </ul>
                  <p>
                    Reunion, rediscovery, and the joy of shared heritage.
                  </p>
                </div>
              </div>
            </div><!-- End Slider item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Events Section -->

    <!-- Book A Table Section -->
    <section id="book-a-table" class="book-a-table section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Book A Table</h2>
        <div><span>Book a</span> <span class="description-title">Table</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row g-0" data-aos="fade-up" data-aos-delay="100">

          <div class="col-lg-4 reservation-img" style="background-image: url(../../../landing-page/assets/img/gallery/gallery-8.png);"></div>

          <div class="col-lg-8 d-flex align-items-center reservation-form-bg" data-aos="fade-up" data-aos-delay="200">
            <form action="../../../landing-page/forms/book-a-table.php" method="post" role="form" class="php-email-form">
              <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required="">
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="text" class="form-control" name="phone" id="phone" placeholder="Your Phone" required="">
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="date" name="date" class="form-control" id="date" placeholder="Date" required="">
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="time" class="form-control" name="time" id="time" placeholder="Time" required="">
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="number" class="form-control" name="people" id="people" placeholder="# of people" required="">
                </div>
              </div>

              <div class="form-group mt-3">
                <textarea class="form-control" name="message" rows="5" placeholder="Message"></textarea>
              </div>

              <div class="text-center mt-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your booking request was sent. We will call back or send an Email to confirm your reservation. Thank you!</div>
                <button type="submit">Book a Table</button>
              </div>
            </form>
          </div><!-- End Reservation Form -->

        </div>

      </div>

    </section><!-- /Book A Table Section -->

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Gallery</h2>
        <div><span>Some photos from</span> <span class="description-title">Our Restaurant</span></div>
      </div><!-- End Section Title -->

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-0">

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-1.jpg" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-1.jpg" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-2.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-2.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-3.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-3.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-4.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-4.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-5.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-5.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-6.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-6.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-7.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-7.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="../../../landing-page/assets/img/gallery/gallery-8.png" class="glightbox" data-gallery="images-gallery">
                <img src="../../../landing-page/assets/img/gallery/gallery-8.png" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

        </div>

      </div>

    </section><!-- /Gallery Section -->

    <!-- Chefs Section -->
    <section id="chefs" class="chefs section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Chefs</h2>
        <div><span>Our Professional</span> <span class="description-title">Chefs</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="pic"><img src="../../../landing-page/assets/img/chefs/chefs-1.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>MJ Alfeche</h4>
                <span>Executive Chef</span>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="pic"><img src="../../../landing-page/assets/img/chefs/chefs-3.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Ben Choi</h4>
                <span>Pâtissièr</span>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="pic"><img src="../../../landing-page/assets/img/chefs/chefs-2.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Terry Kang</h4>
                <span>Sous Chef</span>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

        </div>

      </div>

    </section><!-- /Chefs Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section dark-background">

      <img src="../../../landing-page/assets/img/testimonials-bg.jpg" class="testimonials-bg" alt="">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="../../../landing-page/assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                <h3>Diodana Sedemo</h3>
                <h4>Full Time Mom</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>"Maharlika is a true gem in Cebu! The 'Sinuglaw Tartare' was an explosion of fresh flavors, and the 'Bulalo Ossobuco' was incredibly rich and comforting. You can taste the quality of the local ingredients in every dish. The service was impeccable, and the ambiance was elegant and welcoming. A must-try for anyone visiting or living in the area!"</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="../../../landing-page/assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Mitch Lomreno</h3>
                <h4>Food Enthusiast</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Sarap, bruh!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="../../../landing-page/assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Junjie Adlawan</h3>
                <h4>International Model</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>"My family and I had a wonderful dining experience at Maharlika. The 'Pinais na Lobster' was cooked to perfection, and the turmeric rice was so fragrant. It's evident that Chef MJ has put a lot of heart and skill into creating a menu that honors Filipino culinary heritage with a modern touch. The staff were attentive and made us feel truly special. We will definitely be back!"</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="../../../landing-page/assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
                <h3>Jessiere Bajas</h3>
                <h4>Freelancer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>"Maharlika exceeded all my expectations for fine dining in the Philippines. The 'Tamarind Glazed Short Rib' was fall-off-the-bone tender and the sampalok glaze had the perfect balance of sweet and tangy. The malunggay mash was a unique and delicious side. It's wonderful to see a restaurant that is so passionate about showcasing the best of Filipino cuisine with such sophistication. A culinary highlight of my trip to Cebu!"</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="../../../landing-page/assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
                <h3>Josef Macenas</h3>
                <h4>Gym Rat</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>"Maharlika offers a dining experience that is both refined and deeply rooted in Filipino culture. From the elegant presentation to the innovative yet authentic flavors, every aspect of the meal was exceptional. The attention to detail and the commitment to using local ingredients truly shine through. This restaurant sets a new standard for Filipino fine dining in the region. Highly recommended."</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <div><span>Check Our</span> <span class="description-title">Contact</span></div>
      </div><!-- End Section Title -->

      <div class="mb-5">
        <iframe style="width: 100%; height: 400px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5419.089549740511!2d123.751411032725!3d10.204108617211302!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a97853a1ef0a53%3A0x33c142d07a44658a!2sProfessional%20Academy%20of%20the%20Philippines!5e0!3m2!1sen!2sph!4v1752046794056!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div><!-- End Google Maps -->

      <div class="container" data-aos="fade">

        <div class="row gy-5 gx-lg-5">

          <div class="col-lg-4">

            <div class="info">
              <h3>Get in touch</h3>


              <div class="info-item d-flex">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h4>Location:</h4>
                  <p>Dira Ra Gud, City of Naga, Cebu, Philippines</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h4>Email:</h4>
                  <p>maharlikafinedining@gmail.com</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex">
                <i class="bi bi-phone flex-shrink-0"></i>
                <div>
                  <h4>Call:</h4>
                  <p>09064064663</p>
                </div>
              </div><!-- End Info Item -->

            </div>

          </div>

          <div class="col-lg-8">
            <form action="../../../landing-page/forms/contact.php" method="post" role="form" class="php-email-form">
              <div class="row">
                <div class="col-md-6 form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required="">
                </div>
                <div class="col-md-6 form-group mt-3 mt-md-0">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
                </div>
              </div>
              <div class="form-group mt-3">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required="">
              </div>
              <div class="form-group mt-3">
                <textarea class="form-control" name="message" placeholder="Message" required=""></textarea>
              </div>
              <div class="my-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
              </div>
              <div class="text-center"><button type="submit">Send Message</button></div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer dark-background">

    <div class="container">
      <div class="row gy-3">
        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-geo-alt icon"></i>
          <div class="address">
            <h4>Address</h4>
            <p>Dira Ra Gud, City of Naga</p>
            <p>Cebu, Philippines</p>
            <p></p>
          </div>

        </div>

        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-telephone icon"></i>
          <div>
            <h4>Contact</h4>
            <p>
              <strong>Phone:</strong> <span>0906464663</span><br>
              <strong>Email:</strong> <span>maharlikafinedining@gmail.com</span><br>
            </p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-clock icon"></i>
          <div>
            <h4>Opening Hours</h4>
            <p>
              <strong>Mon-Sat:</strong> <span>11AM - 23PM</span><br>
              <strong>Sunday</strong>: <span>Closed</span>
            </p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <h4>Follow Us</h4>
          <div class="social-links d-flex">
            <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Maharlika Fine Dining</strong> <span>All Rights Reserved, 2025</span></p>

    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="../../../landing-page/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../../landing-page/assets/vendor/php-email-form/validate.js"></script>
  <script src="../../../landing-page/assets/vendor/aos/aos.js"></script>
  <script src="../../../landing-page/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../../../landing-page/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="../../../landing-page/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../../../landing-page/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../../../landing-page/assets/js/main.js"></script>

</body>

</html>