<?php
session_start();
include 'conn.php';

// Check if the farmer is logged in
if (!isset($_SESSION['farmer_id'])) {
    header("Location: ../html/login.html");
    exit();
}

$farmer_id = $_SESSION['farmer_id'];
$farmer_name = $_SESSION['farmer_username'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO damage_reports
            (farmer_id, farmer_name, date_of_damage, damage_type, description, photo)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        // Handle file upload
        $photo_name = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $photo_name = time() . "_" . $_FILES['photo']['name'];
            move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/" . $photo_name);
        }

        $stmt->execute([
            $farmer_id,
            $farmer_name,
            $_POST['date_of_damage'],
            $_POST['damage_type'],
            $_POST['description'],
            $photo_name
        ]);

        echo "<script>alert('Damage report submitted successfully!');</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report Damage | SeguroSaka</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6f3; margin:0; padding:0; }
    header { background:#4CAF50; color:white; padding:20px; text-align:center; font-size:1.5rem; }
    .container { max-width:800px; margin:40px auto; padding:20px; background:white; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
    h2 { color:#2e7d32; margin-bottom:20px; }
    label { display:block; margin-top:15px; font-weight:600; }
    input[type=text], input[type=date], select, textarea { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; }
    textarea { resize:vertical; height:100px; }
    button { background:#2e7d32; color:white; padding:12px 20px; margin-top:20px; border:none; border-radius:6px; cursor:pointer; font-size:16px; }
    button:hover { background:#1b4f23; }
</style>
</head>
<body>

<header>Report Damage</header>

<div class="container">
    <h2>Hello, Farmer <?= htmlspecialchars($farmer_name); ?>!</h2>
    <p>Use this form to report damage to your rice field.</p>

    <form method="POST" enctype="multipart/form-data">
        <label>Date of Reporting Damage</label>
        <input type="date" name="date_of_damage" required>

        <label>Damage Type</label>
        <select name="damage_type" required>
            <option disabled selected>Select Damage Type</option>

            <optgroup label="🌪 Weather-Related Damage">
                <option value="Typhoon">Typhoon</option>
                <option value="Strong Winds">Strong Winds</option>
                <option value="Flood">Flood</option>
                <option value="Submergence">Submergence</option>
                <option value="Drought (El Niño)">Drought (El Niño)</option>
                <option value="Hailstorm">Hailstorm</option>
                <option value="Landslide / Mudslide">Landslide / Mudslide</option>
                <option value="Saltwater Intrusion">Saltwater Intrusion</option>
            </optgroup>

            <optgroup label="🐛 Pest Damage">
                <option value="Rice Black Bug">Rice Black Bug</option>
                <option value="Brown Planthopper">Brown Planthopper</option>
                <option value="Stem Borer">Stem Borer</option>
                <option value="Rice Leaf Folder">Rice Leaf Folder</option>
                <option value="Armyworm">Armyworm</option>
                <option value="Cutworm">Cutworm</option>
                <option value="Rice Bug (Dangaw)">Rice Bug (Dangaw)</option>
                <option value="Golden Apple Snail (Kuhol)">Golden Apple Snail (Kuhol)</option>
                <option value="Rodent Damage (Rats)">Rodent Damage (Rats)</option>
            </optgroup>

            <optgroup label="🦠 Disease Damage">
                <option value="Rice Blast">Rice Blast</option>
                <option value="Bacterial Blight">Bacterial Blight</option>
                <option value="Tungro Virus">Tungro Virus</option>
                <option value="Sheath Blight">Sheath Blight</option>
                <option value="Sheath Rot">Sheath Rot</option>
                <option value="Dirty Panicle Disease">Dirty Panicle Disease</option>
                <option value="Foot Rot">Foot Rot</option>
                <option value="Narrow Brown Leaf Spot">Narrow Brown Leaf Spot</option>
            </optgroup>

            <optgroup label="🐄 Animal Damage">
                <option value="Stray Cattle">Stray Cattle</option>
                <option value="Stray Carabao">Stray Carabao</option>
                <option value="Goats / Sheep">Goats / Sheep</option>
                <option value="Bird Damage">Bird Damage</option>
                <option value="Wild Animals">Wild Animals</option>
            </optgroup>

            <optgroup label="🧪 Chemical Damage">
                <option value="Herbicide Drift">Herbicide Drift</option>
                <option value="Pesticide Burn">Pesticide Burn</option>
                <option value="Over-Fertilization">Over-Fertilization</option>
                <option value="Chemical Spill">Chemical Spill</option>
            </optgroup>

            <optgroup label="👷 Human-Induced Damage">
                <option value="Machinery Damage">Machinery Damage</option>
                <option value="Intentional Burning">Intentional Burning</option>
                <option value="Field Encroachment">Field Encroachment</option>
            </optgroup>

            <option value="Other">Other (Specify in description)</option>
        </select>

        <label>Description / Details</label>
        <textarea name="description" placeholder="Provide additional details about the damage..." required></textarea>

        <label>Capture Photo</label>
        <input type="file" name="photo" accept="image/*" capture="environment" required>

        <button type="submit">Submit Report</button>
    </form>
</div>

</body>
</html>
