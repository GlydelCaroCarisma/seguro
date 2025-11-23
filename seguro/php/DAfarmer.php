<?php
session_start();
include 'conn.php';

// Check if DA President is logged in
if (!isset($_SESSION['dapresident_username'])) {
    header("Location: DAPreslog.php");
    exit();
}

// Get logged-in DA President username
$dapresident_username = $_SESSION['dapresident_username'];

// Get DA President's address info
$stmt = $conn->prepare("SELECT barangay, municipality, province FROM tb_dapresident WHERE username = ?");
$stmt->execute([$dapresident_username]);
$dapresident_info = $stmt->fetch(PDO::FETCH_ASSOC);
$dapresident_barangay = $dapresident_info['barangay'];
$dapresident_municipality = $dapresident_info['municipality'];
$dapresident_province = $dapresident_info['province'];

// Approve or Decline farmer request (optional)
if (isset($_POST['action']) && isset($_POST['farmer_id'])) {
    $farmer_id = $_POST['farmer_id'];
    $action = $_POST['action'];

    if ($action == 'approve') {
        $stmt = $conn->prepare("UPDATE tb_farmer SET status = 'Approved' WHERE id = ?");
        $stmt->execute([$farmer_id]);
        echo "<script>alert('Farmer approved successfully!'); window.location.href='DAfarmer.php';</script>";
    } elseif ($action == 'decline') {
        $stmt = $conn->prepare("UPDATE tb_farmer SET status = 'Declined' WHERE id = ?");
        $stmt->execute([$farmer_id]);
        echo "<script>alert('Farmer declined.'); window.location.href='DAfarmer.php';</script>";
    }
}

