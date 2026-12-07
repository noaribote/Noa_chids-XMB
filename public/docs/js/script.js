// DropDown Focus Menus
const buttons = document.querySelectorAll(".clsAAA");

function OpenCloseSubNav(event) {
    const btn = event.currentTarget;
    const li = btn.closest("li");
    const suite = li.querySelector(".SuiteLI");

    btn.classList.toggle("rotated");

    if (suite.style.display === "block") {
        suite.style.display = "none";
    } else {
        suite.style.display = "block";
    }

    const folders = document.querySelectorAll(".LoadsFolders");
    folders.forEach(folds => {
        if (folds.classList.contains("fa-folder-open")) {
            folds.classList.remove("fa-folder-open");
            folds.classList.add("fa-folder");
        } else {
            folds.classList.remove("fa-folder");
            folds.classList.add("fa-folder-open");
        }
    });
}

buttons.forEach(btn => {
    btn.addEventListener("click", OpenCloseSubNav);
});




// Navbar Open Button (Responsive)
function NavbarResponsiveOpenning() {
    const navbar = document.getElementById("navbarDOCS");
    const IDresponsive = document.getElementById("IDresponsiveJeNaiPlusDidees");

    if (navbar.style.display === "block") {
        navbar.style.display = "none";
    } else {
        navbar.style.display = "block";
    }

    if (IDresponsive.classList.contains("fa-ellipsis-vertical")) {
        IDresponsive.classList.remove("fa-ellipsis-vertical");
        IDresponsive.classList.add("fa-xmark");
    } else {
        IDresponsive.classList.remove("fa-xmark");
        IDresponsive.classList.add("fa-ellipsis-vertical");
    }

    console.log("fonction exécutée");
}