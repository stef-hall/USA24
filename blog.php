<?php
error_reporting(1);
$comment = htmlspecialchars($_POST['comment_2']);
$uname = htmlspecialchars($_POST['uname_2']);
$page = htmlspecialchars($_POST['page']);

$text = htmlspecialchars($_POST['text']);
$delete = htmlspecialchars($_POST['delete']);
$div = "<DIVIDER>";
error_reporting(1);


if ($delete == "details") {
    $URL = "days/".$page."/details.txt";
    $myfile = file_get_contents($URL);
    $result = "id,pagetype,1,". $text;
    $myfile = fopen($URL, "w+");
    fwrite($myfile, $result);
}


else if (($delete) == "1") {
    echo "<script>console.log('DELETINGGGG')</script>";
    $URL = ('days/'. $page .'/Text/Comments/comments.txt');
    $delete_text = $uname . $div . $comment . $div;
    $line = file_get_contents($URL);
    $result = str_replace($delete_text, '', $line);
    $myfile = fopen($URL, "w+");
    fwrite($myfile, $result);
    die("Goodbye World");
} else {

    if (str_contains(strtolower($uname), 'admin')) {
        if (str_contains(strtolower($comment), 'login')) {
        $cookie_name = "admin";
        $cookie_value = "God Bless America!";
        setcookie($cookie_name, $cookie_value, time() + (60*60), "/"); // In Seconds
        $comment = "";
        echo "<script>console.log('Admin LOGIN Succesful.')</script>" ;
        if(!isset($_COOKIE[$cookie_name])) {
          echo "Cookie named '" . $cookie_name . "' is not set!";
        } else {
          echo "Cookie '" . $cookie_name . "' is set!<br>";
          echo "Value is: " . $_COOKIE[$cookie_name];
        }
            
      } else if (str_contains(strtolower($comment), 'logout')) {
            setcookie("admin", "", time()-3600);
            $comment = "";
            echo "<script>console.log('Admin LOGOUT Succesful.')</script>" ;
            if(!isset($_COOKIE[$cookie_name])) {
              echo "Cookie named '" . $cookie_name . "' is not set!";
            } else {
              echo "Cookie '" . $cookie_name . "' is set!<br>";
              echo "Value is: " . $_COOKIE[$cookie_name];
            }
      }
    }

    $msg = $uname . $div . $comment . $div;
    if (strlen($comment) > 0) {
        $myfile = fopen(('days/'. $page .'/Text/Comments/comments.txt'), "a+");
        fwrite($myfile, $msg);
    }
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
    <link rel="icon" href="icon.png" type="image/icon type">
    <script src="script.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <title>My Daily Blogs</title>
    
</head>
<body id="body">
    
    <iframe name="votar" id="votar" style="display:none;"></iframe>
    
    <div class="admin_tools" style="display:none;" id="tri-toggle" >
        <button class="tri-state-toggle-button" onclick='TT(1,`<?php echo $_GET['page'];?>`)' id="toggle-button1">
            Unwalked
        </button>

        <button class="tri-state-toggle-button" onclick='TT(2,`<?php echo $_GET['page'];?>`)' id="toggle-button2">
            Explore
        </button>

        <button class="tri-state-toggle-button" onclick='TT(3,`<?php echo $_GET['page'];?>`)' id="toggle-button3">
            Travel
        </button>
    </div>
    
    <form class="admin_tools"  style="display:none;" name="sticky_tools" id="sticky_tools" action="admin_update.php" method="post" target="votar">
        <input type="text" name="page" style="display:none;" value="<?php echo $_GET['page'] ?>">
        <input type="text" name="file" style="display:none;" value="/admin_prefs.txt">
        <input type="text" name="text" style="display:none;" value="CB">
        <button type="submit" id="fucking-hate-bugs" style="display:none;"></button>
        <button onclick="toggle_TD()" >Tools</button>
        
        <div class="tools-dropddown" id="TD" style="display:flex">
            <div>
            <label >Maps</label>
            <input type="checkbox" id="googlemaps-cb" name="googlemaps_CB" value="1" onclick="toggle_update('googlemaps','<?php echo $_GET['page'] ?>')">
                </div>

            <div>
            <label >Desc</label>
                <input type="checkbox" id="desc-box-cb" name="desc-box_CB" value="1" onclick="toggle_update('desc-box','<?php echo $_GET['page'] ?>')">
            </div>

            <div>
            <label>Song</label>
                <input type="checkbox" id="spotify-song-cb" name="spotify-song_CB" value="1" onclick="toggle_update('spotify-song','<?php echo $_GET['page'] ?>')">
            </div>

            <div>
            <label >Gallery</label>
                <input type="checkbox" id="gallery-cb" name="gallery_CB" value="1" onclick="toggle_update('gallery','<?php echo $_GET['page'] ?>')">
            </div>
        </form>
    </div>
        <script>toggle_TD()</script>
    <?php
        $URL = "days/" . $_GET['page'] . "/admin_prefs.txt";
        $lines = file_get_contents($URL);
        echo "<script>console.log('THIS IS THE URL: ".$URL . " bruh ". $_GET['page'] ." <--')</script>";
        $lines = explode(",", $lines);
        for ($i = 4; $i < 8; $i++) {
            if ($lines[$i] == 1) {
                $id_name = $lines[$i-4] . "-cb";
                echo "<script>
                document.getElementById('".$id_name."').checked = true;
                </script>" ;
            } else {
                $id_name = $lines[$i-4] . "-cb";
                echo "<script>
                document.getElementById('".$id_name."').checked = false;
                </script>";
            }
            
        }
        
        
    
    ?>
    
    <?php if (strlen($_GET['page']) > 0) {

        } else {
            echo "<script>today_blog_button();</script>";
        } ?>

        
    <div class="nav">
        <a id="home-button" href="index.php"   ><img src="home.png"/><p>Home</p></a>
        <a id="blog-button" onclick="today_blog_button()"   ><img src="blog.png"/><p>Blog</p></a>
        <a id="tracker-button" href="tracker.php" ><img src="map.png"/><p>Tracker</p></a>
        <a id="photos-button" href="gallery.php"  ><img src="gallery.png"/><p>Gallery</p></a>
    </div>

    <div class="banner">
        <button class="arrow left" onclick="GoBack(`<?php echo $_GET['page'] ?>`);">&lt;</button>
        <p id="thtitle"></p>
        <script>
            var URL = String(window.location) ;
            page = URL.split("?page=")[1];
            day = page.slice(0,2);

            if (day < 10) {
                if (day == 01){
                    day = "1st"
                } else if (day == 02) {
                    day = "2nd"
                } else if (day == 03) {
                    day = "3rd"
                } else {
                day = day.slice(1,2) + "th";
                }
            } else if (day.slice(1,2) == 1) {
                day = day + "st";
            } else if (day.slice(1,2) == 2) {
                day = day + "nd";
            } else if (day.slice(1,2) == 3) {
                day = day + "rd";
            } else {
                day = day + "th";
            }
            newtext = day + " " + page.slice(2,page.length - 2) + " '" + page.slice(page.length - 2,page.length);
            console.log(newtext);

            
            document.getElementById("thtitle").textContent=newtext;
        </script>
        <button class="arrow right" onclick="GoForward(`<?php echo $_GET['page'] ?>`);">&gt;</button>
    </div>

        <?php
         if ($_GET['page'] == "22July24") {
             $text = '<div class="container">';
             echo $text;
         }      
        ?>
        

    <div class="image-container">
        <?php
        $day = $_GET['page'];
        $file_path = 'days/' . $day . '/details.txt';
        if (file_exists($file_path)) {
            $number = file_get_contents($file_path);
            $array = explode(",", $number);
            $number = $array[3];

            // 0= Not Walked, 1 = Exploring, 2 = Travelling, 4 = Tracker Information recieved
            if ($number == '1') {
                echo '<picture>
                          <source media="(min-width:700px)" srcSet="exploring_3.webp">
                          <img src="exploring_2.webp" onload="this.style.opacity=1">
                      </picture><div class="overlay-text">Type of Day: <div class="bold-overlay">Exploring</div></div>'; 
            } elseif ($number == '2') {
                if ($_GET['page'] == '02September24'){
                    echo '<picture>
                          <source media="(min-width:700px)" srcSet="travelling_bday.webp">
                          <img src="travelling_2.webp" onload="this.style.opacity=1">
                      </picture><div class="overlay-text">Type of Day: <div class="bold-overlay">Birthday :)</div></div>'; 
                } else {
                    echo '<picture>
                             <source media="(min-width:700px)" srcSet="travelling_1.webp">
                             <img src="travelling_2.webp" onload="this.style.opacity=1">
                         </picture><div class="overlay-text">Type of Day: <div class="bold-overlay">Travelling</div></div>'; 
                }
                
                
            } elseif ($number == '0') {
                echo '<picture>
                          <source media="(min-width:700px)" srcSet="not_walked_1.webp">
                          <img src="not_walked_1.webp" onload="this.style.opacity=1">
                      </picture><div class="overlay-text">Haven'."'".'t Walked This Path Just yet.</div>';
                echo '<script>document.getElementById("votar").setAttribute("style","width:1px");</script>
                <script>document.getElementById("votar").setAttribute("style","height:1px");</script>';
            } elseif ($number == '4') {
            
            }else {
                echo '<p>Number not recognized. Please use 1 or 2.</p>';
                echo '<script>console.log("This is the number: '.$number.'")</script>';
            }
        } else {
            echo '<script>document.getElementById("votar").setAttribute("style","width:1px");</script>
            <script>document.getElementById("votar").setAttribute("style","height:1px");</script>';
            echo '<img src="notfound_1.jpeg" class="image1" onload="this.style.opacity=1"/>
                        <img src="notfound_2.jpg" class="image2" onload="this.style.opacity=1"/>
                <div class="overlay-text">Keep a ridin cowboy...<div class="bold-overlay">No Data</div></div>';
        }
        ?>
    </div>


