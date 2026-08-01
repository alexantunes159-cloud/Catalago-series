<?php 

$url = "http://api:8000/series";
$resposta_api = file_get_contents($url);


echo "<h1>Testando a comunicação:</h1>";
echo "A API respondeu: " . $resposta_api;



?>