<?php 
session_start();
include_once("../crudop/crud.php");
include_once("../crudop/securityHelpers.php");
$crud = new Crud();
$tableName = 'tbl_gallery_images';


extract($_POST);
$altName1     = isset($altName1) ? stringsantize($altName1) : '' ;
$altName2     = isset($altName2) ? stringsantize($altName2) : '' ;
$altName3     = isset($altName3) ? stringsantize($altName3) : '' ;
$hidId        = isset($hdn_id) ? $hdn_id : '';
$old_image1   = isset($old_image1) ? $old_image1 : '';
$old_image2   = isset($old_image2) ? $old_image2 : '';
$old_image3   = isset($old_image3) ? $old_image3 : '';



$randomId  = generate_secure_string(20);

$image1 = '';
$image2 = '';
$image3 = '';
$image_targetDir = "../uploads/gallery/";

if(isset($_FILES['image1'])) {

    $imagefileName = basename($_FILES["image1"]["name"]);
    $targetimageFilePath = $image_targetDir.$randomId. "image1".$imagefileName;
    if(move_uploaded_file($_FILES["image1"]["tmp_name"], $targetimageFilePath)) {
        $image1 = $targetimageFilePath;
        if ($_POST['action'] == 'update') {
            unlink($old_image1);
        }
    }
} else {
    $image1 = $old_image1;
}

if(isset($_FILES['image2'])) {

    $imagefileName = basename($_FILES["image2"]["name"]);
    $targetimageFilePath = $image_targetDir.$randomId. "image2".$imagefileName;
    if(move_uploaded_file($_FILES["image2"]["tmp_name"], $targetimageFilePath)) {
        $image2 = $targetimageFilePath;
        if ($_POST['action'] == 'update') {
            unlink($old_image2);
        }
    }
} else {
    $image2 = $old_image2;
}


if(isset($_FILES['image3'])) {

    $imagefileName = basename($_FILES["image3"]["name"]);
    $targetimageFilePath = $image_targetDir.$randomId. "image3".$imagefileName;
    if(move_uploaded_file($_FILES["image3"]["tmp_name"], $targetimageFilePath)) {
        $image3 = $targetimageFilePath;
        if ($_POST['action'] == 'update') {
            unlink($old_image3);
        }
    }
} else {
    $image3 = $old_image3;
}


/*--------------------------------------------------------------
                        Display Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'show') {

     $DisplayQuery = "SELECT * FROM ".$tableName." ORDER BY ID DESC";
    
    $result = $crud->getData($DisplayQuery);

    $response = array(
        "draw" => 1,
        "recordsTotal" => count($result),
        "data" => $result
    );

    echo json_encode($response);
}

/*--------------------------------------------------------------
                        Save Data
--------------------------------------------------------------*/

if(isset($_POST['action']) && $_POST['action'] == 'save'){

    $insert = "INSERT INTO $tableName (IMAGE_1 ,ALT_NAME_1, IMAGE_2 ,ALT_NAME_2 , IMAGE_3 ,ALT_NAME_3 ,RANDOM_ID) VALUES (? ,? ,? ,? ,? ,? ,?)";
    $result = $crud->execute($insert, 'sssssss', [$image1, $altName1, $image2, $altName2, $image3, $altName3, $randomId]);


    if ($result) {
        echo 'true';
    } else {
        echo 'false';
    }

}

/*--------------------------------------------------------------
                        Update Data
--------------------------------------------------------------*/
    if(isset($_POST['action']) && $_POST['action'] == 'update') {

        $update = "UPDATE ".$tableName." SET IMAGE_1 = ? ,ALT_NAME_1 = ?, IMAGE_2 = ?,ALT_NAME_2 = ?, IMAGE_3 = ?,ALT_NAME_3 = ? WHERE RANDOM_ID = ? ";
        $result = $crud->execute($update, 'sssssss', [$image1, $altName1, $image2, $altName2, $image3, $altName3, $hidId]);

        if ($result) {
            echo 'true';
        } else {
            echo 'false';
        }
    }

/*--------------------------------------------------------------
                        Delete Data
--------------------------------------------------------------*/
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id = isset($id) ? integersantize($id) : '';
        $image1_Path = $_POST['image1'];
        $image2_Path = $_POST['image2'];
        $image3_Path = $_POST['image3'];


        $RemovedImage1 = false;
        $RemovedImage2 = false;
        $RemovedImage3 = false;


        if (file_exists($image1_Path)) {
            $RemovedImage1 = unlink($image1_Path);
        }
        if (file_exists($image2_Path)) {
            $RemovedImage2 = unlink($image2_Path);
        }
        if (file_exists($image3_Path)) {
            $RemovedImage3 = unlink($image3_Path);
        }
        $Del_Data = $crud->delete($id, $tableName);
        // print_r($Del_Data);
        // exit;

        if ($Del_Data && $RemovedImage1 && $RemovedImage2 && $RemovedImage3) {
            echo 'true';
        } else {
            echo 'false';
        }
    }
    
 ?>