<?php 
        $data = file_get_contents('days/' . $_GET['page'] . '/KML/data.txt');
        $data_modded = ">".$data ."<";
        $kml = file_get_contents('days/' . $_GET['page'] . '/KML/ut4.kml');
        $extra = file_get_contents("days/".$_GET['page']."/KML/extra.txt");
        if ( (str_contains($kml, $data_modded)) and (str_contains($kml, $extra))    ) {
            echo '<script>console.log("** Kml Data Already Accurate")</script>';
            echo '<script>var r = '.strlen($kml).';
            console.log("[1]R-Recall (1): ", r)</script>';
        } else if ( file_exists('days/' . $_GET['page'] . '/KML/ut4.kml') ) {
            echo '<script>var r = '.strlen($kml).';
            console.log("[2]R-Recall (1): ", r)</script>';
            
            echo '<script>console.log("EXTRA BEING ADDED: '.strlen($extra).'")</script>';
            $text = '<?xml version="1.0" encoding="UTF-8"?>
<kml xmlns="http://www.opengis.net/kml/2.2" xmlns:gx="http://www.google.com/kml/ext/2.2" xmlns:kml="http://www.opengis.net/kml/2.2" xmlns:atom="http://www.w3.org/2005/Atom">
<Document>

	<name>Untitled</name>
	<gx:CascadingStyle kml:id="__managed_style_28C496A5E130FEADB848">
		<Style>
			<IconStyle>
				<scale>1.2</scale>
				<Icon>
					<href>https://earth.google.com/earth/rpc/cc/icon?color=1976d2&amp;id=2000&amp;scale=4</href>
				</Icon>
				<hotSpot x="64" y="128" xunits="pixels" yunits="insetPixels"/>
			</IconStyle>
			<LabelStyle>
			</LabelStyle>
			<LineStyle>
				<color>ff2dc0fb</color>
				<width>6</width>
			</LineStyle>
			<PolyStyle>
				<color>40ffffff</color>
			</PolyStyle>
			<BalloonStyle>
				<displayMode>hide</displayMode>
			</BalloonStyle>
		</Style>
	</gx:CascadingStyle>
	<gx:CascadingStyle kml:id="__managed_style_1CE200268630FEADB848">
		<Style>
			<IconStyle>
				<Icon>
					<href>https://earth.google.com/earth/rpc/cc/icon?color=1976d2&amp;id=2000&amp;scale=4</href>
				</Icon>
				<hotSpot x="64" y="128" xunits="pixels" yunits="insetPixels"/>
			</IconStyle>
			<LabelStyle>
			</LabelStyle>
			<LineStyle>
				<color>ff2dc0fb</color>
				<width>4</width>
			</LineStyle>
			<PolyStyle>
				<color>40ffffff</color>
			</PolyStyle>
			<BalloonStyle>
				<displayMode>hide</displayMode>
			</BalloonStyle>
		</Style>
	</gx:CascadingStyle>
	<StyleMap id="__managed_style_012AE4302530FEADB848">
		<Pair>
			<key>normal</key>
			<styleUrl>#__managed_style_1CE200268630FEADB848</styleUrl>
		</Pair>
		<Pair>
			<key>highlight</key>
			<styleUrl>#__managed_style_28C496A5E130FEADB848</styleUrl>
		</Pair>
	</StyleMap>
	<Placemark id="0D39F2426430FEADB848">
		<name>My Travels</name>
		<LookAt>
			<longitude>-115.301349747487</longitude>
			<latitude>35.89454985298291</latitude>
			<altitude>1206.445023566399</altitude>
			<heading>0</heading>
			<tilt>0</tilt>
			<gx:fovy>35</gx:fovy>
			<range>256237.9390188307</range>
			<altitudeMode>absolute</altitudeMode>
		</LookAt>
		<styleUrl>#__managed_style_012AE4302530FEADB848</styleUrl>
		<LineString>
			<coordinates>'.$data.'</coordinates>
		</LineString>
	</Placemark>

    '.$extra.'
</Document>
</kml>
';
            $myfile = fopen(('days/' . $_GET['page'] . '/KML/ut4.kml'), "w+");
            
            fwrite($myfile, $text);
        }
        
