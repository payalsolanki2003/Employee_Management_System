// Run this code only after the page fully loads
document.addEventListener("DOMContentLoaded", () => {

    // Find the main profile container
    const container = document.querySelector(".profile-container");
    if (!container) return; // If not found, stop the script

    // Get the logged-in user ID from the container's HTML attribute
    const userId = container.dataset.userId;
    if (!userId) return;

    // ---------------------------------------------
    // CSRF TOKEN FUNCTION
    // ---------------------------------------------
    // Laravel requires a CSRF token for POST/DELETE AJAX requests.
    // This function finds the token in <meta> or hidden input.
    const csrfToken = () =>
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") ||
        document.querySelector('input[name="_token"]')?.value ||
        "";

    // ---------------------------------------------
    // Helper function to send JSON POST requests (AJAX)
    // ---------------------------------------------
    // jsonPost(url, data) → sends data to server WITHOUT reloading page
    function jsonPost(url, data) {
        return fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken(), // required by Laravel
                Accept: "application/json",
            },
            body: JSON.stringify(data), // convert JS object → JSON text
        }).then((r) => r.json()); // return server's JSON response
    }

    // ---------------------------------------------
    // INLINE EDIT: When clicking pencil icon, show input box
    // ---------------------------------------------
    document.querySelectorAll(".edit-icon").forEach((icon) => {
        icon.addEventListener("click", () => {
            const p = icon.closest(".editable");
            if (!p) return;

            const display = p.querySelector(".text-value"); // visible text
            const input = p.querySelector(".edit-input");   // hidden input

            if (!display || !input) return;

            display.style.display = "none";        // hide text
            input.style.display = "inline-block";  // show input box
            input.focus();                         // start typing
        });
    });

    // ---------------------------------------------
    // SAVE FIELD WHEN INPUT LOSES FOCUS (blur) OR ENTER KEY
    // ---------------------------------------------
    function saveFieldEvent(e) {
        const input = e.target;
        const field = input.dataset.field; // e.g. full_name, dob

        if (!field) return;

        let value = input.value;

        // If empty, send null (Laravel accepts nullable fields)
        if (value === "") value = null;

        const payload = {};
        payload[field] = value; // create: { full_name: "John" }

        // AJAX call to save the field
        jsonPost(`/profile/${userId}/update`, payload)
            .then((json) => {
                if (json.success) {
                    // Update the visible text on screen
                    const span = document.querySelector(
                        `.text-value[data-field="${field}"]`
                    );
                    if (span) {
                        span.textContent = value;
                        span.style.display = "inline";
                    }
                    input.style.display = "none"; // hide input again
                } else {
                    alert("Save failed");
                }
            })
            .catch((err) => {
                console.error(err);
                alert("Save failed");
            });
    }

    // Listen for blur and Enter key on ALL inline inputs
    document.querySelectorAll(".edit-input").forEach((input) => {
        input.addEventListener("blur", saveFieldEvent);

        input.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                this.blur(); // triggers saveFieldEvent()
            }
        });
    });

    // ---------------------------------------------
    // ADD QUALIFICATION
    // ---------------------------------------------
    const addQualificationBtn = document.getElementById("addQualificationBtn");
    const newQualificationInput = document.getElementById("newQualificationInput");
    const qualificationContainer = document.getElementById("qualificationContainer");

    if (addQualificationBtn && newQualificationInput && qualificationContainer) {
        addQualificationBtn.addEventListener("click", () => {
            // If input is hidden, show it first
            if (!newQualificationInput.style.display ||
                newQualificationInput.style.display === "none") {
                newQualificationInput.style.display = "inline-block";
                newQualificationInput.focus();
                return;
            }

            // If shown already, this click attempts to add
            const val = newQualificationInput.value.trim();
            if (!val) return alert("Enter qualification");

            // AJAX POST to create qualification
            jsonPost(`/profile/${userId}/qualification`, { qualification: val })
                .then((json) => {
                    if (json.success) {
                        const q = json.qualification;

                        // Create HTML for new qualification row
                        const wrapper = document.createElement("div");
                        wrapper.className = "list-row";
                        wrapper.dataset.qid = q.id;

                        wrapper.innerHTML = `
                            <div class="editable" style="flex:1; display:flex; align-items:center; gap:8px;">
                                <p class="list-item text-value">${escapeHtml(q.qualification)}</p>
                                <input class="edit-input list-edit-input"
                                       data-type="qualification"
                                       data-item-id="${q.id}"
                                       value="${escapeHtml(q.qualification)}"
                                       style="display:none;" />
                                <button class="edit-icon">✎</button>
                            </div>
                            <button class="btn-delete" data-qid="${q.id}">🗑</button>`;

                        qualificationContainer.appendChild(wrapper);

                        // Reset input
                        newQualificationInput.value = "";
                        newQualificationInput.style.display = "none";

                    } else {
                        alert("Could not add");
                    }
                })
                .catch((err) => {
                    console.error(err);
                    alert("Could not add");
                });
        });

        // Allow pressing Enter to add qualification
        newQualificationInput.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                addQualificationBtn.click();
            }
        });
    }

    // ---------------------------------------------
    // ADD EXPERIENCE (Same logic as qualification)
    // ---------------------------------------------
    const addExperienceBtn = document.getElementById("addExperienceBtn");
    const newExperienceInput = document.getElementById("newExperienceInput");
    const experienceContainer = document.getElementById("experienceContainer");

    if (addExperienceBtn && newExperienceInput && experienceContainer) {
        addExperienceBtn.addEventListener("click", () => {

            if (!newExperienceInput.style.display ||
                newExperienceInput.style.display === "none") {
                newExperienceInput.style.display = "inline-block";
                newExperienceInput.focus();
                return;
            }

            const val = newExperienceInput.value.trim();
            if (!val) return alert("Enter experience");

            jsonPost(`/profile/${userId}/experience`, { experience: val })
                .then((json) => {
                    if (json.success) {
                        const e = json.experience;

                        const wrapper = document.createElement("div");
                        wrapper.className = "list-row";
                        wrapper.dataset.eid = e.id;

                        wrapper.innerHTML = `
                            <div class="editable" style="flex:1; display:flex; align-items:center; gap:8px;">
                                <p class="list-item text-value">${escapeHtml(e.experience)}</p>
                                <input class="edit-input list-edit-input"
                                       data-type="experience"
                                       data-item-id="${e.id}"
                                       value="${escapeHtml(e.experience)}"
                                       style="display:none;" />
                                <button class="edit-icon">✎</button>
                            </div>
                            <button class="btn-delete" data-eid="${e.id}">🗑</button>`;

                        experienceContainer.appendChild(wrapper);

                        newExperienceInput.value = "";
                        newExperienceInput.style.display = "none";
                    } else {
                        alert("Could not add");
                    }
                })
                .catch((err) => {
                    console.error(err);
                    alert("Could not add");
                });
        });

        newExperienceInput.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                addExperienceBtn.click();
            }
        });
    }

    // ---------------------------------------------
    // DELETE QUALIFICATION OR EXPERIENCE
    // ---------------------------------------------
    document.addEventListener("click", (e) => {
        const btn = e.target.closest(".btn-delete");
        if (!btn) return;

        const qid = btn.dataset.qid;
        const eid = btn.dataset.eid;

        // DELETE QUALIFICATION
        if (qid) {
            if (!confirm("Delete this qualification?")) return;

            fetch(`/profile/${userId}/qualification/${qid}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken(),
                    Accept: "application/json",
                },
            })
                .then((r) => r.json())
                .then((json) => {
                    if (json.success) btn.closest(".list-row").remove();
                });

        // DELETE EXPERIENCE
        } else if (eid) {
            if (!confirm("Delete this experience?")) return;

            fetch(`/profile/${userId}/experience/${eid}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken(),
                    Accept: "application/json",
                },
            })
                .then((r) => r.json())
                .then((json) => {
                    if (json.success) btn.closest(".list-row").remove();
                });
        }
    });

    // ---------------------------------------------
    // PROFILE PICTURE HANDLING
    // ---------------------------------------------
    const profilePicInput = document.getElementById("profilePicInput");
    const choosePicBtn = document.getElementById("choosePicBtn");
    const uploadPicBtn = document.getElementById("uploadPicBtn");
    const profilePhotoImg = document.getElementById("profilePhoto");
    const photoEditOverlay = document.getElementById("photoEditOverlay");

    // Clicking the pencil opens file selection
    if (choosePicBtn && profilePicInput) {
        choosePicBtn.addEventListener("click", () => profilePicInput.click());
    }

    if (photoEditOverlay && profilePicInput) {
        photoEditOverlay.addEventListener("click", (e) => {
            e.preventDefault();
            profilePicInput.click();
        });
    }

    let pendingFile = null;

    // When user selects a file, show preview
    if (profilePicInput) {
        profilePicInput.addEventListener("change", () => {
            const file = profilePicInput.files && profilePicInput.files[0];
            if (!file) {
                pendingFile = null;
                if (uploadPicBtn) uploadPicBtn.style.display = "none";
                return;
            }

            pendingFile = file;

            // Preview image without uploading
            const url = URL.createObjectURL(file);
            if (profilePhotoImg) profilePhotoImg.src = url;

            if (uploadPicBtn) uploadPicBtn.style.display = "inline-block";
        });
    }

    // Upload image to server
    if (uploadPicBtn) {
        uploadPicBtn.addEventListener("click", () => {
            if (!pendingFile) return alert("No file selected");

            const fd = new FormData();
            fd.append("profile_picture", pendingFile);

            fetch(`/profile/${userId}/update-picture`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken(),
                    Accept: "application/json",
                },
                body: fd, // send image file
            })
                .then((r) => r.json())
                .then((json) => {
                    if (json.success && json.url) {
                        profilePhotoImg.src = json.url;
                        pendingFile = null;
                        uploadPicBtn.style.display = "none";
                    } else {
                        alert("Upload failed");
                    }
                })
                .catch((err) => {
                    console.error(err);
                    alert("Upload failed");
                });
        });
    }

    // ---------------------------------------------
    // SAVE ALL BUTTON
    // ---------------------------------------------
    const saveAllBtn = document.getElementById("saveAllBtn");

    if (saveAllBtn) {
        saveAllBtn.addEventListener("click", () => {
            const getVal = (selector) => {
                const el = document.querySelector(selector);
                return el ? el.value : null;
            };

            // Prepare large object with all address fields
            const payload = {
                full_name: getVal('input[data-field="full_name"]'),
                dob: getVal('input[data-field="dob"]'),
                current_line1: getVal('input[data-field="current_line1"]'),
                current_line2: getVal('input[data-field="current_line2"]'),
                current_city: getVal('input[data-field="current_city"]'),
                current_state: getVal('input[data-field="current_state"]'),
                permanent_line1: getVal('input[data-field="permanent_line1"]'),
                permanent_line2: getVal('input[data-field="permanent_line2"]'),
                permanent_city: getVal('input[data-field="permanent_city"]'),
                permanent_state: getVal('input[data-field="permanent_state"]'),
            };

            // Send all data in one AJAX request
            jsonPost(`/profile/${userId}/update`, payload)
                .then((json) => {
                    const status = document.getElementById("saveStatus");
                    if (json.success) {
                        if (status) {
                            status.textContent = "Saved ✓";
                            setTimeout(() => (status.textContent = ""), 2000);
                        }
                    } else if (status) {
                        status.textContent = "Save failed";
                    }
                })
                .catch((err) => {
                    console.error(err);
                    const status = document.getElementById("saveStatus");
                    if (status) status.textContent = "Save failed";
                });
        });
    }

    // ---------------------------------------------
    // ESCAPE HTML (Security: prevents XSS)
    // ---------------------------------------------
    function escapeHtml(text) {
        return String(text).replace(
            /[&<>"'`]/g,
            (s) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                    "`": "&#96;",
                }[s])
        );
    }
});

