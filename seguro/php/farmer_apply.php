<?php
session_start();
include 'conn.php'; // PDO connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO farmer_applications (
                last_name, first_name, middle_name, barangay, municipality, province,
                sex, date_of_birth, age, bank_name, cellphone, bank_account, bank_branch,
                pwd, pwd_specify, indigenous, indigenous_specify, civil_status, spouse_name,
                beneficiary_name, beneficiary_age, beneficiary_relation, farm_location,
                boundary_north, boundary_south, boundary_east, boundary_west, boundary_southeast,
                variety, planting_method, date_sowing, date_planting, date_harvest, land_category,
                soil_type, topography, irrigation_source, tenurial_status, crop, type_of_cover,
                application_type, lender, date_applied
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([
            $_POST['last_name'], $_POST['first_name'], $_POST['middle_name'],
            $_POST['barangay'], $_POST['municipality'], $_POST['province'],
            $_POST['sex'], $_POST['date_of_birth'], $_POST['age'], $_POST['bank_name'],
            $_POST['cellphone'], $_POST['bank_account'], $_POST['bank_branch'],
            $_POST['pwd'], $_POST['pwd_specify'], $_POST['indigenous'], $_POST['indigenous_specify'],
            $_POST['civil_status'], $_POST['spouse_name'], $_POST['beneficiary_name'],
            $_POST['beneficiary_age'], $_POST['beneficiary_relation'], $_POST['farm_location'],
            $_POST['boundary_north'], $_POST['boundary_south'], $_POST['boundary_east'],
            $_POST['boundary_west'], $_POST['boundary_southeast'], $_POST['variety'],
            $_POST['planting_method'], $_POST['date_sowing'], $_POST['date_planting'],
            $_POST['date_harvest'], $_POST['land_category'], $_POST['soil_type'],
            $_POST['topography'], $_POST['irrigation_source'], $_POST['tenurial_status'],
            $_POST['crop'], $_POST['type_of_cover'], $_POST['application_type'], $_POST['lender'],
            $_POST['date_applied']
        ]);

        // Redirect to farmerdashboard.php after successful submission
        header("Location: farmerdashboard.php");
        exit();

    } catch (PDOException $e) {
        echo "<script>alert('Error saving data: ".$e->getMessage()."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Application for Crop Insurance</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; margin:20px; background:#f4f8f7; color:#333; }
.center { text-align:center; }
.form-section { background:#fff; padding:20px; border-radius:10px; margin-bottom:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
input[type=text], input[type=date], input[type=number], select { width:95%; padding:8px; margin:5px 0; border:1px solid #bbb; border-radius:6px; }
input:focus, select:focus { border-color:#3d9970; box-shadow:0 0 3px #3d9970; outline:none; }
h3,h4 { color:#0a472e; }
button { padding:10px 25px; background:#0a472e; color:white; border:none; border-radius:6px; cursor:pointer; font-size:16px; }
button:hover { background:#12693f; }
table { width:100%; border-collapse:collapse; margin-top:10px; }
th,td { padding:10px; border:1px solid #ccc; vertical-align:top; }
label { font-weight:600; display:block; margin-top:5px; }
</style>
</head>
<body>

<form method="POST" onsubmit="return validateForm();">
  <div class="center">
    <p>PHILIPPINE CROP INSURANCE CORPORATION<br>Region _______</p>
    <h3>APPLICATION FOR CROP INSURANCE</h3>
    <p>(Individual Application)</p>
  </div>

  <div class="form-section">
    <label>Application Type</label>
    <select name="application_type"><option>New</option><option>Renewal</option></select>
    <label>Lender</label><input type="text" name="lender">
    <label>Date Applied</label><input type="date" name="date_applied">
  </div>

  <div class="form-section">
    <label>Crop</label><select name="crop"><option>Rice</option><option>Corn</option></select>
    <p>Sir/Madam,<br>I hereby apply for crop insurance coverage under the terms and conditions of the Master Policy Contract and Rules and Regulations of the Philippine Crop Insurance Corporation.</p>
  </div>

  <div class="form-section">
    <h4>I. BASIC INFORMATION</h4>
    <p><strong>A. The Farmer</strong></p>
    <table>
      <tr>
        <td><label>Last Name</label><input type="text" name="last_name"></td>
        <td><label>First Name</label><input type="text" name="first_name"></td>
        <td><label>Middle Name</label><input type="text" name="middle_name"></td>
      </tr>
      <tr>
        <td><label>Barangay</label><input type="text" name="barangay"></td>
        <td><label>Municipality</label><input type="text" name="municipality"></td>
        <td><label>Province</label><input type="text" name="province"></td>
      </tr>
      <tr>
        <td><label>Sex</label>
          <select name="sex"><option>Male</option><option>Female</option></select>
        </td>
        <td><label>Date of Birth</label><input type="date" name="date_of_birth" id="dob"></td>
        <td><label>Age</label><input type="number" name="age" id="age" readonly></td>
      </tr>
      <tr>
        <td><label>Bank Name</label><input type="text" name="bank_name"></td>
        <td><label>Cellphone</label><input type="text" name="cellphone"></td>
        <td><label>Bank Account No.</label><input type="text" name="bank_account"></td>
      </tr>
      <tr>
        <td><label>Bank Branch</label><input type="text" name="bank_branch"></td>
        <td><label>PWD</label>
          <select name="pwd" id="pwd_select" onchange="toggleSpecify('pwd')"><option>No</option><option>Yes</option></select>
          <input type="text" name="pwd_specify" id="pwd_specify" placeholder="Specify PWD" style="display:none; margin-top:5px;">
        </td>
        <td><label>Indigenous</label>
          <select name="indigenous" id="indigenous_select" onchange="toggleSpecify('indigenous')"><option>No</option><option>Yes</option></select>
          <input type="text" name="indigenous_specify" id="indigenous_specify" placeholder="Specify" style="display:none; margin-top:5px;">
        </td>
      </tr>
      <tr><td colspan="3"><label>Civil Status</label><select name="civil_status"><option>Single</option><option>Married</option><option>Widow/er</option><option>Separated</option></select></td></tr>
      <tr><td colspan="3"><label>Spouse Name</label><input type="text" name="spouse_name"></td></tr>
      <tr><td colspan="3"><label>Legal Beneficiary</label>
        <input type="text" name="beneficiary_name" placeholder="Name">
        <input type="number" name="beneficiary_age" placeholder="Age" style="width:15%">
        <input type="text" name="beneficiary_relation" placeholder="Relation" style="width:25%">
      </td></tr>
    </table>
  </div>

  <div class="form-section">
    <strong>B. The Farm</strong>
    <table>
      <tr><td><label>Farm Location</label><input type="text" name="farm_location"></td></tr>
      <tr>
        <td><label>Boundaries</label>
          <input type="text" name="boundary_north" placeholder="North"><br>
          <input type="text" name="boundary_south" placeholder="South"><br>
          <input type="text" name="boundary_east" placeholder="East"><br>
          <input type="text" name="boundary_west" placeholder="West"><br>
          <input type="text" name="boundary_southeast" placeholder="Southeast">
        </td>
      </tr>
      <tr><td><label>Variety</label><input type="text" name="variety"></td></tr>
      <tr><td><label>Planting Method</label><select name="planting_method"><option>DS</option><option>TP</option></select></td></tr>
      <tr><td><label>Date of Sowing</label><input type="date" name="date_sowing"></td></tr>
      <tr><td><label>Date of Planting</label><input type="date" name="date_planting"></td></tr>
      <tr><td><label>Date of Harvest</label><input type="date" name="date_harvest"></td></tr>
      <tr><td><label>Land Category</label><select name="land_category"><option>IR</option><option>RF</option><option>UL</option></select></td></tr>
      <tr><td><label>Soil Type</label><select name="soil_type"><option>CL</option><option>SCL</option><option>SiL</option><option>SaL</option><option>Others</option></select></td></tr>
      <tr><td><label>Topography</label><select name="topography"><option>Flat</option><option>Rolling</option><option>Hilly</option></select></td></tr>
      <tr><td><label>Irrigation Source</label><select name="irrigation_source"><option>NIA/CIS</option><option>DW</option><option>SWIP</option><option>STW</option></select></td></tr>
      <tr><td><label>Tenurial Status</label><select name="tenurial_status"><option>Owner</option><option>Lessee</option></select></td></tr>
    </table>
  </div>

  <div class="form-section">
    <strong>C. The Coverage</strong>
    <label>Type of Cover</label><select name="type_of_cover"><option>Multi-Risk</option><option>Natural Disaster</option></select>
  </div>

  <div class="form-section center">
    <h4>II. CERTIFICATION</h4>
    <p>I hereby certify that the above information are true and correct to the best of my knowledge.</p>
    <p>_________________________________________<br>
    Signature / Thumb Mark over Printed Name<br>
    <em>Farmer - Applicant</em></p>
    <button type="submit">Submit Application</button>
  </div>
</form>

<script>
function validateForm(){
    if(!document.querySelector('[name="last_name"]').value.trim()){ alert("Please fill out the last name."); return false; }
    return true;
}

document.getElementById('dob').addEventListener('change', function(){
    const dob = new Date(this.value); const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    if(today.getMonth()<dob.getMonth()||(today.getMonth()===dob.getMonth()&&today.getDate()<dob.getDate())) age--;
    document.getElementById('age').value = age;
});

function toggleSpecify(field){
    const select = document.getElementById(field+'_select');
    const input = document.getElementById(field+'_specify');
    input.style.display = select.value==='Yes'?'block':'none';
}
</script>

</body>
</html>