?>

<!-- Emergency Broad Cast System -->
    <?php
     if ($_GET['page'] == "15July24") {
         $text = '<div style="margin-bottom:5vh;height:20vh;width:100%;background-color:red;display:flex;flex-direction:column;text-align:center;"><h1 style="margin:auto;"><i style="color:#14104d;">[The Website Will Automatically Direct to This Page.]</i><br><br>I Will Keep Updates on the Page of Whatever <strong style="font-weight:800;">*CURRENT DAY I AM IN*.</strong ></h1><p>Remeber. My Accurate and Current day for my timezone, can be found on the <a href="/tracker.php">tracker page next to "Local Day"<a><br></p></div>';
         echo $text;
     }      
    ?>


<!-- Emergency Confetti System -->
         <?php
          if ($_GET['page'] == "22July24") {
              $text = '

<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>

<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>

<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>

<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>
<div class="confetti"></div>

</div>';
              echo $text;
          }      
         ?>

    
<!-- GOOGLE MAPS 1 -->
    <div class="googlemaps" id="googlemaps">
            <script>
                function zoom_adjust(){
                    console.log("scrolling on the iframe islander:");
                }
                function zoom_spective(zoom){
                try {
                var elements = document.getElementsByName("zoomspective_x1")[0];
                    elements.addEventListener("scroll", zoom_adjust());
                    zoom_new =   0.87*((zoom-10) ** 2)   ;
                    if (zoom <= 12) {
                        zoom_new = 6;
                    }
                    text = "height:"+(  zoom_new  )+"vh;";
                    elements.setAttribute("style", text);
                
                }catch(err) {
                      
                    }

                    
                }
            </script>
            <script>
                function photo_drop(content, pic_check , zoom) {
                    
                    console.log(pic_check);
                    if (<?php if(isset($_COOKIE["admin"])){ echo "true";} else {echo "false";} ?>) {
                        
                        element = document.getElementById('googlemaps');
                        element.classList.add("flash");
                        setTimeout(function(){
                            content = JSON.parse(content);
                            console.log(content["lat"]);
                            var testimonial = document.getElementById('drop_pic_submit');
                            testimonial.innerHTML = ( String(content["lat"]) +"/"+ String(content["lng"]) + "   [SET]" );

                            document.getElementById('DPS_lat').setAttribute('value', String(content["lat"])) ;
                            document.getElementById('DPS_long').setAttribute('value', String(content["lng"])) ;

                            element.classList.remove("flash");
                        }, 300);
                        if ( pic_check.includes('<div style="font-family: Roboto,Arial,sans-serif; font-size: small"></div>') ){    
                            console.log('Clicked the line');
                            console.log(fuckemhahaha);


                        }
                        
                        
                    } else {
                        console.log("Admin Isnt Logged In - Photo_drop");
                        if ( pic_check.includes('<div style="font-family: Roboto,Arial,sans-serif; font-size: small"></div>') ){
                            console.log('Clicked the line');
                            console.log(fuckemhahaha);
                            
                        }
                    }
                    
                }
            </script>
    
        <?php
        $day = $_GET['page'];
        $file_path = 'days/' . $day . '/KML/ut4.kml';
        if (file_exists($file_path)) {echo '<div id="map">';} 
        else {echo '<div id="no-map"><h1>This Path Has Not Been Walked Yet...</h1> </div>';}
        ?>
    <div id="capture">
    
        
    <script>
        console.log("R-Recall (2): ", r);
        var URL = String(window.location) ; 
        var day = (URL.split("page="))[1]
        URL = URL.split("blog.php")[0]
        var src = URL + "days/" + day + '/KML/ut4.kml?dummy=' + r;
        console.log("THIS IS THE KML URL:",src);
      function initMap() {
        map = new google.maps.Map(document.getElementById('map'), 
        {center: new google.maps.LatLng(0, 0), zoom: 1.2,mapTypeId: 'satellite',gestureHandling: 'greedy' });
        var kmlLayer = new google.maps.KmlLayer(src, 
        { preserveViewport: false, map: map});

          google.maps.event.addListener(map, 'zoom_changed', function() {zoomLevel = map.getZoom();if (zoomLevel >= 11) {zoom_spective(zoomLevel);} else {zoom_spective(zoomLevel);}
          });
          
          
        kmlLayer.addListener('click', function(event) {var content = event.featureData.infoWindowHtml; photo_drop(JSON.stringify(event.latLng.toJSON(), null, 2) , content  );  setTimeout(function(){zoom_spective(zoomLevel);}, 50); });

        
      }
    </script>
        </div>
        </div>
    <script async
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDhUSS2wtUxN2lk8LuIAjSFVY9LRkQxGP8&callback=initMap&dummy=spagbol">
    </script>

        <div class="" style="display:flex;flex-direction:column;">
        <div class="dropdown"  id="dropdown">
          <button class="dropbtn">Stats...</button>
          <div class="dropdown-content">
            <em>Distance Covered:</em>
              <h1 id="distance">N/A</h1>
              <script>GetDisNow(`<?php 

            $myFile = 'days/'. $_GET['page'] . '/KML/ut4.kml';
            $lines = file($myFile);
            if ( strlen($lines[0]) > 0){
                $lines = implode('', $lines);
                echo $lines; 
            }
            
    
            ?>`)</script>
              
          </div>
        </div>    
            <script>
                function delete_extra() {
                    page = "<?php echo $_GET['page'];?>";
                    if(true){$.ajax({
                    type: "POST", url: 'fileupload.php',data: {'text' : "delex", 'page' : page},
                    success: function (response) {}, error: function () {}});}
                    document.getElementById("clear_extra").innerHTML = "Processing...";
                    setTimeout(function(){
                        document.getElementById("clear_extra").innerHTML = "Processing...";
                        setTimeout(function(){
                            document.getElementById("clear_extra").innerHTML = "Complete!";
                            setTimeout(function(){
                                document.getElementById("clear_extra").innerHTML = 'Reset "Extra.txt"';
                            }, 1500);
                        }, 1500);
                    }, 1500);
                }
            </script>
                <div class="admin_tools">
                    <button onclick="delete_extra()" id="clear_extra">Reset "Extra.txt"</button>
                </div>
                </div>
        
    </div>






                

