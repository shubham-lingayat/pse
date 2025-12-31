<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Premier Schools Exhibition (PSE)
  </title>
  <meta name="description"
    content="IMDR a leading Management Institute in Pune was established in 1974 as a constituent unit of the Deccan Education Society.">
  <meta name="keywords" content="">

  <!-- Favicon -->
  <link href="images/logos/favicon.ico" loading="lazy" rel="icon">


  <!-- Icon Font Stylesheet -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/assets/owl.carousel.min.css">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/assets/owl.theme.default.min.css">


  <!-- Template Stylesheet -->
  <link href="css/style.css" rel="stylesheet">

</head>

<body>

  <?php include 'header.php';?>

  <!-- Hero -->
   <section class="hero_section px-lg-5">
    <div class="container-fluid px-lg-5">
      <div class="row">

        <div class="col d-block d-lg-none">
          <div class="owl-carousel banner_carousel">
               <?php 
               for ($i = 1; $i <= 12; $i++) {
              ?>  
              <img class="marquee_img" src="images/banner/<?= $i ?>.png" alt="">

              <?php
               }
               ?>
          </div>
        </div>

        <div class="col-lg-4 py-lg-5 banner_heading d-flex flex-column justify-content-center align-items-lg-start align-items-center text-center text-lg-start">
          <h1 class="museo_font fw-bold gradient_text mb-0 top_heading">
            Discover Gurugram’s
            <br>
            <span class="font_large_banner">Top 30+ Schools</span>
          </h1>
          <p class="heading_lower_text museo_font text-uppercase gradient_text">All In One Place</p>

          <div class="date_venue rounded-pill p-1">
            <div class="p-3 d-flex justify-content-center border rounded-pill">
              <div class="d-flex flex-column align-items-center justify-content-center border-end pe-3">
                <p class="gradient_text fs-md-5 fs-6 fw-bold mb-0">Apparel House, </p>
                <p class="small_font gradient_text mb-0">Sec 44, Gurugram</p>
              </div>
              <div class="d-flex flex-column align-items-center justify-content-center ps-3">
                <p class="gradient_text fs-md-5 fs-6 fw-bold mb-0">2-3 August 2025 </p>
                <p class="small_font gradient_text mb-0">Sat-Sun | 10AM - 6PM</p>
              </div>
            </div>
          </div>
        </div>
        <!-- Banner Carousel -->
        <div class="col-lg-5 d-none d-lg-block">
          <div class="vertical-marquee">
            <div class="marquee-track">
               <?php 
               for ($i = 1; $i <= 12; $i++) {
              ?>  
              <img class="marquee_img" src="images/banner/<?= $i ?>.png" alt="">

              <?php
               }
               ?>

              <!-- Duplicate -->
               
               <?php 
               for ($i = 1; $i <= 12; $i++) {
              ?>  
              <img class="marquee_img" src="images/banner/<?= $i ?>.png" alt="">

              <?php
               }
               ?>

            </div>
          </div>
        </div>
        <!-- /Banner Carousel -->

        <div class="col-lg-3 form_container d-flex flex-column justify-content-center align-items-center d-none d-lg-flex">
          <div class="form_box p-3 rounded-3">
            <p class="text-white archivo_font fs-4 fw-bold">Enquire Now</p>
            <input type="text" placeholder="Parent's Name" class="w-100 mb-2 p-2 rounded-2 border border-1">
            <input type="number" placeholder="Phone Number" class="w-100 mb-2 p-2 rounded-2 border border-1">
            <textarea placeholder="Which grade are you looking for?" class="w-100 mb-3 p-2 rounded-2 border border-1"></textarea>
            <button class="submit_btn rounded-3 p-0 d-flex align-items-center justify-content-between">
                <div class="bg-white bg-white p-3">
                    <img src="images/icons/color_arrow.png" alt="">
                </div>
                <div class="text_btn_box p-3 text-white w-100 text-center text-uppercase fw-bold">Submit</div>
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- mobile bg img -->
    <img src="images/banner/mobile_bg.png" class="position-absolute start-0 w-100 z-1 d-block d-lg-none curve_img_hero" alt="">
   </section>
  <!-- /Hero -->

  <!-- Statistics -->
  <section id="statistics" class="py-lg-5 pb-5 pt-3">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-6 mb-5 mb-lg-0">
          <div class="px-md-3">
            <div class="stats_box position-relative text-center px-lg-5 px-3 py-3">
              <img class="stats_img left_01" src="images/stats/left.png" alt="">
              <p class="fs-lg-4 fs-6">Trusted by <br> <b>1 Million+</b><br> Parents</p>
              <img class="stats_img right_01" src="images/stats/right.png" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6 mb-5 mb-lg-0">
          <div class="px-md-3">
            <div class="stats_box position-relative text-center px-lg-5 px-3 py-3">
              <img class="stats_img left_01" src="images/stats/left.png" alt="">
              <p class="fs-lg-4 fs-6"><b>22+ <br> Years </b><br> of Legacy</p>
              <img class="stats_img right_01" src="images/stats/right.png" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="px-md-3">
            <div class="stats_box position-relative text-center px-lg-5 px-3 py-3">
              <img class="stats_img left_01" src="images/stats/left.png" alt="">
              <p class="fs-lg-4 fs-6"><b>500+</b> <br> Participating<br> Schools</p>
              <img class="stats_img right_01" src="images/stats/right.png" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="px-md-3">
            <div class="stats_box position-relative text-center px-lg-5 px-3 py-3">
              <img class="stats_img left_01" src="images/stats/left.png" alt="">
              <p class="fs-lg-4 fs-6"><b>17 Cities</b> <br> Across the <br> Globe</p>
              <img class="stats_img right_01" src="images/stats/right.png" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- /Statistics -->
   <!-- Participating Schools -->
   <section class="participating_schools pb-5">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
            <h2 class="fs-4 archivo_font text-center fw-bold py-4">
              Participating Schools
            </h2>
          </div>
        </div>

        <div class="row pb-4">
          <div class="owl-carousel school_carousel school_carousel_01">
            <?php
            for ($i = 1; $i <= 12; $i++) {
            ?>
            <div class="item">
              <div class="school_box border border-1 py-2 w-100 d-flex align-items-center justify-content-center">
                <img src="images/schools/row/<?= $i; ?>.png" alt="">
              </div>
            </div>

            <?php
            } 
            ?>
            
          </div>
        </div> 
        <div class="row">
          <div class="owl-carousel school_carousel school_carousel_02">
            <?php
            for ($i = 1; $i <= 12; $i++) {
            ?>
            <div class="item">
              <div class="school_box border border-1 py-2 w-100 d-flex align-items-center justify-content-center">
                <img src="images/schools/row/<?= $i; ?>.png" alt="">
              </div>
            </div>

            <?php
            } 
            ?>
            
          </div>
        </div>
      </div>
   </section>

   <!-- Choose the School That Fits You Best -->
   <section class="choose_school pb-5 px-lg-5">
      <div class="container-fluid px-lg-5">
        <div class="row">
          <div class="col">
            <h2 class="fs-2 archivo_font text-center fw-bold py-4">
              Choose the School That Fits You Best
            </h2>
          </div>
        </div>
        <div class="row">
          <div class="owl-carousel why_choose">
             <?php 
            $heading = [
              'Pre-Schools & Early Learning Centres',
              'K–12 CBSE Day Schools',
              'Heritage to New-Age Schools',
              'International Curriculum Schools'
            ];
            $paragraph = [
              'Nurturing foundational skills for toddlers and pre-primary children.',
              'Reputed schools offering complete schooling from Kindergarten to Grade 12.',
              'Time-tested schools to innovative pedagogy, tech enabled, future-ready schools',
              'Offering IB, Cambridge, Finnish and other global curricula with a global learning environment.'
            ];

            for ($i = 0; $i <= 3; $i++) {
            ?>
            <div class="col">
              <div class="choose_box text-white d-flex flex-column justify-content-end p-3" data-bgimg="images/choose_school/<?= $i+1 ?>.png">
                <h5 class="fw-bold mt-3"><?= $heading[$i]; ?></h5>
                <p class="fs-6 mb-1"><?= $paragraph[$i]; ?></p>
              </div>
            </div>

            <?php
            }
            ?>
          </div>
         
        </div>
      </div>
   </section>
   <!-- /Choose the School That Fits You Best -->

   <!-- Pre-Schedule Appointment -->
    <section class="appointment">
      <div class="container-fluid">
        <div class="row position-relative">
          <div class="col-lg-5 bg_gradient ps-lg-5 d-flex align-items-start  align-items-lg-center position-relative z-2 py-5 py-lg-0">
            <div class="d-flex flex-column text-start justify-content-center ps-lg-5 ps-3">
              <p class="heading_lower_text fst-italic mb-0 ">Exciting Opportunities for Parents!</p>
              <h2 class="font_large_banner">Pre-schedule Your <br> School Appointments</h2>
              <p class="heading_lower_text fst-italic">To Avoid Rush</p>
              <div class="appointment_btn rounded-3 d-flex align-items-center justify-content-between mt-md-4 mt-2">
                <div class="arrow_box p-lg-3 p-2">
                  <img src="images/icons/arrow.png" alt="">
                </div>
                <div class="text_btn_box p-lg-3 p-2 fw-bold w-100">PRE-SCHEDULE NOW</div>
              </div>
            </div>
          </div>
          <div class="col-lg-7 appointment_bg position-relative d-none d-lg-block" data-bgimg="images/appointment/bg.png">
          </div>
          <div class="col appointment_bg position-absolute start-0 top-0 w-100 d-lg-none" data-bgimg="images/appointment/mobile_bg.png">
          </div>
        </div>
      </div>
    </section>
   <!-- /Pre-Schedule Appointment -->

   <!-- exhibition -->
    <section class="exhibition pt-5 px-lg-5">
      <div class="container-fluid px-lg-5">
        <div class="row">
          <div class="col">
            <h2 class="fs-2 archivo_font text-white text-center fw-semibold py-lg-4 pb-4">
              What Makes This Exhibition a Must-Visit
            </h2>
          </div>
        </div>

        <div class="row">
          <div class="owl-carousel exhibition_carousel">
            <?php 
              $heading = [
                'Interact Directly with School Heads',
                'Compare Curriculum & Pedagogy',
                'Get Exclusive Fee Structures & Offers',
                'Explore Schools Offerings',
                'On-the-Spot Admissions & Counselling'
              ];
              $paragraph = [
                'Get answers straight from the experts',
                'Understand the differences between CBSE, ICSE, IB, Cambridge, Finnish & more',
                'Access transparent information and avail offers',
                'Preview infrastructure, co-curricular, teaching methodology and culture',
                'Save time with instant applications and expert guidance'
              ];

              for ($i = 0; $i < 5; $i++) {
              ?>
            <div class="item">
              <div class="exhibition_box d-flex flex-column justify-content-center align-items-start p-4">
                <img class="icon_01 mb-3" src="images/exhibition/<?= $i+1 ?>.png" alt="">
                <h6 class="fs-5 fw-bold"><?= $heading[$i] ?></h6>
                <p class="fs-6"><?= $paragraph[$i] ?></p>
              </div>
            </div>
            <?php
              }
            ?>
          </div>
        </div>

      </div>
    </section>
    <div class="container-fluid p-0 mb-5">
      <img class="curve_bg" src="images/exhibition/curve.png" alt="">
    </div>

   <!-- /exhibition -->

  <?php include 'footer.php';?>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog p-0">
      <div class="modal-content ">
        <div class="modal-header">
          <div class="modalLogo d-flex flex-column justify-content-center align-items-center">
            <img src="images/logo/1.png" loading="lazy" alt="">
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          <div class="border bg-white rounded-3 text-center pt-3">
            <h6 class=" mt-2 py-1">Application Open 2026</h6>
            <?php include 'form_01.php';?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript Libraries -->


  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js"></script>
  <script src="js/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
  </script>
  <script>
    $('[data-bgimg]').each(function () {
      $(this).css('background-image', 'url(' + $(this).data('bgimg') + ')')
    })
  </script>
  <script>
    // Select all navigation links
    const navLinks = document.querySelectorAll('.nav-item.nav-link');

    navLinks.forEach(link => {
      link.addEventListener('click', function (event) {
        event.preventDefault(); // Prevent the default anchor behavior

        // Get the target section's ID
        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
          // Get the target element's position and apply the 80px offset
          const targetPosition = targetElement.getBoundingClientRect().top + window
            .scrollY - 80;

          // Smoothly scroll to the target position
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      });
    });

    // Select all redirect buttons
    const redirectBtns = document.querySelectorAll('.redirectBtn');

    redirectBtns.forEach(button => {
      button.addEventListener('click', function (event) {
        event.preventDefault(); // Prevent the default anchor behavior

        // Get the target section's ID
        const targetId = this.getElementById('programs').substring(1);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
          // Get the target element's position and apply the 80px offset
          const targetPosition = targetElement.getBoundingClientRect().top + window
            .scrollY - 80;

          // Smoothly scroll to the target position
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      });
    });
  </script>

</body>

</html>