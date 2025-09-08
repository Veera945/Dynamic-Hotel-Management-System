<!DOCTYPE html>
<html lang="en">
    <?php
      include('includes/header.php');

      $randomId = $_REQUEST['randomId'] && $_REQUEST['randomId'] != '' ? $_REQUEST['randomId'] : 0;

      $Contact_Qry = "SELECT * FROM tbl_contact_details WHERE RANDOM_ID = '".$randomId."'";
      $Contact_Data = $crud->getData($Contact_Qry);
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
                  <h1 class="m-0">View Contact Details</h1>
                <?php } ?>
                <?php if ($_REQUEST['type'] == 'edit') { ?>
                  <h1 class="m-0">Edit Contact Details</h1>
                <?php } ?>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="home">Home</a></li>
                  <?php if ($_REQUEST['type'] == 'view') { ?>
                  <li class="breadcrumb-item active">View Contact Details</li>
                  <?php } ?>
                  <?php if ($_REQUEST['type'] == 'edit') { ?>
                  <li class="breadcrumb-item active">Edit Contact Details</li>
                  <?php } ?>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <form name="editContactDetailsForm" id="editContactDetailsForm" autocomplete="off" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-2"></div>
              <div class="col-md-8">
                <div class="card card-primary">
                  <div class="card-header">
                    <?php if ($_REQUEST['type'] == 'view') { ?>
                    <h3 class="card-title">View Contact Details</h3>
                    <?php } ?>
                    <?php if ($_REQUEST['type'] == 'edit') { ?>
                    <h3 class="card-title">Edit Contact Details</h3>
                    <?php } ?>
                  </div>
                  <div class="card-body">
                    <?php if ($_REQUEST['type'] == 'view') { ?>
                    <div class="row">

                      <div class="col-12 mb-2">
                        <label for="">Address 1</label>
                        <input type="text" id="address1" name="address1" class="form-control" value="<?php echo $Contact_Data[0]['ADDRESS_1']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Address 2</label>
                        <input type="text" id="address2" name="address2" class="form-control" value="<?php echo $Contact_Data[0]['ADDRESS_2']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Contact</label>
                        <input type="text" id="contact" name="contact" class="form-control" value="<?php echo $Contact_Data[0]['CONTACT']; ?>" readonly>
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Map</label>
                        <input type="text" id="map" name="map" class="form-control" value="<?php echo $Contact_Data[0]['MAP']; ?>" readonly>
                      </div>

                    <?php } ?>

                    <?php if ($_REQUEST['type'] == 'edit') {?>
                    <div class="row">

                      <div class="col-12 mb-2">
                        <label for="">Address 1</label>
                        <input type="text" id="address1" name="address1" class="form-control" value="<?php echo $Contact_Data[0]['ADDRESS_1']; ?>">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Address 2</label>
                        <input type="text" id="address2" name="address2" class="form-control" value="<?php echo $Contact_Data[0]['ADDRESS_2']; ?>">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Contact</label>
                        <input type="text" id="contact" name="contact" class="form-control" value="<?php echo $Contact_Data[0]['CONTACT']; ?>">
                      </div>

                      <div class="col-12 mb-2">
                        <label for="">Map</label>
                        <input type="text" id="map" name="map" class="form-control" value="<?php echo $Contact_Data[0]['MAP']; ?>">
                      </div>

                    </div>
                    <?php } ?>

                    <div class="row mt-4">
                      <div class="col-6">
                        <input type="button" name="cancel" value="Cancel" class="btn btn-danger" onclick="window.location = 'manageContactDetails'">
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
      <script type="text/javascript" src="js/editContactDetails.js"></script>
  </body>
</html>