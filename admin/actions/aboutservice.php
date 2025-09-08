<?php 
session_start();
include_once("../crudop/crud.php");
include_once("../crudop/securityHelpers.php");
$crud = new Crud();
$tableName = 'tbl_about_services';

extract($_POST);

$title       = isset($title) ? stringsantize($title) :'';
$para        = isset($para) ? stringsantize($para) : '';
$hdn_id      = isset($hdn_id) ? $hdn_id : '';

$randomId  = generate_secure_string(20);

/*--------------------------------------------------------------
                        Display Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'show') {

    $Service_Qry = "SELECT * FROM ".$tableName." ORDER BY ID DESC";
    $Service_Data = $crud->getData($Service_Qry);

    $response = array(
        "draw" => 1,
        "recordsTotal" => count($Service_Data),
        "data" => $Service_Data
    );

    echo json_encode($response);
}

/*--------------------------------------------------------------
                        Save Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'save') {

     $query = "INSERT INTO $tableName (TITLE, PARA, RANDOM_ID) VALUES (?, ? ,?)";
   $result = $crud->execute($query, 'sss', [$title, $para, $randomId]);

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
    
    $Service_Qry = "UPDATE ".$tableName." SET TITLE = ?, PARA = ? WHERE RANDOM_ID = ?";
   
    $Service_Data = $crud->execute($Service_Qry, 'sss',[$title, $para, $hdn_id]);

    if ($Service_Data) {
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
    

    $Del_Data = $crud->delete($id, $tableName);

    if ($Del_Data ) {
        echo 'true';
    } else {
        echo 'false';
    }
}

?>