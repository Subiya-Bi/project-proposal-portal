<?php
$pageTitle = "Submit Project Proposal";
include "includes/functions.php";
include "includes/header.php";
?>

<div class="hero text-center mb-4">
    <h1 class="fw-semibold">Student Project Proposal Submission</h1>
    <p class="mb-0">Fill in your team and project details and upload your proposal document.</p>
</div>

<form id="proposalForm" action="submit.php" method="POST" enctype="multipart/form-data" novalidate>

    <!-- ===== Section 1: Team Leader ===== -->
    <div class="card form-section shadow-sm mb-4">
        <div class="card-body">
            <h4 class="section-title"><span class="step">1</span> Team Leader Details</h4>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="leader_name">Full Name *</label>
                    <input type="text" class="form-control" id="leader_name" name="leader_name" placeholder="e.g. Priya Sharma">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="usn">USN *</label>
                    <input type="text" class="form-control text-uppercase" id="usn" name="usn" maxlength="10" placeholder="e.g. 1CR23CS001">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">Phone Number *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" maxlength="10" placeholder="10-digit mobile number">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="department">Department *</label>
                    <select class="form-select" id="department" name="department">
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $d) echo "<option>" . e($d) . "</option>"; ?>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="semester">Semester *</label>
                    <select class="form-select" id="semester" name="semester">
                        <option value="">-- Select --</option>
                        <?php for ($s = 1; $s <= 8; $s++) echo "<option value='$s'>$s</option>"; ?>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="team_members">Other Team Members <small class="text-muted">(one per line: Name - USN)</small></label>
                    <textarea class="form-control" id="team_members" name="team_members" rows="3" placeholder="Rahul K - 1CR23CS045&#10;Sneha M - 1CR23CS078"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Section 2: Project ===== -->
    <div class="card form-section shadow-sm mb-4">
        <div class="card-body">
            <h4 class="section-title"><span class="step">2</span> Project Details</h4>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="project_title">Project Title *</label>
                    <input type="text" class="form-control" id="project_title" name="project_title" maxlength="150" placeholder="e.g. Smart Attendance System using Face Recognition">
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-12">
                    <label class="form-label d-block">Project Domain *</label>
                    <div id="domainGroup">
                        <?php foreach ($domains as $i => $d) { ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="domain" id="domain<?= $i ?>" value="<?= e($d) ?>">
                                <label class="form-check-label" for="domain<?= $i ?>"><?= e($d) ?></label>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="group-error text-danger small"></div>
                </div>

                <div class="col-12">
                    <label class="form-label d-block">Technologies to be Used * <small class="text-muted">(select at least one)</small></label>
                    <div id="techGroup" class="tech-grid">
                        <?php foreach ($technologies as $i => $t) { ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="technologies[]" id="tech<?= $i ?>" value="<?= e($t) ?>">
                                <label class="form-check-label" for="tech<?= $i ?>"><?= e($t) ?></label>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="group-error text-danger small"></div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="abstract">Abstract *</label>
                    <textarea class="form-control" id="abstract" name="abstract" rows="5" maxlength="1500" placeholder="Describe the problem, your proposed solution and expected outcome (100 - 1500 characters)"></textarea>
                    <div class="d-flex justify-content-between">
                        <div class="invalid-feedback"></div>
                        <small class="text-muted ms-auto text-nowrap ps-2"><span id="charCount">0</span> / 1500</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="guide_name">Preferred Guide *</label>
                    <input type="text" class="form-control" id="guide_name" name="guide_name" placeholder="e.g. Prof. Anita Rao">
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="document">Proposal Document * <small class="text-muted">(PDF / DOC / DOCX, max 2 MB)</small></label>
                    <input type="file" class="form-control" id="document" name="document" accept=".pdf,.doc,.docx">
                    <div class="invalid-feedback"></div>
                    <small id="fileInfo" class="text-success"></small>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Declaration + Submit ===== -->
    <div class="card form-section shadow-sm mb-4">
        <div class="card-body">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="declaration" name="declaration" value="yes">
                <label class="form-check-label" for="declaration">
                    I declare that this proposal is our team's original work and the details above are correct. *
                </label>
                <div class="invalid-feedback"></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" id="submitBtn" class="btn btn-primary px-4">Submit Proposal</button>
                <button type="reset" id="resetBtn" class="btn btn-outline-secondary">Clear Form</button>
            </div>
        </div>
    </div>
</form>

<?php include "includes/footer.php"; ?>
