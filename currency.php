<?php
// STEP 1: Fetch all currencies
$response = file_get_contents("https://open.er-api.com/v6/latest/USD");
$data = json_decode($response, true);

// get all currency codes
$currencies = array_keys($data["rates"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Currency Converter</title>
    <link rel="stylesheet" href="https://classless.de/classless.css">
    
</head>
<body>

<h2>🌍 Currency Converter</h2>

<form method="post">

    <input type="number" name="amount" placeholder="Enter amount" required>

    <br>

    <!-- FROM -->
    <select name="from">
        <?php foreach ($currencies as $currency): ?>
            <option value="<?= $currency ?>"><?= $currency ?></option>
        <?php endforeach; ?>
    </select>

    <br>

    <!-- TO -->
    <select name="to">
        <?php foreach ($currencies as $currency): ?>
            <option value="<?= $currency ?>"><?= $currency ?></option>
        <?php endforeach; ?>
    </select>

    <br>

    <button>Convert</button>

</form>

<?php
// STEP 2: Conversion logic
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $amount = $_POST["amount"];
    $from = $_POST["from"];
    $to = $_POST["to"];

    // API call for selected base currency
    $url = "https://open.er-api.com/v6/latest/$from";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $rate = $data["rates"][$to];

    $result = $amount * $rate;

    echo "<h3>💱 $amount $from = $result $to</h3>";
}
?>

</body>
</html>