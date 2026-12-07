document.addEventListener('DOMContentLoaded', function() {
    var dide_bar_dropdown = document.getElementById("side-bar-dropdown");
    var chevron_dropdown = document.getElementById("chevron-dropdown");

    var isOpen = localStorage.getItem('sidebarOpen') === 'true';
    if (isOpen) {
        dide_bar_dropdown.classList.add("open");
        chevron_dropdown.classList.add("open");
    } else {
        dide_bar_dropdown.classList.remove("open");
        chevron_dropdown.classList.remove("open");
    }
});

function OpenCloseSubNav() {
    var dide_bar_dropdown = document.getElementById("side-bar-dropdown");
    var chevron_dropdown = document.getElementById("chevron-dropdown");

    if (dide_bar_dropdown.classList.contains("open") && chevron_dropdown.classList.contains("open")) {
        dide_bar_dropdown.classList.remove("open");
        chevron_dropdown.classList.remove("open");
        localStorage.setItem('sidebarOpen', 'false');
        // console.log("sub nav close");
    } else {
        dide_bar_dropdown.classList.add("open");
        chevron_dropdown.classList.add("open");
        localStorage.setItem('sidebarOpen', 'true');
        // console.log("sub nav open");
    }
}


document.addEventListener('DOMContentLoaded', function() {
    const imgs = document.querySelectorAll('img');
    const fullPage = document.querySelector('#fullpage');

    imgs.forEach(img => {
        img.addEventListener('click', function() {
            const src = img.src;
            const oriSrc = src.replace(/(\.\w+)$/, '-ori$1');

            fullPage.style.backgroundImage = `url(${src})`;
            fullPage.style.display = 'block';

            const imgChecker = new Image();
            imgChecker.src = oriSrc;

            imgChecker.onload = function() {
                fullPage.style.backgroundImage = `url(${oriSrc})`;
            };

            imgChecker.onerror = function() {
                // Do nothing, keep the original image
            };
        });
    });
});



function BurgerMenu() {
    var sidebar = document.getElementById("sidebar");
    var burger_menu = document.getElementById("burger-menu");
    var lines = document.getElementById("lines");
    var cross = document.getElementById("cross");
    var menu_assombri = document.getElementById("menu-assombri");

    if (sidebar.classList.contains("open")) {
        sidebar.classList.remove("open");
        burger_menu.classList.remove("open");
        cross.style.display = "none";
        lines.style.display = "block";
        menu_assombri.classList.remove("open");
        document.body.style.overflowY = "unset";
        // console.log("sidebar close");
    } else {
        sidebar.classList.add("open");
        burger_menu.classList.add("open");
        cross.style.display = "block";
        lines.style.display = "none";
        menu_assombri.classList.add("open");
        document.body.style.overflowY = "hidden";
        // console.log("sidebar open");
    }
}