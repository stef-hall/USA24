function today_blog_button() {
  window.location.href = "blog/17September24.html";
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
