<?php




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


$sql = "SELECT id, lien FROM pays";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
	$url = $row["lien"];
	$id_pays = $row["id"];

	$sql = "DELETE FROM univers WHERE id_pays='$id_pays'";

		if ($conn->query($sql) === TRUE) {
			echo "DELETE univers successfully <br>";
		} else {
			echo "Error: " . $sql . "<br>" . $conn->error;
		}
		
		

$content = file_get_contents($url);


$doc = new DOMDocument();
@$doc->loadHTML($content);

$selector = new DOMXPath($doc);


foreach ($selector->query("//*[@id='serverLogin']") as $node) 
{
	foreach	($node->childNodes as $option)
	 {
	 $attr=$option->getAttributeNode("value");
	 $libelle = trim($option->nodeValue);
	 $lien = $attr->nodeValue;

	 $sql = "INSERT INTO univers (id_pays,libelle,lien) VALUES('$id_pays','$libelle','$lien')";

		if ($conn->query($sql) === TRUE) {
			echo "New record created successfully <br>";
		} else {
			echo "Error: " . $sql . "<br>" . $conn->error;
		}


	 }


}
       
    }
	
}
 else {
    echo "0 results";
}

$conn->close();



?>

