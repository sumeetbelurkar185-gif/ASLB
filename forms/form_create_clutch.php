<?php
// forms/form_food_stock.php
require_once("../includes/db.php");
require_once("../auth/auth_check.php");
require_once("../includes/header.php");
require_once("../includes/navbar.php");

// Auto-generate next clutch ID (e.g., C001)
$stmt = $pdo->query("SELECT clutch_id FROM clutch ORDER BY clutch_id DESC LIMIT 1");
$lastId = $stmt->fetchColumn();
$nextId = 'C001';
if ($lastId) {
    $num = (int)substr($lastId, 1) + 1;
    $nextId = 'C' . str_pad($num, 3, '0', STR_PAD_LEFT);
}

// Fetch species names for dropdown
$species = $pdo->query("SELECT DISTINCT species_name FROM bird_reference ORDER BY species_name ASC")->fetchAll();
?>
<link rel="stylesheet" href="../assets/css/global.css">
<div class="container mt-5">

    <div class="card animate-fade">

        <h4 class="mb-4 page-title">Create New Clutch</h4>

        <form method="POST" action="process_clutch_create.php" id="clutchForm">

        <div class="form-group">
            <label>Clutch ID:</label>
            <input type="text" name="clutch_id" class="form-control" value="<?= $nextId ?>" readonly>
        </div>

        <div class="form-group">
            <label>Species Name:</label>
            <select name="species_name" id="species_name" class="form-control" required>
                <option value="">-- Select Species --</option>
                <?php foreach ($species as $sp): ?>
                    <option value="<?= htmlspecialchars($sp['species_name']) ?>"><?= htmlspecialchars($sp['species_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Father Bird:</label>
            <select name="father_bird_id" id="father_bird_id" class="form-control" disabled required>
                <option value="">-- Select Species First --</option>
            </select>
            <div id="father_details" class="border rounded p-2 mt-2 small text-muted"></div>
        </div>

        <div class="form-group">
            <label>Mother Bird:</label>
            <select name="mother_bird_id" id="mother_bird_id" class="form-control" disabled required>
                <option value="">-- Select Species First --</option>
            </select>
            <div id="mother_details" class="border rounded p-2 mt-2 small text-muted"></div>
        </div>

        <div class="form-group">
            <label>Start Date:</label>
            <input type="date" name="start_date" class="form-control" max="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <button type="button" class="btn btn-info" id="checkBtn">Check Compatibility</button>
            <span id="checkResult" class="ml-3 font-weight-bold"></span>
        </div>

        <button type="submit" class="btn btn-success" id="submitBtn" disabled>Create Clutch</button>
        <a href="../index2.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
                </div>

<?php require_once '../includes/footer.php'; ?>

<script src="../assets/js/jquery.min.js"></script>

<script>

$(document).ready(function() {

/* LOAD BIRDS BY SPECIES */

$('#species_name').change(function() {

let species = $(this).val();

if (species) {

$.post('../ajax/get_breeding_pair.php',
{ species_name: species },

function(data) {

$('#father_bird_id').html(data.males).prop('disabled', false);

$('#mother_bird_id').html(data.females).prop('disabled', false);

$('#checkResult').text('');

$('#submitBtn').prop('disabled', true);

$('#father_details, #mother_details').html('');

}, 'json');

} else {

$('#father_bird_id, #mother_bird_id')
.html('<option>-- Select Species First --</option>')
.prop('disabled', true);

$('#father_details, #mother_details').html('');

}

});


/* FATHER DETAILS */

$('#father_bird_id').change(function() {

let id = $(this).val();

if (id) {

$.post('../ajax/get_bird_details.php',
{ bird_id: id },

function(res) {

if (res.status === 'success') {

let b = res.data;

$('#father_details').html(
`Species: ${b.species_name}, 
Gender: ${b.gender}, 
Ring: ${b.ring_number} (${b.ring_colour}), 
Bloodline: ${b.bloodline}, 
DOB: ${b.date_of_birth}`
);

}

}, 'json');

}

});


/* MOTHER DETAILS */

$('#mother_bird_id').change(function() {

let id = $(this).val();

if (id) {

$.post('../ajax/get_bird_details.php',
{ bird_id: id },

function(res) {

if (res.status === 'success') {

let b = res.data;

$('#mother_details').html(
`Species: ${b.species_name}, 
Gender: ${b.gender}, 
Ring: ${b.ring_number} (${b.ring_colour}), 
Bloodline: ${b.bloodline}, 
DOB: ${b.date_of_birth}`
);

}

}, 'json');

}

});


/* CHECK COMPATIBILITY */

$('#checkBtn').click(function() {

let father = $('#father_bird_id').val();

let mother = $('#mother_bird_id').val();

if (!father || !mother) {

alert("Please select both male and female birds first.");

return;

}

/* SAME BIRD CHECK */

if (father === mother) {

$('#checkResult')
.text('Error: Father and Mother cannot be the same.')
.css('color', 'red');

$('#submitBtn').prop('disabled', true);

return;

}


/* CALL PHP COMPATIBILITY CHECK */

$.post('../ajax/check_compatibility.php',
{
father_bird_id: father,
mother_bird_id: mother
},

function(response) {

if (response.status === 'valid') {

/* POPUP CONFIRM */

let confirmCreate = confirm(
response.message + "\n\nDo you want to create a clutch?"
);

if (confirmCreate) {

$('#checkResult')
.text('Pair confirmed. You can create clutch now.')
.css('color', 'white');

$('#submitBtn').prop('disabled', false);

} else {

$('#checkResult')
.text('Pair compatible but clutch creation cancelled.')
.css('color', 'orange');

$('#submitBtn').prop('disabled', true);

}

} else {

$('#checkResult')
.text(response.message)
.css('color', 'red');

$('#submitBtn').prop('disabled', true);

}

}, 'json');

});

});

</script>