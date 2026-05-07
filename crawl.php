<?php
require_once("config.php");
require_once("classes/DomDoumentParser.php");

$alreadyCrawled = array();
$crawling = array();
$alreadyFoundImage=array();

function insertLink($url,$title,$description,$keywords){
    global $con;
    $query=$con->prepare("INSERT INTO sites(url,title,description,keywords)
                         VALUES(:url,:title,:description,:keywords)");
    $query->bindParam(":url",$url);
    $query->bindParam(":title",$title);
    $query->bindParam(":description",$description);
    $query->bindParam(":keywords",$keywords);
    return $query ->execute();
}
function insertImage($url,$src,$alt,$title){
    global $con;
    $query=$con->prepare("INSERT INTO images(siteUrl,imageUrl,alt,title)
                         VALUES(:siteUrl,:imageUrl,:alt,:title)");
    $query->bindParam(":siteUrl",$url);
    $query->bindParam(":imageUrl",$src);
    $query->bindParam(":alt",$alt);
    $query->bindParam(":title",$title);
    return $query ->execute();

}
function LinkExists($url){
    global $con;
    $query=$con->prepare("SELECT * FROM sites WHERE url=:url");
    $query->bindParam(":url",$url);
    $query->execute();          

    return $query ->rowCount() != 0;
}

function createLink($src, $url) {
    $scheme = parse_url($url)["scheme"];
    $host   = parse_url($url)["host"];

    if (substr($src, 0, 2) == "//") {
        $src = $scheme . ":" . $src;
    } else if (substr($src, 0, 1) == "/") {
        $src = $scheme . "://" . $host . $src;
    } else if (substr($src, 0, 2) == "./") {
        $src = $scheme . "://" . $host . dirname(parse_url($url)["path"]) . substr($src, 1);
    } else if (substr($src, 0, 3) == "../") {
        $src = $scheme . "://" . $host . "/" . $src;
    } else if (substr($src, 0, 5) != "https" && substr($src, 0, 4) != "http") {
        $src = $scheme . "://" . $host . "/" . $src;
    }
    return $src;
}

function getDetails($url) {
    global $alreadyFoundImage;
    try {
        $parser = new DomDoumentParser($url);  // ← now protected
    } catch (Exception $e) {
        echo "Skipping (fetch failed): $url <br>";
        return;
    }

    $titleArray = $parser->getTitletags();
    if (sizeof($titleArray) == 0 || $titleArray->item(0) == null) {
        return;
    }

    $title = $titleArray->item(0)->nodeValue;
    $title = str_replace("\n", "", $title);

    if ($title == "") {
        return;
    }

    $description = "";
    $keywords    = "";

    $metasArray = $parser->getMetaTags();
    foreach ($metasArray as $meta) {
        if ($meta->getAttribute("name") == "description") {
            $description = $meta->getAttribute("content");
        }
        if ($meta->getAttribute("name") == "keywords") {
            $keywords = $meta->getAttribute("content");
        }
    }

    $description = str_replace("\n", "", $description);
    $keywords    = str_replace("\n", "", $keywords);
    if(LinkExists($url)){
        echo "$url already exists<br>";
    }else if( insertLink($url,$title,$description,$keywords)){
        echo "SUCCESS: $url<br>";
    }else{
        echo "ERROR: Failed to insert $url<br>";
    }

    $imageArray=$parser->getImages();
    foreach($imageArray as $image){
        $src = $image->getAttribute("src");
        $alt = $image->getAttribute("alt");
        $title = $image->getAttribute("title");


        if(!$title && !$alt){
            continue;
        }

        $src=createLink($src,$url);
        if(!in_array($src, $alreadyFoundImage)){
            $alreadyFoundImage[]=$src;

            echo"INSERT:" . insertImage($url,$src,$alt,$title);

        }

    }

}

function followLinks($url) {
    global $alreadyCrawled;
    global $crawling;

    try {
        $parser = new DomDoumentParser($url);  // ← now protected
    } catch (Exception $e) {
        echo "Skipping (fetch failed): $url <br>";
        array_shift($crawling);
        return;
    }

    $linkList = $parser->getLinks();

    foreach ($linkList as $link) {
        $href = $link->getAttribute("href");

        if (strpos($href, "#") !== false) {
            continue;
        } else if (substr($href, 0, 11) == "javascript:") {
            continue;
        }

        $href = createLink($href, $url);

        if (!in_array($href, $alreadyCrawled)) {
            $alreadyCrawled[] = $href;
            $crawling[]       = $href;
            getDetails($href);
        } 
    }

    array_shift($crawling);
    foreach ($crawling as $site) {
        followLinks($site);
    }
}

$startUrl = "https://www.apple.com";  // ← use https directly
followLinks($startUrl);
?>