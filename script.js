






months_len = {
    "January": [31,1],
    "February": [28,2],
    "March": [31,3],
    "April": [30,4],
    "May": [31,5],
    "June": [30,6],
    "July": [31,7],
    "August": [31,8],
    "September": [30,9],
    "October": [31,10],
    "November": [30,11],
    "December": [31,12]
}

months = {
        1: "January",
        2: "February",
        3: "March",
        4: "April",
        5: "May",
        6: "June",
        7: "July",
        8: "August",
        9: "September",
        10: "October",
        11: "November",
        12: "December"
    }

function GoBack(page) {
    day = page;
    day = day.slice(0,2);
    if (day == '01') {
        themonth = months[(months_len[page.slice(2,page.length-2)][1])-1];
        day = months_len[themonth][0] + themonth + page.slice(page.length - 2,page.length);
        console.log(day);

        
    } else {
        day = parseInt(day);
        if (day <= 10) {
            day = parseInt(day) - 1;
            day = '0' + String(day);
        } else {
            day = parseInt(day) - 1;
        }
        day = day + page.slice(2,page.length);
    }
    URL = String(window.location);
    URL = URL.split("page=");
    NEW_RL = URL[0] + "page=" + day;
    window.location.href = NEW_RL;
}

function PagetoTitle(page) {
    document.getElementById("thtitle").textContent="newtext";
}



function GoForward(page) {
    day = page;
    day = day.slice(0,2);
    if (day == months_len[page.slice(2,page.length-2)][0]) {
        day = '01' + months[(months_len[page.slice(2,page.length-2)][1])+1] + page.slice(page.length - 2,page.length);
        console.log(day);


    } else {
        if (day <= 8) {
            day = parseInt(day) + 1;
            day = '0' + String(day);
        } else {
            day = parseInt(day) + 1;
        }
        day = day + page.slice(2,page.length);
    }
    URL = String(window.location);
    URL = URL.split("page=");
    NEW_RL = URL[0] + "page=" + day;
    window.location.href = NEW_RL;
    
}



function photo_up(path, text_cap,ided,max) {

        for (let i = 0; i < max; i++) {
            btn = document.getElementById("slidePic"+(parseInt(i)+1));
            btn.style.display = "none";
        }
        btn = document.getElementById("slidePic"+(parseInt(ided)));
        btn.style.display = "block";
        if (text_cap.length > 0) {
        btn = document.getElementById("the-main-caption");
        btn.textContent = text_cap;
        } else {
            btn = document.getElementById("the-main-caption");
            btn.textContent = "";
        }
        

  }

function getDistanceFromLatLonInKm(lat1,lon1,lat2,lon2) {
  var R = 6371; // Radius of the earth in km
  lat1 = parseFloat(lat1)
  lon1 = parseFloat(lon1)
  lat2 = parseFloat(lat2)
  lon2 = parseFloat(lon2)
  var dLat = deg2rad(lat2-lat1);  // deg2rad below
  var dLon = deg2rad(lon2-lon1); 
  var a = 
    Math.sin(dLat/2) * Math.sin(dLat/2) +
    Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * 
    Math.sin(dLon/2) * Math.sin(dLon/2)
    ; 
  var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)); 
  var d = R * c; // Distance in km
  return d;
}

function deg2rad(deg) {
  return deg * (Math.PI/180)
}

function COORD2distance(coords) {
  COORDS = coords.replaceAll("0 ", '')
  COORDS = COORDS.split(',');
  COORDS.pop(); // This is gonna shit out if there isnt that 0 at the endd. if theres a random error its this
  var TOTAL_DISTANCE = 0;
  for (let i = 0; i < ( (COORDS.length)-2 ); i+=2) {
    TOTAL_DISTANCE  += (getDistanceFromLatLonInKm(COORDS[i+1], COORDS[i], COORDS[i+3], COORDS[i+2]));
  }
  console.log("Distance Calculated: ", TOTAL_DISTANCE , " Km");
  return TOTAL_DISTANCE

}

function GetDisNow(page) {
    if (page.length > 40) {
        kml_coords = page.split('<coordinates>');
        kml_coords = (kml_coords[1].split('</coordinates>'))[0];
        console.log(COORD2distance(kml_coords))
        distance = COORD2distance(kml_coords)
        btn = document.getElementById("distance");
        btn.textContent = distance.toFixed(2) + "Km";
    } else {
        console.log("Aint no KML data - from .js")
    }
    
    
}

function Activate_Admin() {
    console.log("Admin Logged In.")  
}

function Clear(id) {
    document.getElementById(id).value = "";
}

function start_toggle_update(page) {
    file = "days/" + page + "/admin_prefs.txt";
    var rawFile = new XMLHttpRequest();
      rawFile.open("GET", file, false);
      rawFile.onreadystatechange = function () {
        if(rawFile.readyState === 4)  {
          if(rawFile.status === 200 || rawFile.status == 0) {
            var allText = rawFile.responseText;
              console.log(allText);
              values = allText.split(',');
              console.log(values);


              
           }
        }
      }
      rawFile.send(null);  
}