<!-- DESCRIPTION 2 -->
    <div class="desc-box" id="desc-box">
        <div class="description" id="youseeabadmutha">
            <p><?php 
                error_reporting(0);
                $URL = 'days/' . $_GET['page'] . '/Text/desc.txt';
                $myFile = $URL;

                try {
                    $lines = file_get_contents($myFile);
                    if ( strlen($lines) > 0){
                    
                        echo ($lines);
                    } else {
                        echo "<em>No Description Just Yet</em>.";
                    }
                } catch (Exception $e){
                    echo "\ndid catch";
                }
                ?>
            </p>
        </div>

        <form class="admin_tools" onsubmit="heu_feedback('desc')" style="display:none;" id="description2" action="admin_update.php" method="post" target="votar">
                        <textarea type="text" name="text"><?php 
                            error_reporting(0);
                            $URL = 'days/' . $_GET['page'] . '/Text/desc.txt';
                            $myFile = $URL;

                            try {
                                $lines = file_get_contents($URL);
                                if ( strlen($lines[0]) > 0){
                                    
                            $lines = str_replace("<br>","\n",  $lines);
                                    echo ($lines);
                                } else {
                                    echo 'No Description Just Yet';
                                }
                            } catch (Exception $e){
                                echo '\ndid catch';
                            }
                            ?></textarea>

                        <button class="up-submit" type="submit" value="Submit">Submit<div class="loading-div" id="loading-desc"></div></button>
                        
                        <input type="text" name="page" value="<?php echo $_GET['page'] ?>" style="display:none;"></input>
                        <input type="text" name="file" value="/Text/desc.txt" style="display:none;"></input>
                                
                    </form>
                    
    </div>




                    

