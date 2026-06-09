
<?php include 'navbar.php'; ?>

<!-- HERO SECTION -->

<section class="hero">

    <!-- MOVING BACKGROUND -->

    <div class="bg-slider">

        <img src="images/all.jpg" alt="CSA All Students" class="slider-image active">
        <img src="images/boy.jpg" alt="CSA Boys" class="slider-image">
        <img src="images/classb.jpg" alt="CSA Class B" class="slider-image">
        <img src="images/classfr.jpg" alt="CSA Class FR" class="slider-image">

    </div>

    <button type="button" class="slider-btn prev-btn">&#10094;</button>
    <button type="button" class="slider-btn next-btn">&#10095;</button>

    <!-- DARK OVERLAY -->

    <div class="overlay"></div>

    <!-- HERO CONTENT -->

    <div class="hero-content">

        <h1>
            Welcome To My Education Website
        </h1>

        <p>
            Learn Programming with HTML, CSS,
            Bootstrap, JavaScript & PHP
        </p>

        <a href="student/register.php" class="btn-custom">
            Get Started
        </a>

    </div>

    <!-- BOTTOM IMAGE CARDS -->

    <div class="bottom-images">

        <div class="image-card">
            <img src="images/all.jpg" alt="CSA All Students">
        </div>

        <div class="image-card">
            <img src="images/classfr.jpg" alt="CSA Class FR">
        </div>

        <div class="image-card">
            <img src="images/classb.jpg" alt="CSA Class B">
        </div>

        <div class="image-card">
            <img src="images/boys.jpg" alt="CSA Boys">
        </div>

    </div>

</section>

<!-- Students Details css -->
<style>
    section {
      background: #f9f9f9;
      padding: 20px 0;
    }
    .circle-box {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin: auto;
      color: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .circle-box:hover {
      transform: scale(1.1);
      box-shadow: 0 12px 25px rgba(0,0,0,0.3);
    }
    .circle-box i {
      font-size: 40px;
      margin-bottom: 10px;
    }
    .circle-box h4 {
      margin: 0;
      font-size: 1.1rem;
      font-weight: bold;
    }
    .circle-box .counter {
      font-size: 1.6rem;
      font-weight: bold;
      margin-top: 5px;
    }
    .gradient-blue {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
    }
    .gradient-green {
      background: linear-gradient(135deg, #11998e, #38ef7d);
    }
    .gradient-orange {
      background: linear-gradient(135deg, #ff8008, #ffc837);
    }
    .hero{
      position: relative;
      overflow: hidden;
    }
    .bg-slider{
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
    }
    .slider-image{
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      transition: opacity 0.8s ease;
    }
    .slider-image.active{
      opacity: 1;
    }
    .slider-btn{
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 45px;
      height: 45px;
      border: none;
      border-radius: 50%;
      background: rgba(0, 0, 0, 0.45);
      color: #fff;
      font-size: 26px;
      cursor: pointer;
      z-index: 3;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .prev-btn{ left: 20px; }
    .next-btn{ right: 20px; }
    .overlay{
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.35);
      z-index: 1;
    }
    
  </style>
</head>
<body>

<section class="container text-center">
  <div class="row">

    <!-- Students -->
    <div class="col-md-4 mb-4">
      <div class="circle-box gradient-blue">
        <i class="bi bi-people-fill"></i>
        <h4>Students</h4>
        <div class="counter" data-target="1500">0</div>
      </div>
    </div>

    <!-- Trade -->
    <div class="col-md-4 mb-4">
      <div class="circle-box gradient-green">
        <i class="bi bi-briefcase-fill"></i>
        <h4>Trade</h4>
        <div class="counter" data-target="250">0</div>
      </div>
    </div>

    <!-- Registered -->
    <div class="col-md-4 mb-4">
      <div class="circle-box gradient-orange">
        <i class="bi bi-check-circle-fill"></i>
        <h4>Registered</h4>
        <div class="counter" data-target="1200">0</div>
      </div>
    </div>

  </div>
</section>

<script>
  // Counter Animation
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    counter.innerText = '0';
    const updateCounter = () => {
      const target = +counter.getAttribute('data-target');
      const count = +counter.innerText;
      const increment = target / 200; // speed factor

      if (count < target) {
        counter.innerText = Math.ceil(count + increment);
        setTimeout(updateCounter, 20);
      } else {
        counter.innerText = target;
      }
    };
    updateCounter();
  });

  // Hero slider controls
  document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slider-image');
    let currentSlide = 0;
    let slideTimer = null;

    const showSlide = index => {
      if (!slides.length) return;
      slides.forEach((slide, idx) => {
        slide.classList.toggle('active', idx === index);
      });
    };

    const nextSlide = () => {
      if (!slides.length) return;
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    };

    const prevSlide = () => {
      if (!slides.length) return;
      currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      showSlide(currentSlide);
    };

    const startSlider = () => {
      clearInterval(slideTimer);
      slideTimer = setInterval(nextSlide, 10000);
    };

    const stopSlider = () => {
      clearInterval(slideTimer);
    };

    showSlide(currentSlide);
    startSlider();

    document.querySelector('.next-btn').addEventListener('click', () => {
      nextSlide();
      startSlider();
    });

    document.querySelector('.prev-btn').addEventListener('click', () => {
      prevSlide();
      startSlider();
    });

    const heroSection = document.querySelector('.hero');
    heroSection.addEventListener('mouseenter', stopSlider);
    heroSection.addEventListener('mouseleave', startSlider);
  });
</script>


</section>

<!-- FEATURES -->

<div class="container features-section"> 
    <div class="row g-4"> 
        
 <!-- CARD 1 --> 
    <div class="col-md-4"> 
        <div class="card feature-card shadow"> 
        <div class="feature-icon"> 
            <i class="fas fa-user-graduate"></i> 

        </div> 
        <h3>Student Module</h3> 
        <p> Student login and registration system. </p> 
    </div> </div> 
    
    <!-- CARD 2 --> 
     <div class="col-md-4"> 
        <div class="card feature-card shadow"> 
            <div class="feature-icon"> 
                <i class="fas fa-video"></i> 
            </div> 

            <h3>Video Classes</h3> 
            <p> Watch educational programming videos. </p> 
        </div> </div> 
        
        <!-- CARD 3 --> 
         <div class="col-md-4"> 
            <div class="card feature-card shadow"> 
                <div class="feature-icon"> 
                    <i class="fas fa-laptop-code"></i> 
                </div> 
                <h3>Online Exam</h3> 
                <p> Practice MCQ exams online. </p> 
            </div> 
        </div> 
    </div> 
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<?php include 'footer.php'; ?>
