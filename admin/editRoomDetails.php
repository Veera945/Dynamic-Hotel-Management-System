<!DOCTYPE html>
<html lang="en">
    <?php
      include('includes/header.php');

      $randomId = $_REQUEST['randomId'] && $_REQUEST['randomId'] != '' ? $_REQUEST['randomId'] : 0;

      $RoomDetails_Qry = "SELECT * FROM tbl_rooms_details WHERE RANDOM_ID = '".$randomId."'";
      $RoomDetails_Data = $crud->getData($RoomDetails_Qry);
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
                  <h1 class="m-0">View Room Details</h1>
                <?php } ?>
                <?php if ($_REQUEST['type'] == 'edit') { ?>
                  <h1 class="m-0">Edit Room Details</h1>
                <?php } ?>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="home">Home</a></li>
                  <?php if ($_REQUEST['type'] == 'view') { ?>
                  <li class="breadcrumb-item active">View Room Details</li>
                  <?php } ?>
                  <?php if ($_REQUEST['type'] == 'edit') { ?>
                  <li class="breadcrumb-item active">Edit Room Details</li>
                  <?php } ?>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <form name="editRoomDetailsForm" id="editRoomDetailsForm" autocomplete="off" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-2"></div>
              <div class="col-md-8">
                <div class="card card-primary">
                  <div class="card-header">
                    <?php if ($_REQUEST['type'] == 'view') { ?>
                    <h3 class="card-title">View Room Details Data</h3>
                    <?php } ?>
                    <?php if ($_REQUEST['type'] == 'edit') { ?>
                    <h3 class="card-title">Edit Room Details Data</h3>
                    <?php } ?>
                  </div>
                  <div class="card-body">
                    <?php if ($_REQUEST['type'] == 'view') { ?>
                    <div class="row">

                      <div class="col-6 mb-2">
                        <label for="">Image</label><br>
                        <img src="<?php echo str_replace('../', '', $RoomDetails_Data[0]['IMAGE']); ?>" height="100">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Alt Name</label>
                        <input type="text" id="altName" name="altName" class="form-control" value="<?php echo $RoomDetails_Data[0]['ALT_NAME']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Cost</label>
                        <input type="text" id="cost" name="cost" class="form-control" value="<?php echo $RoomDetails_Data[0]['COST']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Title</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo $RoomDetails_Data[0]['TITLE']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Beds</label>
                        <input type="text" id="beds" name="beds" class="form-control" value="<?php echo $RoomDetails_Data[0]['BEDS']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Area</label>
                        <input type="text" id="area" name="area" class="form-control" value="<?php echo $RoomDetails_Data[0]['AREA']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Breakfast</label>
                        <input type="text" id="breakfast" name="breakfast" class="form-control" value="<?php echo $RoomDetails_Data[0]['BREAKFAST']; ?>" readonly>
                      </div>                     

                      
                    </div>
                    <?php } ?>

                    <?php if ($_REQUEST['type'] == 'edit') {?>
                    <div class="row">                      

                      <div class="col-12 mb-2">
                        <label for="">Image</label>
                        <input type="file" name="image" class="form-control" id="image"><br>
                        <img id="previewImg" src="<?php echo str_replace('../', '', $RoomDetails_Data[0]['IMAGE']); ?>" height="100">
                        <input type="hidden" name="old_image" id="old_image" value="<?php echo $RoomDetails_Data[0]['IMAGE']; ?>">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Alt Name</label>
                        <input type="text" id="altName" name="altName" class="form-control" value="<?php echo $RoomDetails_Data[0]['ALT_NAME']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Cost</label>
                        <input type="text" id="cost" name="cost" class="form-control" value="<?php echo $RoomDetails_Data[0]['COST']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Title</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo $RoomDetails_Data[0]['TITLE']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Beds</label>
                        <input type="text" id="beds" name="beds" class="form-control" value="<?php echo $RoomDetails_Data[0]['BEDS']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Area</label>
                        <input type="text" id="area" name="area" class="form-control" value="<?php echo $RoomDetails_Data[0]['AREA']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Breakfast</label>
                        <input type="text" id="breakfast" name="breakfast" class="form-control" value="<?php echo $RoomDetails_Data[0]['BREAKFAST']; ?>" readonly>
                      </div>



                    </div>
                    <?php } ?>

                    <div class="row mt-4">
                      <div class="col-6">
                        <input type="button" name="cancel" value="Cancel" class="btn btn-danger" onclick="window.location = 'manageRoomDetails'">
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
              <div class="col-md-2"></div>
            </div>
          </form>
        </section>
      </div>
      <?php include('includes/footer.php'); ?>
      <script type="text/javascript" src="js/editRoomDetails.js"></script>
  </body>
</html>
