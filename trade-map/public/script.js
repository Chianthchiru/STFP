const API = "http://localhost:3000";

let map;
let layers=[];

// MAP
window.onload = ()=>{
  map = L.map("map",{zoomControl:true}).setView([20,77],3);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png")
    .addTo(map);
};

// 🔍 SEARCH
async function searchTopic(){
  const q = document.getElementById("searchInput").value;

  const res = await fetch(`${API}/topic?q=${q}`);
  const data = await res.json();

  if(data.message){
    document.getElementById("topicDesc").innerHTML =
      `<p style="color:red;">${data.message}</p>`;
    return;
  }

  let html="<h3>📰 Live News</h3>";

  data.forEach(n=>{
    html+=`
      <div>
        <h4>${n.title}</h4>
        <p>${n.description || "No description"}</p>
        <a href="${n.url}" target="_blank">Read More</a>
      </div>
    `;
  });

  document.getElementById("topicDesc").innerHTML=html;
}

// 📊 ANALYZE
async function analyzeCountry(){
    const country = document.getElementById("singleCountry").value;

    const res = await fetch(`${API}/analyze?country=${country}`);
    const data = await res.json();

    // ✅ FULL OUTPUT (ADDED MISSING PARTS)
    document.getElementById("analysisResult").innerHTML = `
        <p><b>Trade Safe:</b> ${data.tradeSafe}</p>
        <p><b>Risk:</b> ${data.risk}</p>

        <p>🟢 Safe: ${data.safeRatio}% | 🔴 Unsafe: ${data.unsafeRatio}%</p>

        <p style="color:blue;">✈️ Air: ${data.transport.air}%</p>
        <p style="color:green;">🚢 Sea: ${data.transport.sea}%</p>
        <p style="color:orange;">🚛 Road: ${data.transport.road}%</p>

        <p><b>Suggestion:</b> ${data.suggestion}</p>
        <p><b>${data.aiReason}</b></p>
    `;

    // ✅ AUTO FILL ROUTE INPUTS
    const parts = data.suggestion.split("→").map(p => p.trim());
    document.getElementById("map-from").value = parts[0];
    document.getElementById("map-to").value = parts[parts.length - 1];
}

// 🌍 ROUTES
async function getRoute(){

    let from = document.getElementById("map-from").value.trim();
    let to = document.getElementById("map-to").value.trim();

    // FIX CASE ISSUE
    from = from.charAt(0).toUpperCase() + from.slice(1).toLowerCase();
    to = to.charAt(0).toUpperCase() + to.slice(1).toLowerCase();

    const res = await fetch(`${API}/route`);
    const data = await res.json();

    // CLEAR OLD LAYERS
    layers.forEach(l => map.removeLayer(l));
    layers = [];

    let html = "<h3>All Routes</h3>";
    let found = false;

    data.routes.forEach(r => {

        const startCountry = r.path[0];
        const endCountry = r.path[r.path.length - 1];

        // ✅ FLEXIBLE MATCH (FIXED)
        if(startCountry !== from || endCountry !== to) return;

        found = true;

        const color = r.risk===1 ? "green" : r.risk===2 ? "orange" : "red";

        const line = L.polyline(r.coords, {
            color,
            weight:5
        }).addTo(map);

        layers.push(line);

        // CLEAR OLD MARKERS
        map.eachLayer(layer => {
            if(layer instanceof L.Marker) map.removeLayer(layer);
        });

        // ADD MARKERS
        const start = r.coords[0];
        const end = r.coords[r.coords.length - 1];

        L.marker(start).addTo(map).bindPopup("Start: " + from).openPopup();
        L.marker(end).addTo(map).bindPopup("End: " + to);

        // FIT MAP
        map.fitBounds(line.getBounds());

        html += `<p>${r.path.join(" → ")} | ${r.type} | ${r.days} days | Risk: ${r.risk}</p>`;
    });

    // ❗ IF NO ROUTE FOUND
    if(!found){
        html += `<p style="color:red;">No exact route found. Showing best available route.</p>`;

        const best = data.bestRoute;

        const line = L.polyline(best.coords, {color:"green"}).addTo(map);
        layers.push(line);

        const start = best.coords[0];
        const end = best.coords[best.coords.length - 1];

        L.marker(start).addTo(map).bindPopup("Start");
        L.marker(end).addTo(map).bindPopup("End");

        map.fitBounds(line.getBounds());

        html += `<p>${best.path.join(" → ")}</p>`;
    }

    html += `<h3 style="color:green;">Best Route: ${data.bestRoute.path.join(" → ")}</h3>`;

    document.getElementById("routeResult").innerHTML = html;
}