<!-- SPOTIFY SONG 3 -->
    
    <div  class="spotify-song" id="spotify-song">
        <div class="sony-monkey" > <img  data-src="monkey_bg.webp" class="lazy"> </div>
        <h1 id="SOTD">Song Of The Day</h1>
        <?php 
            $URL = 'days/' . $_GET['page'] . '/Text/song.txt';
            $myFile = $URL;
            $lines = file($myFile);
            if ( strlen($lines[0]) > 0){
                $lines = implode('', $lines);
                $lines = explode("/track/", $lines);
                $lines = $lines[1];
                $lines = explode("?", $lines);
                $TRACK_ID = $lines[0];
                $code = '<iframe id="THESONG" style="border-radius:12px" src="https://open.spotify.com/embed/track/'. $TRACK_ID .'?utm_source=generator" width="100%" height="100%" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>';
                echo ($code);
            } else {
            }
        ?>

        <div class="admin_tools"  style="display:none;" id="admin-spotify">
            <form action="admin_update.php" onsubmit="heu_feedback('song')" method="post" target="votar">
                <?php $my_file = "days/". $_GET['page'] . "/Text/song.txt";$lines = file_get_contents($my_file);  if (strlen($lines) < 10){echo '<script>document.getElementById("spotify-song").style.display = "none";</script>';} ?>
                <input type="text" autocomplete="off" id="spotify-up-box" name="text" value="<?php $my_file = "days/". $_GET['page'] . "/Text/song.txt";$lines = file_get_contents($my_file); echo $lines;?>">
                <button id="spotify-up-X"  onclick="Clear('spotify-up-box')">X</button>
                <input id="spotify-up-sub" type="submit">
                <div class="loading-div" id="loading-song"></div>
                <input type="text" style="display:none" value="/Text/song.txt" name="file"> 
                <input type="text" style="display:none" value="/Text/song.txt" name="url"> 
                <input type="text" style="display:none" value="<?php echo $_GET['page']; ?>" name="page"> 
            </form>
        </div>

        
    </div>





    

