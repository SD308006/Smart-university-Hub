document.addEventListener("DOMContentLoaded", () => {

    // PROFILE IMAGE
    const profileCam = document.querySelector(".profile-camera");
    const profileInput = document.getElementById("profileInput");

    if (profileCam && profileInput) {
        profileCam.addEventListener("click", () => {
            profileInput.click();
        });

        profileInput.addEventListener("change", () => {
            document.getElementById("profileForm").submit();
        });
    }

    // COVER IMAGE
    const coverBtn = document.querySelector(".cover-change-btn");
    const coverInput = document.getElementById("coverInput");

    if (coverBtn && coverInput) {
        coverBtn.addEventListener("click", () => {
            coverInput.click();
        });

        coverInput.addEventListener("change", () => {
            document.getElementById("coverForm").submit();
        });
    }

    // BIG BUTTONS
    document.querySelectorAll(".stdpr-big-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            alert(btn.innerText + " clicked");
        });
    });

});
