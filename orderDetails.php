<?php
session_start();
$mysqli = require __DIR__ . "/database.php";

$id = $_GET["id"];

$sql = "SELECT * FROM booking WHERE booking_id = $id ";
$result = $mysqli->query($sql);
$order = $result->fetch_assoc();

$status = strtolower($order["status"] ?? "booked");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?= htmlspecialchars($order["booking_id"]) ?> - GlobalTrade Logistics</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(rgba(0, 15, 35, 0.75), rgba(0, 20, 45, 0.85)),
                        url('https://images.unsplash.com/photo-1586528116311-ad8dd3c83137?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=90') center/cover fixed;
            color: #f1f5f9;
            min-height: 100vh;
            line-height: 1.6;
            position: relative;
        }

        /* Subtle overlay pattern for depth */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at 30% 20%, rgba(255, 107, 0, 0.08), transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 40px;
            position: relative;
            z-index: 1;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.4rem;
            margin-bottom: 8px;
            color: #fff;
            text-shadow: 0 4px 30px rgba(0,0,0,0.7);
        }

        .order-header {
            margin-bottom: 60px;
        }

        .order-id {
            font-size: 1.5rem;
            color: #ffdd57;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            margin-bottom: 70px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 45px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 18px;
        }

        .detail-item i {
            font-size: 2.4rem;
            color: #ff6b00;
            margin-top: 4px;
        }

        .detail-item strong {
            color: #94a3b8;
            font-size: 0.95rem;
            margin-bottom: 4px;
            display: block;
        }

        /* Progress Tracker */
        .progress-section {
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 50px 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .progress-title {
            text-align: left;
            font-size: 2rem;
            margin-bottom: 45px;
            color: #fff;
            font-weight: 600;
        }

        .timeline {
            display: flex;
            justify-content: flex-start;
            gap: 60px;
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 42px;
            left: 45px;
            right: 0;
            height: 7px;
            background: #334155;
            border-radius: 4px;
            z-index: 1;
        }

        .timeline-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
            position: relative;
            min-width: 110px;
        }

        .step-circle {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.6rem;
            background: #1e2937;
            border: 6px solid #334155;
            transition: all 0.4s ease;
            margin-bottom: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .timeline-step.completed .step-circle {
            background: linear-gradient(135deg, #22c55e, #10b981);
            border-color: #4ade80;
            transform: scale(1.1);
            box-shadow: 0 0 35px rgba(74, 222, 128, 0.7);
        }

        .step-label {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 1.1rem;
            color: #cbd5e1;
            text-align: center;
        }

        .timeline-step.completed .step-label {
            color: #86efac;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 40px;
            padding: 16px 48px;
            background: linear-gradient(90deg, #ff6b00, #ff8c00);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.15rem;
            box-shadow: 0 12px 30px rgba(255, 107, 0, 0.4);
            transition: all 0.3s ease;
        }

        .view-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 107, 0, 0.5);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="order-header">
            <h2>📦 Order Details</h2>
            <p class="order-id">Booking ID: #<?= htmlspecialchars($order["booking_id"]) ?></p>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <i class="fas fa-calendar-alt"></i>
                <div>
                    <strong>Placed On</strong>
                    <p><?= htmlspecialchars($order["booked_date"]) ?></p>
                </div>
            </div>
            <div class="detail-item">
                <i class="fas fa-user"></i>
                <div>
                    <strong>Sender</strong>
                    <p><?= htmlspecialchars($order["sname"]) ?></p>
                </div>
            </div>
            <div class="detail-item">
                <i class="fas fa-user-tie"></i>
                <div>
                    <strong>Receiver</strong>
                    <p><?= htmlspecialchars($order["rname"]) ?></p>
                </div>
            </div>
            <div class="detail-item">
                <i class="fas fa-globe"></i>
                <div>
                    <strong>Route</strong>
                    <p><?= htmlspecialchars($order["scountry"]) ?> → <?= htmlspecialchars($order["rcountry"]) ?></p>
                </div>
            </div>
            <div class="detail-item">
                <i class="fas fa-rupee-sign"></i>
                <div>
                    <strong>Amount</strong>
                    <p>₹<?= number_format($order["amount"], 2) ?></p>
                </div>
            </div>
        </div>

        <!-- Progress -->
        <div class="progress-section">
            <h3 class="progress-title">🚢 Shipment Progress</h3>
            
            <div class="timeline">
                <?php
                $steps = [
                    ["key" => "booked",    "label" => "Booked",     "icon" => "📝"],
                    ["key" => "shipped",   "label" => "Shipped",    "icon" => "🚢"],
                    ["key" => "hub",       "label" => "In Hub",     "icon" => "🏭"],
                    ["key" => "delivered", "label" => "Delivered",  "icon" => "✅"]
                ];

                $currentIndex = array_search($status, array_column($steps, 'key'));
                if ($currentIndex === false) $currentIndex = 0;

                foreach ($steps as $index => $step):
                    $isCompleted = $index <= $currentIndex;
                ?>
                    <div class="timeline-step <?= $isCompleted ? 'completed' : '' ?>">
                        <div class="step-circle">
                            <?= $step["icon"] ?>
                        </div>
                        <div class="step-label"><?= $step["label"] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="myorders.php" class="view-btn">← Back to My Orders</a>
    </div>
</body>
</html>