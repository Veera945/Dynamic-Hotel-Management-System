<?php 
    include('crudop/crud.php');
    $crud = new crud();
 ?>



<!DOCTYPE html>
<html lang="en">

  <!-- header starts -->

  <?php include("includes/header.php"); ?>

  <!-- header ends -->

<body>

    <!-- navbar starts -->

    <?php include("includes/navbar.php"); ?>
    
    <!-- navbar ends -->
    
    <!-- Parallax Image Header -->

    <?php 
        $hero = "SELECT * FROM `tbl_home_hero`";
        $heroData = $crud->getData($hero);

     ?>
    <section class="parallax-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="<?php echo str_replace('../', 'admin/', $heroData[0]['IMAGE']); ?>">
        <div class="container">
            <div class="row justify-content-center align-items-center mb-30">
                <div class="col-lg-7 col-md-12">

                    <h5> <?php echo $heroData[0]['SHORT_TITLE']; ?></h5>
                    <h1><?php echo $heroData[0]['TITLE']; ?></h1>
                    <a href="#" class="button-2">Rooms & Suites</a>

                </div>
                <div class="col-lg-5 col-md-12 text-end rotatex">
                    <a href="https://youtu.be/hG7Ok0HvDcU" data-lity="video" class="rotate-box vid">
                        <div class="rotate-circle rotate-text">
                            <svg class="textcircle" viewBox="0 0 500 500">
                                <defs>
                                    <path id="textcircle" d="M250,400 a150,150 0 0,1 0,-300a150,150 0 0,1 0,300Z"> </path>
                                </defs>
                                <text>
                                    <textPath xlink:href="#textcircle" textLength="900"> Rixos Luxury Resort Hotel </textPath>
                                </text>
                            </svg>
                        </div> 
                        <span class="icon"> <i class="fas fa-play"></i> </span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- About -->

    <?php 
        $about = "SELECT * FROM `tbl_about_aboutus`" ;
        $aboutData = $crud->getData($about);
     ?>
    <section class="about section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-12 mb-15">
                    <div class="section-subtitle"> About Rixos</div>
                    <div class="section-title"><?php echo $aboutData[0]['HIL_TEXT']; ?></div>

                    <p><?php echo $aboutData[0]['PARA1']; ?></p>


                    <p class="mb-40"><?php echo $aboutData[0]['PARA2']; ?></p> 


                    <a href="#" class="button-3 mb-15">Rooms & Suites</a>
                    <div class="phone"><a href="tel:+12345678910"><i class="fa-light fa-phone"></i>+1 234 567 8910</a></div>
                </div>
                <div class="col-lg-3 offset-lg-1 col-md-6 mb-20 mt-45"><img class="rounded-2 animation-float1"
                 src="<?php echo str_replace('../', 'admin/', $aboutData[0]['IMAGE1']) ?>" alt=""> </div>
                <div class="col-lg-3 col-md-6 mb-20"> <img class="rounded-2 animation-float2"
                 src="<?php echo str_replace('../', 'admin/', $aboutData[0]['IMAGE2']) ?>" alt=""> </div>
            </div>
        </div>
    </section>

    <!-- Offers 1 -->

    <?php 
    $offers = " SELECT * FROM `tbl_home_offers`";
    $offersData = $crud->getData($offers);

     ?>

    <section class="offers1 section-padding bg-lightbrown">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center mb-20">
                    <div class="section-subtitle">Comfort & Relax</div>
                    <div class="section-title">Exclusive Offers</div>
                </div>
            </div>
            <div class="row">

                <?php foreach ($offersData as $key => $data) {   ?>

                <div class="col-lg-3 col-md-6">
                    <div class="item">
                        <div class="img"> <img src=" <?php echo str_replace('../', 'admin/', $data['IMAGE']) ?>" alt=""> </div>
                        <div class="con">
                            <div class="title"><?php echo $data['TITLE'] ?></div>
                            <div class="arrow"> <a href="#"><span class="fa-light fa-arrow-right"></span></a> </div>
                        </div>
                        <div class="price">30% off</div>
                    </div>
                </div>

                <?php } ?>

            </div>
        </div>
    </section>
    <!-- Rooms 1 -->
    <?php 

        $room = " SELECT * FROM `tbl_rooms_details`";
        $roomData = $crud->getData($room);

     ?>
    <section class="rooms1 section-padding bg-darkgray">
        <div class="container">`
            <div class="row mb-30 align-items-center">
                <div class="col-md-5 text-left">
                    <div class="section-subtitle">Luxury Resort Hotel</div>
                    <div class="section-title white mb-0">Rooms & Suites</div>
                </div>
                <div class="col-md-5">
                    <p>The experience elementum sesue the aucan vestibulum usto sapien rutrum volutan donec fermen lorem ipsum quisque sodales miss in the varius drana miss.</p>
                </div>
                <div class="col-md-2 d-flex justify-content-center justify-content-lg-end">
                    <div class="my-owl-nav"> <span class="my-prev-button">
                            <i class="fa-light fa-angle-left" aria-hidden="true"></i>
                        </span> <span class="my-next-button">
                            <i class="fa-light fa-angle-right" aria-hidden="true"></i>
                        </span> </div>
                </div>
            </div>
            <div class="row">

                <div class="col-md-12">
                    <div class="owl-carousel owl-theme">

                        <?php foreach ($roomData as $key => $data) {  ?>

                        <div class="item mt-20">
                            <div class="img"> <img src="<?php echo str_replace('../', 'admin/', $data['IMAGE']); ?>" alt="<?php echo $data['ALT_NAME']; ?>"> <span class="discount"><i class="fa-light fa-badge-percent"></i> 25% Off</span> </div>
                            <div class="wrap">
                                <div class="cont">
                                    <div class="price"><?php echo $data['COST']; ?>  <span>/ night</span></div>
                                    <h3><a href="#"><?php echo $data['TITLE']; ?></a></h3>
                                    <div class="details"> <span><i class="fa-thin fa-bed-front"></i><?php echo $data['BEDS']; ?></span> <span><i class="fa-thin fa-expand"></i><?php echo $data['AREA']; ?></span> <span><i class="fa-thin fa-bath"></i><?php echo $data['BREAKFAST']; ?></span> </div>
                                </div>
                                <div class="arrow"> <a href="portfolio-details.html"><span class="fa-regular fa-arrow-right"></span></a> </div>
                            </div>
                        </div>

                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Amenities -->
    
    <?php 

     $service = " SELECT * FROM `tbl_about_services`";
     $serviceData = $crud->getData($service);

     ?>

    <section class="amenities section-padding bg-lightbrown">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-4 col-md-12 mb-30">
                    <div class="section-subtitle">Hotel Services</div>
                    <div class="section-title">Amenities</div>
                    <p class="mb-25">The experience elementum sesue in the aucantion alesun in sapien fermen miss caleustion in the sapien.</p> <a href="amenities.html" class="button-3">All Amenities</a>
                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="item hover-box mb-25">
                                <div class="cont up">
                                    <div class="icon"> <i class="fa-thin fa-truck-plane"></i> </div>
                                    <div class="text">
                                        <h5><?php echo $serviceData[0]['TITLE']; ?></h5>

                                        <p><?php echo $serviceData[0]['PARA']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="item hover-box mb-25">
                                <div class="cont up">
                                    <div class="icon"> <i class="fa-thin fa-circle-parking"></i> </div>
                                    <div class="text">
                                        <h5><?php echo $serviceData[1]['TITLE']; ?></h5>
                                        <p><?php echo $serviceData[1]['PARA']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="item hover-box mb-25">
                                <div class="cont up">
                                    <div class="icon"> <i class="fa-thin fa-bed-front"></i> </div>
                                    <div class="text">
                                        <h5><?php echo $serviceData[2]['TITLE']; ?></h5>
                                        <p><?php echo $serviceData[2]['PARA']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="item hover-box mb-25">
                                <div class="cont up">
                                    <div class="icon"> <i class="fa-thin fa-water-ladder"></i> </div>
                                    <div class="text">
                                        <h5><?php echo $serviceData[3]['TITLE']; ?></h5>
                                        <p><?php echo $serviceData[3]['PARA']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="item hover-box mb-25">
                                <div class="cont up">
                                    <div class="icon"> <i class="fa-thin fa-wifi"></i> </div>
                                    <div class="text">
                                        <h5><?php echo $serviceData[4]['TITLE']; ?></h5>
                                        <p><?php echo $serviceData[4]['PARA']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="item hover-box mb-25">
                                <div class="cont up">
                                    <div class="icon"> <i class="fa-thin fa-mug-saucer"></i> </div>
                                    <div class="text">
                                        <h5><?php echo $serviceData[5]['TITLE']; ?></h5>
                                        <p><?php echo $serviceData[5]['PARA']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video -->
    <section class="video-wrapper section-padding bg-img d-none" data-overlay-dark="4" data-background="img/banner/01.jpg">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-12 text-center rotatex">
                    <a href="https://youtu.be/hG7Ok0HvDcU" data-lity="video" class="rotate-box vid">
                        <div class="rotate-circle rotate-text">
                            <svg class="textcircle" viewBox="0 0 500 500">
                                <defs>
                                    <path id="textcircle" d="M250,400 a150,150 0 0,1 0,-300a150,150 0 0,1 0,300Z"> </path>
                                </defs>
                                <text>
                                    <textPath xlink:href="#textcircle" textLength="900"> rixos luxury resort hotel </textPath>
                                </text>
                            </svg>
                        </div> <span class="icon"> <i class="fas fa-play"></i> </span>
                    </a>
                </div>
            </div>
        </div>
        <!-- video text -->
        <div class="video-text">videos</div>
    </section>
    <!-- Pricing 1 -->
    <section class="pricing1 section-padding bg-lightbrown d-none">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center mb-20">
                    <div class="section-subtitle">Pricing Plan</div>
                    <div class="section-title">Extra Prices</div>
                </div>
            </div>
            <div class="row justify-content-center g-0">
                <div class="col-12 pricing">
                    <div class="item">
                        <div class="img"> <img src="assets/img/pricing/01.jpg" class="img-fluid" alt="" />
                            <div class="title">Beverage</div>
                            <div class="overlay"></div>
                        </div>
                        <div class="flex-column cont">
                            <div class="cont-hover">
                                <div class="icon"> <i class="fa-thin fa-martini-glass"></i> </div>
                                <p>In-room beverage lorem ipsum simply drana print typesettin induren.</p>
                                <div class="price">$49 <span>per night</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="item active">
                        <div class="img"> <img src="assets/img/pricing/02.jpg" class="img-fluid" alt="" />
                            <div class="title">Cleaning</div>
                            <div class="overlay"></div>
                        </div>
                        <div class="flex-column cont">
                            <div class="cont-hover">
                                <div class="icon"> <i class="fa-thin fa-vacuum"></i> </div>
                                <p>Cleaning lorem in ipsum simply the drana print typesettin induren.</p>
                                <div class="price">$29 <span>daily</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="img"> <img src="assets/img/pricing/03.jpg" class="img-fluid" alt="" />
                            <div class="title">Breakfast</div>
                            <div class="overlay"></div>
                        </div>
                        <div class="flex-column cont">
                            <div class="cont-hover">
                                <div class="icon"> <i class="fa-thin fa-mug-saucer"></i> </div>
                                <p>Room breakfast lorem ipsum simply drana print typesettin induren.</p>
                                <div class="price">$69 <span>daily</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center mt-30">
                    <div class="section-info">
                        <div class="tag">Questions</div>
                        <div class="desc">You can send your questions to the mail address: <a href="mailto:info@hotels.com" class="text-decoration-line-bottom">info@hotels.com</a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testiominals -->
    <section class="testimonials d-none">
        <div class="bg-img bg-fixed section-padding" data-overlay-dark="5" data-background="assets/img/banner/02.jpg">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-7 text-center">
                        <div class="owl-carousel owl-theme">
                            <div class="item"> <span>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                </span>
                                <h5>"Hotel was great. Location was excellent. The staff was incredible. A great experience all around!"</h5>
                                <div class="info">
                                    <div class="cont">
                                        <h6>Frank E. <i>|</i> <span><a href="#">View on Tripadvisor</a></span></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item"> <span>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                </span>
                                <h5>"Location was excellent. The staff was incredible. Hotel was great. A great experience all around!"</h5>
                                <div class="info">
                                    <div class="cont">
                                        <h6>Emily F. <i>|</i> <span><a href="#">View on Tripadvisor</a></span></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item"> <span>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                    <i class="star-rating"></i>
                                </span>
                                <h5>"A great experience all around! Hotel was great. Location was excellent. The staff was incredible."</h5>
                                <div class="info">
                                    <div class="cont">
                                        <h6>Enrico T. <i>|</i> <span><a href="#">View on Tripadvisor</a></span></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog -->
    <section class="blog1 section-padding bg-lightbrown d-none">
        <div class="container">
            <div class="row mb-15">
                <div class="col-md-12 text-center">
                    <div class="section-subtitle">Latest News</div>
                    <div class="section-title">Hotel Articles</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                <div class="owl-carousel owl-theme">
                    <div class="item mt-10">
                        <div class="img"> <img src="assets/img/blog/1.jpg" class="img-fluid" alt="">
                            <div class="cat">Health</div>
                        </div>
                        <div class="cont">
                            <h4><a href="post.html">Luxury hotel experience: heated pools</a></h4>
                            <p>Lorem ipsum quisque sodales missen the varius rana duru fermen.</p>
                            <div class="author">
                                <div>
                                    <h5>29 August 2025</h5>
                                    <h5>by <a href="#" class="text-decoration-line-bottom">Martin Dan</a></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item mt-10">
                        <div class="img"> <img src="assets/img/blog/2.jpg" class="img-fluid" alt="">
                            <div class="cat">Health</div>
                        </div>
                        <div class="cont">
                            <h4><a href="post.html">Hygiene rules in hotels for a safe holiday</a></h4>
                            <p>Lorem ipsum quisque sodales missen the varius rana duru fermen.</p>
                            <div class="author">
                                <div>
                                    <h5>27 August 2025</h5>
                                    <h5>by <a href="#" class="text-decoration-line-bottom">Emily Brown</a></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item mt-10">
                        <div class="img"> <img src="assets/img/blog/3.jpg" class="img-fluid" alt="">
                            <div class="cat">Wellness</div>
                        </div>
                        <div class="cont">
                            <h4><a href="post.html">What are the benefits of the Spa?</a></h4>
                            <p>Lorem ipsum quisque sodales missen the varius rana duru fermen.</p>
                            <div class="author">
                                <div>
                                    <h5>25 August 2025</h5>
                                    <h5>by <a href="#" class="text-decoration-line-bottom">Frank White</a></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Booking Search -->
    <section class="section-padding bg-img bg-fixed d-none" data-overlay-dark="5" data-background="assets/img/rooms/01.jpg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center mb-20">
                    <div class="section-subtitle">Hotel Experience</div>
                    <div class="section-title white">Booking Form</div>
                </div>
            </div>
            <div class="booking-inner clearfix">
                <form action="#" class="form1 clearfix">
                    <div class="col1 c1">
                        <div class="input1_wrapper border-l border-b border-t border-r">
                            <label>Check in</label>
                            <div class="input1_inner">
                                <input type="text" class="form-control input datepicker" placeholder="Check in">
                            </div>
                        </div>
                    </div>
                    <div class="col1 c2">
                        <div class="input1_wrapper border-l border-b border-t border-r">
                            <label>Check out</label>
                            <div class="input1_inner">
                                <input type="text" class="form-control input datepicker" placeholder="Check out">
                            </div>
                        </div>
                    </div>
                    <div class="col2 c3">
                        <div class="select1_wrapper border-l border-b border-t border-r">
                            <label>Adults</label>
                            <div class="select1_inner">
                                <select class="select2 select" style="width: 100%">
                                    <option value="1">1 Adult</option>
                                    <option value="2">2 Adults</option>
                                    <option value="3">3 Adults</option>
                                    <option value="4">4 Adults</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col2 c4">
                        <div class="select1_wrapper border-l border-b border-t border-r">
                            <label>Children</label>
                            <div class="select1_inner">
                                <select class="select2 select" style="width: 100%">
                                    <option value="1">Children</option>
                                    <option value="1">1 Child</option>
                                    <option value="2">2 Children</option>
                                    <option value="3">3 Children</option>
                                    <option value="4">4 Children</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col2 c5">
                        <div class="select1_wrapper border-l border-b border-t border-r">
                            <label>Rooms</label>
                            <div class="select1_inner">
                                <select class="select2 select" style="width: 100%">
                                    <option value="1">1 Room</option>
                                    <option value="2">2 Rooms</option>
                                    <option value="3">3 Rooms</option>
                                    <option value="4">4 Rooms</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col3 c6">
                        <button type="submit" class="btn-form1-submit">Check Now</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    

    <!-- footert starts -->

    <?php include("includes/footer.php"); ?>

    <!-- footert Ends -->
</body>
</html>