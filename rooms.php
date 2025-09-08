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
     $hero = "SELECT * FROM `tbl_rooms_hero` ";
     $heroData = $crud->getData($hero);
     ?>
    <section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background=" <?php  echo str_replace('../', 'admin/', $heroData[0]['IMAGE']); ?>">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="subtitle"> <?php echo $heroData[0]['SHORT_TITLE']; ?></div>
                    <div class="title"> <?php echo $heroData[0]['TITLE']; ?> </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms 1 -->

    <?php 

        $room = " SELECT * FROM `tbl_rooms_details`";
        $roomData = $crud->getData($room);

     ?>

    <section class="rooms1 section-padding">
        <div class="container">
            <div class="row">

                <?php foreach ($roomData as $key => $data) {  ?>

                <div class="col-lg-6 col-md-12 mb-30">
                    <div class="item">
                        <div class="img"> 
                            <img src=" <?php echo str_replace('../', 'admin/', $data['IMAGE']); ?> " alt="<?php echo $data['ALT_NAME']; ?>">
                            <span class="discount"><i class="fa-light fa-badge-percent"></i> 25% Off</span>
                        </div>
                        <div class="wrap">
                            <div class="cont">
                                <div class="price"> <?php echo $data['COST']; ?> <span>/ night</span></div>
                                <h3><a href="#"><?php echo $data['TITLE']; ?></a></h3>
                                <div class="details"> <span><i class="fa-thin fa-bed-front"></i><?php echo $data['BEDS']; ?></span> <span><i class="fa-thin fa-expand"></i><?php echo $data['AREA']; ?></span> <span><i class="fa-thin fa-bath"></i><?php echo $data['BREAKFAST']; ?></span> </div>
                            </div>  
                            <div class="arrow"> <a href="portfolio-details.html"><span class="fa-regular fa-arrow-right"></span></a> </div>
                        </div>
                    </div>
                </div>

                <?php } ?>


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
    <!-- Facilities -->
    <section class="facilities2 bg-lightbrown d-none">
        <div class="border-bottom">
            <div class="container">
                <ul class="tab-buttons">
                    <li data-tab="#restaurant" class="tab-btn active-btn"><span>Restaurant</span></li>
                    <li data-tab="#spa" class="tab-btn"><span>Spa & Wellness</span></li>
                    <li data-tab="#pool" class="tab-btn"><span>Pool Swimming</span></li>
                    <li data-tab="#fitness" class="tab-btn"><span>Fitness Center</span></li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="tabs-content">
                <!--tab 1-->
                <div class="tab active-tab" id="restaurant">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-lg-6 col-md-12">
                            <img src="assets/img/offers/05.jpg" class="img-fluid" alt="">
                        </div>
                        <div class="col-lg-5 offset-lg-1 col-md-12">
                            <div class="section-subtitle">Addres of taste</div>
                            <div class="section-title">Restaurant</div>
                            <p class="mb-25">Restaurant quisue sodale intion varius estibum miss arman ortiton telus euismod nis the massa fermen.</p>
                            <ul class="list-unstyled list mb-30">
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Breakfast: 7.00 am – 11.00 am (daily)</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Lunch: 12.00 pm – 2.00 pm (daily)</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Dinne: 6.30 pm – 10.00 pm (daily)</p>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="button-3"><i class="fa-solid fa-user-chef"></i> View menu</a>
                        </div>
                    </div>
                </div>
                <!--tab 2-->
                <div class="tab" id="spa">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-lg-6 col-md-12">
                            <img src="assets/img/offers/06.jpg" class="img-fluid" alt="">
                        </div>
                        <div class="col-lg-5 offset-lg-1 col-md-12">
                            <div class="section-subtitle">So Many Ways to Unwind</div>
                            <div class="section-title">Spa & Wellness</div>
                            <p class="mb-25">Wellness quisque sodales intioni varius estibum miss arman ortiton telus euismod nis the massa nutodio farmention lorem pretium ametis velen fermen.</p>
                            <ul class="list-unstyled list mb-30">
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Overnight de-stress retreat</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Wedding spa packages</p>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="button-3"><i class="fa-solid fa-spa"></i> View details</a>
                        </div>
                    </div>
                </div>
                <!--tab 3-->
                <div class="tab" id="pool">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-lg-6 col-md-12">
                            <img src="assets/img/offers/07.jpg" class="img-fluid" alt="">
                        </div>
                        <div class="col-lg-5 offset-lg-1 col-md-12">
                            <div class="section-subtitle">Indoor & Outdoor</div>
                            <div class="section-title">Pool Swimming</div>
                            <p class="mb-25">Swimming quisque sodales intioni varius estibum miss arman ortiton telus euismod nis the massa nutodio farmention lorem pretium ametis velen fermen.</p>
                            <ul class="list-unstyled list mb-30">
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Indoor pool swimming</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Outdoor pool swimming</p>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="button-3"><i class="fa-solid fa-person-swimming"></i> View details</a>
                        </div>
                    </div>
                </div>
                <!--tab 4-->
                <div class="tab" id="fitness">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-lg-6 col-md-12">
                            <img src="assets/img/offers/08.jpg" class="img-fluid" alt="">
                        </div>
                        <div class="col-lg-5 offset-lg-1 col-md-12">
                            <div class="section-subtitle">Training Spaces</div>
                            <div class="section-title">Fitness Center</div>
                            <p class="mb-25">Fitness quisque sodales intioni varius estibum miss arman ortiton telus euismod nis the massa nutodio farmention lorem pretium ametis velen fermen.</p>
                            <ul class="list-unstyled list mb-30">
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Cardiovascular equipment</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="list-icon"> <span class="fa-regular fa-check"></span> </div>
                                    <div class="list-text">
                                        <p>Some dumbells for weight lifting</p>
                                    </div>
                                </li>
                            </ul>
                            <a href="#" class="button-3"><i class="fa-solid fa-dumbbell"></i> View details</a>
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
