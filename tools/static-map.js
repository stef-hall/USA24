(() => {
  const container = document.querySelector("[data-kml]");
  const capture = document.getElementById("capture");
  const siteUrl = new URL(".", document.currentScript.src);
  const apiKey = "AIzaSyDhUSS2wtUxN2lk8LuIAjSFVY9LRkQxGP8";

  function text(element, selector) {
    return element.querySelector(selector)?.textContent.trim() || "";
  }

  function coordinates(geometry) {
    return text(geometry, "coordinates").split(/\s+/).flatMap((tuple) => {
      const parts = tuple.split(",");
      if (!parts[0] || !parts[1]) return [];
      const [longitude, latitude] = parts.map(Number);
      return Number.isFinite(longitude) && Number.isFinite(latitude) ? [[longitude, latitude]] : [];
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
    const validColor = /^[\da-f]{8}$/i.test(color);
    const width = style && Number(text(style, "LineStyle width"));
    return {
      strokeColor: validColor ? `#${color.slice(6, 8)}${color.slice(4, 6)}${color.slice(2, 4)}` : "#01579b",
      strokeOpacity: validColor ? parseInt(color.slice(0, 2), 16) / 255 : 1,
      strokeWeight: width || 4,
    };
  }

  function featureDetails(feature) {
    const details = document.createElement("div");
    const name = feature.getProperty("name");
    if (name) {
      const heading = document.createElement("strong");
      heading.textContent = name;
      details.append(heading);
    }

    // Old KML descriptions point to the original Replit host. Use the archived photos.
    const description = document.createElement("template");
    description.innerHTML = feature.getProperty("description");
    for (const image of description.content.querySelectorAll("img[src]")) {
      const photo = image.getAttribute("src").match(/\/days\/([\w-]+)\/Pics\/([^/?#]+)(?:[?#].*)?$/);
      if (!photo) continue;
      const thumbnail = document.createElement("img");
      thumbnail.src = new URL(`days/${photo[1]}/Pics/${photo[2]}`, siteUrl).href;
      thumbnail.alt = name || "Trip photo";
      thumbnail.style.cssText = "display:block;max-width:100%;max-height:200px;height:auto";
      details.append(thumbnail);
    }
    return details;
  }

  async function loadRoutes() {
    const response = await fetch(container.dataset.kml);
    if (!response.ok) throw new Error(`KML request failed (${response.status})`);
    const kml = new DOMParser().parseFromString(await response.text(), "application/xml");
    if (kml.querySelector("parsererror")) throw new Error("Invalid route KML");

    const features = [];
    for (const placemark of kml.querySelectorAll("Placemark")) {
      const properties = {
        name: text(placemark, "name"),
        description: text(placemark, "description"),
        ...lineStyle(kml, placemark),
      };
      for (const line of placemark.querySelectorAll("LineString")) {
        const points = coordinates(line);
        if (points.length > 1) {
          features.push({ type: "Feature", properties, geometry: { type: "LineString", coordinates: points } });
        }
      }
      for (const point of placemark.querySelectorAll("Point")) {
        const [position] = coordinates(point);
        if (position) {
          features.push({ type: "Feature", properties, geometry: { type: "Point", coordinates: position } });
        }
      }
    }
    return { type: "FeatureCollection", features };
  }

  function showError(error) {
    container.textContent = "The route map could not be loaded.";
    console.error(error);
  }

  function loadGoogleMaps() {
    return new Promise((resolve, reject) => {
      let loaded = false;
      window.initStaticRouteMap = () => {
        delete window.initStaticRouteMap;
        loaded = true;
        resolve(window.google.maps);
      };
      window.gm_authFailure = () => {
        const error = new Error("Google Maps authentication failed");
        if (loaded) showError(error);
        else reject(error);
      };

      const url = new URL("https://maps.googleapis.com/maps/api/js");
      url.search = new URLSearchParams({
        key: apiKey,
        loading: "async",
        callback: "initStaticRouteMap",
      });
      const script = document.createElement("script");
      script.src = url.href;
      script.async = true;
      script.onerror = () => reject(new Error("Google Maps JavaScript API did not load"));
      document.head.append(script);
    });
  }

  async function loadMap() {
    const routes = await loadRoutes();
    if (!routes.features.length) {
      container.textContent = "No route was recorded for this day.";
      return;
    }
    const maps = await loadGoogleMaps();
    const map = new maps.Map(container, {
      mapTypeId: container.dataset.mapType || "satellite",
      gestureHandling: "greedy",
      maxZoom: 15,
    });
    const bounds = new maps.LatLngBounds();
    for (const feature of map.data.addGeoJson(routes)) {
      feature.getGeometry().forEachLatLng((position) => bounds.extend(position));
    }
    map.data.setStyle((feature) => ({
      strokeColor: feature.getProperty("strokeColor"),
      strokeOpacity: feature.getProperty("strokeOpacity"),
      strokeWeight: feature.getProperty("strokeWeight"),
    }));

    const popup = container.dataset.popups ? new maps.InfoWindow() : null;
    map.data.addListener("click", ({ feature, latLng }) => {
      const details = featureDetails(feature);
      capture.replaceChildren(details);
      if (popup && details.childElementCount) {
        popup.setContent(details.cloneNode(true));
        popup.setPosition(latLng);
        popup.open({ map, shouldFocus: false });
      }
    });

    maps.event.addListenerOnce(map, "idle", () => map.setOptions({ maxZoom: null }));
    map.fitBounds(bounds, 24);
  }

  loadMap().catch(showError);
})();
