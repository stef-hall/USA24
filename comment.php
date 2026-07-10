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
        setcookie($cookie_name, $cookie_value, time() + (60*20), "/"); // In Seconds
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