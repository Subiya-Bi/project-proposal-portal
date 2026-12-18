<?php
// Shared lists and helper functions

$departments = [
    "Computer Science and Engineering",
    "Information Science and Engineering",
    "Artificial Intelligence and Machine Learning",
    "CSE (Data Science)",
    "Electronics and Communication Engineering",
    "Electrical and Electronics Engineering",
    "Mechanical Engineering",
];

$domains = [
    "Web Development",
    "AI / Machine Learning",
    "Data Science",
    "Internet of Things",
    "Cyber Security",
    "Mobile App Development",
];

$technologies = [
    "HTML/CSS", "JavaScript", "jQuery", "Bootstrap", "PHP", "MySQL",
    "Python", "Java", "React", "Node.js", "Android", "Arduino",
];

// Escape text before printing it in HTML
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// Print one proposal record as a styled Bootstrap card
function render_details($row) {
    $techs = explode(",", $row["technologies"]);
    $members = trim($row["team_members"]) === "" ? "—" : nl2br(e($row["team_members"]));
    $date = date("d M Y, h:i A", strtotime($row["submitted_at"]));
    ?>
    <div class="card details-card shadow-sm">
        <div class="card-header">
            <span class="badge bg-accent mb-2">Proposal #<?= e($row["id"]) ?></span>
            <h3 class="mb-1"><?= e($row["project_title"]) ?></h3>
            <small class="text-white-50">Submitted on <?= e($date) ?></small>
        </div>
        <div class="card-body">
            <h5 class="section-title">Team Leader</h5>
            <table class="table table-borderless details-table">
                <tr><th>Name</th><td><?= e($row["leader_name"]) ?></td></tr>
                <tr><th>USN</th><td><?= e($row["usn"]) ?></td></tr>
                <tr><th>Email</th><td><?= e($row["email"]) ?></td></tr>
                <tr><th>Phone</th><td><?= e($row["phone"]) ?></td></tr>
                <tr><th>Department</th><td><?= e($row["department"]) ?></td></tr>
                <tr><th>Semester</th><td><?= e($row["semester"]) ?></td></tr>
                <tr><th>Team Members</th><td><?= $members ?></td></tr>
            </table>

            <h5 class="section-title">Project</h5>
            <table class="table table-borderless details-table">
                <tr><th>Domain</th><td><?= e($row["domain"]) ?></td></tr>
                <tr><th>Technologies</th><td>
                    <?php foreach ($techs as $t) { echo "<span class='badge tech-badge'>" . e($t) . "</span> "; } ?>
                </td></tr>
                <tr><th>Preferred Guide</th><td><?= e($row["guide_name"]) ?></td></tr>
                <tr><th>Abstract</th><td class="abstract-text"><?= nl2br(e($row["abstract"])) ?></td></tr>
                <tr><th>Proposal Document</th><td>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e($row["document_path"]) ?>" target="_blank">
                        &#128196; <?= e($row["original_filename"]) ?>
                    </a>
                </td></tr>
            </table>
        </div>
    </div>
    <?php
}