<!-- GALLERY 4 -->
    <div class="gallery" id="gallery">
          <a><i id="slideRight" class="fa fa-chevron-right"></i></a>
            <div class="main-photo" id="main-photoid">
                <?php echo '<script>console.log(window.getComputedStyle(document.querySelector(" #votar ")).width)</script>'?>
                    <?php

                echo '
                <script>

                if (window.getComputedStyle(document.querySelector(" #votar ")).width != "auto"  ) {
                    document.getElementById("googlemaps").style.display = "none";
                    document.getElementById("desc-box").style.display = "none";
                    document.getElementById("spotify-song").style.display = "none";
                    document.getElementById("gallery").style.display = "none";
                    document.getElementById("dropdown").style.display = "none";
                } else {

                }
                
                
                </script>';
                
    
                $fi = glob("days/" . $_GET['page'] . "/Pics/*");
                

                        if ((iterator_count($fi)) > 0) {
                            $path1 = 'days/'. $_GET['page'] . '/Pics/*';
                            $temp_array = glob($path1);
                            echo '<script>console.log("Glob:'.count($temp_array).'")</script>';
                            for ($x=0; $x < count($temp_array); $x++) { 
                                $src = $temp_array[$x];
                                $text = '<img id="slidePic'.($x+1).'" class="carowheel" src="'.$src.'"/>';
                                echo $text;
                                    
                        
                                $text2 = '<script>photo_up("poop","",1,' . iterator_count($fi) . ')</script>';
                                echo  $text2;
                            }
                            
                            } else {
                                echo "<em id='NPY'>No Photos Yet.</em>";
                            }
                    
                    ?>
                    <em id="the-main-caption"></em>

            </div>
          <a><i id="slideLeft" class="fa fa-chevron-left"></i></a>
          <div class="slideNumberDots">
            <?php 
              
              $gi = glob("days/" . $_GET['page'] . "/Pics/*");
              $imp_gi = implode(' , ', $gi) ;
              echo "<script>console.log('Files All: ".$imp_gi."')</script>";
              
 
              echo "<script>console.log('Ge GI GUM: ".(count($gi))."*********')</script>";
              for ($x = 1; $x <= (count($gi)); $x++) {
                      $path1 = 'days/'. $_GET['page'] . '/Pics/';
                      $path = ($gi[$x-1]);
                      $path = str_replace($path1, "", $path) ;
                  
                        $cap_path = 'days/'. $_GET['page'] . "/Text/Captions/" . $path . ".txt";
                        $text_cap = "";
                        $text_cap =  $text_cap . file_get_contents($cap_path);
                        $OC_funk = "days/". $_GET['page'] . "/Pics/" . $path;
                      echo '<div style="display:flex;flex-direction:column;"><a onclick="photo_up(`'. $path1 . $path .'` , `'. $text_cap .'` , `'.$x.'` , `'.(count($gi)).'` )" id="slideDot'.$x.'" data-slide="'.$x.'" class="slideDot"></a> <a onclick="delete_photo(`'. $OC_funk .'`, `'. $cap_path .'`)" class="admin_tools" id="gy-pic-X">X</a></div>';


                echo "<script>console.log('Cap: ".$text_cap."')</script>";
                echo "<script>console.log('Path: ".$path."')</script>";
                echo "<script>console.log('X: ".$x."')</script>";
                echo "<script>console.log('    ')</script>";
              }
            ?>
          </div>


            
        </div>
        <div class="admin_tools" id="file_bupload" onsubmit="heu_feedback('pic')" style="display:none;">
            <form action="/fileupload.php" id="snupload" target="feedback_if" method="post" enctype="multipart/form-data">
              <input type="file" id="myFile" name="fileToUpload">
              <input type="text" autocomplete="off" id="myDESC" placeholder="Description" name="text"></input>
              <input type="submit" id="mySUBMIT">
              <div class="loading-div" id="loading-pic"></div>
              <input type="text" style="display:none;" value="<?php echo $_GET['page'] ?>" name="page">
                    <input type="text" style="display:none;" value="" name="DPS_lat" id="DPS_lat">
                    <input type="text" style="display:none;" value="" name="DPS_long" id="DPS_long">
                    <div id="drop_pic_submit">N/A</div>
                <iframe id="feedback_if" name="feedback_if"></iframe>
            </form>
            
        </div>







    
