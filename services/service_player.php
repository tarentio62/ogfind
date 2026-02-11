<?php
header('Access-Control-Allow-Origin: *');  
if((isset($_GET['id_player']) || isset($_GET['name'])) && isset($_GET['id_univer'])) {

	$id_player = intval($_GET['id_player']); 
	$name =  $_GET['name']; 
    $id_univer = intval($_GET['id_univer']); 
    $url ='';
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

if ($id_player == 0)
{
$sql = "SELECT id_player FROM players WHERE name='$name' AND id_univers=$id_univer";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
		$id_player = $row["id_player"];
		}
}
else{
	$conn->close();
			return;
}
}



$sql = "SELECT lien FROM univers WHERE id=$id_univer";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
		$url = $row["lien"];
		}
		
	$ctx = stream_context_create(array(
			'http' => array(
				'timeout' => 10,
				'user_agent' => 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.2; .NET CLR 1.0.3705;)'
				)
			)
		);
	$content = file_get_contents("http://$url/api/playerData.xml?id=$id_player",0,$ctx);


$doc = new DOMDocument();
$doc->loadXML($content);

$selector = new DOMXPath($doc);
$retour = array();
$planets = array();
if ($selector->query("//playerData/alliance")->length>0)
{
$alliance_id = $selector->query("//playerData/alliance")->item(0)->getAttributeNode("id")->nodeValue;
$alliance_name = $selector->query("//playerData/alliance/name")->item(0)->nodeValue;
$alliance_tag = $selector->query("//playerData/alliance/tag")->item(0)->nodeValue;

$alliance = array('id'=>$alliance_id,
				  'name'=>$alliance_name,
				  'tag'=>$alliance_tag);

}
foreach ($selector->query("//playerData/planets//planet") as $node) 
{

$moon = $node->firstChild;

$planets[] = array('name' => $node->getAttributeNode("name")->nodeValue,
    'coords' => $node->getAttributeNode("coords")->nodeValue,
    'moon' => $moon <> null ? $node->firstChild->getAttributeNode("name")->nodeValue : null);	
}      
$retour[] = array('planets'=>$planets,'alliance'=>$alliance);

		header('Content-type: application/json');
		echo json_encode($retour);

		
			} else {
			$conn->close();
			return;
  
}

$conn->close();

}
?>