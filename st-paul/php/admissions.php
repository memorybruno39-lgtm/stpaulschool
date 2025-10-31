<?php
require 'db.php';
require 'inc_header.php';
?>

<script>document.getElementById('page-title').innerText = 'Admissions 2025';</script>

<div class="container my-5">
  <h2 class="mb-4 text-center fw-bold text-success">Select the Application Form for 2025 Session of Your Choice</h2>

  <!-- Selection buttons -->
  <div class="text-center mb-4">
    <button class="btn btn-outline-success mx-2" id="btnS1">Senior One Application Form</button>
    <button class="btn btn-outline-primary mx-2" id="btnS5">Senior Five Application Form</button>
  </div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_applied = $_POST['class_applied'] ?? 'Unknown';

    // Personal info
    $first_name = $_POST['first_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $combination = $_POST['combination'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $age = $_POST['age'] ?? '';
    $place_of_birth = $_POST['place_of_birth'] ?? '';
    $lc1 = $_POST['lc1'] ?? '';
    $sub_county = $_POST['sub_county'] ?? '';
    $county = $_POST['county'] ?? '';
    $district = $_POST['district'] ?? '';
    $parent_name = $_POST['parent_name'] ?? '';
    $occupation = $_POST['occupation'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $religion = $_POST['religion'] ?? '';

    // Exam info
    $year = $_POST['year'] ?? '';
    $former_school = $_POST['former_school'] ?? '';
    $olevel_school = $_POST['olevel_school'] ?? '';
    $total_agg = $_POST['total_agg'] ?? '';
    $division = $_POST['division'] ?? '';
    $result = $_POST['result'] ?? '';
    $declaration = $_POST['declaration'] ?? '';

    // Scores
    $subjects = [
        'english','mathematics','integrated_science','social_studies','biology','chemistry','physics',
        'geography','history_political_edu','entrepreneurship','agriculture','literature_english',
        'kiswahili','runyankole_rukiga','fine_art','physical_education','ict'
    ];
    $scores = [];
    foreach($subjects as $subj){
        $scores[$subj] = $_POST[$subj] ?? null;
    }

    // PDF as BLOB
    $results_pdf = null;
    if (!empty($_FILES['results_file']['tmp_name'])) {
        $results_pdf = file_get_contents($_FILES['results_file']['tmp_name']);
    }

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO applications 
        (class_applied, first_name, middle_name, last_name, combination, dob, age, place_of_birth, lc1, sub_county, county, district, parent_name, occupation, contact, religion, year, former_school, olevel_school, total_agg, division, result, declaration, english, mathematics, integrated_science, social_studies, biology, chemistry, physics, geography, history_political_edu, entrepreneurship, agriculture, literature_english, kiswahili, runyankole_rukiga, fine_art, physical_education, ict, results_pdf, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    $stmt->execute([
        $class_applied, $first_name, $middle_name, $last_name, $combination, $dob, $age, $place_of_birth, $lc1, $sub_county, $county, $district, $parent_name, $occupation, $contact, $religion, $year, $former_school, $olevel_school, $total_agg, $division, $result, $declaration,
        $scores['english'], $scores['mathematics'], $scores['integrated_science'], $scores['social_studies'], $scores['biology'], $scores['chemistry'], $scores['physics'], $scores['geography'], $scores['history_political_edu'], $scores['entrepreneurship'], $scores['agriculture'], $scores['literature_english'], $scores['kiswahili'], $scores['runyankole_rukiga'], $scores['fine_art'], $scores['physical_education'], $scores['ict'],
        $results_pdf
    ]);

    echo '<div class="alert alert-success text-center mt-4">✅ Thank you! Your application has been submitted successfully.</div>';
}
?>

<!-- ===== S1 FORM ===== -->
<form id="formS1" method="POST" class="p-3 bg-light rounded shadow-lg d-none" enctype="multipart/form-data">
  <h4 class="text-success fw-bold mb-3">S1 Application Form</h4>
  <input type="hidden" name="class_applied" value="Senior One">

  <div class="row g-3">
    <!-- SECTION A: Personal Info -->
    <div class="col-md-4"><label>First Name *</label><input type="text" name="first_name" class="form-control" required></div>
    <div class="col-md-4"><label>Middle Name</label><input type="text" name="middle_name" class="form-control"></div>
    <div class="col-md-4"><label>Last Name *</label><input type="text" name="last_name" class="form-control" required></div>
    <div class="col-md-4"><label>Date of Birth *</label><input type="date" name="dob" class="form-control" required></div>
    <div class="col-md-2"><label>Age *</label><input type="number" name="age" class="form-control" required></div>
    <div class="col-md-6"><label>Place of Birth *</label><input type="text" name="place_of_birth" class="form-control" required></div>
    <div class="col-md-4"><label>LC1 *</label><input type="text" name="lc1" class="form-control"></div>
    <div class="col-md-4"><label>Sub-County *</label><input type="text" name="sub_county" class="form-control"></div>
    <div class="col-md-4"><label>County *</label><input type="text" name="county" class="form-control"></div>
    <div class="col-md-4"><label>District *</label><input type="text" name="district" class="form-control" required></div>
    <div class="col-md-6"><label>Parent/Guardian Name *</label><input type="text" name="parent_name" class="form-control" required></div>
    <div class="col-md-6"><label>Occupation</label><input type="text" name="occupation" class="form-control"></div>
    <div class="col-md-6"><label>Contact *</label><input type="text" name="contact" class="form-control" required></div>
    <div class="col-md-6"><label>Religion</label><input type="text" name="religion" class="form-control"></div>

    <!-- SECTION B: PLE Performance -->
    <div class="col-md-4"><label>Year *</label><input type="number" name="year" class="form-control" required></div>
    <div class="col-md-8"><label>Former School *</label><input type="text" name="former_school" class="form-control" required></div>
    <div class="col-md-3"><label>English *</label><input type="text" name="english" class="form-control"></div>
    <div class="col-md-3"><label>Mathematics *</label><input type="text" name="mathematics" class="form-control"></div>
    <div class="col-md-3"><label>Integrated Science *</label><input type="text" name="integrated_science" class="form-control"></div>
    <div class="col-md-3"><label>Social Studies *</label><input type="text" name="social_studies" class="form-control"></div>
    <div class="col-md-3"><label>Total Aggregate *</label><input type="number" name="total_agg" class="form-control"></div>
    <div class="col-md-3"><label>Division *</label><select name="division" class="form-select" required>
        <option value="">--Select--</option>
        <option>First</option>
        <option>Second</option>
        <option>Third</option>
        <option>Fourth</option>
    </select></div>

    <!-- UPLOAD RESULTS BEFORE DECLARATION -->
    <div class="col-md-12">
      <label>Upload Results Document max 4 Mbs (PDF only)</label>
      <input type="file" name="results_file" class="form-control" accept=".pdf" required>
    </div>

    <div class="col-md-12">
      <label>Declaration *</label>
      <select name="declaration" class="form-select" required>
        <option value="">--Select--</option>
        <option>Yes</option>
        <option>No</option>
      </select>
    </div>
  </div>

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-success px-5 py-2">Submit S1 Application</button>
    <button type="reset" class="btn btn-danger px-4 py-2 ms-2">Clear Form</button>
  </div>
</form>

<!-- ===== S5 FORM ===== -->
<form id="formS5" method="POST" class="p-3 bg-light rounded shadow-lg d-none" enctype="multipart/form-data">
  <h4 class="text-primary fw-bold mb-3">S5 Application Form</h4>
  <input type="hidden" name="class_applied" value="Senior Five">

  <div class="row g-3">
    <!-- SECTION A: Personal Info -->
    <div class="col-md-4"><label>First Name *</label><input type="text" name="first_name" class="form-control" required></div>
    <div class="col-md-4"><label>Middle Name</label><input type="text" name="middle_name" class="form-control"></div>
    <div class="col-md-4"><label>Last Name *</label><input type="text" name="last_name" class="form-control" required></div>
    <div class="col-md-4"><label>Combination Applied For *</label><input type="text" name="combination" class="form-control"></div>
    <div class="col-md-4"><label>Date of Birth *</label><input type="date" name="dob" class="form-control" required></div>
    <div class="col-md-2"><label>Age *</label><input type="number" name="age" class="form-control" required></div>
    <div class="col-md-6"><label>Place of Birth *</label><input type="text" name="place_of_birth" class="form-control" required></div>
    <div class="col-md-4"><label>LC1 *</label><input type="text" name="lc1" class="form-control"></div>
    <div class="col-md-4"><label>Sub-County *</label><input type="text" name="sub_county" class="form-control"></div>
    <div class="col-md-4"><label>County *</label><input type="text" name="county" class="form-control"></div>
    <div class="col-md-4"><label>District *</label><input type="text" name="district" class="form-control" required></div>
    <div class="col-md-6"><label>Parent/Guardian Name *</label><input type="text" name="parent_name" class="form-control" required></div>
    <div class="col-md-6"><label>Occupation</label><input type="text" name="occupation" class="form-control"></div>
    <div class="col-md-6"><label>Contact *</label><input type="text" name="contact" class="form-control" required></div>
    <div class="col-md-6"><label>Religion</label><input type="text" name="religion" class="form-control"></div>

    <!-- SECTION B: O-Level Performance -->
    <div class="col-md-4"><label>Year *</label><input type="number" name="year" class="form-control" required></div>
    <div class="col-md-8"><label>Secondary School Attended *</label><input type="text" name="olevel_school" class="form-control"></div>

    <?php
    $s5_subjects = ['english','mathematics','biology','chemistry','physics','geography','history_political_edu','entrepreneurship','agriculture','literature_english','kiswahili','runyankole_rukiga','fine_art','physical_education','ict'];
foreach($s5_subjects as $subj){
    $label = ucwords(str_replace('_',' ',$subj));
    echo '<div class="col-md-3"><label>'.$label.' *</label><select name="'.$subj.'" class="form-select" required>
        <option value="">-- Select Score --</option>
        <option>A</option>
        <option>B</option>
        <option>C</option>
        <option>D</option>
        <option>E</option>
        <option>F</option>
        <option>N/A</option>
    </select></div>';
}
    ?>

    <div class="col-md-3"><label>Total Aggregate *</label><input type="number" name="total_agg" class="form-control"></div>
    <div class="col-md-3"><label>Result *</label><input type="text" name="result" class="form-control"></div>

    <!-- UPLOAD RESULTS BEFORE DECLARATION -->
    <div class="col-md-12">
      <label>Upload Results Document (PDF only) max 4 Mbs</label>
      <input type="file" name="results_file" class="form-control" accept=".pdf" required>
    </div>

    <div class="col-md-12">
      <label>Is this Information True? *</label>
      <select name="declaration" class="form-select" required>
        <option value="">--Select--</option>
        <option>Yes</option>
        <option>No</option>
      </select>
    </div>
  </div>

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-primary px-5 py-2">Submit S5 Application</button>
    <button type="reset" class="btn btn-danger px-4 py-2 ms-2">Clear Form</button>
  </div>
</form>

<script>
const btnS1 = document.getElementById('btnS1');
const btnS5 = document.getElementById('btnS5');
const formS1 = document.getElementById('formS1');
const formS5 = document.getElementById('formS5');

btnS1.onclick = () => { formS1.classList.remove('d-none'); formS5.classList.add('d-none'); };
btnS5.onclick = () => { formS5.classList.remove('d-none'); formS1.classList.add('d-none'); };
</script>

<style>
form label { color: #222; font-weight: 500; }
form input, form select { border-radius: 8px; width: 100%; }
form button { transition: all 0.3s ease; }
form button:hover { transform: scale(1.05); }
</style>

<?php require 'inc_footer.php'; ?>