<!-- COMMENTS 5 -->
    
        <div class="comments">
            <div class="comment-box" autocomplete="off">
                
                <form id="theForm" name="theForm" onsubmit="b_check()" action="comment.php?page=<?php echo $_GET['page']; ?>" method="post" target="votar" >
                <div class="top-submits">
                    <script>
                        function b_check() {
                            id = "loading-comment";
                            x = document.getElementById(id);
                            x.style.backgroundImage="url('loading.gif')"; 
                            x.style.backgroundImage="url('loading.gif')"; 
                            console.log("LOADING");
                            setTimeout(function(){
                                x.style.backgroundImage="url('greentick.png')";
                                x.style.backgroundImage="url('greentick.png')";
                                console.log("GREENTICK");
                                document.getElementById('uname').value = "";
                                document.getElementById('comment').value = "";
                                $( "#comments-id" ).load(window.location.href + " #comments-id" );
                                setTimeout(function(){
                                    const scrollingElement = (document.scrollingElement || document.body);
                                    const scrollSmoothToBottom = () => {
                                       $(scrollingElement).animate({
                                          scrollTop: document.body.scrollHeight,
                                       }, 500);
                                    }
                                    scrollSmoothToBottom();
                                    let elements = document.getElementsByClassName('the-comments');
                                    console.log("Type", typeof elements);
                                    console.log("Length", elements.length);
                                    element = elements[elements.length - 1];
                                    element.classList.add("flash");
                                    setTimeout(function(){
                                        element.classList.remove("flash");
                                    }, 1500);
                                }, 1500);

                                
                                setTimeout(function(){
                                    x.style.backgroundImage="url('')";
                                    x.style.backgroundImage="url('')";
                                    
                                }, 2000);
                            }, 1500);
                            testimonial = document.getElementById('uname_2');
                            testimonial.value = document.getElementById('uname').value;
                            testimonial = document.getElementById('comment_2');
                            testimonial.value = document.getElementById('comment').value;
                            
                            

                        }
                    </script>
                    <input class="username" autocomplete="off" placeholder="Username *Optional*" type="text" id="uname" name="uname" ><br>
                    <input class="submit-button"   type="submit" value="Submit"><div class="loading-div" id="loading-comment"></div></input>
                    
                    <input style="display:none;" type="text" name="uname_2" id="uname_2">
                    <input style="display:none;" type="text" name="comment_2" id="comment_2">
                    <input style="display:none;" type="text" name="delete" value="0">
                </div>
                    
                  <input class="comment-text" autocomplete="off" placeholder="Comment" type="text" id="comment" name="comment" >
                    <?php
                    echo '<input style="display:none;" type="text" name="page" value="' .  $_GET['page'] .'" >';
                    ?>
                  
                </form>
                
            <div class="live-comments" >
                
            </div>

               
            </div>
            <div id="horizontal-bar"/>
                </div>
            <div class="text-comments"  id="comments-id">
                <?php 
                $myFile = 'days/' . $_GET['page'] . '/Text/Comments/comments.txt';
                $lines = file($myFile);
                if ( strlen($lines[0]) > 0){
                    $text = explode("<DIVIDER>",$lines[0]);
                    for ($x = 0; $x <= count($text)-2; $x+=2) {
                        $user_name = $text[$x];
                        if ($user_name == "") {
                            $user_name = "Anonymous";
                        } else {
                            $user_name = $text[$x];
                        }
                        $h1_text = '<div class="the-comments"><em class="username-text">'. $user_name  . '</em> 
                    <p class="comment-text">'. $text[$x + 1].'</p>' ;
                        $delete_text = '<form class="admin_tools"  style="display:none;" name="theForm" action="blog.php?page='.$_GET['page'].'" method="post" target="votar">
                        <input class="submit-button" onclick="b_check()" id="delete_comment" type="submit" value="Delete Comment">
                        <input style="display:none;" value="'.$user_name.'" type="text" name="uname_2" id="uname_2">
                        <input style="display:none;" value="'.$text[$x + 1].'" type="text" name="comment_2" id="comment_2">
                        <input style="display:none;" type="text" name="page" value="'.$_GET["page"].'">
                        <input style="display:none;" type="text" name="delete" value="1">
                        
                        
                        
                        </form></div>';
                        echo $h1_text . $delete_text;
                    }
                } else {
                    echo "<h1 id='no-comments'>No Comments.</h1>";
                }
                ?>            
            
            </div>
        </div>






        
