<?php 
session_start();
include_once("../crudop/crud.php");
include_once("../crudop/securityHelpers.php");
$crud = new Crud();
$tableName = 'tbl_contact_details';

extract($_POST);

$address1    = isset($address1) ? stringsantize($address1) :'';
$address2    = isset($address2) ? stringsantize($address2) : '';
$contact     = isset($contact) ? stringsantize($contact) : '';
$map         = isset($map) ? stringsantize($map) : '';
$hdn_id      = isset($hdn_id) ? $hdn_id : '';

$randomId  = generate_secure_string(20);

/*--------------------------------------------------------------
                        Display Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'show') {

    $Contact_Qry = "SELECT * FROM ".$tableName." ORDER BY ID DESC";
    $Contact_Data = $crud->getData($Contact_Qry);

    $response = array(
        "draw" => 1,
        "recordsTotal" => count($Contact_Data),
        "data" => $Contact_Data
    );

    echo json_encode($response);
}

/*--------------------------------------------------------------
                        Save Data
--------------------------------------------------------------*/
if(isset($_POST['action']) && $_POST['action'] == 'save') {

    $query = "INSERT INTO $tableName (ADDRESS_1, ADDRESS_2, CONTACT, MAP, RANDOM_ID) VALUES (?, ?, ? ,? ,?)";
    $result = $crud->execute($query, 'sssss', [$address1, $address2, $contact,$map, $randomId]);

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
    
    $Service_Qry = "UPDATE ".$tableName." SET ADDRESS_1 = ?, ADDRESS_2 = ?, CONTACT = ?, MAP = ? WHERE RANDOM_ID = ?";
   
    $Service_Data = $crud->execute($Service_Qry, 'sssss',[$address1, $address2, $contact, $map, $hdn_id]);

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

    $id = $_POST['id'];

    $Del_Data = $crud->delete($id, $tableName);

    if ($Del_Data) {
        echo 'true';
    } else {
        echo 'false';
    }
}

?>