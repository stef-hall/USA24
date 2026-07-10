const fs = require("fs");
const path = require("path");

const root = path.resolve(__dirname, "..");
const docs = path.join(root, "docs");
const backend = path.join(root, "backend");

const monthOrder = {
  January: 1,
  February: 2,
  March: 3,
  April: 4,
  May: 5,
  June: 6,
  July: 7,
  August: 8,
  September: 9,
  October: 10,
  November: 11,
  December: 12,
};

const rootAssetExtensions = new Set([
  ".css",
  ".js",
  ".png",
  ".jpg",
  ".jpeg",
  ".webp",
  ".gif",
  ".ico",
]);

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function removeDir(dir) {
  if (fs.existsSync(dir)) {
    fs.rmSync(dir, { recursive: true, force: true });
  }
}

function copyDir(src, dest, shouldSkip = () => false) {
  if (!fs.existsSync(src) || shouldSkip(src)) return;
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    ensureDir(dest);
    for (const entry of fs.readdirSync(src)) {
      copyDir(path.join(src, entry), path.join(dest, entry), shouldSkip);
    }
    return;
  }
  ensureDir(path.dirname(dest));
  fs.copyFileSync(src, dest);
}

function readText(file, fallback = "") {
  try {
    return fs.readFileSync(path.join(root, file), "utf8");
  } catch {
    return fallback;
  }
}

function writeText(file, content) {
  ensureDir(path.dirname(file));
  fs.writeFileSync(file, content, "utf8");
}

function escapeHtml(value) {
  return String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;");
}

function escapeAttr(value) {
  return escapeHtml(value).replaceAll("'", "&#39;");
}

function escapeJs(value) {
  return String(value)
    .replaceAll("\\", "\\\\")
    .replaceAll("`", "\\`")
    .replaceAll("${", "\\${")
    .replaceAll("</script", "<\\/script");
}

function dayParts(day) {
  const match = day.match(/^(\d{2})([A-Za-z]+)(\d{2})$/);
  if (!match) return null;
  return { dayNum: Number(match[1]), month: match[2], year: Number(`20${match[3]}`) };
}

function ordinal(num) {
  if (num % 100 >= 11 && num % 100 <= 13) return `${num}th`;
  if (num % 10 === 1) return `${num}st`;
  if (num % 10 === 2) return `${num}nd`;
  if (num % 10 === 3) return `${num}rd`;
  return `${num}th`;
}

function dayTitle(day) {
  const parts = dayParts(day);
  if (!parts) return day;
  return `${ordinal(parts.dayNum)} ${parts.month} '${String(parts.year).slice(2)}`;
}

function sortDays(days) {
  return days.sort((a, b) => {
    const aa = dayParts(a);
    const bb = dayParts(b);
    if (!aa || !bb) return a.localeCompare(b);
    return (
      aa.year - bb.year ||
      monthOrder[aa.month] - monthOrder[bb.month] ||
      aa.dayNum - bb.dayNum
    );
  });
}

function getDays() {
  return sortDays(
    fs
      .readdirSync(path.join(root, "days"), { withFileTypes: true })
      .filter((entry) => entry.isDirectory())
      .map((entry) => entry.name)
  );
}

function getLatestDay(days) {
  const ping = readText("global/latest_ping.txt");
  const day = ping.split(" , ")[1];
  return days.includes(day) ? day : days.at(-1);
}

function getDayType(day) {
  const details = readText(`days/${day}/details.txt`, "id,pagetype,1,0");
  return details.split(",")[3] || "0";
}

function isEnabled(day, id) {
  const prefs = readText(`days/${day}/admin_prefs.txt`, "");
  const parts = prefs.split(",");
  const index = parts.indexOf(id);
  if (index === -1) return true;
  const offset = parts.length / 2;
  return parts[index + offset] !== "0";
}

function imageFiles(day) {
  const dir = path.join(root, "days", day, "Pics");
  if (!fs.existsSync(dir)) return [];
  return fs
    .readdirSync(dir)
    .filter((file) => !fs.statSync(path.join(dir, file)).isDirectory())
    .sort((a, b) => a.localeCompare(b));
}

function caption(day, file) {
  return readText(`days/${day}/Text/Captions/${file}.txt`).trim();
}

