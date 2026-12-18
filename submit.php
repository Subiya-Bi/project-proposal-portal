<?php
// ------------------------------------------------------------
// Processes the submitted form:
//  1. validates every field (server side)
//  2. stores the uploaded file in uploads/
//  3. joins the multiple checkbox values and inserts the row
//  4. fetches the saved row back and displays it
// ------------------------------------------------------------
include "includes/db.php";
include "includes/functions.php";

// Only accept form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$errors = [];

// ---- 1. Read and clean the input ----
$leader_name   = trim($_POST["leader_name"] ?? "");
$usn           = strtoupper(trim($_POST["usn"] ?? ""));
$email         = trim($_POST["email"] ?? "");
$phone         = trim($_POST["phone"] ?? "");
$department    = trim($_POST["department"] ?? "");
$semester      = (int)($_POST["semester"] ?? 0);
$team_members  = trim($_POST["team_members"] ?? "");
$project_title = trim($_POST["project_title"] ?? "");
$domain        = trim($_POST["domain"] ?? "");
$selectedTechs = $_POST["technologies"] ?? [];        // array from technologies[] checkboxes
$abstract      = trim($_POST["abstract"] ?? "");
$guide_name    = trim($_POST["guide_name"] ?? "");
$declaration   = $_POST["declaration"] ?? "";

// ---- 2. Validate ----
if (!preg_match("/^[A-Za-z .]{3,100}$/", $leader_name))
    $errors[] = "Name must be 3-100 letters (spaces and dots allowed).";

if (!preg_match("/^[1-4][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/", $usn))
    $errors[] = "USN must be in the format 1CR23CS001.";

if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = "Please enter a valid email address.";

if (!preg_match("/^[6-9][0-9]{9}$/", $phone))
    $errors[] = "Phone number must be a valid 10-digit mobile number.";

if (!in_array($department, $departments))
    $errors[] = "Please select a department.";

if ($semester < 1 || $semester > 8)
    $errors[] = "Please select a semester between 1 and 8.";

if (strlen($project_title) < 5)
    $errors[] = "Project title must be at least 5 characters.";

if (!in_array($domain, $domains))
    $errors[] = "Please select a project domain.";

// keep only checkbox values that exist in our list
$cleanTechs = [];
if (is_array($selectedTechs)) {
    foreach ($selectedTechs as $t) {
        if (in_array($t, $technologies)) $cleanTechs[] = $t;
    }
}
if (count($cleanTechs) == 0)
    $errors[] = "Select at least one technology.";

if (strlen($abstract) < 100 || strlen($abstract) > 1500)
    $errors[] = "Abstract must be between 100 and 1500 characters.";

if (strlen($guide_name) < 3)
    $errors[] = "Please enter your preferred guide's name.";

if ($declaration !== "yes")
    $errors[] = "You must accept the declaration.";

// ---- File checks ----
$allowedExt = ["pdf", "doc", "docx"];
$maxSize    = 2 * 1024 * 1024;   // 2 MB

if (!isset($_FILES["document"]) || $_FILES["document"]["error"] === UPLOAD_ERR_NO_FILE) {
    $errors[] = "Please upload your proposal document.";
} elseif ($_FILES["document"]["error"] !== UPLOAD_ERR_OK) {
    $errors[] = "File upload failed (error code " . $_FILES["document"]["error"] . ").";
} else {
    $originalName = basename($_FILES["document"]["name"]);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt))
        $errors[] = "Only PDF, DOC or DOCX files are allowed.";
    if ($_FILES["document"]["size"] > $maxSize)
        $errors[] = "File must be smaller than 2 MB.";
}

// ---- 3. Save file + insert into database ----
$savedRow = null;

if (count($errors) == 0) {
    // unique file name so two students' files never overwrite each other
    $newName  = $usn . "_" . time() . "_" . bin2hex(random_bytes(3)) . "." . $ext;
    $savePath = "uploads/" . $newName;

    if (!move_uploaded_file($_FILES["document"]["tmp_name"], __DIR__ . "/" . $savePath)) {
        $errors[] = "Could not save the uploaded file. Check that the uploads folder is writable.";
    } else {
        // multiple checkbox selections -> one comma-separated string
        $techString = implode(",", $cleanTechs);

        $sql = "INSERT INTO proposals
                (leader_name, usn, email, phone, department, semester, team_members,
                 project_title, domain, technologies, abstract, guide_name,
                 document_path, original_filename)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssissssssss",
            $leader_name, $usn, $email, $phone, $department, $semester, $team_members,
            $project_title, $domain, $techString, $abstract, $guide_name,
            $savePath, $originalName);

        if ($stmt->execute()) {
            $newId = $conn->insert_id;
            // fetch the saved record back from the database to display it
            $result   = $conn->query("SELECT * FROM proposals WHERE id = " . (int)$newId);
            $records  = $result->fetch_all(MYSQLI_ASSOC);
            $savedRow = $records[0];
        } else {
            $errors[] = "Database error: " . $stmt->error;
            unlink(__DIR__ . "/" . $savePath);   // remove file if the insert failed
        }
        $stmt->close();
    }
}

// ---- 4. Show the result ----
$pageTitle = count($errors) ? "Submission Failed" : "Proposal Submitted";
include "includes/header.php";

if (count($errors) > 0) { ?>
    <div class="alert alert-danger shadow-sm result-box">
        <h4 class="alert-heading">Please fix the following:</h4>
        <ul class="mb-3">
            <?php foreach ($errors as $err) echo "<li>" . e($err) . "</li>"; ?>
        </ul>
        <a href="javascript:history.back()" class="btn btn-danger">&larr; Go Back and Edit</a>
    </div>
<?php } else { ?>
    <div class="alert alert-success shadow-sm result-box d-flex align-items-center">
        <span class="success-tick me-3">&#10004;</span>
        <div>
            <h4 class="mb-1">Proposal submitted successfully!</h4>
            <div>Your proposal has been saved. Here are the details you submitted.</div>
        </div>
    </div>
    <div class="result-box"><?php render_details($savedRow); ?></div>
    <div class="mt-4 d-flex gap-2">
        <a href="index.php" class="btn btn-primary">Submit Another Proposal</a>
        <a href="view.php" class="btn btn-outline-primary">View All Proposals</a>
    </div>
<?php }

$conn->close();
include "includes/footer.php";
