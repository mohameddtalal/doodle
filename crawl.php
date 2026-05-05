<?php
require_once("classes/DomDoumentParser.php");

function followLinks($url){
    
    $parser=new DomDoumentParser($url);
    $linkList=$parser->getLinks();

    foreach($linkList as $link){
        $href = $link ->getAttribute("href");
        echo $href . "<br>";
    }
    
}

$startUrl="http://www.apple.com";
followLinks($startUrl);


?>