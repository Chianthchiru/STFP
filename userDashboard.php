<?php
   session_start();
    if (isset($_SESSION["user_id"])) {

    $mysqli = require __DIR__ . "/database.php";

    $sql = "SELECT * FROM user WHERE user_id={$_SESSION['user_id']}";
    $result = $mysqli->query($sql);
    $user = $result->fetch_assoc();
    $is_verified = $user["is_id_verified"];
}





?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Trade System | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');
        
        .font-display { font-family: 'Playfair Display', sans-serif; }
        
        .hero-bg {
            background-image: url('https://cdn.britannica.com/06/166306-050-0D839F24/Cargo-ship-freight-containers.jpg');
            background-size: cover;
            background-position: center;
        }

        .card {
            opacity: 0;
            transform: translateY(80px);
            transition: all 1.1s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Left slide */
        .card-left { animation: slideLeft 1s forwards; }
        @keyframes slideLeft {
            from { opacity: 0; transform: translateX(-100px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Right slide */
        .card-right { animation: slideRight 1s forwards; }
        @keyframes slideRight {
            from { opacity: 0; transform: translateX(100px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Bottom slide */
        .card-bottom { animation: slideBottom 1s forwards; }
        @keyframes slideBottom {
            from { opacity: 0; transform: translateY(100px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    
</head>
<body    class="bg-white text-slate-800">
   
  <?php if (isset($user) && $is_verified == 0): ?>

<div id="verifyPopup" class="verify-popup">

    <div class="popup-card">
        <!-- Light header with subtle maritime feel -->
        <div class="popup-header">
            <span class="icon">🔐</span>
            <span>Secure Identity Verification</span>
        </div>
        
        <div class="popup-body">
            <h2>Verify Your Identity</h2>
            <p>Complete a quick ID check to unlock full trading features, higher limits, and seamless global transactions.</p>
            
            <div class="buttons">
                <button onclick="closePopup()" class="btn btn-later">Remind Me Later</button>
                <button onclick="goVerify()" class="btn btn-verify">
                    Verify Now
                    <span class="arrow">→</span>
                </button>
            </div>
            
            <div class="footer">
                🔒 Bank-grade secure • Takes only 60 seconds
            </div>
        </div>
    </div>
</div>

<style>
.verify-popup {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.75); /* Soft dark overlay to let background breathe */
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    animation: fadeIn 0.5s ease forwards;
}

.popup-card {
    background: rgba(255, 255, 255, 0.92); /* Light white with slight transparency */
    backdrop-filter: blur(12px); /* Soft glass effect */
    width: 390px;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35),
                0 0 0 1px rgba(255,255,255,0.6) inset;
    animation: cardPop 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    border: 1px solid rgba(255,255,255,0.7);
}

.popup-header {
    background: linear-gradient(90deg, #e0f2fe, #bae6fd); /* Very light sky blue */
    padding: 14px 24px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #0f766e; /* Deep teal for contrast */
    font-weight: 700;
    font-size: 15px;
}

.popup-body {
    padding: 40px 32px 34px;
    text-align: center;
    color: #1e2937;
}

.popup-body h2 {
    font-size: 26px;
    margin: 0 0 14px 0;
    color: #0f766e; /* Teal matching ocean/ship tones */
    font-weight: 700;
}

.popup-body p {
    color: #334155;
    line-height: 1.65;
    margin-bottom: 32px;
    font-size: 15.5px;
}

.buttons {
    display: flex;
    gap: 14px;
    margin-bottom: 22px;
}

.btn {
    flex: 1;
    padding: 15px 22px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 15.5px;
    cursor: pointer;
    transition: all 0.35s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-later {
    background: #f1f5f9;
    color: #475569;
    border: 2px solid #cbd5e1;
}

.btn-later:hover {
    background: #e2e8f0;
    border-color: #94a3b8;
}

.btn-verify {
    background: linear-gradient(90deg, #14b8a6, #22d3ee); /* Fresh teal-cyan */
    color: white;
    border: none;
    box-shadow: 0 10px 25px -5px rgba(20, 184, 166, 0.4);
    font-weight: 700;
}

.btn-verify:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px -5px rgba(20, 184, 166, 0.55);
}

.btn-verify .arrow {
    transition: transform 0.3s ease;
}

.btn-verify:hover .arrow {
    transform: translateX(8px);
}

.footer {
    font-size: 13.5px;
    color: #64748b;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes cardPop {
    from {
        opacity: 0;
        transform: translateY(80px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>

<script>
function goVerify() {
    window.location.href = "verify-id.php";
}

function closePopup() {
    const popup = document.getElementById('verifyPopup');
    popup.style.transition = 'all 0.45s ease';
    popup.style.opacity = '0';
    popup.style.transform = 'scale(0.94) translateY(30px)';
    
    setTimeout(() => {
        popup.style.display = 'none';
    }, 450);
}
</script>

<?php endif; ?>

      <!-- <p> hello <?= $user["name"] ?> </p>
      <P><a href="logout.php">logout</a>

    <P><a href="booking.php">booking</a></p> -->
      
      

  
    





    <nav class="bg-white border-b shadow-sm">
        <div class="max-w-7xl mx-auto px-8 py-5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="logo.png" 
                     alt="Smart Trade System Logo" 
                     class="h-12">
                <span class="font-display text-3xl font-bold tracking-tight text-slate-900">SMART TRADE SYSTEM</span>
            </div>
            <div class="flex items-center gap-10 text-base font-medium text-slate-700">
                <a href="#" class="hover:text-teal-600 transition-colors">Home</a>
                <a href="solutions.html" class="hover:text-teal-600 transition-colors">Solutions</a>
                <a href="features.html" class="hover:text-teal-600 transition-colors">Features</a>
                <a href="about.html" class="hover:text-teal-600 transition-colors">About</a>
                <a href="booking.php" class="hover:text-teal-600 transition-colors">Booking</a>
                <a href="myOrders.php" class="hover:text-teal-600 transition-colors">My Booking</a>
                
            </div>
            <button onclick="logout()" 
                    class="px-8 py-3 bg-teal-600 text-white font-semibold rounded-3xl hover:bg-teal-700 transition-all">
                Log-out
            </button>
        </div>
    </nav>

    <!-- Hero with your background image -->
    <section class="relative h-screen flex items-center hero-bg">
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/65 to-transparent"></div>
        <div class="relative z-10 max-w-5xl mx-auto px-8 text-center text-white">
            <h1 class="font-display text-7xl font-bold tracking-tighter leading-none">
                Welcome back, <?= $user["name"] ?>





            </h1>
            <p class="mt-8 text-3xl text-white/90 max-w-3xl mx-auto">
                Your global trade empire is thriving.<br>
                Take control. Make smarter moves. Win bigger.
            </p>
        </div>
    </section>

    <!-- Dashboard Cards - Smaller & More Elegant -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid md:grid-cols-3 gap-8">

                <!-- Card 1 - Search Trade News (Slides from Left) -->
                <div class="card card-left bg-white border border-slate-200 rounded-3xl p-8 hover:shadow-xl transition-all">
                    <div class="text-teal-600 text-4xl mb-6">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h3 class="text-2xl font-semibold mb-3">Search Trade News</h3>
                    <p class="text-slate-600 mb-6 text-sm">Stay ahead with real-time global trade updates and alerts.</p>
                    <div class="flex gap-3">
                        <input id="news-query" placeholder="trade war, shipping delay..." 
                               class="flex-1 px-5 py-3 border border-slate-300 rounded-2xl text-sm">
                        <button onclick="searchTopic()" 
                                class="px-8 bg-teal-600 text-white rounded-2xl font-medium text-sm">Search</button>
                    </div>

                    <div id="newsResult"></div>
                </div>

                <!-- Card 2 - Country Analysis (Slides from Right) -->
                <div class="card card-right bg-white border border-slate-200 rounded-3xl p-8 hover:shadow-xl transition-all">
                    <div class="text-amber-600 text-4xl mb-6">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="text-2xl font-semibold mb-3">Country Risk Analysis</h3>
                    <p class="text-slate-600 mb-6 text-sm">Evaluate risks before shipping to any country.</p>
                    <input id="singleCountry" placeholder="Enter country (e.g. India)" 
                           class="w-full px-5 py-3 border border-slate-300 rounded-2xl mb-4">
                    <button onclick="analyzeCountry()" 
                            class="w-full py-4 bg-amber-600 text-white rounded-2xl font-medium text-sm">Analyze Risk</button>






                            <div id="analysisResult"></div>
                </div>

                <!-- Card 3 - Trade Routes (Slides from Bottom) -->
                <div class="card card-bottom bg-white border border-slate-200 rounded-3xl p-8 hover:shadow-xl transition-all">
                    <div class="text-emerald-600 text-4xl mb-6">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="text-2xl font-semibold mb-3">Trade Routes & Map</h3>
                    <p class="text-slate-600 mb-6 text-sm">Visualize optimal and safe routes worldwide.</p>
                    <div class="grid grid-cols-2 gap-4">
                        <input id="map-from" placeholder="From" 
                               class="px-5 py-3 border border-slate-300 rounded-2xl text-sm">
                        <input id="map-to" placeholder="To" 
                               class="px-5 py-3 border border-slate-300 rounded-2xl text-sm">
                    </div>
                    <button onclick="getRoute()" 
                            class="mt-6 w-full py-4 bg-emerald-600 text-white rounded-2xl font-medium text-sm">Show on Map</button>


                        <div id="routeResult"></div>


                </div>

            </div>
        </div>
    </section>

    <!-- Large Space for Your Backend Map -->
    <div id="map" style="height:500px; width:100%;"   class="min-h-[800px] bg-slate-100 flex items-center justify-center border-t border-b" id="map-space">
        <div class="text-center">
            <p class="text-slate-400 text-xl">Your interactive global map will be loaded here from backend</p>
            <p class="text-sm text-slate-500 mt-4">Map container is ready — just place your Leaflet map code inside #map-space</p>
        </div>
    </div>

    <!-- Footer - Exact match to your screenshot -->
    <footer class="bg-[#0a1428] text-white py-16">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex flex-col md:flex-row justify-between items-start gap-12">
                <div class="flex items-center gap-4">
                    <img src="logo.png" alt="Logo" class="h-12">
                    <span class="font-display text-3xl font-bold">SMART TRADE SYSTEM</span>
                </div>
                
                <div class="grid grid-cols-3 gap-16 text-sm">
                    <div>
                        <h4 class="font-semibold mb-4">Platform</h4>
                        <div class="space-y-3 text-slate-300">
                            <div>Solutions</div>
                            <div>Tracking</div>
                            <div>Pricing</div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Company</h4>
                        <div class="space-y-3 text-slate-300">
                            <div>About Us</div>
                            <div>Careers</div>
                            <div>Contact</div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Legal</h4>
                        <div class="space-y-3 text-slate-300">
                            <div>Privacy</div>
                            <div>Terms</div>
                            <div>Security</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center text-xs text-slate-400 mt-16">
                © 2026 Smart Trade System • National Hackathon Project • Bengaluru
            </div>
        </div>
    </footer>

    <script>
        // Staggered card animations
        function animateCards() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('visible');
                }, 300 + (index * 200));
            });
        }

        /*// Placeholder functions - connect to your backend
        function fetchNews() {
            console.log("Fetching news from backend...");
            // Your backend call here: fetch(`http://localhost:3000/topic?q=...`)
        }

       /*function analyzeCountry() {
            console.log("Analyzing country risk from backend...");
            // Your backend call here: fetch(`http://localhost:3000/analyze?country=...`)
        }*/

       /* function getRouteMap() {
            console.log("Fetching route and map from backend...");
            // Your backend call here: fetch(`http://localhost:3000/route?from=...&to=...`)
            // Then render Leaflet map inside #map-space
        }*/

        window.onload = () => {
            animateCards();
        };





        function logout(){
            window.location.href="index.html";
        }
    </script>
    

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    



    <script>
const API = "http://localhost:3000";

let map;
let layers=[];

// MAP INIT
window.onload = () => {
    animateCards();

    map = L.map("map").setView([20,77], 3);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png")
        .addTo(map);
};

// 🔍 SEARCH NEWS
async function searchTopic(){
    const q = document.getElementById("news-query").value;

    const res = await fetch(`${API}/topic?q=${q}`);
    const data = await res.json();

    let html = "<h3>News</h3>";

    if(data.message){
        html += `<p>${data.message}</p>`;
    } else {
        data.forEach(n=>{
            html += `<p><b>${n.title}</b><br>${n.description || n.desc}</p>`;
        });
    }

    document.getElementById("newsResult").innerHTML = html;
}

// 📊 ANALYZE COUNTRY
async function analyzeCountry(){
    const country = document.getElementById("singleCountry").value;

    const res = await fetch(`${API}/analyze?country=${country}`);
    const data = await res.json();

    document.getElementById("analysisResult").innerHTML = `
        <p>Trade Safe: ${data.tradeSafe}</p>
        <p>Risk: ${data.risk}</p>
        <p>Safe: ${data.safeRatio}%</p>
        <p>${data.aiReason}</p>
    `;
}

// 🌍 ROUTES + MAP
async function getRoute(){
    const res = await fetch(`${API}/route`);
    const data = await res.json();

    layers.forEach(l => map.removeLayer(l));
    layers=[];

    let html = "<h3>Routes</h3>";

    data.routes.forEach(r=>{
        const color = r.risk===1 ? "green" : r.risk===2 ? "orange" : "red";

        const line = L.polyline(r.coords, {color}).addTo(map);
        layers.push(line);

        html += `<p>${r.path.join(" → ")} | ${r.type}</p>`;
    });

    html += `<h3>Best Route: ${data.bestRoute.path.join(" → ")}</h3>`;

    document.getElementById("routeResult").innerHTML = html;
}

// LOGOUT
function logout(){
    window.location.href="index.html";
}
</script>

    
</body>
</html>