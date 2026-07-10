<?php

$text = "";
$page = htmlspecialchars($_POST['page']);
$text = ($_POST['text']);

if ($text == "delex") {
  $myfile = fopen("days/".$page."/KML/extra.txt", "w+");
  fwrite($myfile, "");
  $myfile = fopen("days/".$page."/KML/ut4.kml", "w+");
  fwrite($myfile, "");

  die("DelEx");
  
}

$DPS_lat = htmlspecialchars($_POST['DPS_lat']);
$DPS_long = htmlspecialchars($_POST['DPS_long']);

$target_dir = "days/". $page ."/Pics/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);




if (strlen($DPS_lat) > 0) {
  echo $DPS_lat ." | ". $DPS_long. " || ".$text ;
}

$fuckhaha = '"Gabarito"';
echo "<h1 style='color:#8d8d8d;font-size:calc(12px + 7vh);font-family: ".$fuckhaha.", sans-serif;font-weight: 600;'>";




echo $target_file;
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));



// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else {
    echo "File is not an image.";
    $uploadOk = 0;
  }
}

// Check if file already exists
if (file_exists($target_file)) {
  echo "Sorry, file already exists.";
  $uploadOk = 0;
}

// Check file size
if ($_FILES["fileToUpload"]["size"] > 50000000) {
  echo "Sorry, your file is too large.";
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
  $uploadOk = 1;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {




  
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    echo "The file ". htmlspecialchars( basename( $_FILES["fileToUpload"]["name"])). " has been uploaded.";
    echo "<script>console.log('lets go bro')</script>";
    $myfile = fopen("days/".$page."/Text/Captions/".basename($_FILES["fileToUpload"]["name"]).".txt", "w");
    fwrite($myfile, $text);
    fclose($myfile);

    if (strlen($DPS_lat) > 0) {
      if (strlen($DPS_long) > 0) {
        echo "\n\n\n\nLATITUDE AND LONGTITUDE DETECTED. PLACING MARKER.\n\n\n";
        $url = "https://".$_SERVER['HTTP_HOST']."/";
        $tar_dir = $url . $target_file;
        
        $text = '<Placemark>
	  <name></name>
	  <description ><![CDATA[<img name="zoomspective_x1"  style="border-radius:8px;background-color:black;margin:0px;" src="'.$tar_dir.'" height="200" width="auto" /><br><br>]]></description>
	  <styleUrl>#icon-1899-0288D1</styleUrl>
	  <ExtendedData>
		<Data name="gx_media_links">
		  <value><![CDATA['.$tar_dir.']]></value>
		</Data>
	  </ExtendedData>
	  <Point><coordinates>
		  '.$DPS_long.','.$DPS_lat.',0
		</coordinates></Point></Placemark>';
        
        $icon_set_check = file_get_contents("days/".$page."/KML/extra.txt");
        if ( str_contains($icon_set_check, "https://cdn-icons-png.freepik.com/512/3687/3687416.png") ){
          //nothing already has the header
        } else {
          $text = '<name>Untitled</name><Style id="icon-1899-0288D1-normal"><IconStyle><color>ffd18802</color><scale>1</scale><Icon><href>https://cdn-icons-png.freepik.com/512/3687/3687416.png</href> </Icon><hotSpot x="32" xunits="pixels" y="64" yunits="insetPixels"/></IconStyle><LabelStyle><scale>0</scale></LabelStyle></Style>
<StyleMap id="icon-1899-0288D1"><Pair><key>normal</key><styleUrl>#icon-1899-0288D1-normal</styleUrl> </Pair><Pair><key>highlight</key><styleUrl>#icon-1899-0288D1-highlight</styleUrl></Pair></StyleMap>' . $text;
        }
        $myfile = fopen("days/".$page."/KML/extra.txt", "a+");
        fwrite($myfile, $text);


        
      }
    }
    
  } else {
    echo "Sorry, there was an error uploading your file.".$uploadOk;
  }
}
echo "</h1>";
?>