<?php



set_time_limit(0);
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


$sql = "SELECT id, lien FROM univers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
	
	$url = $row["lien"];
	$id_univers = $row["id"];

	$sql = "DELETE FROM planets WHERE id_univers='$id_univers'";

		if ($conn->query($sql) === TRUE) {
			echo "DELETE planets successfully <br>";
		} else {
			echo "Error: " . $sql . "<br>" . $conn->error;
		}
		$ctx = stream_context_create(array(
			'http' => array(
				'timeout' => 10,
				'user_agent' => 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.2; .NET CLR 1.0.3705;)'
				)
			)
		);
	$content = file_get_contents("http://".$url."/api/universe.xml",0,$ctx);


$doc = new DOMDocument();
@$doc->loadXML($content);

$selector = new DOMXPath($doc);


foreach ($selector->query("//universe/planet") as $node) 
{
	$id = $node->getAttributeNode("id")->nodeValue;
	$player = $node->getAttributeNode("player")->nodeValue;
	$name = $node->getAttributeNode("name")->nodeValue;
	$coords = $node->getAttributeNode("coords")->nodeValue;
	$lune_name  = $node->firstChild;
	
	if ($lune_name<> null)  
	 {
	$lune_name = $lune_name->getAttributeNode("name")->nodeValue;
	}

	 $sql = "INSERT INTO planets (id,id_univers,player,name,coords,name_lune) VALUES('$id','$id_univers','$player','$name','$coords','$lune_name')";

		if ($conn->query($sql) === TRUE) {
		
		} else {
			echo "Error: " . $sql . "<br>" . $conn->error;
		}
		
}      
    }
	
}
 else {
    echo "0 results";
}

$conn->close();



?>



	
		