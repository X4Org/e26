(function () {
    "use strict";

    function config() {
        return window.Eat26Skin || {};
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return "";
        }
        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }

    function roots() {
        return document.querySelectorAll(".eat26-skin-root");
    }

    function likert() {
        return ["Always", "Usually", "Often", "Sometimes", "Rarely", "Never"];
    }

    function partCScale() {
        return [
            "Never",
            "Once a month or less",
            "2-3 times a month",
            "Once a week",
            "2-6 times a week",
            "Once a day or more",
        ];
    }

    function requiredCount(testType) {
        var questions = (config().questions || []).length;
        return 10 + questions + 6;
    }

    function render(root) {
        var cfg = config();
        var testType = root.getAttribute("data-test-type") || cfg.testType || "eat26";
        var questions = cfg.questions || [];
        var partC = cfg.partC || {};
        var name = cfg.testName || (testType === "eat40" ? "EAT-40" : "EAT-26");
        var fillOn = /(?:\?|&)eat26_fill=1\b/.test(window.location.search);
        if (fillOn) {
            root.classList.add("is-fill");
        }

        var yearOptions = "";
        var thisYear = new Date().getFullYear();
        for (var y = thisYear; y >= 1920; y--) {
            yearOptions += '<option value="' + y + '">' + y + "</option>";
        }
        var monthOptions = "";
        var months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
        for (var m = 1; m <= 12; m++) {
            monthOptions += '<option value="' + m + '">' + months[m - 1] + "</option>";
        }
        var dayOptions = "";
        for (var d = 1; d <= 31; d++) {
            dayOptions += '<option value="' + d + '">' + d + "</option>";
        }
        var feetOptions = "";
        for (var f = 1; f <= 8; f++) {
            feetOptions += '<option value="' + f + '">' + f + "'</option>";
        }
        var inchOptions = "";
        for (var inch = 0; inch <= 11; inch++) {
            inchOptions += '<option value="' + inch + '">' + inch + '"</option>';
        }

        var partBHtml = questions
            .map(function (question, index) {
                var options = likert()
                    .map(function (label, optionIndex) {
                        var code = optionIndex + 1;
                        return (
                            '<button type="button" class="eat26-widget-option" data-part="b" data-index="' +
                            index +
                            '" data-code="' +
                            code +
                            '">' +
                            escapeHtml(label) +
                            "</button>"
                        );
                    })
                    .join("");
                return (
                    '<div class="eat26-widget-question" data-field="part_b_' +
                    (index + 1) +
                    '">' +
                    '<div class="eat26-widget-question-number">Question ' +
                    (index + 1) +
                    "</div>" +
                    '<div class="eat26-widget-question-text">' +
                    escapeHtml(question) +
                    "</div>" +
                    '<div class="eat26-widget-options">' +
                    options +
                    "</div></div>"
                );
            })
            .join("");

        function partCButtons(key, yesNo) {
            if (yesNo) {
                return (
                    '<button type="button" class="eat26-widget-option" data-part="c" data-key="' +
                    key +
                    '" data-code="1">Yes</button>' +
                    '<button type="button" class="eat26-widget-option" data-part="c" data-key="' +
                    key +
                    '" data-code="2">No</button>'
                );
            }
            return partCScale()
                .map(function (label, optionIndex) {
                    return (
                        '<button type="button" class="eat26-widget-option" data-part="c" data-key="' +
                        key +
                        '" data-code="' +
                        (optionIndex + 1) +
                        '">' +
                        escapeHtml(label) +
                        "</button>"
                    );
                })
                .join("");
        }

        var partCHtml = ["a", "b", "c", "d", "e", "f"]
            .map(function (key) {
                var yesNo = key === "e" || key === "f";
                return (
                    '<div class="eat26-widget-question" data-field="part_c_' +
                    key +
                    '">' +
                    '<div class="eat26-widget-question-number">Part C · ' +
                    key.toUpperCase() +
                    "</div>" +
                    '<div class="eat26-widget-question-text">' +
                    escapeHtml(partC[key] || "") +
                    "</div>" +
                    '<div class="eat26-widget-options">' +
                    partCButtons(key, yesNo) +
                    "</div></div>"
                );
            })
            .join("");

        root.innerHTML =
            '<div class="eat26-widget-container">' +
            '<div class="eat26-widget-header">' +
            '<button type="button" class="eat26-skin-autofill"' +
            (fillOn ? "" : ' tabindex="-1"') +
            ">Auto-fill test answers</button>" +
            '<h1 class="eat26-widget-title">Eating Attitudes Test (' +
            escapeHtml(name) +
            ")</h1>" +
            '<div class="eat26-skin-instructions"><strong>Instructions:</strong> This is a screening measure to help you determine whether you might have an eating disorder that needs professional attention. This screening measure is not designed to make a diagnosis of an eating disorder or take the place of a professional consultation. Please fill out the form below as accurately, honestly and completely as possible. There are no right or wrong answers.</div>' +
            "</div>" +
            '<div class="eat26-widget-progress-text">Progress: 0 of ' +
            requiredCount(testType) +
            " answered</div>" +
            '<div class="eat26-widget-progress"><div class="eat26-widget-progress-bar"></div></div>' +
            '<form class="eat26-skin-form">' +
            '<div class="demographic-group" data-field="part_a">' +
            '<div class="demographic-group-title">Part A: Complete the following questions</div>' +
            '<div class="eat26-skin-fields">' +
            '<fieldset class="eat26-skin-field">' +
            "<legend>Birth date</legend>" +
            '<div class="eat26-skin-birth-grid">' +
            '<select name="birth_month" aria-label="Birth month"><option value="">Month</option>' +
            monthOptions +
            "</select>" +
            '<select name="birth_day" aria-label="Birth day"><option value="">Day</option>' +
            dayOptions +
            "</select>" +
            '<select name="birth_year" aria-label="Birth year"><option value="">Year</option>' +
            yearOptions +
            "</select></div></fieldset>" +
            '<fieldset class="eat26-skin-field" data-field="sex">' +
            "<legend>Sex</legend>" +
            '<div class="eat26-skin-radios">' +
            '<label><input type="radio" name="sex" value="male"> Male</label>' +
            '<label><input type="radio" name="sex" value="female"> Female</label>' +
            "</div></fieldset>" +
            '<fieldset class="eat26-skin-field">' +
            "<legend>Height</legend>" +
            '<div class="eat26-skin-height-grid">' +
            '<select name="feet" aria-label="Height in feet"><option value="">Feet</option>' +
            feetOptions +
            "</select>" +
            '<select name="inches" aria-label="Height in inches"><option value="">Inches</option>' +
            inchOptions +
            "</select></div></fieldset>" +
            '<label class="eat26-skin-label">Current weight (lbs.)<input name="current_weight" inputmode="numeric" placeholder="e.g., 150"></label>' +
            '<label class="eat26-skin-label">Highest weight (excluding pregnancy)<input name="highest_weight" inputmode="numeric" placeholder="e.g., 160"></label>' +
            '<label class="eat26-skin-label">Lowest adult weight<input name="lowest_adult_weight" inputmode="numeric" placeholder="e.g., 130"></label>' +
            '<label class="eat26-skin-label">Ideal weight<input name="ideal_weight" inputmode="numeric" placeholder="e.g., 140"></label>' +
            '<label class="eat26-skin-label">Sample code (optional)<input name="sample_code" maxlength="7" placeholder="Optional"></label>' +
            "</div></div>" +
            '<h2 class="demographic-group-title">Part B</h2>' +
            partBHtml +
            '<h2 class="demographic-group-title">Part C: Behavioral questions (past 6 months)</h2>' +
            partCHtml +
            '<p class="eat26-widget-subtitle">*Defined as eating much more than most people would under the same circumstances and feeling that eating is out of control.</p>' +
            '<button type="submit" class="eat26-widget-submit">Submit</button>' +
            '<p class="eat26-widget-subtitle">&copy; ' +
            escapeHtml(name) +
            ": (" +
            escapeHtml(cfg.citation || "") +
            "); adapted by D. Garner with permission.</p>" +
            "</form></div>";

        bind(root, testType);
        updateProgress(root, testType);
    }

    function selectedCodes(root) {
        var partB = [];
        root.querySelectorAll('[data-part="b"].selected').forEach(function (btn) {
            partB[parseInt(btn.getAttribute("data-index"), 10)] = parseInt(btn.getAttribute("data-code"), 10);
        });
        var partC = {};
        root.querySelectorAll('[data-part="c"].selected').forEach(function (btn) {
            partC[btn.getAttribute("data-key")] = parseInt(btn.getAttribute("data-code"), 10);
        });
        return { partB: partB, partC: partC };
    }

    function collect(root, testType) {
        var form = root.querySelector(".eat26-skin-form");
        var data = new FormData(form);
        var codes = selectedCodes(root);
        return {
            test_type: testType,
            part_a: {
                birth_year: data.get("birth_year"),
                birth_month: data.get("birth_month"),
                birth_day: data.get("birth_day"),
                sex: data.get("sex"),
                feet: data.get("feet"),
                inches: data.get("inches"),
                current_weight: data.get("current_weight"),
                highest_weight: data.get("highest_weight"),
                lowest_adult_weight: data.get("lowest_adult_weight"),
                ideal_weight: data.get("ideal_weight"),
                sample_code: data.get("sample_code") || "",
            },
            part_b: codes.partB,
            part_c: codes.partC,
        };
    }

    function answeredCount(root, testType) {
        var payload = collect(root, testType);
        var count = 0;
        var a = payload.part_a;
        ["birth_year", "birth_month", "birth_day", "sex", "feet", "current_weight", "highest_weight", "lowest_adult_weight", "ideal_weight"].forEach(function (key) {
            if (a[key]) {
                count += 1;
            }
        });
        if (a.inches !== null && a.inches !== "") {
            count += 1;
        }
        payload.part_b.forEach(function (code) {
            if (code) {
                count += 1;
            }
        });
        ["a", "b", "c", "d", "e", "f"].forEach(function (key) {
            if (payload.part_c[key]) {
                count += 1;
            }
        });
        return count;
    }

    function updateProgress(root, testType) {
        var total = requiredCount(testType);
        var answered = answeredCount(root, testType);
        var bar = root.querySelector(".eat26-widget-progress-bar");
        var text = root.querySelector(".eat26-widget-progress-text");
        var submit = root.querySelector(".eat26-widget-submit");
        if (bar) {
            bar.style.width = Math.min((answered / total) * 100, 100) + "%";
        }
        if (text) {
            text.textContent =
                answered >= total
                    ? "Complete! (" + total + " of " + total + ")"
                    : "Progress: " + answered + " of " + total + " answered";
        }
        if (submit) {
            submit.disabled = answered < total;
            submit.textContent = answered < total ? "Answer " + (total - answered) + " more questions" : "Submit";
        }
    }

    function applyMenstrual(root, testType) {
        if (testType !== "eat40") {
            return;
        }
        var male = root.querySelector('input[name="sex"][value="male"]');
        var isMale = male && male.checked;
        var index = config().menstrualIndex || 22;
        root.querySelectorAll('[data-part="b"][data-index="' + index + '"]').forEach(function (btn) {
            btn.disabled = !!isMale;
            btn.setAttribute("aria-disabled", isMale ? "true" : "false");
            if (isMale) {
                btn.classList.toggle("selected", btn.getAttribute("data-code") === "1");
            }
        });
    }

    function highlightMissing(root, missing) {
        root.querySelectorAll(".eat26-skin-missing").forEach(function (el) {
            el.classList.remove("eat26-skin-missing");
        });
        (missing || []).forEach(function (field) {
            var target =
                root.querySelector('[data-field="' + field + '"]') ||
                root.querySelector('[name="' + field + '"]');
            if (target) {
                var box = target.closest(".eat26-widget-question, .demographic-group, .eat26-skin-label, .eat26-skin-field") || target;
                box.classList.add("eat26-skin-missing");
            }
        });
        if ((missing || []).length) {
            var first = root.querySelector(".eat26-skin-missing");
            if (first) {
                first.scrollIntoView({ behavior: "smooth", block: "center" });
            }
        }
    }

    function autoFill(root, testType) {
        var form = root.querySelector(".eat26-skin-form");
        form.birth_month.value = String(Math.floor(Math.random() * 12) + 1);
        form.birth_day.value = String(Math.floor(Math.random() * 28) + 1);
        form.birth_year.value = String(new Date().getFullYear() - (18 + Math.floor(Math.random() * 40)));
        var sexes = form.querySelectorAll('input[name="sex"]');
        sexes[Math.floor(Math.random() * sexes.length)].checked = true;
        form.feet.value = String(4 + Math.floor(Math.random() * 3));
        form.inches.value = String(Math.floor(Math.random() * 12));
        var current = 120 + Math.floor(Math.random() * 80);
        form.current_weight.value = String(current);
        form.highest_weight.value = String(current + Math.floor(Math.random() * 20));
        form.lowest_adult_weight.value = String(Math.max(90, current - Math.floor(Math.random() * 20)));
        form.ideal_weight.value = String(Math.max(90, current - Math.floor(Math.random() * 10)));
        form.sample_code.value = "FILL";

        var questions = config().questions || [];
        questions.forEach(function (_, index) {
            var code = String(1 + Math.floor(Math.random() * 6));
            root.querySelectorAll('[data-part="b"][data-index="' + index + '"]').forEach(function (btn) {
                btn.classList.toggle("selected", btn.getAttribute("data-code") === code);
            });
        });
        ["a", "b", "c", "d"].forEach(function (key) {
            var code = String(1 + Math.floor(Math.random() * 6));
            root.querySelectorAll('[data-part="c"][data-key="' + key + '"]').forEach(function (btn) {
                btn.classList.toggle("selected", btn.getAttribute("data-code") === code);
            });
        });
        ["e", "f"].forEach(function (key) {
            var code = String(1 + Math.floor(Math.random() * 2));
            root.querySelectorAll('[data-part="c"][data-key="' + key + '"]').forEach(function (btn) {
                btn.classList.toggle("selected", btn.getAttribute("data-code") === code);
            });
        });
        applyMenstrual(root, testType);
        updateProgress(root, testType);
    }

    function showSuccess(root, interpretation) {
        var scoreClass =
            interpretation.score_band === "very_high" ? "is-red" : interpretation.score_band === "high" ? "is-yellow" : "is-green";
        var bmiClass =
            interpretation.bmi_band === "very_underweight"
                ? "is-red"
                : interpretation.bmi_band === "underweight"
                  ? "is-yellow"
                  : "is-green";
        var flags = interpretation.part_c_flags || {};
        var partC = interpretation.part_c || {};
        var scale = partCScale();
        function cells(key, max) {
            var html = "";
            for (var i = 1; i <= max; i++) {
                var on = Number(partC[key]) === i;
                var flagged = on && flags[key];
                html +=
                    '<td class="' +
                    (flagged ? "is-flag" : "") +
                    '">' +
                    (on ? "X" : "") +
                    "</td>";
            }
            return html;
        }

        root.innerHTML =
            '<div class="eat26-widget-container eat26-widget-success">' +
            '<div class="eat26-widget-success-icon">✓</div>' +
            '<h2 class="eat26-widget-success-title">Interpreting Eating Attitudes Test (' +
            escapeHtml(interpretation.test_name) +
            ") Scores</h2>" +
            "<p>" +
            escapeHtml(interpretation.disclaimer) +
            "</p>" +
            "<p>" +
            escapeHtml(interpretation.criteria_intro || "") +
            "</p>" +
            "<p><strong>1) Your Eating Attitudes Test (" +
            escapeHtml(interpretation.test_name) +
            ") is " +
            escapeHtml(interpretation.score) +
            "</strong></p>" +
            '<div class="eat26-skin-band"><span class="' +
            (scoreClass === "is-green" ? "is-green" : "") +
            '">&lt; ' +
            interpretation.score_low_cutoff +
            '</span><span class="' +
            (scoreClass === "is-yellow" ? "is-yellow" : "") +
            '">' +
            interpretation.score_low_cutoff +
            "-" +
            interpretation.score_high_cutoff +
            '</span><span class="' +
            (scoreClass === "is-red" ? "is-red" : "") +
            '">&gt; ' +
            interpretation.score_high_cutoff +
            "</span></div>" +
            "<p>" +
            escapeHtml(interpretation.score_prose) +
            "</p>" +
            "<p><strong>2) Your Body Mass Index (BMI) is " +
            escapeHtml(interpretation.bmi) +
            "</strong></p>" +
            '<div class="eat26-skin-band"><span class="' +
            (bmiClass === "is-red" ? "is-red" : "") +
            '">&lt; ' +
            escapeHtml(interpretation.bmi_very_underweight_cutoff) +
            '</span><span class="' +
            (bmiClass === "is-yellow" ? "is-yellow" : "") +
            '">' +
            escapeHtml(interpretation.bmi_very_underweight_cutoff) +
            "–" +
            escapeHtml(interpretation.bmi_underweight_cutoff) +
            '</span><span class="' +
            (bmiClass === "is-green" ? "is-green" : "") +
            '">&gt; ' +
            escapeHtml(interpretation.bmi_underweight_cutoff) +
            "</span></div>" +
            "<p>" +
            escapeHtml(interpretation.bmi_prose) +
            "</p>" +
            "<p><strong>3) Behavioral Questions</strong> " +
            escapeHtml(interpretation.part_c_prose) +
            "</p>" +
            '<table class="eat26-skin-partc"><thead><tr><th></th><th>In the past 6 months have you:</th>' +
            scale.map(function (label) { return "<th>" + escapeHtml(label) + "</th>"; }).join("") +
            "</tr></thead><tbody>" +
            "<tr><th>A</th><td>" +
            escapeHtml((config().partC || {}).a || "") +
            "</td>" +
            cells("a", 6) +
            "</tr>" +
            "<tr><th>B</th><td>" +
            escapeHtml((config().partC || {}).b || "") +
            "</td>" +
            cells("b", 6) +
            "</tr>" +
            "<tr><th>C</th><td>" +
            escapeHtml((config().partC || {}).c || "") +
            "</td>" +
            cells("c", 6) +
            "</tr>" +
            "<tr><th>D</th><td>" +
            escapeHtml((config().partC || {}).d || "") +
            "</td>" +
            cells("d", 6) +
            "</tr>" +
            "<tr><th>E</th><td>" +
            escapeHtml((config().partC || {}).e || "") +
            "</td><td colspan=\"3\">YES</td><td class=\"" +
            (flags.e ? "is-flag" : "") +
            '">' +
            (Number(partC.e) === 1 ? "X" : "") +
            '</td><td colspan="2">NO</td><td>' +
            (Number(partC.e) === 2 ? "X" : "") +
            "</td></tr>" +
            "</tbody></table>" +
            "<ol><li>" +
            escapeHtml(interpretation.score_notes || "") +
            "</li><li>" +
            escapeHtml(interpretation.bmi_notes || "") +
            "</li><li>" +
            escapeHtml(interpretation.part_c_notes || "") +
            "</li></ol>" +
            "<p>" +
            escapeHtml(interpretation.citation) +
            "</p></div>";
    }

    function bind(root, testType) {
        root.addEventListener("click", function (event) {
            var autofill = event.target.closest(".eat26-skin-autofill");
            if (autofill) {
                event.preventDefault();
                autoFill(root, testType);
                return;
            }
            var option = event.target.closest(".eat26-widget-option");
            if (!option || option.disabled) {
                return;
            }
            var part = option.getAttribute("data-part");
            var selector =
                part === "b"
                    ? '[data-part="b"][data-index="' + option.getAttribute("data-index") + '"]'
                    : '[data-part="c"][data-key="' + option.getAttribute("data-key") + '"]';
            root.querySelectorAll(selector).forEach(function (btn) {
                btn.classList.remove("selected");
            });
            option.classList.add("selected");
            updateProgress(root, testType);
        });

        root.addEventListener("change", function () {
            applyMenstrual(root, testType);
            updateProgress(root, testType);
        });

        root.querySelector(".eat26-skin-form").addEventListener("submit", function (event) {
            event.preventDefault();
            var cfg = config();
            var submit = root.querySelector(".eat26-widget-submit");
            submit.disabled = true;
            submit.textContent = "Submitting...";
            fetch(cfg.submitUrl, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "X-WP-Nonce": cfg.nonce || "",
                },
                body: JSON.stringify(collect(root, testType)),
            })
                .then(function (response) {
                    return response.json().then(function (body) {
                        return { ok: response.ok, body: body };
                    });
                })
                .then(function (result) {
                    if (!result.body.ok) {
                        highlightMissing(root, result.body.missing || []);
                        submit.disabled = false;
                        updateProgress(root, testType);
                        return;
                    }
                    showSuccess(root, result.body.interpretation);
                })
                .catch(function () {
                    submit.disabled = false;
                    submit.textContent = "Submit";
                });
        });
    }

    function boot() {
        roots().forEach(render);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }
})();
