
<?php
$lat = "";
$long = "";
$URL = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
error_reporting(0);
$div = htmlspecialchars($_POST['div']);
$page = htmlspecialchars($_POST['page']);
error_reporting(1);

if (strlen($div) > 0) {
    echo "\nRECIEVED";
    echo ("\nDeleting Index:".$div." - ".$page."");
    
    $URL = "days/".$page."/KML/data.txt";
    $text_perf = file_get_contents($URL);
    $text = explode(" ", $text_perf);
    echo "\nEXPLODDED";
    
    $del_text = $text[$div];
    
    $text = explode( ($del_text . " ") , $text_perf);
    $text = $text[0] . $text[1];
    echo "URL: ".$URL."| DEL: ".$del_text."| DIV: ".$div. "  || BEFORE: ".strlen($text_perf)." | AFTER: ".strlen($text)."     ";
    $myfile = fopen($URL , "w+");
    fwrite($myfile, $text);
    echo "\n\nfinished?";
    die("Dying!");
}


if (str_contains($URL, "page=")) {
    
    $page = $_GET['page'];
    $file_url = "days/" . $page . "/KML/data.txt";
    $file = file_get_contents($file_url);
    $myfile = fopen("mapeditor/data.txt" , "w+");
    fwrite($myfile, $file);
    $div = explode(",0 ", $file);
    echo "<script>console.log('".$div[0]."')</script>";
    // https://www.iconshock.com/image/RealVista/General/delete/
    $icon = "https://www.iconshock.com/image/RealVista/General/delete/";
    $text = '<?xml version="1.0" encoding="UTF-8"?>
<kml xmlns="http://www.opengis.net/kml/2.2">
  <Document>


    <name>KmlFile</name>
    <Style id="west_campus_style">
      <IconStyle><Icon><href>'.$icon.'</href></Icon></IconStyle>
      <BalloonStyle><text>$[video]</text></BalloonStyle>
    </Style>';

    for ($x = 0; $x < count($div)-1; $x++) {
        $coords = explode("," , ($div[$x]) );
        $lat = $coords[0];
        $long = $coords[1];
        $number = "0000000000000000" . $x;
        $number = substr($number, -6);
        $number = "1".$number."40";

        
        $text = $text . '<Placemark>
      			<name>Google West Campus 1</name>
      			<styleUrl>#west_campus_style</styleUrl>
      			<ExtendedData>
        		<Data name="video"><value><![CDATA[<iframe width="'.$number.'" height="'.$number.'" src="https://www.youtube.com/embed/nb4gvrNrDWw?lat=1&long=2" frameborder="0" allowfullscreen></iframe><br>]]></value></Data>
      			</ExtendedData>
      			<Point><coordinates>'.$lat.','.$long.',0</coordinates></Point>
    		</Placemark>';
    }
    
    $text = $text . "  </Document></kml>";
    $myfile = fopen("mapeditor/ut5.kml" , "w+");
    fwrite($myfile, $text);
    
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    <title>Map Editor</title>
    <link rel="icon" href="icon.png" type="image/icon type">
</head>

<body id="body">
    <div class="nav">
        <a id="home-button" href="index.php"   ><img src="home.png"/><p>Home</p></a>
        <a id="blog-button" onclick="today_blog_button()"  ><img src="blog.png"/><p>Blog</p></a>
        <a id="tracker-button" href="tracker.php" ><img src="map.png"/><p>Tracker</p></a>
        <a id="photos-button" href="gallery.php"  ><img src="gallery.png"/><p>Gallery</p></a>
    </div>
    <script>
        function google_is_my_bitch(content) {
            console.log(content);
            content = String(content) ;
            content = content.split('"youtube">')[1];
            content = content.split(',nb4gvrNrDWw')[0];
            index = content.split(',')[0];
            index = index.slice(1);
            spl = index.slice(-2);
            index = index.split(spl)[0];
            index = parseInt(index);
            console.log("Sending Index:",index);
            $.ajax({
            type: "POST", url: 'map-editor.php',data: {'div' : index, 'page' : '<?php echo $_GET['page']; ?>'},
            success: function (response) {}, error: function () {}});
            console.log("Confirmed Sending Index:",index);
            x = document.getElementById("loading-pic");
            x.style.backgroundImage="url('loading.gif')"; 
            x.style.backgroundImage="url('loading.gif')";
            setTimeout(function(){
                x.style.backgroundImage="url('greentick.png')";
                x.style.backgroundImage="url('greentick.png')";
                setTimeout(function(){
                    location.reload()
                }, 1500);
            }, 2500);
        }
    </script>
    <div id="gmaps-ed">
    <div id="map-ed"></div>
    <div id="capture-ed"></div>
    </div>
    <script>
      var r = "<?php $text = file_get_contents('mapeditor/data.txt'); echo (strlen($text). $_GET["page"])   ?>";
      console.log("Random Number (r);",r);
      var map;
      var URL = String(window.location) ; 
      URL = (URL.split("/"))[2];
      console.log(URL);
      src = "https://"+URL+"/mapeditor/ut5.kml?dummy=pppsdfdddddddddddddddpd" + r
      console.log(src);
      function initMap() {
map = new google.maps.Map(document.getElementById('map-ed'), {
center: new google.maps.LatLng(-19.257753, 146.823688), zoom: 2, mapTypeId: 'satellite'}); var kmlLayer = new google.maps.KmlLayer(src, {suppressInfoWindows: true, preserveViewport: false, map: map }); kmlLayer.addListener('click', function(event) { var content = event.featureData.infoWindowHtml;google_is_my_bitch(content) ; var testimonial = document.getElementById('capture-ed'); testimonial.innerHTML = content; });
      }
    </script>
    <script async
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDhUSS2wtUxN2lk8LuIAjSFVY9LRkQxGP8&callback=initMap&callback=initMap">
    </script>


    <div style="margin:auto;height:8vh;width:8vh;margin-top:8vh;" class="loading-div" id="loading-pic"></div>
    
</body>
</html>