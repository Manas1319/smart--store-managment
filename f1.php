<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GiftBasket</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
     <section id="header">
      <nav class="navbar navbar-expand-lg bg-white fixed-top">
        <div class="container">
          <a class="navbar-brand fw-bold" href="#">GIFTBASKET</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="ti-align-justify navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#home">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#about">About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#products">Product</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#outlates">Outlates</a>
              </li>+
              <li class="nav-item">
                <a class="nav-link" href="#contact">Contact</a>
              </li>
              
            </ul>
            <!-- Admin Login Button -->
            <a href="login1.php" class="btn btn-outline-secondary">Admin Login</a>
          </div>

        </div>
      </nav>
    </section>
  



    <!-- Home section -->
    <section id="home" class="home pt-5 overflow hidden">
      <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="home-banner home-banner-1">
              <!-- <div class="home-banner-text">
                <h1>NEW YEAR SPECIAL</h1>
                <h2>25% OFF ON EVERYTHING</h2>
              </div> -->
            </div>
          </div>
          <div class="carousel-item">
            <div class="home-banner home-banner-2">
              <!-- <div class="home-banner-text">
                <h2>CUSTOMIZED HANDMADE GIFT</h2>
                <h1>SALE</h1>
                <h3>UPTO 30% OFF</h3>
              </div> -->
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true">
            <span class="ti-angle-left slider-icon"></span>
          </span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true">
            <span class="ti-angle-right slider-icon"></span>
          </span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
      <!-- features -->
      <div class="features">
        <div class="container my-5">
          <div class="row text-center">
            <div class="col-md-4">
              <div class="card h-100 shadow-sm">
                <div class="card-body">
                  <h5 class="card-title">Wide Range of Gifts</h5>
                  <p class="card-text">Birthday, anniversary, festival and customized gifts.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card h-100 shadow-sm">
                <div class="card-body">
                  <h5 class="card-title">5 City Outlets</h5>
                  <p class="card-text">Easily accessible outlets across major locations.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card h-100 shadow-sm">
                <div class="card-body hover-card">
                  <h5 class="card-title">Affordable Prices</h5>
                  <p class="card-text">Best quality gifts at reasonable prices.</p>
                </div>
              </div>
           </div>
          </div>
        </div>
      </div>
    </section>

    <!-- about section -->
    <section id="about">
      <div class="about-section wrapper">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-7 col-md-12 mb-lg-0 mb-5">
              <div class="card border-0">
                <img src="images/about_1.jpg" alt="aboutpic">
              </div>
            </div>
            <div class="col-lg-5 col-md-12 text-sec">
              <h2>About us</h2>
              <p>GiftBasket is a branded gift shop with five outlets across the city.
                    We provide thoughtfully curated gifts designed to make every
                    occasion memorable and meaningful.</p>
            </div>
          </div>
        </div>
        <div class="container2">
          <div class="row align-items-center">
            <div class="col-lg-5 col-md-12 text-sec ">
              <h2>Our Mission</h2>
              <p>Our mission is to provide high-quality and affordable gifts that help people express their emotions and strengthen relationships.</p>
              <p>With five outlets across the city, we ensure easy accessibility and excellent customer service.</p>

            </div>
            <div class="col-lg-7 col-md-12 mb-lg-0 mb-5">
              <div class="card border-0">
                <img src="images/about_1.jpg" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="outlates">
      <div class="container">
        <h3 class="section-title text-center mb-4">Our Outlets</h3>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
               <div class="card-body">
                <h5 class="card-title">GiftBasket – City Center</h5>
                        <p class="card-text">
                            Location: City Center<br>
                            Contact: +91 90000 00001
                        </p>
               </div>
            </div>
          </div>
          <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">GiftBasket – NewTown</h5>
                        <p class="card-text">
                            Location: NewTown<br>
                            Contact: +91 90000 00002
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">GiftBasket – Jadavpur</h5>
                        <p class="card-text">
                            Location: Jadavpur<br>
                            Contact: +91 90000 00003
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">GiftBasket – DumDum</h5>
                        <p class="card-text">
                            Location: DumDum<br>
                            Contact: +91 90000 00004
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">GiftBasket – Esplanade</h5>
                        <p class="card-text">
                            Location: Esplanade<br>
                            Contact: +91 90000 00005
                        </p>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </section>

    <!-- Product Section----------------------------------- -->
    <section id="products" class="py-5 bg-Light">
      <div class="container">
        <!-- section heading -->
        <div class="text-center mb-5">
          <h2 class="fw-bold">Our Products</h2>
          <p class="text-muted">Explore our wide range of gift iteams available at our outlates.
            Customization available on request.
          </p>
        </div>
        <!-- Product Categories -->
        <div class="product-category mb-5">
          <h4 class="mb-3">🎂 Birthday Gifts</h4>

          <div class="row g-3">
          <div class="col-md-3 col-sm-6">
            <img src="images/img10.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img5.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img9.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img7.jpeg" class="img-fluid sample-img" alt="">
          </div>
        </div>
        <p class="sample-note mt-2">
          *Sample designs. Available in-store.
        </p>
        <a href="#contact" class="btn btn-outline-primary btn-sm">
          Enquire for Custom Birthday Gifts
        </a>

        <div class="anniversary product-category mb-5">
          <h4 class="mb-3">💍 Anniversary Gifts</h4>

          <div class="row g-3">
          <div class="col-md-3 col-sm-6">
            <img src="images/img1.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img15.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img16.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img12.jpeg" class="img-fluid sample-img" alt="">
          </div>
        </div>
        <p class="sample-note mt-2">
          *Sample designs. Available in-store.
        </p>
        <a href="#contact" class="btn btn-outline-primary btn-sm">
          Contact for Customised Anniversary gifts.
        </a>

        <div class="bouquet product-category mb-5">
          <h4 class="mb-3">💐Bouquet💐</h4>

          <div class="row g-3">
          <div class="col-md-3 col-sm-6">
            <img src="images/img3.jpeg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img18.jpg" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img20.webp" class="img-fluid sample-img" alt="">
          </div>
          <div class="col-md-3 col-sm-6">
            <img src="images/img19.webp" class="img-fluid sample-img" alt="">
          </div>
        </div>
        <p class="sample-note mt-2">
          *Sample designs. Available in-store.
        </p>
        <a href="#contact" class="btn btn-outline-primary btn-sm">
          Contact for Customised .
        </a>

      </div>
        
        
    </section>

    <section id="contact">
      <div class="contact">
        <div class="container">
          <div class="mb-5 text-center">
            <h5>Let's start a conversation!</h5>
            <h2 class="fw-bold">Contact Us</h2>
          </div>

          <div class="row">
            <div class="col-lg-5 col-md-5">
              <h4 class="fw-bold">Contact Info</h4>
              <ul class="info list-unstyled">
                <li class="d-flex align-items-center">
                  <span class="pe-3 ti-mobile fs-5"></span>
                  <p><a href="">+91 999-999-99999</a></p>
                </li>
                <li class="d-flex align-items-center">
                  <span class="pe-3 ti-location-pin fs-5"></span>
                  <p><a href="">Salt Lake, Sector V, 9000091</a></p>
                </li>
                <li class="d-flex align-items-center">
                  <span class="pe-3 ti-envelop fs-5"></span>
                  <p><a href="">giftbasket@gmail.com</a></p>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-md-7">
            <div class="card shadow-sm">
              <div class="card-body">
                <h5 class="card-title mb-4">Send Us a Message</h5>
                <form>
                  <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" placeholder="Enter your name" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" placeholder="Enter your email" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                  </div>
                  <button type="submit" class="btn btn-brown">
                    Send Message
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>




    <footer class="footer">
      <p>© 2025 GiftHouse | All Rights Reserved</p>
    </footer>
  
    <script src="bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  </body>
</html>