function nav(active, latestDay, prefix = "") {
  const items = [
    ["home", "index.html", "home.png", "Home"],
    ["blog", `blog/${latestDay}.html`, "blog.png", "Blog"],
    ["tracker", "tracker.html", "map.png", "Tracker"],
    ["photos", "gallery.html", "gallery.png", "Gallery"],
  ];
  return `<div class="nav">
${items
  .map(([key, href, icon, text]) => {
    const activeAttr = active === key ? ' class="active-nav"' : "";
    return `        <a id="${key}-button"${activeAttr} href="${prefix}${href}"><img src="${prefix}${icon}"/><p>${text}</p></a>`;
  })
  .join("\n")}
    </div>`;
}

function head(title, prefix = "") {
  return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="${prefix}styles.css">
    <script src="${prefix}script.js"></script>
    <link rel="icon" href="${prefix}icon.png" type="image/icon type">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&display=swap" rel="stylesheet">
    <title>${escapeHtml(title)}</title>
</head>`;
}

function renderHome(days, latestDay) {
  const entries = readText("global/daybyday.txt")
    .split(",")
    .map((item) => item.trim());
  const rows = [];
  for (let i = 0; i < entries.length - 1; i += 2) {
    const day = entries[i];
    if (!day) continue;
    rows.push(`<tr>
            <td><a href="blog/${day}.html">${dayTitle(day)}</a></td>
            <td class="tiddle">${escapeHtml(entries[i + 1])}</td>
          </tr>`);
  }

  return `${head("Home Page")}
<body>
    ${nav("home", latestDay)}

    <div class="lady_liberty">
        <picture>
              <source media="(min-width:700px)" srcset="lady_liberty.webp">
              <img src="lady_liberty_2.webp" onload="this.style.opacity=1">
          </picture>
        <div class="overlay-text"><div class="bold-overlay">USA '24</div></div>
    </div>

    <div class="index-card">
    <div class="dark-card">
        <h1>The Why:</h1>
        <div class="horz-bar"></div>
         <p>After visiting the biggest city in the world, and exploring the rest of what Japan has to offer. My hunger for adventure, and appreciation for other countries only grew, and grew. For this now aching starvation, what greater country to quench my taste, than the capital of the world. America.<br><br>With it's culture and effect continually being exported in everything ranging from; clothes, music, the internet your viewing this on, and basically every else that's within arms reach of you right now. This, combined with being a man who likes to understand how something works or it's history before simply using it.. The temptation to figure out America by myself was an obvious one.<br><br>With it's rich history, culture, and vastly wide variation of people. I plan to set off on a voyage in an attempt to try and piece together, and leave my mark on, what lays beyond the great pacific.</p>
    </div>
    </div>

    <div class="index-card">
    <div class="dark-card">
        <h1>A little About The Trip And Website:</h1>
        <div class="horz-bar"></div>
        <p>I have 90 days allowed within the country, of which I leave on the 89th. This ranges from the 20th of June - 17th September.<br><br>After this, I may return back home if I am broke by the end of it. Or, if I am not. I may head to europe to do a WOOFing experience.<br><br>This website stemmed from the idea of wanting something to document my travels, and the idea of wanting to share it with the family. However, I didn't find anything I deemed suitable for my needs. This combined with the crushing boredom of working at a retail store 40 hours a week. led me to - in just 19 days - pour my heart out into the writing of this website.<br><br>On every blog page, there is a tracker of my movements for that given day, updated from my current location of my phone every 10 minutes. As well as this, the "tracker" page features my entire movements of the trip, with the blue being the past, and the red being the current day.<br><br>Every aspect of every page, blog and otherwise, can be adjusted via an app I made on my phone, at any given time during the day. So expect photos to appear semi sporadically. I will also hopefully complete the descriptions and photos of the blog of my current day, some time around ~5pm New Zealand time. However cut me some slack if I'm crossing timezones.<br><br><strong style="color:#eaeaea;">This website is also totally designed to be accessed on a phone.</strong><br><br>Please keep in mind the timezone differences, as I will likley be a day behind most of you. To counteract this - Clicking the "blog" button automatically takes to the current day *I AM IN*.<br><br>I left no stone unturned in this project, and I tried to put in as many features as I thought the family would deem valuable, given my first time writing in; Java, CSS, HTML, and PHP. If any of those things mean anything to you guys.<br><br><br>Please keep me posted if you find any bugs or have any suggestions. Unless of course they are spelling or grammar mistakes. Dad, you can keep those too yourself.</p>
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
          ${rows.join("\n          ")}
        </table>
    </div>
    </div>
</body>
</html>
`;
}

function renderHero(day) {
  const type = getDayType(day);
  if (type === "1") {
    return `<picture><source media="(min-width:700px)" srcset="../exploring_3.webp"><img src="../exploring_2.webp" onload="this.style.opacity=1"></picture><div class="overlay-text">Type of Day: <div class="bold-overlay">Exploring</div></div>`;
  }
  if (type === "2") {
    const text = day === "02September24" ? "Birthday :)" : "Travelling";
    const desktop = day === "02September24" ? "../travelling_bday.webp" : "../travelling_1.webp";
    return `<picture><source media="(min-width:700px)" srcset="${desktop}"><img src="../travelling_2.webp" onload="this.style.opacity=1"></picture><div class="overlay-text">Type of Day: <div class="bold-overlay">${text}</div></div>`;
  }
  if (type === "0") {
    return `<picture><source media="(min-width:700px)" srcset="../not_walked_1.webp"><img src="../not_walked_1.webp" onload="this.style.opacity=1"></picture><div class="overlay-text">Haven't Walked This Path Just yet.</div>`;
  }
  return `<img src="../notfound_1.jpeg" class="image1" onload="this.style.opacity=1"><img src="../notfound_2.jpg" class="image2" onload="this.style.opacity=1"><div class="overlay-text">Keep a ridin cowboy...<div class="bold-overlay">No Data</div></div>`;
}

