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

	$sql = "DELETE FROM alliances WHERE id_univers='$id_univers'";

		if ($conn->query($sql) === TRUE) {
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
	$content = file_get_contents("http://".$url."/api/alliances.xml",0,$ctx);


$doc = new DOMDocument();
@$doc->loadXML($content);

$selector = new DOMXPath($doc);

$indice = 0;
foreach ($selector->query("//alliances/alliance") as $node) 
{
$indice = $indice +1;
	$id_alliance = $node->getAttributeNode("id")->nodeValue;
	$name = $node->getAttributeNode("name")->nodeValue;
	$tag = $node->getAttributeNode("tag")->nodeValue;
	$home_page = $node->getAttributeNode("homepage")->nodeValue;
	$logo = $node->getAttributeNode("logo")->nodeValue;
	$open = $node->getAttributeNode("open")->nodeValue;

	 $sql .= "INSERT INTO alliances (id_alliance,id_univers,name,tag,homepage,logo,open) VALUES('$id_alliance','$id_univers','$name','$tag','$home_page','$logo','$open');";
	 
	 if ($indice = 1000)
	 {	 
		if ($conn->query($sql) === TRUE) {
		
		} else {
			echo "Error: " . $sql . "<br>" . $conn->error;
		}
		$sql="";
		$indice=0;
	}	
}      
    }
	
}
 else {
    echo "0 results";
}

$conn->close();



?>



	
		