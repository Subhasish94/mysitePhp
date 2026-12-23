<?php
// Simple CMS Form Builder Demo
// File: cms_form_builder.php

// --- DATABASE SETUP ---
// Use your DB connection here
$dsn = 'mysql:host=localhost;dbname=cms_demo;charset=utf8';
$user = 'root';
$pass = '';
$db = new PDO($dsn, $user, $pass);

// --- HANDLE FORM SUBMISSION (ADMIN) ---
if(isset($_POST['action']) && $_POST['action'] == 'add_field'){
    $section_id   = $_POST['section_id'];
    $field_type   = $_POST['field_type'];
    $field_name   = $_POST['field_name'];
    $field_value  = $_POST['field_value']; // JSON or placeholder
    $is_required  = $_POST['is_required'] ?? 0;

    $stmt = $db->prepare("INSERT INTO fields (section_id, field_type, field_name, field_value, is_required) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$section_id, $field_type, $field_name, $field_value, $is_required]);
    echo "<script>alert('Field Added');window.location='cms_form_builder.php';</script>";
}

// --- FETCH PAGES & SECTIONS ---
$pages = $db->query("SELECT * FROM pages")->fetchAll(PDO::FETCH_ASSOC);
$sections = $db->query("SELECT * FROM sections")->fetchAll(PDO::FETCH_ASSOC);
$fields = $db->query("SELECT * FROM fields")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CMS Form Builder</title>
<style>
body{font-family:Arial,sans-serif;background:#f3f4f6;padding:20px;}
h1,h2{margin:0 0 10px 0;}
.card{background:white;padding:20px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.08);margin-bottom:20px;}
.input{width:100%;padding:8px;margin:5px 0;border-radius:5px;border:1px solid #ccc;}
.btn{padding:8px 12px;background:#2563eb;color:white;border:none;border-radius:5px;cursor:pointer;}
.btn:hover{background:#1e40af;}
.field-box{padding:10px;margin-top:10px;border-left:4px solid #2563eb;background:#eef6ff;border-radius:4px;}
</style>
</head>
<body>

<h1>CMS Form Builder (Admin UI)</h1>

<!-- PAGE LIST -->
<div class="card">
<h2>Pages</h2>
<ul>
<?php foreach($pages as $p): ?>
    <li><?= $p['title'] ?> (ID: <?= $p['id'] ?>)</li>
<?php endforeach; ?>
</ul>
</div>

<!-- SECTIONS -->
<div class="card">
<h2>Sections</h2>
<ul>
<?php foreach($sections as $s): ?>
    <li><?= $s['section_type'] ?> (Page ID: <?= $s['page_id'] ?>, Section ID: <?= $s['id'] ?>)</li>
<?php endforeach; ?>
</ul>
</div>

<!-- ADD FORM FIELD -->
<div class="card">
<h2>Add New Field</h2>
<form method="POST">
    <label>Section ID</label>
    <input class="input" type="number" name="section_id" required>

    <label>Field Name</label>
    <input class="input" type="text" name="field_name" placeholder="e.g., email, message" required>

    <label>Field Type</label>
    <select class="input" name="field_type" id="field_type" onchange="renderFieldInput()">
        <option value="text">Text</option>
        <option value="email">Email</option>
        <option value="textarea">Textarea</option>
        <option value="select">Select</option>
        <option value="checkbox">Checkbox</option>
    </select>

    <div id="field_value_container">
        <label>Default / Options (JSON for select/checkbox)</label>
        <input class="input" type="text" name="field_value" placeholder='["Option1","Option2"]'>
    </div>

    <label>
        <input type="checkbox" name="is_required" value="1"> Required
    </label><br><br>

    <input type="hidden" name="action" value="add_field">
    <button class="btn" type="submit">Add Field</button>
</form>
</div>

<!-- EXISTING FIELDS -->
<div class="card">
<h2>Existing Fields</h2>
<?php foreach($fields as $f): ?>
<div class="field-box">
<strong><?= $f['field_name'] ?></strong> (<?= $f['field_type'] ?>)<br>
Section ID: <?= $f['section_id'] ?><br>
Value: <?= htmlspecialchars($f['field_value']) ?><br>
Required: <?= $f['is_required'] ? 'Yes' : 'No' ?>
</div>
<?php endforeach; ?>
</div>

<script>
function renderFieldInput(){
    const type = document.getElementById('field_type').value;
    const container = document.getElementById('field_value_container');
    if(type === 'select' || type === 'checkbox'){
        container.innerHTML = '<label>Options (JSON)</label><input class="input" type="text" name="field_value" placeholder=\'["Option1","Option2"]\'>';
    } else {
        container.innerHTML = '<label>Default Value</label><input class="input" type="text" name="field_value" placeholder="Default value">';
    }
}
</script>

</body>
</html>
