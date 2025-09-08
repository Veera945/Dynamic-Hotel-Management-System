<?php 
    include('crudop/crud.php');
    $crud = new crud();
 ?>


<!DOCTYPE html>
<html lang="en">


<!-- header -->
<?php include("includes/header.php"); ?>
<!-- header ends-->

<body>
    <!-- Preloader -->
    
    <!-- navbar starts -->

    <?php include("includes/navbar.php"); ?>
    
    <!-- navbar ends -->


    <!-- Header Banner -->


    <?php 
        $hero = "SELECT * FROM `tbl_about_hero`";
        $heroData = $crud->getData($hero);

     ?>
    <section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="<?php echo str_replace('../','admin/', $heroData[0]['IMAGE']) ?> ">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="subtitle"> <?php echo $heroData[0]['SHORT_TITLE']; ?></div>
                    <div class="title"> <?php echo $heroData[0]['TITLE']; ?> </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About-->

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
    <!-- Team -->

    <?php 

        $team = " SELECT * FROM `tbl_team_members`";
        $teamData = $crud->getData($team);

     ?>

    <section class="team section-padding bg-lightbrown">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center mb-20">
                    <div class="section-subtitle">Our Experts</div>
                    <div class="section-title">Meet The Team</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                <div class="owl-carousel owl-theme">

                    
                    <?php foreach ($teamData as $key => $data) {  ?>

                    <div class="item">

                        <div class="img"> <img src="<?php echo str_replace('../', 'admin/', $data['IMAGE']); ?> " alt=" <?php echo $data['ALT_NAME']; ?>" class="img-cover">


                            <div class="social-icons">
                                <a href="#"> <i class="fab fa-facebook-f"></i> </a>
                                <a href="#"> <i class="fab fa-x-twitter"></i> </a>
                                <a href="#"> <i class="fab fa-instagram"></i> </a>
                                <a href="#"> <i class="fab fa-linkedin-in"></i> </a>
                            </div>
                        </div>
                        <div class="info">
                            <h5><a href="team-single.html"> <?php echo $data['NAME'] ?></a></h5>
                            <p><?php echo $data['DESIG'] ?></p>
                        </div>
                    </div>

                    <?php  }  ?>

                </div>
                </div>
            </div>
        </div>
    </section>

    
    <!-- Video -->
    <section class="video-wrapper section-padding bg-img d-none" data-overlay-dark="4" data-background="assets/img/banner/01.jpg">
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
        <div class="video-text d-none">videos</div>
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
    <!-- Clients -->
    <section class="clients bg-lightbrown d-none">
        <div class="container">
            <div class="row wrap">
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme">
                        <div class="item">
                            <a href="#"><img src="assets/img/clients/1.png" alt=""></a>
                        </div>
                        <div class="item">
                            <a href="#"><img src="assets/img/clients/2.png" alt=""></a>
                        </div>
                        <div class="item">
                            <a href="#"><img src="assets/img/clients/3.png" alt=""></a>
                        </div>
                        <div class="item">
                            <a href="#"><img src="assets/img/clients/4.png" alt=""></a>
                        </div>
                        <div class="item">
                            <a href="#"><img src="assets/img/clients/5.png" alt=""></a>
                        </div>
                        <div class="item">
                            <a href="#"><img src="assets/img/clients/6.png" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- footert starts -->

    <?php include("includes/footer.php"); ?>

    <!-- footert Ends -->
</body>
</html>