function renderMap(day) {
  if (!isEnabled(day, "googlemaps")) return "";
  const kmlPath = `days/${day}/KML/ut4.kml`;
  const kml = readText(kmlPath);
  if (!kml) return `<div class="googlemaps" id="googlemaps"><div id="no-map"><h1>This Path Has Not Been Walked Yet...</h1></div></div>`;
  return `<div class="googlemaps" id="googlemaps">
        <div id="map"></div>
        <div id="capture"></div>
        <script>
          var r = ${kml.length};
          var src = new URL("../${kmlPath}?dummy=" + r, window.location.href).href;
          function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {center: new google.maps.LatLng(0, 0), zoom: 1.2, mapTypeId: "satellite", gestureHandling: "greedy"});
            var kmlLayer = new google.maps.KmlLayer(src, {preserveViewport: false, map: map});
            kmlLayer.addListener("click", function(event) {
              document.getElementById("capture").innerHTML = event.featureData.infoWindowHtml;
            });
          }
        </script>
        <script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDhUSS2wtUxN2lk8LuIAjSFVY9LRkQxGP8&callback=initMap"></script>
    </div>
    <div class="" style="display:flex;flex-direction:column;">
      <div class="dropdown" id="dropdown">
        <button class="dropbtn">Stats...</button>
        <div class="dropdown-content">
          <em>Distance Covered:</em>
          <h1 id="distance">N/A</h1>
          <script>GetDisNow(\`${escapeJs(kml)}\`)</script>
        </div>
      </div>
    </div>`;
}

function renderSong(day) {
  if (!isEnabled(day, "spotify-song")) return "";
  const song = readText(`days/${day}/Text/song.txt`).trim();
  const match = song.match(/\/track\/([^?]+)/);
  if (!match) return "";
  return `<div class="spotify-song" id="spotify-song">
        <div class="sony-monkey"><img data-src="../monkey_bg.webp" class="lazy"></div>
        <h1 id="SOTD">Song Of The Day</h1>
        <iframe id="THESONG" style="border-radius:12px" src="https://open.spotify.com/embed/track/${escapeAttr(match[1])}?utm_source=generator" width="100%" height="100%" frameborder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
    </div>`;
}

