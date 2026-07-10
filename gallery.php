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
    <title>Gallery</title>
</head>

<body id="body">
    <div class="nav">
        <a id="home-button" href="index.php"   ><img src="home.png"/><p>Home</p></a>
        <a id="blog-button" onclick="today_blog_button()"><img src="blog.png"/><p>Blog</p></a>
        <a id="tracker-button" href="tracker.php" ><img src="map.png"/><p>Tracker</p></a>
        <a id="photos-button" href="gallery.php"  ><img src="gallery.png"/><p>Gallery</p></a>
    </div>



<div class="whole-gallery">
    <p id="NOPHOTOS">No Photos Just Yet :)</p>
    <?php
        $array = glob('days/*', GLOB_ONLYDIR);
        echo '<script>console.log("'.count($array).'")</script>';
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
        for ($i=0; $i<count($array); $i++) {
            echo '<div class="gcard" id="'.$array[$i].'">';
            $day_titleex = (explode("days/", $array[$i]))[1];
            $day_title = substr($day_titleex, 0, 2);
            $day_title_1 = substr($day_title, 0, 1);
            $day_title_2 = substr($day_title, 1, 2);
            if ($day_title_1 == "0") {
                $day_title_1 = "";
            }
            if ($day_title_2 == "1") {
                $day_title_2 = "1st";
            } else if ($day_title_2 == "2") {
                $day_title_2 = "2nd";
            } else if  ($day_title_2 == "3") {
                $day_title_2 = "3rd";
            } else {
                $day_title_2 = $day_title_2 . "th";
            }
            $month_title = substr($day_titleex, 2, strlen($day_titleex)-4  );
            $year_title = substr($day_titleex, strlen($day_titleex)-2, strlen($day_titleex));
            $day_title = $day_title_1 . $day_title_2 . " " . $month_title . " '" . $year_title;

            $day_type = file_get_contents($array[$i] . "/details.txt");
            $day_type = (explode(",", $day_type))[3];
            if ($day_type == 1) {
                echo '<h1 style="background-image: url('."'exploring_banner.jpeg'".');" id="'.$array[$i].'-text">'.$day_title.'</h1>';
            } else if ($day_type == 2) {
                echo '<h1 style="background-image: url('."'travelling_banner.png'".');" id="'.$array[$i].'-text">'.$day_title.'</h1>';
            } else {
                echo '<h1 id="'.$array[$i].'-text">'.$day_title.'</h1>';
            }
            
            echo '<div class="imgcards">';
            $temp = $array[$i];

            $temp2 = $temp . "/Pics/*";
            $temp_array = glob($temp2);
            if (count($temp_array) == 0) {
                echo '<script>document.getElementById("'.$array[$i].'").style.display = "none";</script>';
            } else {
                echo '<script>document.getElementById("NOPHOTOS").style.display = "none";</script>';
            }
            for ($b=0; $b<count($temp_array); $b++) {
                $src = $temp_array[$b];
                $desc = (explode("/Pics/", $src));
                $desc = file_get_contents( $desc[0] . "/Text/Captions/" . $desc[1] . ".txt");
                    
                echo '<div class="imcard">
                    <img src="'.$src.'">
                    <p>'.$desc.'</p>
                </div>';
            }
            echo '</div>';
            echo '</div>';
        }

    
    ?>
</div>
    
    
</body>
</html>