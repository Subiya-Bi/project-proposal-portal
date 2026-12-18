// ------------------------------------------------------------
// jQuery: animations + client-side form validation
// ------------------------------------------------------------
$(function () {

    // ---------- Animations ----------
    // Fade in the form sections one after another
    $(".form-section, .result-box, .records-table").hide().each(function (i) {
        $(this).delay(150 * i).fadeIn(500);
    });

    // Highlight a section while the user is working inside it
    $(".form-section").on("focusin", function () {
        $(this).addClass("active-section");
    }).on("focusout", function () {
        $(this).removeClass("active-section");
    });

    // ---------- Helpers ----------
    function showError($field, message) {
        $field.addClass("is-invalid").removeClass("is-valid");
        var $fb = $field.closest("[class*='col-'], .form-check").find(".invalid-feedback").first();
        $fb.text(message).stop(true, true).slideDown(200);
    }

    function clearError($field) {
        $field.removeClass("is-invalid").addClass("is-valid");
        $field.closest("[class*='col-'], .form-check").find(".invalid-feedback").first().slideUp(200);
    }

    function groupError($group, message) {
        var $err = $group.siblings(".group-error");
        if (message) $err.text(message).stop(true, true).slideDown(200);
        else $err.slideUp(200);
    }

    // ---------- Validation rules for each field ----------
    var rules = {
        leader_name: function (v) {
            return /^[A-Za-z .]{3,100}$/.test(v) ? "" : "Enter a valid name (letters only, at least 3).";
        },
        usn: function (v) {
            return /^[1-4][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/.test(v.toUpperCase()) ? "" : "USN format: 1CR23CS001";
        },
        email: function (v) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? "" : "Enter a valid email address.";
        },
        phone: function (v) {
            return /^[6-9][0-9]{9}$/.test(v) ? "" : "Enter a valid 10-digit mobile number.";
        },
        department: function (v) { return v ? "" : "Please select your department."; },
        semester:   function (v) { return v ? "" : "Select semester."; },
        project_title: function (v) {
            return v.length >= 5 ? "" : "Title must be at least 5 characters.";
        },
        abstract: function (v) {
            if (v.length < 100) return "Abstract needs at least 100 characters (" + v.length + " so far).";
            return "";
        },
        guide_name: function (v) {
            return v.length >= 3 ? "" : "Enter your preferred guide's name.";
        }
    };

    function validateField($field) {
        var name = $field.attr("name");
        var msg = rules[name]($.trim($field.val()));
        if (msg) { showError($field, msg); return false; }
        clearError($field);
        return true;
    }

    // live validation when the user leaves a field
    $.each(rules, function (name) {
        $("[name='" + name + "']").on("blur change", function () { validateField($(this)); });
    });

    // keep USN in capitals and phone digits-only while typing
    $("#usn").on("input", function () { $(this).val($(this).val().toUpperCase()); });
    $("#phone").on("input", function () { $(this).val($(this).val().replace(/\D/g, "")); });

    // abstract character counter
    $("#abstract").on("input", function () {
        var len = $(this).val().length;
        $("#charCount").text(len).parent().toggleClass("text-success", len >= 100);
    });

    // file check (type + size) and show chosen file name
    function validateFile() {
        var $f = $("#document");
        var file = $f[0].files[0];
        $("#fileInfo").text("");
        if (!file) { showError($f, "Please upload your proposal document."); return false; }
        var ext = file.name.split(".").pop().toLowerCase();
        if ($.inArray(ext, ["pdf", "doc", "docx"]) === -1) {
            showError($f, "Only PDF, DOC or DOCX files are allowed."); return false;
        }
        if (file.size > 2 * 1024 * 1024) {
            showError($f, "File is larger than 2 MB."); return false;
        }
        clearError($f);
        $("#fileInfo").hide().text("✔ " + file.name + " (" + (file.size / 1024).toFixed(1) + " KB)").fadeIn(300);
        return true;
    }
    $("#document").on("change", validateFile);

    // radio + checkbox groups
    function validateGroups() {
        var ok = true;
        if ($("input[name='domain']:checked").length === 0) {
            groupError($("#domainGroup"), "Please choose a project domain."); ok = false;
        } else groupError($("#domainGroup"), "");

        if ($("input[name='technologies[]']:checked").length === 0) {
            groupError($("#techGroup"), "Select at least one technology."); ok = false;
        } else groupError($("#techGroup"), "");
        return ok;
    }
    $("input[name='domain'], input[name='technologies[]']").on("change", validateGroups);

    function validateDeclaration() {
        var $d = $("#declaration");
        if (!$d.is(":checked")) { showError($d, "Please accept the declaration."); return false; }
        clearError($d);
        return true;
    }
    $("#declaration").on("change", validateDeclaration);

    // ---------- On submit ----------
    $("#proposalForm").on("submit", function (e) {
        var valid = true;
        $.each(rules, function (name) {
            if (!validateField($("[name='" + name + "']"))) valid = false;
        });
        if (!validateFile()) valid = false;
        if (!validateGroups()) valid = false;
        if (!validateDeclaration()) valid = false;

        if (!valid) {
            e.preventDefault();
            // shake the button and scroll to the first error
            $("#submitBtn").addClass("shake");
            setTimeout(function () { $("#submitBtn").removeClass("shake"); }, 500);
            var $first = $(".is-invalid, .group-error:visible").first();
            if ($first.length) {
                $("html, body").animate({ scrollTop: $first.offset().top - 120 }, 400);
            }
            return;
        }
        // valid: show a loading state while the form is sent
        $("#submitBtn").prop("disabled", true)
            .html('<span class="spinner-border spinner-border-sm me-2"></span>Submitting...');
    });

    // clear all validation styles on reset
    $("#resetBtn").on("click", function () {
        $(".is-invalid, .is-valid").removeClass("is-invalid is-valid");
        $(".invalid-feedback, .group-error").slideUp(200);
        $("#fileInfo").text("");
        $("#charCount").text("0");
    });

    // ---------- Live search on the records page ----------
    $("#searchBox").on("keyup", function () {
        var q = $(this).val().toLowerCase();
        var shown = 0;
        $("#recordsTable tbody tr").each(function () {
            var match = $(this).text().toLowerCase().indexOf(q) > -1;
            $(this).toggle(match);
            if (match) shown++;
        });
        $("#noMatch").toggle(shown === 0);
    });
});
