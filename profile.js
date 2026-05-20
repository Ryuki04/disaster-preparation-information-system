function toggleProfile() {
    var profileSection = document.getElementById("profileSection");
    if (profileSection.style.display === "none" || profileSection.style.display === "") {
        profileSection.style.display = "block";
    } else {
        profileSection.style.display = "none";
    }
}

function editProfile() {
    document.getElementById("viewProfile").style.display = "none";
    document.getElementById("editProfile").style.display = "block";
}

function updateProfile() {
    // Add your logic here to update the profile
    alert("Profile updated!");
    // After updating, switch back to the view profile section
    document.getElementById("viewProfile").style.display = "block";
    document.getElementById("editProfile").style.display = "none";
}

function cancelEdit() {
    document.getElementById("viewProfile").style.display = "block";
    document.getElementById("editProfile").style.display = "none";
}
