<?php
// ------------------------------------------------------------
// Fetches records from the database and displays them.
//   view.php        -> table of all proposals
//   view.php?id=5   -> full details of proposal #5
// ------------------------------------------------------------
include "includes/db.php";
include "includes/functions.php";

$pageTitle = "All Proposals";
include "includes/header.php";

if (isset($_GET["id"])) {
    // ---------- single record ----------
    $id = (int)$_GET["id"];
    $result  = $conn->query("SELECT * FROM proposals WHERE id = $id");
    $records = $result->fetch_all(MYSQLI_ASSOC);

    if (count($records) == 0) {
        echo "<div class='alert alert-warning'>No proposal found with ID " . e($id) . ".</div>";
    } else {
        echo "<div class='result-box'>";
        render_details($records[0]);
        echo "</div>";
    }
    echo "<a href='view.php' class='btn btn-outline-primary mt-4'>&larr; Back to All Proposals</a>";

} else {
    // ---------- all records ----------
    $sql = "SELECT id, leader_name, usn, department, project_title, domain, technologies, submitted_at
            FROM proposals ORDER BY submitted_at DESC";
    $result  = $conn->query($sql);
    $records = $result->fetch_all(MYSQLI_ASSOC);
    ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h2 class="mb-0">Submitted Proposals <span class="badge bg-accent"><?= count($records) ?></span></h2>
        <input type="text" id="searchBox" class="form-control search-box" placeholder="Search by name, USN, title...">
    </div>

    <?php if (count($records) == 0) { ?>
        <div class="alert alert-info">No proposals submitted yet. <a href="index.php">Submit the first one.</a></div>
    <?php } else { ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle mb-0 records-table" id="recordsTable">
                <thead>
                    <tr>
                        <th>No.</th><th>Team Leader</th><th>USN</th><th>Project Title</th>
                        <th>Domain</th><th>Technologies</th><th>Submitted</th><th></th>
                    </tr>
                </thead>
                <tbody>
                <?php for ($i = 0; $i < count($records); $i++) {
                    $r = $records[$i]; ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($r["leader_name"]) ?><br><small class="text-muted"><?= e($r["department"]) ?></small></td>
                        <td><?= e($r["usn"]) ?></td>
                        <td><?= e($r["project_title"]) ?></td>
                        <td><?= e($r["domain"]) ?></td>
                        <td>
                            <?php foreach (explode(",", $r["technologies"]) as $t)
                                echo "<span class='badge tech-badge'>" . e($t) . "</span> "; ?>
                        </td>
                        <td><small><?= e(date("d M Y", strtotime($r["submitted_at"]))) ?></small></td>
                        <td><a href="view.php?id=<?= (int)$r["id"] ?>" class="btn btn-sm btn-primary">View</a></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <p id="noMatch" class="text-muted mt-3" style="display:none">No proposals match your search.</p>
    <?php }
}

$conn->close();
include "includes/footer.php";
