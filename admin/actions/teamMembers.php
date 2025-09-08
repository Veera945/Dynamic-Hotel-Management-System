<?php 
session_start();
include_once("../crudop/crud.php");
include_once("../crudop/securityHelpers.php");
$crud = new Crud();
$tableName = 'tbl_team_members';

extract($_POST);

$altName       = isset($altName) ? stringsantize($altName) :'';
$name          = isset($name) ? stringsantize($name) :'';
$desig         = isset($desig) ? stringsantize($desig) :'';
$old_image     = isset($old_image) ? $old_image : '';
$hdn_id        = isset($hdn_id) ? $hdn_id : '';

$randomId  = generate_secure_string(20);
$image = '';
$image_targetDir = "../uploads/team/";

if(isset($_FILES['image'])) {

    $imagefileName = basename($_FILES["image"]["name"]);
    $targetimageFilePath = $image_targetDir.$randomId. "image".$imagefileName;
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetimageFilePath)) {
        $image = $targetimageFilePath;
        if ($_POST['action'] == 'update') {
            unlink($old_image);
        }
    }
} else {
    $image = $old_image;
}

/*--------------------------------------------------------------
                        Display Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'show') {

    $Team_Qry = "SELECT * FROM ".$tableName." ORDER BY ID DESC";
    $Team_Data = $crud->getData($Team_Qry);

    $response = array(
        "draw" => 1,
        "recordsTotal" => count($Team_Data),
        "data" => $Team_Data
    );

    echo json_encode($response);
}

/*--------------------------------------------------------------
                        Save Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'save') {

     $query = "INSERT INTO $tableName (IMAGE, ALT_NAME, NAME, DESIG, RANDOM_ID) VALUES (?, ? ,? ,? ,?)";
   $result = $crud->execute($query, 'sssss', [$image, $altName, $name, $desig, $randomId]);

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
    
    $Team_Qry = "UPDATE ".$tableName." SET IMAGE = ?, ALT_NAME = ?, NAME = ?, DESIG = ? WHERE RANDOM_ID = ?";
   
    $Team_Data = $crud->execute($Team_Qry, 'sssss',[$image, $altName, $name, $desig, $hdn_id]);

    if ($Team_Data) {
        echo 'true';
    } else {
        echo 'false';
    }
}

/*--------------------------------------------------------------
                        Delete Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'delete') {

    $id        = $_POST['id'];
    $imagePath = $_POST['image'];

    $RemovedImage = false;
    if (file_exists($imagePath)) {
        $RemovedImage = unlink($imagePath);
    }

    $Del_Data = $crud->delete($id, $tableName);

    if ($Del_Data && $RemovedImage ) {
        echo 'true';
    } else {
        echo 'false';
    }
}

?>