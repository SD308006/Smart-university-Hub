// Profile upload
document.querySelector(".profile-camera").onclick = () => {
    document.getElementById("profileInput").click();
};

document.getElementById("profileInput").onchange = () => {
    document.getElementById("profileForm").submit();
};

// Cover upload
document.querySelector(".cover-change-btn").onclick = () => {
    document.getElementById("coverInput").click();
};

document.getElementById("coverInput").onchange = () => {
    document.getElementById("coverForm").submit();
};













//starting MODALS for UPDATE INFO AND BIO //


function openAcademicModal() {
    document.getElementById("academicModal").style.display = "flex";
}

function closeAcademicModal() {
    document.getElementById("academicModal").style.display = "none";
}

function openBioModal() {
    document.getElementById("bioModal").style.display = "flex";
}

function closeBioModal() {
    document.getElementById("bioModal").style.display = "none";
}

const bioInput = document.getElementById("bioInput");
const bioCount = document.getElementById("bioCount");

if (bioInput) {
    bioInput.addEventListener("input", () => {
        bioCount.textContent = bioInput.value.length;
    });
}




//ending MODALS for UPDATE INFO AND BIO //