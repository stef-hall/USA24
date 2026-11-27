(() => {
  const container = document.querySelector("[data-kml]");
  const capture = document.getElementById("capture");

  function text(element, selector) {
    return element.querySelector(selector)?.textContent.trim() || "";
  }

  function coordinates(geometry) {
    return text(geometry, "coordinates").split(/\s+/).flatMap((tuple) => {
      const [longitude, latitude] = tuple.split(",").map(Number);
      return Number.isFinite(latitude) && Number.isFinite(longitude)
        ? [[latitude, longitude]]
        : [];
    });
  }

  function lineStyle(kml, placemark) {
    let style = kml.getElementById(text(placemark, "styleUrl").slice(1));
    if (style?.localName === "StyleMap") {
      const normal = Array.from(style.querySelectorAll("Pair"))
        .find((pair) => text(pair, "key") === "normal");
      style = normal && kml.getElementById(text(normal, "styleUrl").slice(1));
    }
    const color = style && text(style, "LineStyle color");
    const width = style && Number(text(style, "LineStyle width"));
    return {
      color: /^[\da-f]{8}$/i.test(color) ? `#${color.slice(6, 8)}${color.slice(4, 6)}${color.slice(2, 4)}` : "#01579b",
      weight: width || 4,
    };
  }

  function featureDetails(placemark, kmlUrl) {
    const details = document.createElement("div");
    const name = text(placemark, "name");
    if (name) {
      const heading = document.createElement("strong");
      heading.textContent = name;
      details.append(heading);
    }

    // Old KML descriptions point to the original Replit host. Use the archived photos.
    const description = new DOMParser().parseFromString(text(placemark, "description"), "text/html");
    for (const image of description.querySelectorAll("img[src]")) {
      const source = new URL(image.getAttribute("src"), kmlUrl);
      const photo = source.pathname.match(/\/days\/([\w-]+)\/Pics\/([^/]+)$/);
      if (!photo) continue;
      const thumbnail = document.createElement("img");
      thumbnail.src = new URL(`../../${photo[1]}/Pics/${photo[2]}`, kmlUrl).href;
      thumbnail.alt = name || "Trip photo";
      thumbnail.style.cssText = "display:block;max-width:100%;max-height:200px;height:auto";
      details.append(thumbnail);
    }
    return details;
  }

  async function loadMap() {
    if (!window.L) throw new Error("Leaflet did not load");
    const kmlUrl = new URL(container.dataset.kml, location.href);
    const response = await fetch(kmlUrl);
    if (!response.ok) throw new Error(`KML request failed (${response.status})`);
    const kml = new DOMParser().parseFromString(await response.text(), "application/xml");
    if (kml.querySelector("parsererror")) throw new Error("Invalid route KML");

    const routes = L.featureGroup();
    for (const placemark of kml.querySelectorAll("Placemark")) {
      const layers = [];
      for (const line of placemark.querySelectorAll("LineString")) {
        const points = coordinates(line);
        if (points.length > 1) layers.push(L.polyline(points, lineStyle(kml, placemark)));
      }
      for (const point of placemark.querySelectorAll("Point")) {
        const [position] = coordinates(point);
        if (position) layers.push(L.circleMarker(position, { radius: 6, fillOpacity: 0.9 }));
      }
      for (const layer of layers) {
        layer.on("click", () => {
          const details = featureDetails(placemark, kmlUrl);
          capture.replaceChildren(details);
          if (container.dataset.popups && details.childElementCount) {
            layer.bindPopup(details.cloneNode(true)).openPopup();
          }
        });
        routes.addLayer(layer);
      }
    }
    if (!routes.getBounds().isValid()) throw new Error("KML contains no mapped routes");

    const map = L.map(container);
    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);
    routes.addTo(map);
    map.fitBounds(routes.getBounds(), { padding: [24, 24], maxZoom: 15 });
  }

  loadMap().catch((error) => {
    container.textContent = "The route map could not be loaded.";
    console.error(error);
  });
})();