function renderGallery(day) {
  if (!isEnabled(day, "gallery")) return "";
  const files = imageFiles(day);
  const slides = files
    .map((file, index) => `<img id="slidePic${index + 1}" class="carowheel" src="../days/${day}/Pics/${escapeAttr(file)}">`)
    .join("\n                ");
  const dots = files
    .map((file, index) => {
      const cap = caption(day, file);
      return `<div style="display:flex;flex-direction:column;"><a onclick="photo_up(\`../days/${day}/Pics/${escapeJs(file)}\`, \`${escapeJs(cap)}\`, \`${index + 1}\`, \`${files.length}\`)" id="slideDot${index + 1}" data-slide="${index + 1}" class="slideDot"></a></div>`;
    })
    .join("\n              ");
  const init = files.length
    ? `<script>photo_up(\`../days/${day}/Pics/${escapeJs(files[0])}\`, \`${escapeJs(caption(day, files[0]))}\`, \`1\`, \`${files.length}\`)</script>`
    : `<em id="NPY">No Photos Yet.</em>`;
  return `<div class="gallery" id="gallery">
          <a><i id="slideRight" class="fa fa-chevron-right"></i></a>
          <div class="main-photo" id="main-photoid">
                ${slides || init}
                <em id="the-main-caption"></em>
                ${files.length ? init : ""}
          </div>
          <a><i id="slideLeft" class="fa fa-chevron-left"></i></a>
          <div class="slideNumberDots">
              ${dots}
          </div>
        </div>`;
}

function renderComments(day) {
  const raw = readText(`days/${day}/Text/Comments/comments.txt`);
  const parts = raw.split("<DIVIDER>");
  const comments = [];
  for (let i = 0; i < parts.length - 1; i += 2) {
    const name = parts[i] ? parts[i] : "Anonymous";
    const text = parts[i + 1];
    if (!text) continue;
    comments.push(`<div class="the-comments"><em class="username-text">${escapeHtml(name)}</em><p class="comment-text">${escapeHtml(text)}</p></div>`);
  }
  return `<div class="comments">
            <div class="comment-box" autocomplete="off">
              <form id="theForm" name="theForm" onsubmit="return false;">
                <div class="top-submits">
                  <input class="username" autocomplete="off" placeholder="Username *Optional*" type="text" id="uname" name="uname" disabled><br>
                  <input class="submit-button" type="submit" value="Static Demo" disabled><div class="loading-div" id="loading-comment"></div>
                </div>
                <input class="comment-text" autocomplete="off" placeholder="Comments are read-only on the static GitHub Pages demo" type="text" id="comment" name="comment" disabled>
              </form>
            </div>
            <div id="horizontal-bar"></div>
            <div class="text-comments" id="comments-id">
                ${comments.length ? comments.join("\n                ") : "<h1 id='no-comments'>No Comments.</h1>"}
            </div>
        </div>`;
}

function renderBlog(day, days, latestDay) {
  const index = days.indexOf(day);
  const prev = days[index - 1] || day;
  const next = days[index + 1] || day;
  const desc = readText(`days/${day}/Text/desc.txt`).trim() || "<em>No Description Just Yet</em>.";
  const showDesc = isEnabled(day, "desc-box");
  const emergency =
    day === "15July24"
      ? `<div style="margin-bottom:5vh;height:20vh;width:100%;background-color:red;display:flex;flex-direction:column;text-align:center;"><h1 style="margin:auto;"><i style="color:#14104d;">[The Website Will Automatically Direct to This Page.]</i><br><br>I Will Keep Updates on the Page of Whatever <strong style="font-weight:800;">*CURRENT DAY I AM IN*.</strong></h1><p>Remeber. My Accurate and Current day for my timezone, can be found on the <a href="../tracker.html">tracker page next to "Local Day"</a><br></p></div>`
      : "";
  const confetti = day === "22July24" ? Array.from({ length: 40 }, () => `<div class="confetti"></div>`).join("\n") : "";
  return `${head(`Blog - ${dayTitle(day)}`, "../")}
<body id="body">
    <iframe name="votar" id="votar" style="display:none;"></iframe>
    ${nav("blog", latestDay, "../")}

    <div class="banner">
        <a class="arrow left" href="${prev}.html">&lt;</a>
        <p id="thtitle">${dayTitle(day)}</p>
        <a class="arrow right" href="${next}.html">&gt;</a>
    </div>

    ${day === "22July24" ? `<div class="container">` : ""}
    <div class="image-container">
        ${renderHero(day)}
    </div>

    ${emergency}
    ${confetti}
    ${day === "22July24" ? `</div>` : ""}

    ${renderMap(day)}

    ${
      showDesc
        ? `<div class="desc-box" id="desc-box"><div class="description" id="youseeabadmutha"><p>${desc}</p></div></div>`
        : ""
    }

    ${renderSong(day)}
    ${renderGallery(day)}
    ${renderComments(day)}
</body>
</html>
`;
}

