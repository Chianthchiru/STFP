<?php
   session_start();
    if (isset($_SESSION["user_id"])) {

    $mysqli = require __DIR__ . "/database.php";

    $sql = "SELECT * FROM user WHERE user_id={$_SESSION['user_id']}";
    $result = $mysqli->query($sql);
    $user = $result->fetch_assoc();
    $is_verified = $user["is_id_verified"];
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $mysqli = require __DIR__ . "/database.php";

    $stmt = $mysqli->prepare("
        INSERT INTO booking
        (user_id, sname, semail, sphone,scountry, saddress, rname, remail, rphone, rcountry, raddress, goods_type, package_type, quantity, weight, dimension, amount)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)
    ");

    $stmt->bind_param(
        "issssssssssssssss",
        $_SESSION["user_id"],
        $_POST["sname"],
        $_POST["semail"],
        $_POST["sphone"],
        $_POST["scountry"],

        $_POST["saddress"],
        $_POST["rname"],
        $_POST["remail"],
        $_POST["rphone"],
        $_POST["rcountry"],

        $_POST["raddress"],
        
        $_POST["goods_type"],
        $_POST["package_type"],
        $_POST["quantity"],
        $_POST["weight"],
        $_POST["dimension"],
        $_POST["amount"]
    );

    if ($stmt->execute()) {
        echo "<script>alert('Booking Successful');
              window.location.href='invoice.php?=booking_id=25';
              window.location.href='userDashboard.php'</script>";
        
    } else {
        die("Error: " . $stmt->error);
    }
}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Trade System | Book Shipment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');
        
        .font-display { font-family: 'Playfair Display', sans-serif; }
        
        .nav-link { position: relative; }
        .nav-link:after { 
            content: ''; 
            position: absolute; 
            bottom: -4px; 
            left: 0; 
            width: 0; 
            height: 2px; 
            background: #14b8a6; 
            transition: width 0.3s ease; 
        }
        .nav-link:hover:after { width: 100%; }

        .fade-in { 
            opacity: 0; 
            transform: translateY(40px); 
            transition: all 0.9s cubic-bezier(0.25, 0.1, 0.25, 1); 
        }
        .fade-in.visible { 
            opacity: 1; 
            transform: translateY(0); 
        }

        .hero-bg {
            background-image: url('https://tse4.mm.bing.net/th/id/OIP.XKe8C5ITbsr0h_Os4ttWPAHaD_?rs=1&pid=ImgDetMain&o=7&rm=3');
            background-size: cover;
            background-position: center;
        }

        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.15);
        }

        #value-display {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0f766e;
        }
    </style>