// ---------------------------------------------
// INLINE EDIT FOR LIST-ITEMS (qualifications & experiences)
// ---------------------------------------------
document.addEventListener("DOMContentLoaded", () => {

    // When clicking ANY pencil inside a list item
    document.addEventListener("click", (e) => {
        const icon = e.target.closest(".edit-icon");
        if (!icon) return;

        const editable = icon.closest(".editable");
        if (!editable) return;

        const input = editable.querySelector(".list-edit-input");
        const display = editable.querySelector(".text-value");

        if (!input || !display) return;

        display.style.display = "none";
        input.style.display = "inline-block";
        input.focus();
    });

    // Save edited qualification/experience on blur or enter
    function saveListEditInput(input) {
        const type = input.dataset.type; // 'qualification' or 'experience'
        const id = input.dataset.itemId;
        if (!type || !id) return;

        const value = input.value.trim();
        if (!value) return alert("Enter value");

        const payload = {};
        payload[type] = value;

        fetch(`/profile/${userId}/${type}/${id}`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": (
                    document.querySelector('meta[name="csrf-token"]') || {
                        getAttribute: () => "",
                    }
                ).getAttribute("content"),
                Accept: "application/json",
            },
            body: JSON.stringify(payload),
        })
            .then((r) => r.json())
            .then((json) => {
                if (json.success) {
                    // Find correct row in DOM and update text
                    const rowSelector =
                        type === "qualification"
                            ? `.list-row[data-qid="${id}"]`
                            : `.list-row[data-eid="${id}"]`;

                    const row = document.querySelector(rowSelector);
                    if (row) {
                        const text = row.querySelector(".text-value");
                        if (text) text.textContent = value;
                    }

                    input.style.display = "none";
                } else {
                    alert("Save failed");
                }
            })
            .catch((err) => {
                console.error(err);
                alert("Save failed");
            });
    }

    // Attach blur and Enter key save behavior
    document.querySelectorAll(".list-edit-input").forEach((input) => {
        input.addEventListener("blur", function () {
            saveListEditInput(this);
        });

        input.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                this.blur();
            }
        });
    });
});
