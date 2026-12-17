(function () {
    "use strict";

    var state = {
        bucket: "eat26",
        orderBy: "test_date",
        offset: 0,
        pageSize: 20,
    };

    function cfg() {
        return window.Eat26SkinAdmin || {};
    }

    function $(id) {
        return document.getElementById(id);
    }

    function load() {
        var params = new URLSearchParams();
        params.set("action", "eat26_skin_index");
        params.set("nonce", cfg().nonce || "");
        params.set("test_type", state.bucket);
        params.set("order_by", state.orderBy);
        params.set("offset", String(state.offset));

        fetch(cfg().ajaxUrl, {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
            body: params.toString(),
        })
            .then(function (response) {
                return response.json();
            })
            .then(render)
            .catch(function () {
                $("eat26-skin-table").textContent = "Unable to load results.";
            });
    }

    function render(listing) {
        var rows = listing.rows || [];
        var table = $("eat26-skin-table");
        var pager = $("eat26-skin-pager");
        var exportBox = $("eat26-skin-export");
        table.innerHTML = "";
        pager.innerHTML = "";
        exportBox.innerHTML = "";

        if (!rows.length) {
            table.textContent = "No rows.";
            return;
        }

        var html = "<table><thead><tr>";
        Object.keys(rows[0]).forEach(function (key) {
            html +=
                '<th><button type="button" data-sort="' +
                key +
                '"' +
                (key === state.orderBy ? ' style="text-decoration:underline"' : "") +
                ">" +
                key +
                "</button></th>";
        });
        html += "<th></th></tr></thead><tbody>";
        rows.forEach(function (row) {
            html += "<tr>";
            Object.keys(rows[0]).forEach(function (key) {
                html += "<td>" + String(row[key] == null ? "" : row[key]) + "</td>";
            });
            html +=
                '<td><button type="button" class="eat26-skin-delete" data-id="' +
                String(row.id) +
                '">Remove</button></td>';
            html += "</tr>";
        });
        html += "</tbody></table>";
        table.innerHTML = html;

        table.querySelectorAll(".eat26-skin-delete").forEach(function (button) {
            button.addEventListener("click", function () {
                var id = button.getAttribute("data-id");
                if (
                    !window.confirm(
                        "Remove this row from the database? This cannot be undone."
                    )
                ) {
                    return;
                }
                var params = new URLSearchParams();
                params.set("action", "eat26_skin_delete");
                params.set("nonce", cfg().nonce || "");
                params.set("test_type", state.bucket);
                params.set("id", id);
                fetch(cfg().ajaxUrl, {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type":
                            "application/x-www-form-urlencoded; charset=UTF-8",
                    },
                    body: params.toString(),
                })
                    .then(function (response) {
                        return response.json();
                    })
                    .then(function (result) {
                        if (result && result.ok) {
                            load();
                            return;
                        }
                        window.alert("Unable to remove that row.");
                    })
                    .catch(function () {
                        window.alert("Unable to remove that row.");
                    });
            });
        });

        if (state.bucket !== "perm") {
            var year = new Date().getFullYear();
            var options = "";
            for (var y = 2011; y <= year; y++) {
                options += '<option value="' + y + '"' + (y === year ? " selected" : "") + ">" + y + "</option>";
            }
            exportBox.innerHTML =
                '<button type="button" id="eat26-skin-csv">Export CSV File</button>' +
                '<select id="eat26-skin-year">' +
                options +
                "</select>";
            $("eat26-skin-csv").addEventListener("click", function () {
                var csv = new URLSearchParams();
                csv.set("action", "eat26_skin_index");
                csv.set("nonce", cfg().nonce || "");
                csv.set("test_type", state.bucket);
                csv.set("csv", "true");
                csv.set("year", $("eat26-skin-year").value);
                window.location.href = cfg().ajaxUrl + "?" + csv.toString();
            });
        }

        if (listing.has_prev) {
            var prev = document.createElement("button");
            prev.type = "button";
            prev.textContent = "Previous Page";
            prev.addEventListener("click", function () {
                state.offset = Math.max(0, state.offset - state.pageSize);
                load();
            });
            pager.appendChild(prev);
        }
        if (listing.has_next) {
            var next = document.createElement("button");
            next.type = "button";
            next.textContent = "Next Page";
            next.addEventListener("click", function () {
                state.offset += state.pageSize;
                load();
            });
            pager.appendChild(next);
        }

        table.querySelectorAll("[data-sort]").forEach(function (button) {
            button.addEventListener("click", function () {
                state.orderBy = button.getAttribute("data-sort");
                state.offset = 0;
                load();
            });
        });
    }

    document.querySelectorAll(".eat26-skin-tabs button").forEach(function (button) {
        button.addEventListener("click", function () {
            document.querySelectorAll(".eat26-skin-tabs button").forEach(function (el) {
                el.classList.remove("is-active");
            });
            button.classList.add("is-active");
            state.bucket = button.getAttribute("data-bucket");
            state.orderBy = state.bucket === "perm" ? "id" : "test_date";
            state.offset = 0;
            load();
        });
    });

    var first = document.querySelector('.eat26-skin-tabs button[data-bucket="eat26"]');
    if (first) {
        first.classList.add("is-active");
    }
    load();
})();