function renderGlobalGallery(days, latestDay) {
  const cards = days
    .map((day) => {
      const files = imageFiles(day);
      if (!files.length) return "";
      const type = getDayType(day);
      const banner =
        type === "1"
          ? ` style="background-image: url('exploring_banner.jpeg');"`
          : type === "2"
            ? ` style="background-image: url('travelling_banner.png');"`
            : "";
      const images = files
        .map(
          (file) => `<div class="imcard">
                    <img src="days/${day}/Pics/${escapeAttr(file)}">
                    <p>${escapeHtml(caption(day, file))}</p>
                </div>`
        )
        .join("\n");
      return `<div class="gcard" id="days/${day}">
              <h1${banner} id="days/${day}-text"><a href="blog/${day}.html">${dayTitle(day)}</a></h1>
              <div class="imgcards">${images}</div>
            </div>`;
    })
    .filter(Boolean);
  return `${head("Gallery")}
<body id="body">
    ${nav("photos", latestDay)}
    <div class="whole-gallery">
      ${cards.length ? cards.join("\n") : '<p id="NOPHOTOS">No Photos Just Yet :)</p>'}
    </div>
</body>
</html>`;
}

function renderTracker(latestDay) {
  const latest = readText("global/latest_ping.txt");
  const parts = latest.split(" , ");
  const kml = readText("tracker/tracker.kml");
  const latestEpoch = Number(parts[0]) || 0;
  const latestDate = parts[2] || "Unknown";
  const diff = latestEpoch ? Math.max(0, Math.floor(Date.now() / 1000) - latestEpoch) : 0;
  const hours = String(Math.floor(diff / 3600)).padStart(2, "0");
  const mins = String(Math.floor((diff % 3600) / 60)).padStart(2, "0");
  const secs = String(diff % 60).padStart(2, "0");
  return `${head("Tracker")}
<body id="body">
    ${nav("tracker", latestDay)}
    <div class="clockdiv">
        <h1>Time Since Last Ping: <em>${hours}:${mins}:${secs}</em></h1>
        <div class="tracker-info">
          <p>Latest Stored Ping: <em>${escapeHtml(latestDate)}</em></p>
          <p>Latest Day Folder: <em>${escapeHtml(parts[1] || latestDay)}</em></p>
        </div>
    </div>

    <div class="googlemaps" id="googlemaps">
        <div id="map"></div>
        <div id="capture"></div>
        <script>
          var r = ${kml.length};
          var src = new URL("tracker/tracker.kml?dummy=" + r, window.location.href).href;
          function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {center: new google.maps.LatLng(0, 0), zoom: 1.2, mapTypeId: "satellite", gestureHandling: "greedy"});
            var kmlLayer = new google.maps.KmlLayer(src, {suppressInfoWindows: true, preserveViewport: false, map: map});
            kmlLayer.addListener("click", function(event) {
              document.getElementById("capture").innerHTML = event.featureData.infoWindowHtml;
            });
          }
        </script>
        <script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDhUSS2wtUxN2lk8LuIAjSFVY9LRkQxGP8&callback=initMap"></script>
    </div>

    <div class="dropdown" id="dropdown">
      <button class="dropbtn">Stats...</button>
      <div class="dropdown-content">
        <em>Total Trip Distance Covered:</em>
        <h1 id="distance">N/A</h1>
        <script>GetDisNow(\`${escapeJs(kml)}\`)</script>
      </div>
    </div>
</body>
</html>`;
}

