<?php
header('Access-Control-Allow-Origin: *');  
if(isset($_GET['type'])) {

	$type = $_GET['type']; 
	$id = $_GET['id']; 
$servername = "localhost";
$username = "ogfinder_service";
$password = "*azerty62";
$dbname = "ogfinder_ogame";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

if ($type=="pays")
{
$pays = array();


$sql = "SELECT id,libelle FROM pays";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
		
		$pays[] = array('id' => $row["id"],
						   'libelle' => $row["libelle"]);	
		}
    
		header('Content-type: application/json');
		echo json_encode($pays);
		
			} else {
    echo "0 results for pays";
}


}
else if($type=="univers")
{
if(isset($_GET['id'])) {

$univers = array();
$id = intval($id);

$sql = "SELECT id,libelle FROM univers WHERE id_pays=$id";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
		
		$univers[] = array('id' => $row["id"],
						   'libelle' => $row["libelle"]);	
		}
    
		header('Content-type: application/json');
		echo json_encode($univers);
		
			} else {
    echo "0 results for univers";
}

}

}




$conn->close();

}
?>