</head>
<body class="bg-white text-slate-800">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b shadow-sm">
        <div class="max-w-7xl mx-auto px-8 py-5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="logo.png" 
                     alt="Smart Trade System" 
                     class="h-11">
                <span class="font-display text-3xl font-bold tracking-tight text-slate-900">SMART TRADE SYSTEM</span>
            </div>

            <div class="hidden md:flex items-center gap-10 text-base font-medium">
                <a href="index.html" class="nav-link text-slate-600 hover:text-teal-600">Home</a>
                <a href="solutions.html" class="nav-link text-slate-600 hover:text-teal-600">Solutions</a>
                <a href="features.html" class="nav-link text-slate-600 hover:text-teal-600">Features</a>
                <a href="userDashboard.php" class="nav-link text-slate-600 hover:text-teal-600">User Dashboard</a>
                <a href="about.html" class="nav-link text-teal-600">About</a>
                
            </div>

            <div class="flex items-center gap-4">
                
                <button onclick="window.location.href='logout.php'" class="px-8 py-3 bg-teal-600 text-white font-semibold rounded-2xl hover:bg-teal-700 transition-all">Log-out</button>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="relative h-[420px] flex items-center hero-bg mt-16">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-transparent"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-8">
            <div class="flex items-center gap-3 text-white text-sm mb-3">
                <span class="bg-orange-500 px-4 py-1 rounded font-medium">LOGISTICS</span>
                <span>Home → Book Shipment</span>
            </div>
            <h1 class="font-display text-6xl font-bold text-white">Book Shipment</h1>
            <p class="text-xl text-white/90 mt-3">Fast • Secure • Global</p>
        </div>
    </section>

    <!-- Main Form -->
    <form method="post"> 
    <section class="max-w-5xl mx-auto px-8 py-16">
        <div class="bg-white rounded-3xl shadow-2xl p-12 md:p-16">

            <!-- Shipper Information -->
            <div class="mb-16">
                <h2 class="text-3xl font-semibold mb-8">Shipper Information</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600" >Full Name / Company</label>
                        <input type="text" placeholder="Shipper Name" name ="sname"class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Email</label>
                        <input type="email" placeholder="Email" name="semail" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Phone</label>
                        <input type="tel" placeholder="Phone" name="sphone" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Address</label>
                        <input type="text" placeholder="Shipper Address" name="saddress" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                </div>
            </div>

            <!-- Receiver Information -->
            <div class="mb-16">
                <h2 class="text-3xl font-semibold mb-8">Receiver Information</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Full Name / Company</label>
                        <input type="text" placeholder="Receiver Name" name="rname" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Email</label>
                        <input type="email" placeholder="Email" name="remail"class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Phone</label>
                        <input type="tel" placeholder="Phone" name="rphone" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Delivery Address</label>
                        <input type="text" name="raddress" placeholder="Delivery Address" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                </div>
            </div>

            <!-- From & To Country -->
            <div class="mb-16">
                <h2 class="text-3xl font-semibold mb-8">Route Information</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">From Country</label>
                        <select id="from-country" name="scountry" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                            <option value="">Select From Country</option>
                            <!-- Full list of countries -->
                            <option value="Afghanistan">Afghanistan</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas">Bahamas</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Brazil">Brazil</option>
                            <option value="Brunei">Brunei</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Congo">Congo</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Egypt">Egypt</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana">Ghana</option>
                            <option value="Greece">Greece</option>
                            <option value="Hong Kong">Hong Kong</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Iran">Iran</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Japan">Japan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="South Korea">South Korea</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Netherlands">Netherlands</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="Norway">Norway</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Romania">Romania</option>
                            <option value="Russia">Russia</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Singapore">Singapore</option>
                            <option value="South Africa">South Africa</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="Vietnam">Vietnam</option>
                            <!-- More countries can be added if needed, but this covers major trade routes -->
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">To Country</label>
                        <select id="to-country" name="rcountry" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                            <option value="">Select To Country</option>
                            <!-- Same full list for To Country -->
                            <option value="Afghanistan">Afghanistan</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas">Bahamas</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Brazil">Brazil</option>
                            <option value="Brunei">Brunei</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Congo">Congo</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Egypt">Egypt</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana">Ghana</option>
                            <option value="Greece">Greece</option>
                            <option value="Hong Kong">Hong Kong</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Iran">Iran</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Japan">Japan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="South Korea">South Korea</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Netherlands">Netherlands</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="Norway">Norway</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Romania">Romania</option>
                            <option value="Russia">Russia</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Singapore">Singapore</option>
                            <option value="South Africa">South Africa</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="Vietnam">Vietnam</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Shipment Details -->
            <div class="mb-16">
                <h2 class="text-3xl font-semibold mb-8">Shipment Details</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Type of Goods</label>
                        <select id="goods-type" onchange="autoCalculateValue()" name="goods_type" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                            <option value="">Select Type</option>
                            <option value="electronics">Electronics</option>
                            <option value="furniture">Furniture</option>
                            <option value="textiles">Textiles / Clothing</option>
                            <option value="machinery">Machinery</option>
                            <option value="chemicals">Chemicals</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Package Type</label>
                        <select name="package_type" class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                            <option>Box</option>
                            <option>Pallet</option>
                            <option>Container</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Number of Packages</label>
                        <input type="number" name="quantity" id="num-packages" value="1" oninput="autoCalculateValue()" 
                               class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Weight (kg)</label>
                        <input type="number" name="weight"   id="weight" placeholder="Weight" oninput="autoCalculateValue()" 
                               class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Dimensions (L×W×H cm)</label>
                        <input type="text" name="dimension"  placeholder="100×50×50" 
                               class="form-input w-full px-6 py-4 border border-slate-300 rounded-2xl text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2 text-slate-600">Value of Goods (₹)</label>
                        <div id="value-display" 
                             class="font-semibold text-3xl text-teal-700 px-6 py-5 border border-teal-200 bg-teal-50 rounded-2xl min-h-[62px] flex items-center">
                            ₹0
                        </div>
                        <input type="hidden" name="amount" id="amount-input" value="0">
                    </div>
                </div>
            </div>

            <!-- Logistics Options -->
          
            <!-- Payment -->
            <div>
                        
                  <h2 id="payAmount">Pay ₹0</h2>
                    <a id="payBtn"
   class="px-16 py-7 bg-gradient-to-r from-teal-600 to-cyan-600 text-white font-semibold text-xl rounded-3xl hover:brightness-110 transition-all flex items-center gap-4 shadow-lg">
   Pay
   <i class="fas fa-arrow-right"></i>
