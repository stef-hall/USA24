<?php 

$latest_ping = ($_POST['latest_ping']);
$tracker_kml = ($_POST['tracker_kml']);
if (strlen($tracker_kml) > 4){
    $fhandle = fopen( ("global/latest_ping.txt")  ,"w");
    fwrite($fhandle,  $latest_ping );
    fclose($fhandle);
    $fhandle = fopen( ("tracker/tracker.kml")  ,"w");
    fwrite($fhandle,  $tracker_kml );
    fclose($fhandle);
}


$day = ($_POST['day']);
$kml_data = ($_POST['kml_data']);
$kml_extra = ($_POST['kml_extra']);
$kml_ut4 = ($_POST['kml_ut4']);
$details = ($_POST['details']);
$admin_pref = ($_POST['admin_pref']);
$desc_txt = ($_POST['desc_txt']);
$song_txt = ($_POST['song_txt']);
$comments_txt = ($_POST['comments_txt']);


$photo_list = ($_POST['photo_list']); // image.png,tilly.jpeg
$caption_list = ($_POST['caption_list']); 
// bro tilly is so cute<minidiv>image.png<FATDIV> yo whats up<minidiv>tilly.jpeg<FATDIV>


$fhandle = fopen( ("days/".$day ."/KML/data.txt")  ,"w");
fwrite($fhandle,  $kml_data );
fclose($fhandle);
$fhandle = fopen( ("days/".$day ."/KML/extra.txt")  ,"w");
fwrite($fhandle,  $kml_extra );
fclose($fhandle);
$fhandle = fopen( ("days/".$day ."/KML/ut4.kml")  ,"w");
fwrite($fhandle,  $kml_ut4 );
fclose($fhandle);
$fhandle = fopen( ("days/". $day ."/details.txt")  ,"w");
fwrite($fhandle,  $details );
fclose($fhandle);
$fhandle = fopen( ("days/". $day ."/admin_prefs.txt")  ,"w");
fwrite($fhandle,  $admin_pref );
fclose($fhandle);
$fhandle = fopen( ("days/". $day ."/Text/desc.txt")  ,"w");
fwrite($fhandle,  $desc_txt );
fclose($fhandle);
$fhandle = fopen( ("days/". $day ."/Text/song.txt")  ,"w");
fwrite($fhandle,  $song_txt );
fclose($fhandle);
$fhandle = fopen( ("days/". $day ."/Text/Comments/comments.txt")  ,"w");
fwrite($fhandle,  $comments_txt );
fclose($fhandle);

$photo_list = explode("<DIV>", $photo_list);
foreach ($photo_list as $x) {
    if (strlen($x) > 2){
        $url = "https://stefusa24.replit.app/days/".$day."/Pics/".$x;
        $image = file_get_contents($url);
        file_put_contents("days/".$day."/Pics/".$x , $image);
    }
}

$caption_list = explode("<FULLDIV>", $caption_list);
foreach ($caption_list as $mineral_div) {
    if (strlen($mineral_div) > 2){
        $mineral_div = explode("<MINIDIV>", $mineral_div);
        $fhandle = fopen( ("days/".$day."/Text/Captions/".$mineral_div[1].".txt")  ,"w");
        fwrite($fhandle,  $mineral_div[0] );
        fclose($fhandle);
    }
}






echo " [PHP] Success";

?>