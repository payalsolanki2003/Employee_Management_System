
// ========== Profile pic ==========

const uploadBtn = document.querySelector(".upload-btn");
const profileImg = document.querySelector(".profile-img");
const fileInput = document.querySelector("#profileInput");

uploadBtn.addEventListener("click", () => fileInput.click());

fileInput.addEventListener("change", () => {
    const file = fileInput.files[0];
    if (!file) return;

    profileImg.src = URL.createObjectURL(file);
});



// ========== Add qualification ==========
const addQualificationBtn = document.querySelector(".add-qualification");
const formBox = document.querySelector(".form-box");

addQualificationBtn.addEventListener("click", () => {
    let input = document.createElement("input");
    input.type = "text";
    input.className = "input-full";
    input.placeholder = "Qualification";
    addQualificationBtn.before(input);
});


// ========== Add experience ==========
const addExperienceBtn = document.querySelector(".add-experience");

addExperienceBtn.addEventListener("click", () => {
    let input = document.createElement("input");
    input.type = "text";
    input.className = "input-full";
    input.placeholder = "Experience";
    addExperienceBtn.before(input);
});
