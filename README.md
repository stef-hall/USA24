Github Pages URL: https://stef-hall.github.io/USA24/

# USA '24 Grand Tour of America Blog

This is a website I made to track my location and post blogs for my family, after I couldnt find any sufficent forms of documenting my travels. The idea came to me after my grandma was worried I'd get eaten by a bear.

The tracking was handled from my phone pinging the server every 20 minutes with my current Lat/Long. I also had an admin access so only I could upload photos and write my descriptions before I went to bed. I also added a comment feature which long story short (I broke my phone on a roller coaster in LA) was my ONLY form of communication with my family on the other side of the planet for 5 days. Thank god for Code!

This was originally built and hosted on Replit, hence no commits. I also wrote the original website almost entirely in php as I needed multipile dynamic features. However, to display this on github pages which is totally static - I translated the whole original repo from php to ~HTML using codex, and maintained my original backend code in /backend. 

**This project is supplied verbatim. Please ignore any innapropriate file names: This project was made in two weeks when I was 18, pre AI**

## Rebuild the static site

```bash
node tools/build-static-site.js
```

The generator reads the current `days/`, `global/`, `tracker/`, PHP-era assets, and text files, then rebuilds `docs/` and refreshes the `backend/` snapshot.

GitHub Pages uses Google Maps satellite imagery on the tracker and hybrid imagery on daily posts. The browser converts the archived KML routes and photo stops to GeoJSON and displays them with the Maps JavaScript API Data layer. The browser key in `tools/static-map.js` requires an enabled Maps JavaScript API and billing in Google Cloud.
