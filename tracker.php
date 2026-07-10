
<?php


error_reporting(1);
try {

$bruh = shell_exec("whoami");



$lat = htmlspecialchars($_POST['lat']);
$long = htmlspecialchars($_POST['long']);
$day = htmlspecialchars($_POST['day']);
$epoch = htmlspecialchars($_POST['epoch']);
$text = ($long .",". $lat .",0 ") ;
$PAGE = explode(" ", $day);
$PAGE = ($PAGE[0] . $PAGE[1] . $PAGE[2]);
$death = 0;
if ((strlen($lat)>0) or (strlen($long)>0) or (strlen($day)>0) or (strlen($epoch)>0)){
  $death = 1;
}
    
if (strlen($lat) > 0) {
echo 'LAT:'.$lat.' <br>LONG: '.$long.'';
$epoch = trim($epoch, " ");
$URL = "global/latest_ping.txt";
$myfile = fopen($URL, "w+");
fwrite($myfile, $epoch);


$unixtime = DateTime::createFromFormat('d/m/Y H:i:s P', $epoch)->getTimestamp();
$URL = "days/".$PAGE."/KML/data.txt";
echo "<br>THE URL:". $URL. "<br>";
$myfile = fopen($URL, "a+");
if ($myfile) {
    fwrite($myfile, $text);
    echo "<br>*File Does Exist.*<br>";
  } else {
    echo "<br>*File Does Not Exist.*<br>";
  }
  $myfile = fopen("global/latest_ping.txt", "w+");
  fwrite($myfile, ($unixtime." , ".$PAGE." , ".$epoch));
}

} finally {
    
}


$red_check = file_get_contents("tracker/red.txt");
$red_check = (explode("<time>", $red_check));
$red_kml_data = $red_check[0];
$red_check = $red_check[1];

$day_check = file_get_contents("global/latest_ping.txt");
if (strlen($lat) > 0) {echo "<br><br>DAYCHEK:".$day_check."<br><br>";}
$day_check = (explode(" , ", $day_check))[1];
$red_data = file_get_contents("days/" . $day_check . "/KML/data.txt");
$red_coords = $red_data;
$red_data = $red_data . "<time>" . $day_check;
$myfile = fopen("tracker/red.txt", "w+");
fwrite($myfile, $red_data);
$rerite = 0;

if ( $red_kml_data != $red_coords ) {
    // Its NOT a new day
    $blue_data = file_get_contents("tracker/blue.txt");
    $rerite = 1;
    if (file_get_contents("days/".$PAGE."/details.txt") == "id,pagetype,1,0") {
      $myfile = fopen("days/".$PAGE."/details.txt", "w+");
      fwrite($myfile, "id,pagetype,1,2");
      echo "*updated to 2*";
    }
}

if ($red_check != $day_check) {
    // Its a new day
    $myfile = fopen("days/".$PAGE."/details.txt", "w+");
    fwrite($myfile, "id,pagetype,1,2");
    
  
    $array = glob('days/*', GLOB_ONLYDIR);
  function compare_string_length($a, $b) {
      $months_len = array(
      "January"=> 1,
      "February"=> 2,
      "March"=> 3,
      "April"=> 4,
      "May"=> 5,
      "June"=> 6,
      "July"=> 7,
      "August"=> 8,
      "September"=> 9,
      "October"=> 10,
      "November"=> 11,
      "December"=> 12
  );
      $a = substr($a, 7, strlen($a)-9 );
      $b = substr($b, 7, strlen($b)-9 );
      $a = $months_len[$a];
      $b = $months_len[$b];
      return ($a) - ($b);
  }


  usort($array,"compare_string_length");
    $blue_data = "";
    for ($i=0; $i<count($array); $i++) {
        if (str_contains($array[$i] , $day_check)) {break;}
      if (str_contains($array[$i] , "15June24")) {}
      else if (str_contains($array[$i] , "16June24")) {}
      else if (str_contains($array[$i] , "17June24")) {}
      else {$blue_data = $blue_data . file_get_contents($array[$i] . "/KML/data.txt");}
      
        

    }

    $myfile = fopen("tracker/blue.txt", "w+");
    fwrite($myfile, $blue_data);
    $rerite = 1;
}

