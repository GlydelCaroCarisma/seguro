<?php
session_start();
include 'conn.php';

// Only allow admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../html/adminlog.html");
    exit();
}

// List of 59 barangays in Calinog
$barangays = [
    "Agcalaga Calinog, Iloilo","Aglibacao Calinog, Iloilo","Aglonok Calinog, Iloilo","Alibunan Calinog, Iloilo","Badlan Grande Calinog, Iloilo","Badlan Pequeño Calinog, Iloilo","Badu Calinog, Iloilo",
    "Baje San Julian Calinog, Iloilo","Balaticon Calinog, Iloilo","Banban Grande Calinog, Iloilo","Banban Pequeño Calinog, Iloilo","Barrio Calinog, Iloilo",
    "Binolosan Grande Calinog, Iloilo","Binolosan Pequeño Calinog, Iloilo","Cabagiao Calinog, Iloilo","Cabugao Calinog, Iloilo","Cahigon Calinog, Iloilo","Camalongo Calinog, Iloilo",
    "Canabajan Calinog, Iloilo","Caratagan Calinog, Iloilo","Carvasana Calinog, Iloilo","Dalid Calinog, Iloilo","Datagan Calinog, Iloilo","Gama Grande Calinog, Iloilo","Gama Pequeño Calinog, Iloilo",
    "Garangan Calinog, Iloilo","Guinbonyugan Calinog, Iloilo","Guiso Calinog, Iloilo","Hilwan Calinog, Iloilo","Impalidan Calinog, Iloilo","Ipil Calinog, Iloilo","Jamin-ay Calinog, Iloilo","Lampaya Calinog, Iloilo",
    "Libot Calinog, Iloilo","Lonoy Calinog, Iloilo","Malag-it Calinog, Iloilo","Malaguinabot Calinog, Iloilo","Malapawe Calinog, Iloilo","Malitbog Centro Calinog, Iloilo","Mambiranan Calinog, Iloilo",
    "Manaripay Calinog, Iloilo","Marandig Calinog, Iloilo","Masaroy Calinog, Iloilo","Maspasan Calinog, Iloilo","Nalbugan Calinog, Iloilo","Owak Calinog, Iloilo","Poblacion Centro Calinog, Iloilo",
    "Poblacion Delgado Calinog, Iloilo","Poblacion Ilaya Calinog, Iloilo","Poblacion Rizal Ilaud Calinog, Iloilo","San Nicolas Calinog, Iloilo","Simsiman Calinog, Iloilo",
    "Supanga Calinog, Iloilo","Tabucan Calinog, Iloilo","Tahing Calinog, Iloilo","Tibiao Calinog, Iloilo","Tigbayog Calinog, Iloilo","Toyungan Calinog, Iloilo","Ulayan Calinog, Iloilo"
];