function staticScript(latestDay) {
  return `function today_blog_button() {
  window.location.href = "blog/${latestDay}.html";
}

function photo_up(path, text_cap, ided, max) {
  for (let i = 0; i < max; i++) {
    const btn = document.getElementById("slidePic" + (parseInt(i) + 1));
    if (btn) btn.style.display = "none";
  }
  const active = document.getElementById("slidePic" + parseInt(ided));
  if (active) active.style.display = "block";
  const caption = document.getElementById("the-main-caption");
  if (caption) caption.textContent = text_cap || "";
}

function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
  const R = 6371;
  lat1 = parseFloat(lat1);
  lon1 = parseFloat(lon1);
  lat2 = parseFloat(lat2);
  lon2 = parseFloat(lon2);
  const dLat = deg2rad(lat2 - lat1);
  const dLon = deg2rad(lon2 - lon1);
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(deg2rad(lat1)) *
      Math.cos(deg2rad(lat2)) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}

function deg2rad(deg) {
  return deg * (Math.PI / 180);
}

function COORD2distance(coords) {
  const COORDS = coords.replaceAll("0 ", "").split(",");
  COORDS.pop();
  let total = 0;
  for (let i = 0; i < COORDS.length - 2; i += 2) {
    total += getDistanceFromLatLonInKm(COORDS[i + 1], COORDS[i], COORDS[i + 3], COORDS[i + 2]);
  }
  return total;
}

function GetDisNow(page) {
  if (page.length > 40 && page.includes("<coordinates>")) {
    const kml_coords = page.split("<coordinates>")[1].split("</coordinates>")[0];
    const distance = COORD2distance(kml_coords);
    const target = document.getElementById("distance");
    if (target) target.textContent = distance.toFixed(2) + "Km";
  }
}

document.addEventListener("DOMContentLoaded", function () {
  let lazyloadImages = document.querySelectorAll("img.lazy");
  let lazyloadThrottleTimeout;

  function lazyload() {
    if (lazyloadThrottleTimeout) clearTimeout(lazyloadThrottleTimeout);
    lazyloadThrottleTimeout = setTimeout(function () {
      const scrollTop = window.pageYOffset;
      lazyloadImages.forEach(function (img) {
        if (img.offsetTop < window.innerHeight + scrollTop) {
          img.src = img.dataset.src;
          img.classList.remove("lazy");
        }
      });
      if (lazyloadImages.length === 0) {
        document.removeEventListener("scroll", lazyload);
        window.removeEventListener("resize", lazyload);
        window.removeEventListener("orientationChange", lazyload);
      }
    }, 20);
  }

  lazyload();
  document.addEventListener("scroll", lazyload);
  window.addEventListener("resize", lazyload);
  window.addEventListener("orientationChange", lazyload);
});
`;
}
function buildBackendSnapshot() {
  removeDir(backend);
  ensureDir(backend);
  const skipNames = new Set([".git", ".vscode", "backend", "docs", "tools"]);
  copyDir(root, backend, (src) => skipNames.has(path.basename(src)));
  writeText(
    path.join(backend, "README.md"),
    `# PHP Backend Source

This folder is a reviewable snapshot of the original PHP-backed version of the USA '24 travel site.

The live GitHub Pages version is generated into \`../docs\` as static HTML, CSS, JS, images, KML, and text data. GitHub Pages will not execute PHP, so the PHP files remain here to show the backend implementation: comment handling, admin updates, file uploads, tracker ingestion, KML generation, and per-day content management.
`
  );
}

function buildDocs(days, latestDay) {
  removeDir(docs);
  ensureDir(docs);
  for (const entry of fs.readdirSync(root, { withFileTypes: true })) {
    const source = path.join(root, entry.name);
    if (entry.isFile() && rootAssetExtensions.has(path.extname(entry.name).toLowerCase()) && path.extname(entry.name).toLowerCase() !== ".php") {
      fs.copyFileSync(source, path.join(docs, entry.name));
    }
  }
  for (const dir of ["days", "global", "tracker", "mapeditor"]) {
    copyDir(path.join(root, dir), path.join(docs, dir));
  }
  writeText(path.join(docs, ".nojekyll"), "");
  writeText(path.join(docs, "script.js"), staticScript(latestDay));
  writeText(path.join(docs, "index.html"), renderHome(days, latestDay));
  writeText(path.join(docs, "gallery.html"), renderGlobalGallery(days, latestDay));
  writeText(path.join(docs, "tracker.html"), renderTracker(latestDay));
  for (const day of days) {
    writeText(path.join(docs, "blog", `${day}.html`), renderBlog(day, days, latestDay));
  }
  writeText(
    path.join(docs, "README.md"),
    `# Static GitHub Pages Build

Open \`index.html\` or configure GitHub Pages to serve this repository from the \`/docs\` folder.

The PHP backend source is preserved in \`../backend\`.
`
  );
}

function main() {
  const days = getDays();
  const latestDay = getLatestDay(days);
  buildBackendSnapshot();
  buildDocs(days, latestDay);
  console.log(`Built docs with ${days.length} blog pages. Latest day: ${latestDay}`);
}

main();