if ($rerite == 1){
    $text = '<?xml version="1.0" encoding="UTF-8"?>
<kml xmlns="http://www.opengis.net/kml/2.2">
  <Document>
    <name>Untitled layer</name>
    <Style id="line-01579B-8363-nodesc-normal">
      <LineStyle>
        <color>ff9b5701</color>
        <width>8.363</width>
      </LineStyle>
      <BalloonStyle>
        <text><![CDATA[<h3>$[name]</h3>]]></text>
      </BalloonStyle>
    </Style>
    <Style id="line-01579B-8363-nodesc-highlight">
      <LineStyle>
        <color>ff9b5701</color>
        <width>12.5445</width>
      </LineStyle>
      <BalloonStyle>
        <text><![CDATA[<h3>$[name]</h3>]]></text>
      </BalloonStyle>
    </Style>
    <StyleMap id="line-01579B-8363-nodesc">
      <Pair>
        <key>normal</key>
        <styleUrl>#line-01579B-8363-nodesc-normal</styleUrl>
      </Pair>
      <Pair>
        <key>highlight</key>
        <styleUrl>#line-01579B-8363-nodesc-highlight</styleUrl>
      </Pair>
    </StyleMap>
    <Style id="line-FF5252-7200-nodesc-normal">
      <LineStyle>
        <color>ff5252ff</color>
        <width>7.2</width>
      </LineStyle>
      <BalloonStyle>
        <text><![CDATA[<h3>$[name]</h3>]]></text>
      </BalloonStyle>
    </Style>
    <Style id="line-FF5252-7200-nodesc-highlight">
      <LineStyle>
        <color>ff5252ff</color>
        <width>10.8</width>
      </LineStyle>
      <BalloonStyle>
        <text><![CDATA[<h3>$[name]</h3>]]></text>
      </BalloonStyle>
    </Style>
    <StyleMap id="line-FF5252-7200-nodesc">
      <Pair>
        <key>normal</key>
        <styleUrl>#line-FF5252-7200-nodesc-normal</styleUrl>
      </Pair>
      <Pair>
        <key>highlight</key>
        <styleUrl>#line-FF5252-7200-nodesc-highlight</styleUrl>
      </Pair>
    </StyleMap>
    <Placemark>
      <name>Blue</name>
      <styleUrl>#line-01579B-8363-nodesc</styleUrl>
      <LineString>
        <tessellate>1</tessellate>
        <coordinates>
          '.$blue_data.'
        </coordinates>
      </LineString>
    </Placemark>
    <Placemark>
      <name>Line 2</name>
      <styleUrl>#line-FF5252-7200-nodesc</styleUrl>
      <LineString>
        <tessellate>1</tessellate>
        <coordinates>'.$red_coords.'</coordinates>
      </LineString>
    </Placemark>
  </Document>
</kml>
';
    $myfile = fopen("tracker/tracker.kml", "w+");
    fwrite($myfile, $text);
    
}

error_reporting(1);
if ($death == 1) {
  die("\n\n\n-------------Died.");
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
  <link rel="icon" href="icon.png" type="image/icon type">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    <title>Tracker</title>
</head>

<body id="body">
    <div class="nav">
        <a id="home-button" href="index.php"   ><img src="home.png"/><p>Home</p></a>
        <a id="blog-button" onclick="today_blog_button()"    ><img src="blog.png"/><p>Blog</p></a>
        <a id="tracker-button" href="tracker.php" ><img src="map.png"/><p>Tracker</p></a>
        <a id="photos-button" href="gallery.php"  ><img src="gallery.png"/><p>Gallery</p></a>
    </div>

    <div class="clockdiv">
        <h1>Time Since Last Ping: <em>
            <?php
            $latest_ping = file_get_contents("global/latest_ping.txt");
            $latest_ping = explode(" , ", $latest_ping);
            $dif = time() - $latest_ping[0];
            echo gmdate("H:i:s", $dif);
            ?></em></h1>
      
        <div class="tracker-info">
          
          
          <?php
            $data = file_get_contents("global/latest_ping.txt");
            $data = explode(" , ", $data);
            
            $data = $data[2];
            $data = explode(" ", $data);
            $day = $data[0];
            date_default_timezone_set('GMT');
            $offset=(($data[2]) / 100)*60*60;
            $dateFormat="d, M, D";
            $timeNdate=gmdate($dateFormat, time()+$offset);
            echo '<p>Local Day: <em>'.$timeNdate.'</em></p>';
            echo '<p>Local Timezone: <em>GMT '.$data[2].'</em></p>';

            $offset=(($data[2]) / 100)*60*60;
            $dateFormat="H:i:s";
            $timeNdate=gmdate($dateFormat, time()+$offset);
            echo '<p>Local Time: <em>'.$timeNdate.'</em></p>'
            ?>
          
          

          
        </div>
    </div>


    
<!-- GOOGLE MAPS 1 -->
    <div class="googlemaps" id="googlemaps">
        <?php
        $day = $_GET['page'];
        $file_path = 'tracker/tracker.kml';
        if (file_exists($file_path)) {echo '<div id="map">';} 
        else {echo '<div id="no-map"><h1>This Path Has Not Been Walked Yet...</h1> </div>';}
        ?>
    <div id="capture">
    <script>
        var r = <?php echo strlen(file_get_contents("tracker/tracker.kml")); ?> ;
        console.log("R-Recall (2): ", r);
        var URL = String(window.location) ; 
        var day = (URL.split("page="))[1];
        URL = URL.split("tracker.php")[0];
        console.log(URL);
        var src = URL + '/tracker/tracker.kml?dummy=' + r;
        console.log(src);
      function initMap() {
        map = new google.maps.Map(document.getElementById('map'), 
        {center: new google.maps.LatLng(0, 0), zoom: 1.2,mapTypeId: 'satellite',gestureHandling: 'greedy'});
        var kmlLayer = new google.maps.KmlLayer(src, 
        {suppressInfoWindows: true, preserveViewport: false, map: map});
        kmlLayer.addListener('click', function(event) 
        {var content = event.featureData.infoWindowHtml; var testimonial = document.getElementById('capture'); testimonial.innerHTML = content;});
      }
    </script>
        </div>
        </div>
    <script async
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDhUSS2wtUxN2lk8LuIAjSFVY9LRkQxGP8&callback=initMap">
    </script>
</div>




  
  <div class="dropdown"  id="dropdown">
    <button class="dropbtn">Stats...</button>
    <div class="dropdown-content">
      <em>Total Trip Distance Covered:</em>
        <h1 id="distance">N/A</h1>
        <script>GetDisNow(`<?php 

      $myFile = 'tracker/tracker.kml';
      $lines = file($myFile);
      if ( strlen($lines[0]) > 0){
          $lines = implode('', $lines);
          echo $lines; 
      }


      ?>`)</script>

    </div>
  </div> 

    

</body>
</html>