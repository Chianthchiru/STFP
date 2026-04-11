<?php
session_start();
$mysqli = require __DIR__ . "/database.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM booking WHERE user_id = $user_id";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - GlobalTrade Logistics</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #f0f0f0;
            line-height: 1.6;
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 20, 40, 0.85)),
                        url('https://th.bing.com/th/id/OIP.6_P9GmisHD7vgs5_MtOgJgHaDf?w=297&h=164&c=7&r=0&o=5&dpr=1.3&pid=1.7') center/cover no-repeat fixed;
            background-attachment: fixed;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.2rem;
            text-align: center;
            margin-bottom: 50px;
            color: #fff;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.6);
            position: relative;
        }

        h2::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #ff6b00, #ffd700);
            margin: 15px auto;
            border-radius: 2px;
        }

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 25px;
        }

        .order-card {
            background: rgba(15, 23, 42, 0.92);
            border: 1px solid rgba(255, 107, 0, 0.3);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(40px);
            animation: cardFadeIn 0.8s forwards;
        }

        .order-card:nth-child(1) { animation-delay: 100ms; }
        .order-card:nth-child(2) { animation-delay: 200ms; }
        .order-card:nth-child(3) { animation-delay: 300ms; }
        .order-card:nth-child(4) { animation-delay: 400ms; }

        @keyframes cardFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .order-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 50px rgba(255, 107, 0, 0.25);
            border-color: #ff6b00;
        }

        .order-card::before {
            content: '📦';
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 120px;
            opacity: 0.08;
            transition: all 0.4s ease;
            z-index: -1;
        }

        .order-card:hover::before {
            opacity: 0.15;
            transform: rotate(12deg) scale(1.1);
        }

        .order-card p {
            margin-bottom: 14px;
            font-size: 1.05rem;
        }

        .order-card strong {
            color: #ffdd57;
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            margin-top: 10px;
        }

        .status.Pending { background: #f59e0b; color: #1e2937; }
        .status.Confirmed { background: #22c55e; color: #1e2937; }
        .status.Shipped { background: #3b82f6; color: white; }
        .status.Delivered { background: #10b981; color: white; }

        .view-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 28px;
            background: linear-gradient(90deg, #ff6b00, #ff8c00);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255, 107, 0, 0.3);
        }

        .view-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 107, 0, 0.4);
            background: linear-gradient(90deg, #ff8c00, #ffb300);
        }

        .no-orders {
            text-align: center;
            font-size: 1.4rem;
            color: #94a3b8;
            padding: 80px 20px;
        }

        @media (max-width: 768px) {
            h2 { font-size: 2.5rem; }
            .order-card { padding: 22px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📦 My Orders</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="orders-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="order-card">
                        <p><strong>Order ID:</strong> <?= htmlspecialchars($row["booking_id"]) ?></p>
                        <p><strong>Placed On:</strong> <?= htmlspecialchars($row["booked_date"]) ?></p>
                        <p><strong>Route:</strong> <?= htmlspecialchars($row["scountry"]) ?> → <?= htmlspecialchars($row["rcountry"]) ?></p>
                        <p><strong>Amount:</strong> ₹<?= number_format($row["amount"], 2) ?></p>
                        
                        <p><strong>Status:</strong> 
                            <span class="status <?= htmlspecialchars($row["status"]) ?>">
                                <?= htmlspecialchars($row["status"]) ?>
                            </span>
                        </p>

                        <a href="orderDetails.php?id=<?= htmlspecialchars($row["booking_id"]) ?>" class="view-btn">
                            View Details →
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-orders">
                <p>You haven't placed any orders yet.</p>
                <p style="margin-top:20px; font-size:1.1rem;">Start your first import/export shipment today!</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Optional: Add a tiny scroll reveal enhancement
        document.addEventListener("DOMContentLoaded", () => {
            const cards = document.querySelectorAll('.order-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${100 + index * 80}ms`;
            });
        });
    </script>
</body>
</html>