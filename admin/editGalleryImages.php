<!DOCTYPE html>
<html lang="en">
    <?php
      include('includes/header.php');
      $randomId = $_REQUEST['randomId'] && $_REQUEST['randomId'] != '' ? $_REQUEST['randomId'] : 0;

      $Gallery_Qry = "SELECT * FROM tbl_gallery_images WHERE RANDOM_ID = '".$randomId."'";
      $Gallery_Data = $crud->getData($Gallery_Qry);
    ?>
  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
      <?php include('includes/navbar.php'); ?>
      <?php include('includes/sidebar.php'); ?>
      <div class="content-wrapper">
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-md-6">
                <?php if ($_REQUEST['type'] == 'view') { ?>
                  <h1 class="m-0">View Gallery Images</h1>
                <?php } ?>
                <?php if ($_REQUEST['type'] == 'edit') { ?>
                  <h1 class="m-0">Edit Gallery Images</h1>
                <?php } ?>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="home">Home</a></li>
                  <?php if ($_REQUEST['type'] == 'view') { ?>
                  <li class="breadcrumb-item active">View Gallery Images</li>
                  <?php } ?>
                  <?php if ($_REQUEST['type'] == 'edit') { ?>
                  <li class="breadcrumb-item active">Edit Gallery Images</li>
                  <?php } ?>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <form name="editGalleryImagesForm" id="editGalleryImagesForm" autocomplete="off" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-2"></div>
              <div class="col-md-8">
                <div class="card card-primary">
                  <div class="card-header">
                    <?php if ($_REQUEST['type'] == 'view') { ?>
                    <h3 class="card-title">View Gallery Images</h3>
                    <?php } ?>
                    <?php if ($_REQUEST['type'] == 'edit') { ?>
                    <h3 class="card-title">Edit Gallery Images</h3>
                    <?php } ?>
                  </div>
                  <div class="card-body">
                    <?php if ($_REQUEST['type'] == 'view') { ?>
                    
                    <div class="row">

                      <div class="col-6 mb-2">
                        <label for="">Image 1</label>
                        <br>
                        <img id="previewImg1" src="<?php echo str_replace('../', '', $Gallery_Data[0]['IMAGE_1']); ?>" height="100">
                        <input type="hidden" name="old_image1" id="old_image1" value="<?php echo $Gallery_Data[0]['IMAGE_1']; ?>">
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Image 2</label>
                        <br>
                        <img id="previewImg2" src="<?php echo str_replace('../', '', $Gallery_Data[0]['IMAGE_2']); ?>" height="100">
                        <input type="hidden" name="old_image2" id="old_image2" value="<?php echo $Gallery_Data[0]['IMAGE_2']; ?>">
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Alt Name 1</label>
                        <input type="text" id="altName1" name="altName1" value="<?php echo $Gallery_Data[0]['ALT_NAME_1']; ?>" class="form-control" readonly>
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Alt Name 2</label>
                        <input type="text" id="altName2" name="altName2" value="<?php echo $Gallery_Data[0]['ALT_NAME_2']; ?>" class="form-control" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Image 3</label>
                        <br>
                        <img id="previewImg3" src="<?php echo str_replace('../', '', $Gallery_Data[0]['IMAGE_3']); ?>" height="100">
                        <input type="hidden" name="old_image3" id="old_image3" value="<?php echo $Gallery_Data[0]['IMAGE_3']; ?>">
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Alt Name 3</label>
                        <input type="text" id="altName3" name="altName3" value="<?php echo $Gallery_Data[0]['ALT_NAME_3']; ?>" class="form-control" readonly>
                      </div>
                    </div>
                    <?php } ?>


                    

                    <?php if ($_REQUEST['type'] == 'edit') {?>
                    <div class="row">

                      <div class="col-6 mb-2">
                        <label for="">Image 1</label>
                        <input type="file" name="image1" class="form-control" id="image1" accept="image/*">
                        <br>
                        <img id="previewImg1" src="<?php echo str_replace('../', '', $Gallery_Data[0]['IMAGE_1']); ?>" height="100">
                        <input type="hidden" name="old_image1" id="old_image1" value="<?php echo $Gallery_Data[0]['IMAGE_1']; ?>">
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Image 2</label>
                        <input type="file" name="image2" class="form-control" id="image2" accept="image/*">
                        <br>
                        <img id="previewImg2" src="<?php echo str_replace('../', '', $Gallery_Data[0]['IMAGE_2']); ?>" height="100">
                        <input type="hidden" name="old_image2" id="old_image2" value="<?php echo $Gallery_Data[0]['IMAGE_2']; ?>">
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Alt Name 1</label>
                        <input type="text" id="altName1" name="altName1" value="<?php echo $Gallery_Data[0]['ALT_NAME_1']; ?>" class="form-control">
                      </div>

                      <div class="col-6 mb-2">
                        <label for="">Alt Name 2</label>
                        <input type="text" id="altName2" name="altName2" value="<?php echo $Gallery_Data[0]['ALT_NAME_2']; ?>" class="form-control">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Image 3</label>
                        <input type="file" name="image3" class="form-control" id="image3" accept="image/*">
                        <br>
                        <img id="previewImg3" src="<?php echo str_replace('../', '', $Gallery_Data[0]['IMAGE_3']); ?>" height="100">
                        <input type="hidden" name="old_image3" id="old_image3" value="<?php echo $Gallery_Data[0]['IMAGE_3']; ?>">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Alt Name 3</label>
                        <input type="text" id="altName3" name="altName3" value="<?php echo $Gallery_Data[0]['ALT_NAME_3']; ?>" class="form-control">
                      </div>

                    </div>
                    <?php } ?>

                    <div class="row mt-4">
                      <div class="col-6">
                        <input type="button" name="cancel" value="Cancel" class="btn btn-danger" onclick="window.location = 'manageGalleryImages'">
                      </div>
                      <div class="col-6">
                        <?php if($_REQUEST['type'] == 'edit'){ ?>
                        <input type="hidden" name="hdn_id" id="hdn_id" value="<?php echo $randomId; ?>">
                        <input type="submit" name="submit" value="Update" class="btn btn-success" style="float: right;">
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </section>
      </div>
      <?php include('includes/footer.php'); ?>
      <script type="text/javascript" src="js/editGalleryImages.js"></script>
  </body>
</html>
