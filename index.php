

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    <title>Home Page</title>
</head>
<body>
    <div class="nav">
        <a id="home-button" href="index.php"   ><img src="home.png"/><p>Home</p></a>
        <a id="blog-button" onclick="today_blog_button()"  ><img src="blog.png"/><p>Blog</p></a>
        <a id="tracker-button" href="tracker.php" ><img src="map.png"/><p>Tracker</p></a>
        <a id="photos-button" href="gallery.php"  ><img src="gallery.png"/><p>Gallery</p></a>
    </div>


    <div class="lady_liberty">
        <picture>
              <source media="(min-width:700px)" srcSet="lady_liberty.webp">
              <img src="lady_liberty_2.webp" onload="this.style.opacity=1">
          </picture>
        <div class="overlay-text"><div class="bold-overlay">USA '24</div></div>
    </div>

    

    <div class="index-card">
    <div class="dark-card">
        <h1>The Why:</h1>
        <div class="horz-bar"></div>
         <p>After visiting the biggest city in the world, and exploring the rest of what Japan has to offer. My hunger for adventure, and appreciation for other countries only grew, and grew. For this now aching starvation, what greater country to quench my taste, than the capital of the world. America.<br><br>With it's culture and effect continually being exported in everything ranging from; clothes, music, the internet your viewing this on, and basically every else that's within arms reach of you right now. This, combined with being a man who likes to understand how something works or it's history before simply using it.. The temptation to figure out America by myself was an obvious one.<br><br>With it's rich history, culture, and vastly wide variation of people. I plan to set off on a voyage in an attempt to try and piece together, and leave my mark on, what lays beyond the great pacific.    <p>
    </div>
    </div>

    <div class="index-card">
    <div class="dark-card">
        <h1>A little About The Trip And Website:</h1>
        <div class="horz-bar"></div>
        <p>I have 90 days allowed within the country, of which I leave on the 89th. This ranges from the 20th of June - 17th September.<br><br>After this, I may return back home if I am broke by the end of it. Or, if I am not. I may head to europe to do a WOOFing experience.<br><br>This website stemmed from the idea of wanting something to document my travels, and the idea of wanting to share it with the family. However, I didn't find anything I deemed suitable for my needs. This combined with the crushing boredom of working at a retail store 40 hours a week. led me to - in just 19 days - pour my heart out into the writing of this website.<br><br>On every blog page, there is a tracker of my movements for that given day, updated from my current location of my phone every 10 minutes. As well as this, the "tracker" page features my entire movements of the trip, with the blue being the past, and the red being the current day.<br><br>Every aspect of every page, blog and otherwise, can be adjusted via an app I made on my phone, at any given time during the day. So expect photos to appear semi sporadically. I will also hopefully complete the descriptions and photos of the blog of my current day, some time around ~5pm New Zealand time. However cut me some slack if I'm crossing timezones.<br><br><strong style="color:#eaeaea;">This website is also totally designed to be accessed on a phone.</strong><br><br>Please keep in mind the timezone differences, as I will likley be a day behind most of you. To counteract this - Clicking the "blog" button automatically takes to the current day *I AM IN*.<br><br>I left no stone unturned in this project, and I tried to put in as many features as I thought the family would deem valuable, given my first time writing in; Java, CSS, HTML, and PHP. If any of those things mean anything to you guys.<br><br><br>Please keep me posted if you find any bugs or have any suggestions. Unless of course they are spelling or grammar mistakes. Dad, you can keep those too yourself.  </p>
       
    </div>
    </div>

        
    <div class="index-card" style="padding-bottom:8vh;">
    <div class="dark-card">
        <h1>Day By Day:</h1>
        <div class="horz-bar"></div>
        <table>
          <tr>
            <th>Day:</th>
            <th>Notes:</th>
          </tr>

            <?php
                $total_text = file_get_contents("global/daybyday.txt");
                $array = explode(",", $total_text);
                for ($i=0; $i<count($array)-1 ;$i+=2){
                    $day_title = strval($array[$i]);
                    $day_title = ltrim($day_title, " ");
                    $day_title = ltrim($day_title, "\n");
                    $day = substr($day_title, 0, 2);
                    $day_1 = substr($day, 0, 1);
                    if ($day_1 == "0") {
                        $day_1 = "";
                    }
                    $day_2 = substr($day, 1, 2);
                    if ($day_2 == "1"){
                        $day_2 = $day_2 . "st";
                    } else if ($day_2 == "2") {
                        $day_2 = $day_2 . "nd";
                    } else if ($day_2 == "3") {
                        $day_2 = $day_2 . "rd";
                    } else {
                        $day_2 = $day_2 . "th";
                    }
                    $day = $day_1 . $day_2;
                    $month = substr($day_title, 2, strlen($day_title)-4  );
                    $year = 24;
                    $day_title = $day . " " . $month . " '" . $year;
                    
                    echo "<tr>
            <td>".$day_title."</td>
            <td class='tiddle'>".$array[$i+1]."</td>
          </tr>"  ;
                }
            
            
            ?>
          
          
        </table>
    </div>
    </div>


        
</body>
</html>