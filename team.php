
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


    <!-- navbar starts -->

    <?php include("includes/navbar.php"); ?>
    
    <!-- navbar ends -->


    <!-- Header Banner -->

    <?php 
        $hero = " SELECT * FROM `tbl_team_hero` ";
        $heroData = $crud->getData($hero);
     ?>
    <section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background=" <?php echo str_replace('../', 'admin/', $heroData[0]['IMAGE']); ?> ">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="subtitle"> <?php echo $heroData[0]['SHORT_TITLE']; ?> </div>
                    <div class="title"><?php echo $heroData[0]['TITLE']; ?> </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Team -->
    <?php 

        $team = " SELECT * FROM `tbl_team_members`";
        $teamData = $crud->getData($team);

     ?>
    <section class="team section-padding">
        <div class="container">
            <div class="row">

                <?php foreach ($teamData as $key => $data) {  ?>

                <div class="col-lg-4 col-md-6">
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
                </div>

                 <?php  }  ?>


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
