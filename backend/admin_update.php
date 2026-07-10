<?php 
error_reporting(0);
$text = htmlspecialchars($_POST['text']);
$file = htmlspecialchars($_POST['file']);
$page = htmlspecialchars($_POST['page']);
$url = htmlspecialchars($_POST['url']);
error_reporting(1);

if ($text == "DELETE") {
    unlink($file);
    unlink($page);
    exit();
} else if ($text == "CB") {
    $googlemaps_CB = htmlspecialchars($_POST['googlemaps_CB']);
    $desc_box_CB = htmlspecialchars($_POST['desc-box_CB']);
    $spotify_song_CB = htmlspecialchars($_POST['spotify-song_CB']);
    $gallery_CB = htmlspecialchars($_POST['gallery_CB']);
    $results = array($googlemaps_CB, $desc_box_CB, $spotify_song_CB, $gallery_CB);
    $results = implode(",", $results);
    $URL = "days/" . $page . $file;
    $line = file_get_contents($URL);
    $line = explode("gallery,", $line);
    
    $myfile = fopen($URL, "w+");
    $result = $line[0] . "gallery," . $results;
    echo "<script>console.log('".$result."')</script>";
    fwrite($myfile, $result);
    exit();

    
} else {
    if ($file == "/Text/desc.txt"){
        $text = str_replace("\n","<br>",$text);
    }

    
$URL = "days/" . $page . $file;
$myfile = fopen($URL, "w+");
fwrite($myfile, $text);

if ($file == "/Text/desc.txt"){

} else if ($file == "/Text/song.txt") {
    
} else if ($file == "/admin_prefs.txt")  {

}

    
    
}


?>