</a>




</div>




            <!-- Terms & Button -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-12 border-t mt-16">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" class="w-5 h-5 accent-teal-600">
                    <span class="text-slate-600">I agree to the Terms & Conditions</span>
                </label>
                
                <button type="submit"
                        class="px-16 py-7 bg-gradient-to-r from-teal-600 to-cyan-600 text-white font-semibold text-xl rounded-3xl hover:brightness-110 transition-all flex items-center gap-4 shadow-lg">
                    Book Shipment
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>





</form>










    <!-- Footer -->
    <footer class="bg-slate-900 py-16 text-white">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid md:grid-cols-12 gap-10">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-4 mb-6">
                        <img src="logo.png" alt="Logo" class="h-12">
                        <span class="font-display text-3xl font-bold">SMART TRADE SYSTEM</span>
                    </div>
                    <p class="text-slate-400">Making global import and export effortless through intelligent technology.</p>
                </div>
                <div class="md:col-span-7 grid grid-cols-3 gap-8 text-sm">
                    <div>
                        <h4 class="font-semibold mb-4">Platform</h4>
                        <div class="space-y-2 text-slate-400">
                            <div>Solutions</div>
                            <div>Tracking</div>
                            <div>Pricing</div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Company</h4>
                        <div class="space-y-2 text-slate-400">
                            <div>About Us</div>
                            <div>Careers</div>
                            <div>Contact</div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Legal</h4>
                        <div class="space-y-2 text-slate-400">
                            <div>Privacy</div>
                            <div>Terms</div>
                            <div>Security</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center text-xs text-slate-500 mt-16">
                © 2026 Smart Trade System • National Hackathon Project • Bengaluru
            </div>
        </div>
    </footer>

    <script>
        function handleFadeIns() {
            const els = document.querySelectorAll('.fade-in');
            const obs = new IntersectionObserver((entries) => {
                entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
            }, { threshold: 0.2 });
            els.forEach(el => obs.observe(el));
        }

        // Auto Calculate Value in Indian Rupees
        function autoCalculateValue() {
            const goodsType = document.getElementById('goods-type').value;
            const numPackages = parseFloat(document.getElementById('num-packages').value) || 1;
            const weight = parseFloat(document.getElementById('weight').value) || 0;

            let ratePerKg = 2500; // default in ₹

            if (goodsType === 'electronics') ratePerKg = 30;
            else if (goodsType === 'furniture') ratePerKg = 20;
            else if (goodsType === 'textiles') ratePerKg = 10;
            else if (goodsType === 'machinery') ratePerKg = 21;
            else if (goodsType === 'chemicals') ratePerKg = 15;

            const calculatedValue = Math.round(weight * ratePerKg * numPackages);
            const input = document.getElementById('amount-input');


            const display = document.getElementById('value-display');
            if (calculatedValue > 0) {
                display.textContent = `₹${calculatedValue.toLocaleString('en-IN')}`;
                input.value=calculatedValue;
            } else {
                display.textContent = '₹0';
                input.value=0;
            }

            

        }

        function bookShipment() {
            alert("🎉 Shipment booked successfully!\n\nTracking ID has been sent to your email.");
        }

        function trackShipment() {
            alert("Track Shipment feature is coming soon.\n\nYou can track your shipment using the Tracking ID sent to your email.");
        }

        window.onload = () => {
            handleFadeIns();
            document.getElementById('goods-type').addEventListener('change', autoCalculateValue);
            document.getElementById('num-packages').addEventListener('input', autoCalculateValue);
            document.getElementById('weight').addEventListener('input', autoCalculateValue);
        };





        document.getElementById("payBtn").addEventListener("click", function(){

    const amount = document.getElementById("amount-input").value;

    if(amount == 0){
        alert("Please enter shipment details first!");
        return;
    }

    // REDIRECT WITH AMOUNT
    window.location.href = "payment.html?amount=" + amount;
});
    </script>
</body>
</html>