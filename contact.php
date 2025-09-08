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
        $hero = " SELECT * FROM `tbl_contact_hero` ";
        $heroData = $crud->getData($hero);
     ?>

    <section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="<?php echo str_replace('../', 'admin/', $heroData[0]['IMAGE']); ?>">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="subtitle"><?php echo $heroData[0]['SHORT_TITLE']; ?></div>
                    <div class="title"><?php echo $heroData[0]['TITLE']; ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->

        <?php 

        $contact = " SELECT * FROM `tbl_contact_details`";
        $contactData = $crud->getData($contact);


         ?>

    <section class="contact section-padding bg-lightbrown">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12">
                    <div class="row mb-30">
                        <div class="col-lg-6 col-md-12 mb-25">
                            <div class="item">
                                <div class="front">
                                    <div class="contents"> <span class="fa-thin fa-location-dot"></span>
                                        <h2 class="title"><?php echo $contactData[0]['ADDRESS_1']; ?> </h2>
                                        <p class="text"><?php echo $contactData[0]['ADDRESS_2']; ?> </p>
                                    </div>
                                </div>
                                <div class="back"> <img class="img img-fluid" src="assets/img/contact2.jpg">
                                    <div class="contents">
                                        <div class="btnx">Location map</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-25">
                            <div class="item">
                                <div class="front">
                                    <div class="contents"> <span class="fa-thin fa-phone"></span>
                                        <h2 class="title">Let's talk with us</h2>
                                        <p class="text">Phone: +1  <?php echo $contactData[0]['CONTACT']; ?></p>
                                    </div>
                                </div>
                                <div class="back"> <img class="img img-fluid" src="assets/img/contact3.jpg">
                                    <div class="contents">
                                        <div class="btnx">Talk with us</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="map">
                                <iframe src=" <?php echo $contactData[0]['MAP']; ?> " width="100%" height="450" style="border:0; border-radius: 5px" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-1 col-md-12">
                    <div class="form2-sidebar mt--240">
                        <form action="#" class="form2">
                            <div class="head">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>Get in touch!</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="cont">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 form-group">
                                        <input type="text" placeholder="Name" required>
                                    </div>
                                    <div class="col-lg-12 col-md-12 form-group">
                                        <input type="email" placeholder="Email" required>
                                    </div>
                                    <div class="col-lg-12 col-md-12 form-group">
                                        <input type="text" placeholder="Phone" required>
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <input type="text" placeholder="Subject">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <textarea name="message" id="message" cols="30" rows="4" placeholder="Message"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <button class="button-3"><i class="fa-light fa-paper-plane"></i> Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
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