// Add farmer manually (auto-approved)
if (isset($_POST['add_farmer'])) {
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $barangay = $dapresident_barangay;
    $municipality = $dapresident_municipality;
    $province = $dapresident_province;
    $contact_number = $_POST['contact_number'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $status = "Added by DA President";
    $added_by = $dapresident_username;

    $stmt = $conn->prepare("INSERT INTO tb_farmer 
        (lastname, firstname, middlename, barangay, municipality, province, contact_number, username, password, status, added_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$lastname, $firstname, $middlename, $barangay, $municipality, $province, $contact_number, $username, $password, $status, $added_by]);

    echo "<script>alert('Farmer added successfully!'); window.location.href='DAfarmer.php';</script>";
}

// Delete farmer
if (isset($_POST['delete_farmer'])) {
    $farmer_id = $_POST['farmer_id'];
    $stmt = $conn->prepare("DELETE FROM tb_farmer WHERE id = ? AND added_by = ?");
    $stmt->execute([$farmer_id, $dapresident_username]);
    echo "<script>alert('Farmer deleted successfully!'); window.location.href='DAfarmer.php';</script>";
}

// Update farmer info
if (isset($_POST['update_farmer'])) {
    $id = $_POST['farmer_id'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $contact_number = $_POST['contact_number'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    // Fixed address
    $barangay = $dapresident_barangay;
    $municipality = $dapresident_municipality;
    $province = $dapresident_province;

    $stmt = $conn->prepare("UPDATE tb_farmer SET lastname=?, firstname=?, middlename=?, barangay=?, municipality=?, province=?, contact_number=?, username=?, password=? WHERE id=? AND added_by=?");
    $stmt->execute([$lastname, $firstname, $middlename, $barangay, $municipality, $province, $contact_number, $username, $password, $id, $dapresident_username]);

    echo "<script>alert('Farmer details updated successfully!'); window.location.href='DAfarmer.php';</script>";
}

// Fetch all farmers added by this DA President
$stmt = $conn->prepare("SELECT * FROM tb_farmer WHERE added_by = ? ORDER BY id ASC");
$stmt->execute([$dapresident_username]);
$farmers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Farmers | SeguroSaka</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
body { background-color:#f5f7f4; font-size:22px; line-height:1.7; color:#222; padding:0; }
header { background-color:#4CAF50; color:white; display:flex; justify-content:space-between; align-items:center; padding:25px 6%; flex-wrap:wrap; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.logo{font-size:2.5rem;font-weight:700;}
nav{display:flex;gap:25px;flex-wrap:wrap;}
nav a{color:white;text-decoration:none;font-weight:600;font-size:1.4rem;padding:12px 20px;border-radius:8px;transition:0.3s;}
nav a:hover{background-color:#3c8c40;}
.active{text-decoration:underline;}
.container{padding:40px 8%;}
.btn{padding:12px 20px;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;color:white;margin:2px;}
.add-farmer-btn{background-color:#4CAF50;}
.btn:hover{opacity:0.9;}
.approve{background-color:#4CAF50;}
.decline{background-color:#e53935;}
.edit{background-color:#0288d1;}
.delete{background-color:#d32f2f;}
table{width:100%;border-collapse:collapse;margin-top:25px;background:white;border-radius:10px;overflow:hidden;box-shadow:0 3px 8px rgba(0,0,0,0.1);font-size:1.2rem;}
th,td{padding:16px;text-align:left;border-bottom:1px solid #ddd;}
th{background-color:#4CAF50;color:white;font-size:1.3rem;}
tr:hover{background-color:#f1f1f1;}
.modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;overflow-y:auto;background-color:rgba(0,0,0,0.5);padding:10px;}
.modal-content{background-color:#fff;margin:80px auto;padding:30px;border-radius:15px;width:95%;max-width:700px;max-height:90vh;overflow-y:auto;box-shadow:0 4px 12px rgba(0,0,0,0.3);font-size:1.2rem;}
.modal-content h2{text-align:center;margin-bottom:20px;font-size:1.8rem;color:#2e7d32;}
.modal-content input,.modal-content select{width:100%;padding:14px;margin-bottom:15px;border-radius:8px;border:1px solid #ccc;font-size:1.1rem;}
.close{color:#aaa;float:right;font-size:28px;font-weight:bold;cursor:pointer;}
.close:hover{color:black;}
.modal-content form div{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;}
@media(max-width:768px){header{flex-direction:column;text-align:center;gap:20px;}nav{flex-direction:column;gap:15px;}table,th,td{font-size:1.1rem;padding:14px;}.btn{padding:10px 18px;font-size:1.1rem;}.modal-content{padding:25px;font-size:1.1rem;}.modal-content input{padding:12px;font-size:1rem;} }
@media(max-width:576px){table,th,td{font-size:1rem;padding:12px;}.btn{padding:8px 16px;font-size:1rem;}.modal-content{padding:20px;font-size:1rem;}.modal-content h2{font-size:1.5rem;}.modal-content input{padding:10px;font-size:0.95rem;} }
</style>
</head>
<body>

<header>
  <div class="logo"><b>SeguroSaka</b></div>
  <nav>
    <a href="DAPresDashboard.php"><i class="fas fa-home"></i> Home</a>
    <a href="DAfarmer.php" class="active"><i class="fas fa-users"></i> Farmers</a>
    <a href="dapres_reports.php"><i class="fas fa-file-alt"></i> Reports</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </nav>
</header>

<div class="container">
  <h1>Manage Farmers</h1>
  <button class="add-farmer-btn" onclick="openModal()">+ Add New Farmer</button>

  <!-- Add Farmer Modal -->
  <div id="addFarmerModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2>Add New Farmer (Auto Approved)</h2>
      <form method="POST">
        <div>
          <input type="text" name="lastname" placeholder="Last Name" required>
          <input type="text" name="firstname" placeholder="First Name" required>
          <input type="text" name="middlename" placeholder="Middle Name">
          <input type="text" name="barangay" value="<?= htmlspecialchars($dapresident_barangay); ?>" readonly>
          <input type="text" name="municipality" value="<?= htmlspecialchars($dapresident_municipality); ?>" readonly>
          <input type="text" name="province" value="<?= htmlspecialchars($dapresident_province); ?>" readonly>
          <input type="text" name="contact_number" placeholder="Contact Number" required>
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" name="add_farmer" class="btn add-farmer-btn">Add Farmer</button>
      </form>
    </div>
  </div>

  <!-- Edit Modal -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeEditModal()">&times;</span>
      <h2>Edit Farmer Details</h2>
      <form method="POST">
        <input type="hidden" name="farmer_id" id="edit_id">
        <div>
          <input type="text" name="lastname" id="edit_lastname" placeholder="Last Name" required>
          <input type="text" name="firstname" id="edit_firstname" placeholder="First Name" required>
          <input type="text" name="middlename" id="edit_middlename" placeholder="Middle Name">
          <input type="text" name="barangay" id="edit_barangay" value="<?= htmlspecialchars($dapresident_barangay); ?>" readonly>
          <input type="text" name="municipality" id="edit_municipality" value="<?= htmlspecialchars($dapresident_municipality); ?>" readonly>
          <input type="text" name="province" id="edit_province" value="<?= htmlspecialchars($dapresident_province); ?>" readonly>
          <input type="text" name="contact_number" id="edit_contact" placeholder="Contact Number" required>
          <input type="text" name="username" id="edit_username" placeholder="Username" required>
          <input type="text" name="password" id="edit_password" placeholder="Password" required>
        </div>
        <button type="submit" name="update_farmer" class="btn edit">Update Farmer</button>
      </form>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Full Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Username</th>
        <th>Status</th>
        <th>Action</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php $i = 1; foreach ($farmers as $row): ?>
      <tr>
        <td><?= $i++; ?></td>
        <td><?= htmlspecialchars($row['lastname'] . ', ' . $row['firstname'] . ' ' . $row['middlename']); ?></td>
        <td><?= htmlspecialchars($row['barangay'] . ', ' . $row['municipality'] . ', ' . $row['province']); ?></td>
        <td><?= htmlspecialchars($row['contact_number']); ?></td>
        <td><?= htmlspecialchars($row['username']); ?></td>
        <td>
          <span style="color: blue; font-weight:bold;"><?= htmlspecialchars($row['status']); ?></span>
        </td>
        <td><em>No Action</em></td>
        <td>
          <button class="btn edit" onclick="openEditModal(<?= htmlspecialchars(json_encode($row)); ?>)">Edit</button>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="farmer_id" value="<?= $row['id']; ?>">
            <button type="submit" class="btn delete" name="delete_farmer" onclick="return confirm('Delete this farmer?')">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script>
function openModal(){ document.getElementById("addFarmerModal").style.display="block"; }
function closeModal(){ document.getElementById("addFarmerModal").style.display="none"; }
function closeEditModal(){ document.getElementById("editModal").style.display="none"; }

function openEditModal(farmer){
  document.getElementById("editModal").style.display = "block";
  document.getElementById("edit_id").value = farmer.id;
  document.getElementById("edit_lastname").value = farmer.lastname;
  document.getElementById("edit_firstname").value = farmer.firstname;
  document.getElementById("edit_middlename").value = farmer.middlename;
  document.getElementById("edit_barangay").value = farmer.barangay;
  document.getElementById("edit_municipality").value = farmer.municipality;
  document.getElementById("edit_province").value = farmer.province;
  document.getElementById("edit_contact").value = farmer.contact_number;
  document.getElementById("edit_username").value = farmer.username;
  document.getElementById("edit_password").value = farmer.password;
}

window.onclick=function(e){
  if(e.target==document.getElementById("addFarmerModal")) closeModal();
  if(e.target==document.getElementById("editModal")) closeEditModal();
}
</script>
</body>
</html>