function in_text_toggle(id,page,state){
    file = "days/" + page + "/admin_prefs.txt";
    var rawFile = new XMLHttpRequest();
      rawFile.open("GET", file, false);
      rawFile.onreadystatechange = function () {
        if(rawFile.readyState === 4)  {
          if(rawFile.status === 200 || rawFile.status == 0) {
            var allText = rawFile.responseText;
              console.log(allText);
              values = allText.split(',');
              console.log(values);
           }
        }
      }
      rawFile.send(null);    
}

function toggle_update(id,page) {
    document.getElementById("sticky_tools").submit();
    console.log("Sent Form");
}


function delete_photo(picP, txtP) 
{    x = document.getElementById("loading-pic");
     x.style.backgroundImage="url('loading.gif')"; 
     x.style.backgroundImage="url('loading.gif')"; 
    setTimeout(function(){
        x.style.backgroundImage="url('greentick.png')";
        x.style.backgroundImage="url('greentick.png')";
        console.log("GREENTICK");
        if(true){$.ajax({
            type: "POST", url: 'admin_update.php',data: {'text' : "DELETE", 'page' : picP, 'file': txtP },
            success: function (response) {}, error: function () {}});}
        
        setTimeout(function(){
            x.style.backgroundImage="url('')"; 

        }, 2000);
    }, 1000);
}


function toggle_TD() {
    if ( document.getElementById("TD").style.display == "none") {
        document.getElementById("TD").style.display = "flex";
    } else {
        document.getElementById("TD").style.display = "none";
    }

}


function today_blog_button() {
    file = "global/latest_ping.txt";
    var rawFile = new XMLHttpRequest();
      rawFile.open("GET", file, false);
      rawFile.onreadystatechange = function () {
        if(rawFile.readyState === 4)  {
          if(rawFile.status === 200 || rawFile.status == 0) {
            var allText = rawFile.responseText;
            console.log(allText);
            day = (allText.split(" , "))[1];
            url = window.location.href;
            url = (url.split("/"))[2];
            window.location = "https://" + url + "/blog.php?page=" + day;
           }
        }
      }
      rawFile.send(null);
}

function TT(id,page) {
    $("#toggle-button1").removeClass("active");
    $("#toggle-button2").removeClass("active");
    $("#toggle-button3").removeClass("active");
    x = "#toggle-button" + id;
    $(x).addClass("active");
    if(true)
        {
            $.ajax({
                type: "POST",
              url: '/blog.php',
              data: {'text' : (id-1), 'page' : page, 'delete' : "details"},
              success: function (response) {},
              error: function () {}
            });
        }
    
}

function sleep(milliseconds) {
  var start = new Date().getTime();
  for (var i = 0; i < 1e7; i++) {
    if ((new Date().getTime() - start) > milliseconds){
      break;
    }
  }
}

function heu_feedback(id) {
    id = "loading-" + id
    x = document.getElementById(id);
    x.style.backgroundImage="url('loading.gif')"; 
    x.style.backgroundImage="url('loading.gif')"; 
    console.log("LOADING");
    setTimeout(function(){
        x.style.backgroundImage="url('greentick.png')";
        x.style.backgroundImage="url('greentick.png')";
        console.log("GREENTICK");
        if (id == "loading-pic") {
            document.getElementById("snupload").reset();
        }
        if (id == "loading-song") {
            $( "#spotify-song" ).load(window.location.href + " #spotify-song" );
            setTimeout(function(){
                document.getElementById("admin-spotify").style.display = "block";

            }, 2000);
            
        }
        setTimeout(function(){
            x.style.backgroundImage="url('')"; 
            
        }, 2000);
    }, 2000);

    
}

const scrollingElement = (document.scrollingElement || document.body);
const scrollSmoothToBottom = () => {
   $(scrollingElement).animate({
      scrollTop: document.body.scrollHeight,
   }, 500);
}

document.addEventListener("DOMContentLoaded", function() {
  var lazyloadImages = document.querySelectorAll("img.lazy");    
  var lazyloadThrottleTimeout;

  function lazyload () {
    if(lazyloadThrottleTimeout) {
      clearTimeout(lazyloadThrottleTimeout);
    }    

    lazyloadThrottleTimeout = setTimeout(function() {
        var scrollTop = window.pageYOffset;
        lazyloadImages.forEach(function(img) {
            if(img.offsetTop < (window.innerHeight + scrollTop)) {
              img.src = img.dataset.src;
              img.classList.remove('lazy');
            }
        });
        if(lazyloadImages.length == 0) { 
          document.removeEventListener("scroll", lazyload);
          window.removeEventListener("resize", lazyload);
          window.removeEventListener("orientationChange", lazyload);
        }
    }, 20);
  }

  document.addEventListener("scroll", lazyload);
  window.addEventListener("resize", lazyload);
  window.addEventListener("orientationChange", lazyload);
});