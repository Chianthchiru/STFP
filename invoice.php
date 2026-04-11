<?php
ob_start();

error_reporting(E_ALL);   // 🔥 enable errors for now
ini_set('display_errors',1);

require 'vendor/autoload.php';
require 'database.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

// ✅ FIX 1: SUPPORT BOTH id & booking_id
$booking_id = isset($_GET['id']) 
    ? intval($_GET['id']) 
    : intval($_GET['booking_id']);

// ✅ SAFE QUERY
$stmt = $mysqli->prepare("SELECT * FROM booking WHERE booking_id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// ❗ DEBUG (remove later)
// echo "<pre>"; print_r($data); exit;

// ✅ FROM
$from = $data['sname'] . "<br>" .
        $data['saddress'] . "<br>Email: " . $data['semail'] . "<br>Phone: " . $data['sphone'];

// ✅ TO
$to = $data['rname'] . "<br>" .
      $data['raddress'] . "<br>Email: " . $data['remail'] . "<br>Phone: " . $data['rphone'];


// ✅ FIX 2: SAFE GOODS TYPE
$goods = !empty($data['goods_type']) ? $data['goods_type'] : 'Not Available';

// ✅ ROWS
$rows = "
<tr>
<td>$goods</td>
<td>{$data['package_type']}</td>
<td>{$data['quantity']}</td>
<td>{$data['weight']}</td>
<td>{$data['dimension']}</td>
<td>₹{$data['amount']}</td>
</tr>
";

$total = $data['amount'];
$html = "
<style>
body { font-family: Arial; }
.left { float:left; width:50%; }
.right { float:right; width:50%; text-align:right; }
.clear { clear:both; }

table { width:100%; border-collapse:collapse; margin-top:20px; }
table, th, td { border:1px solid black; }
th, td { padding:10px; }

.total { text-align:right; margin-top:20px; font-size:18px; }
</style>

<h2 style='text-align:center;'>INVOICE</h2>

<div class='left'>
<strong>From:</strong><br>$from
</div>

<div class='right'>
<strong>To:</strong><br>$to
</div>

<div class='clear'></div>

<table>
<tr>
<th>Goods</th>
<th>Package</th>
<th>Qty</th>
<th>Weight</th>
<th>Dimension</th>
<th>Amount</th>
</tr>

$rows

</table>

<div class='total'>
<strong>Total: ₹$total</strong>
</div>
";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();


ob_end_clean();
// Download PDF
$dompdf->stream("invoice.pdf", ["Attachment" => true]);
exit;


?>