<!-- CODING AROUND --END -->
<div id="Coding-around">



    <?php 
    $fi = glob("days/" . $_GET['page'] . "/Pics/*");
      for ($x = 1; $x <= 1; $x++) {
              $path1 = 'days/'. $_GET['page'] . '/Pics/';
              $path = ($fi[$x-1]);
              $path = str_replace($path1, "", $path) ;
          
                $cap_path = 'days/'. $_GET['page'] . "/Text/Captions/" . $path . ".txt";
                $text_cap = "";
                $text_cap =  $text_cap . file_get_contents($cap_path);
                $OC_funk = "days/". $_GET['page'] . "/Pics/" . $path;
              echo '<script>photo_up(`'. $path1 . $path .'` , `'. $text_cap .'` , `'.$x.'` , `'.(count($fi)).'` )</script>';

      }
    ?>







    
        
        <?php
        $URL = "days/". $_GET['page'] . "/admin_prefs.txt";
        $number = file_get_contents($URL);
        $array = explode(",", $number);
        $dif = count($array) / 2;
        for ($x = 0; $x <= (count($array)-1)/2; $x++) {
            if (  (str_contains(strval($array[($x) + $dif]), '0')) or ((strval($array[($x) + $dif])) == "") ) {
                echo '<script>document.getElementById("'. $array[($x)] .'").style.display = "none"</script>';
            }  
        }
        ?>

        <?php
        $cookie_name = "admin";
        if(!isset($_COOKIE[$cookie_name])) {
          echo '<script>
            var divsToHide = document.getElementsByClassName("admin_tools"); 
            for(var i = 0; i < divsToHide.length; i++){
                divsToHide[i].style.visibility = "hidden"; // or
                divsToHide[i].style.display = "none";
            }</script>';
            //Hide Tools

        } else {
            echo '<script>
            document.getElementById("spotify-song").style.display = "flex";
            var divsToHide = document.getElementsByClassName("admin_tools");
            document.getElementById("youseeabadmutha").style.display = "none";
            for(var i = 0; i < divsToHide.length; i++){
                divsToHide[i].style.display = "flex";
            }</script>';
            //Showing Tools
        }
        ?>



<?php
    echo '
    <script>
    console.log(window.getComputedStyle(document.querySelector(" #votar ")).width)
    if (window.getComputedStyle(document.querySelector(" #votar ")).width != "auto"  ) {
        console.log("Votars short");
        document.getElementById("googlemaps").style.display = "none";
        document.getElementById("desc-box").style.display = "none";
        document.getElementById("spotify-song").style.display = "none";
        document.getElementById("gallery").style.display = "none";
        document.getElementById("dropdown").style.display = "none";
    } else {
        console.log("we are clear");
    }


    </script>';
?>

    <?php $myfile = file_get_contents('days/'.$_GET['page'].'/details.txt');
      $dot = (explode(",", $myfile))[3];
    echo "<script>console.log('".$dot."')</script>";
      echo "<script>TT('".($dot+1)."', '".$_GET['page']."')</script>" ;?>

    
</div>

</body>
</html>