// ADD DA PRESIDENT
if (isset($_POST['add_president'])) {
    $name = $_POST['name'];
    $barangay = $_POST['barangay'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password']; // plain text password

    $stmt = $conn->prepare("INSERT INTO tb_dapresident (name, barangay, contact, email, username, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $barangay, $contact, $email, $username, $password]);

    header("Location: dapresident.php");
    exit();
}

// DELETE DA PRESIDENT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tb_dapresident WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: dapresident.php");
    exit();
}

// UPDATE DA PRESIDENT
if (isset($_POST['edit_president'])) {
    $id = $_POST['edit_id'];
    $name = $_POST['edit_name'];
    $barangay = $_POST['edit_barangay'];
    $contact = $_POST['edit_contact'];
    $email = $_POST['edit_email'];
    $username = $_POST['edit_username'];

    $stmt = $conn->prepare("UPDATE tb_dapresident SET name=?, barangay=?, contact=?, email=?, username=? WHERE id=?");
    $stmt->execute([$name, $barangay, $contact, $email, $username, $id]);
    header("Location: dapresident.php");
    exit();
}

// FETCH ALL DA PRESIDENTS
$stmt = $conn->prepare("SELECT * FROM tb_dapresident ORDER BY id ASC");
$stmt->execute();
$presidents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DA Presidents | SeguroSaka</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
/* --- STYLES --- */
* {margin:0;padding:0;box-sizing:border-box;font-family:'Poppins', sans-serif;}
body{background-color:#f9fdfb;color:#222;display:flex;flex-direction:column;min-height:100vh;font-size:20px;}
header{background-color:#4caf50;padding:30px 5%;color:white;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
.logo{font-size:2.5rem;font-weight:700;}
nav{display:flex;gap:30px;flex-wrap:wrap;}
nav a{color:white;text-decoration:none;font-weight:600;font-size:1.3rem;padding:15px 20px;border-radius:8px;transition:background 0.3s;}
nav .home{text-decoration:underline;}
nav a i{margin-right:10px;}
nav a:hover{background-color:#388e3c;}
.btn{background:#4caf50;color:white;padding:12px 20px;border:none;border-radius:8px;cursor:pointer;font-size:1.3rem;transition:0.3s;}
.btn:hover{background:#388e3c;}
table{width:100%;border-collapse:collapse;margin-top:25px;background:white;font-size:1.2rem;}
th, td{padding:16px;border:1px solid #ccc;text-align:left;}
th{background:#4caf50;color:white;font-size:1.3rem;}
tr:nth-child(even){background:#f2f2f2;}
.action-btns button{border:none;background:none;cursor:pointer;margin-right:8px;font-size:20px;}
.edit{color:#2196F3;}
.delete{color:#f44336;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;padding:10px;z-index:1000;}
.modal-content{background:white;padding:25px;border-radius:12px;width:95%;max-width:550px;font-size:1.2rem;}
.modal-content h3{margin-bottom:20px;text-align:center;color:#2e7d32;font-size:1.8rem;}
.modal-content input, .modal-content select{width:100%;padding:14px;margin:10px 0;border:1px solid #ccc;border-radius:8px;font-size:1.1rem;}
.modal-content .form-btns{text-align:center;margin-top:20px;}
.close{background:#f44336;color:white;border:none;padding:10px 18px;border-radius:8px;cursor:pointer;font-size:1.1rem;}
.close:hover{background:#d32f2f;}
@media(max-width:768px){header{flex-direction:column;text-align:center;gap:20px;}nav{flex-direction:column;gap:15px;}table, th, td{font-size:1.1rem;padding:14px;}.btn{padding:10px 16px;font-size:1.2rem;} }
@media(max-width:576px){table, th, td{font-size:1rem;padding:12px;}.btn{padding:8px 14px;font-size:1.1rem;}.modal-content{font-size:1rem;padding:20px;}.modal-content input,.modal-content select{padding:12px;font-size:1rem;}.modal-content h3{font-size:1.5rem;} }
</style>
</head>
<body>

<header>
    <div class="logo">SeguroSaka</div>
    <nav>
        <a href="admindashboard.php"><i class="fas fa-home"></i> Home</a>
        <a href="dapresident.php" class="active"><i class="fas fa-user-tie"></i> DA President</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</header>

<h1 style="text-align:center; color:#2e7d32;">Manage DA Presidents</h1>

<div style="text-align:left; margin-bottom:10px;">
    <button class="btn" onclick="openModal('addModal')"><i class="fas fa-plus"></i> Add DA President</button>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Barangay</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Username</th>
    <th></th>
</tr>
<?php foreach($presidents as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= htmlspecialchars($p['name']) ?></td>
    <td><?= htmlspecialchars($p['barangay']) ?></td>
    <td><?= htmlspecialchars($p['contact']) ?></td>
    <td><?= htmlspecialchars($p['email']) ?></td>
    <td><?= htmlspecialchars($p['username']) ?></td>
    <td class="action-btns">
        <button class="edit" onclick='editModal(<?= json_encode([
            'id'=>$p['id'],
            'name'=>$p['name'],
            'barangay'=>$p['barangay'],
            'contact'=>$p['contact'],
            'email'=>$p['email'],
            'username'=>$p['username']
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'><i class="fas fa-edit"></i></button>
        <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete this DA President?')">
            <button class="delete"><i class="fas fa-trash"></i></button>
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<!-- ADD MODAL -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <h3>Add DA President</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <select name="barangay" required>
                <option value="">Select Barangay</option>
                <?php foreach($barangays as $b): ?>
                    <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="contact" placeholder="Contact Number" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="form-btns">
                <button type="submit" name="add_president" class="btn">Add</button>
                <button type="button" class="close" onclick="closeModal('addModal')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <h3>Edit DA President</h3>
        <form method="POST">
            <input type="hidden" name="edit_id" id="edit_id">
            <input type="text" name="edit_name" id="edit_name" placeholder="Full Name" required>
            <select name="edit_barangay" id="edit_barangay" required>
                <option value="">Select Barangay</option>
                <?php foreach($barangays as $b): ?>
                    <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="edit_contact" id="edit_contact" placeholder="Contact Number" required>
            <input type="email" name="edit_email" id="edit_email" placeholder="Email" required>
            <input type="text" name="edit_username" id="edit_username" placeholder="Username" required>
            <div class="form-btns">
                <button type="submit" name="edit_president" class="btn">Update</button>
                <button type="button" class="close" onclick="closeModal('editModal')">Cancel</button>
            </div>
        </form>
    </div>
</div>


<script>
function openModal(id){ document.getElementById(id).style.display='flex'; }
function closeModal(id){ document.getElementById(id).style.display='none'; }

function editModal(data){
    openModal('editModal');
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_name').value = data.name;
    document.getElementById('edit_contact').value = data.contact;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_username').value = data.username;

    const select = document.getElementById('edit_barangay');
    Array.from(select.options).forEach((option, index) => {
        if(option.value === data.barangay){
            select.selectedIndex = index;
        }
    });
}

// Close modal when clicking outside
window.onclick = function(event){
    if(event.target.classList.contains('modal')){
        event.target.style.display = 'none';
    }
}
</script>

</body>
</html>