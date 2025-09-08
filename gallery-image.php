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
        $hero = " SELECT * FROM `tbl_gallery_hero` ";
        $heroData = $crud->getData($hero);
     ?>


    <section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="<?php echo str_replace('../', 'admin/', $heroData[0]['IMAGE']); ?> ">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="subtitle"><?php echo $heroData[0]['SHORT_TITLE']; ?></div>
                    <div class="title"><?php echo $heroData[0]['TITLE']; ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Image -->

    <?php 
        $gallery = " SELECT * FROM `tbl_gallery_images`";
        $galleryData = $crud->getData($gallery);
     ?>

    <section id="gallery" data-scroll-index="4" class="section-padding bg-lightbrown">
        <div class="container galleryscroll">
            <div class="row">

                 <?php foreach ($galleryData as $key => $data) {  ?>

                <div class="col-lg-3 col-md-6 mb-25">
                    <div class="item">
                        <a href="<?php echo str_replace('../', 'admin/', $data['IMAGE_1']); ?>" title="" class="gallery-masonry-item-img-link img-zoom">
                            <div class="img"> <img src="<?php echo str_replace('../', 'admin/', $data['IMAGE_1']); ?>" class="img-fluid mx-auto d-block" alt=""> </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-25">
                    <div class="item">
                        <a href="<?php echo str_replace('../', 'admin/', $data['IMAGE_2']); ?>" title="" class="gallery-masonry-item-img-link img-zoom">
                            <div class="img"> <img src="<?php echo str_replace('../', 'admin/', $data['IMAGE_2']); ?>" class="img-fluid mx-auto d-block" alt=""> </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-25">
                    <div class="item">
                        <a href="<?php echo str_replace('../', 'admin/', $data['IMAGE_3']); ?>" title="" class="gallery-masonry-item-img-link img-zoom">
                            <div class="img"> <img src="<?php echo str_replace('../', 'admin/', $data['IMAGE_3']); ?>" class="img-fluid mx-auto d-block" alt=""> </div>
                        </a>
                    </div>
                </div>
            

                <?php  }  ?>

                </div>

            
        </div>
    </section>
    
    <!-- footert starts -->

    <?php include("includes/footer.php"); ?>

    <!-- footert Ends -->
</body>
</html>