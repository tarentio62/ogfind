<?php
header('Access-Control-Allow-Origin: *');  
if(isset($_GET['id']) || (isset($_GET['name']) && isset($_GET['id_univer']))) {

	$id = intval($_GET['id']); 
	$name = $_GET['name']; 
	$id_univer = intval($_GET['id_univer']); 
	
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


$players = array();

if ($id <> 0)
{
$sql = "SELECT p.id,p.name,p.status FROM players p JOIN alliances a ON p.id_alliances = a.id_alliance AND p.id_univers = a.id_univers WHERE a.id=$id";
}
else{
$sql = "SELECT p.id,p.name,p.status FROM players p JOIN alliances a ON p.id_alliances = a.id_alliance AND p.id_univers = a.id_univers WHERE a.name='$name' AND a.id_univers=$id_univer";
}
$result = $conn->query($sql);

if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
		
		$players[] = array('id' => $row["id"],
						   'name' => $row["name"],
						   'status' => $row["status"]);	
		}
    
		header('Content-type: application/json');
		echo json_encode($players);
		
			} else {
}

$conn->close();

}
?>