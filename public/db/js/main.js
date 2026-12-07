// Shared pointer-follow interaction for the navigation settings panel.
document.addEventListener("DOMContentLoaded", () => {
    const panel = document.getElementById("suite_options");
    if (!panel) return;

    let followMouse = true;
    let mouseX = 0;
    let mouseY = 0;
    let panelX = 0;
    let panelY = 0;
    const smoothFactor = 0.1;

    document.addEventListener("mousemove", (event) => {
        mouseX = event.pageX;
        mouseY = event.pageY;
    });

    function updatePosition() {
        if (followMouse) {
            panelX += (mouseX - panelX - panel.offsetWidth / 2) * smoothFactor;
            panelY += (mouseY - panelY - panel.offsetHeight / 2) * smoothFactor;
            panel.style.transform = `translate(${panelX}px, ${panelY}px)`;
        }
        requestAnimationFrame(updatePosition);
    }

    updatePosition();
    panel.addEventListener("mouseenter", () => { followMouse = false; });
    panel.addEventListener("mouseleave", () => { followMouse = true; });
});

// SEARCHBAR
const offElement = document.querySelector('.OFFelement');

// Search bar
function search_pseudos() {
    let inputa = document.getElementById('searchbarElements').value;
    inputa = inputa.toLowerCase();
    let xa = document.getElementsByClassName('bder');
    let isAvailablea = false;
    
    for (let i = 0; i < xa.length; i++) {
        if (!xa[i].innerHTML.toLowerCase().includes(inputa)) {
            xa[i].style.display = "none";
        } else {
            xa[i].style.display = "list-item";
            isAvailablea = true;
        }
    }

    if (isAvailablea) {
        offElement.style.display = "none";
    } else {
        offElement.style.display = "block";
    }
}
// Search bar scripts
function search_pseudosSC() {
    let input = document.getElementById('searchbarElementsSCRIPTS').value;
    input = input.toLowerCase();
    let x = document.getElementsByClassName('div-code');
    let isAvailable = false;
    
    for (let i = 0; i < x.length; i++) {
        if (!x[i].innerHTML.toLowerCase().includes(input)) {
            x[i].style.display = "none";
        } else {
            x[i].style.display = "list-item";
            isAvailable = true;
        }
    }

    if (isAvailable) {
        offElement.style.display = "none";
    } else {
        offElement.style.display = "block";
    }
}



// NAVBAR Responsive
function ouvrirModal() {
    const modal = document.getElementById("nav3");
    const body = document.body;
    modal.style.display = "block";
    body.style.overflowY = "hidden";
    const span = document.getElementsByClassName("close")[0];
    span.onclick = function() {
        modal.style.display = "none";
        body.style.overflowY = "auto";
    }
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            body.style.overflowY = "auto";
        }
    }
}

// SCROLL TO TOP
document.addEventListener("DOMContentLoaded", () => {

    // testa (videos zindex -1)
    // function unloadedvideos() {
    //     const elts = document.querySelector(".iframes_speciales");
    //     setTimeout(() => {
    //         elts.style.index = "-1";
    //     }, 3000);
    // };
    // unloadedvideos();


    const scrollToTopButton = document.querySelector("#scrollToTop_btn");

    if (scrollToTopButton) {
        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                scrollToTopButton.style.display = "block";
            } else {
                scrollToTopButton.style.display = "none";
            }
        });

        scrollToTopButton.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }
});



// OLD BACKGROUND (FIRST LOAD)
document.addEventListener("DOMContentLoaded", () => {
    const bgElement = document.getElementById("OLDbackground_animat");
    if (!bgElement) return;
    const hasVisited = localStorage.getItem("hasVisited");

    if (!hasVisited) {
        localStorage.setItem("hasVisited", "true");
        bgElement.classList.remove("NEW_BG_ANIMAT");
        bgElement.classList.add("OLD_BG_ANIMAT");
        setTimeout(() => {
            bgElement.classList.add("fade-out");
        }, 50);
        setTimeout(() => {
            bgElement.classList.remove("OLD_BG_ANIMAT");
            bgElement.classList.add("NEW_BG_ANIMAT");
        }, 3000);
    }
});


document.addEventListener("DOMContentLoaded", function() {

    // DropDown Acceuil
    const dropdownButtons = document.querySelectorAll(".dropdown-button");
    dropdownButtons.forEach(button => {
        button.addEventListener("click", function (event) {
            event.stopPropagation();
            closeAllDropdowns();
            this.nextElementSibling.style.display = "block";
        });
    });

    function closeAllDropdowns() {
        document.querySelectorAll(".dropdown").forEach(dropdown => {
            dropdown.style.display = "none";
        });
    }

    // Affichage Dynamique .bder
    // let allBders = document.querySelectorAll(".bder");
    // let count = 4;
    // let total = allBders.length;
    // for (let i = 0; i < count; i++) {
    //     allBders[i].classList.add('show');
    // }
    // function loadMoreOnScroll() {
    //     let scrollPosition = window.scrollY;
    //     if (scrollPosition >= 200 && count < total) { // Scroll 200px
    //         let nextCount = count + 4; // Charge 4 elt en +
    //         for (let i = count; i < nextCount && i < total; i++) {
    //             allBders[i].classList.add('show');
    //         }
    //         count = nextCount;
    //     }
    // }
    // window.addEventListener('scroll', loadMoreOnScroll);
    const allBders = document.querySelectorAll(".bder");
    let count = 4;
    const showItems = (from, to) => {
        for (let i = from; i < to && i < allBders.length; i++) {
            allBders[i].classList.add('show');
        }
    };
    showItems(0, count);
    window.addEventListener('scroll', () => {
        if (window.scrollY >= 200 && count < allBders.length) {
            const nextCount = count + 4;
            showItems(count, nextCount);
            count = nextCount;
        }
    });



    document.querySelectorAll(".div-code").forEach(mainScripts => {
        mainScripts.classList.add('show');
    });

});

document.querySelectorAll(".showLOADING").forEach(el => {
    el.style.display = "none";
});


// 1190px responsive navbar
document.addEventListener("DOMContentLoaded", function () {
    function initDropdown() {
        if (window.matchMedia("(max-width: 1190px)").matches) {
            const dropdownContainers = document.querySelectorAll(".dropdown-container");
            const dropdowns = document.querySelectorAll(".dropdown");
    
            if (!dropdownContainers.length || !dropdowns.length) return;
    
            dropdownContainers.forEach((dropdownContainer, index) => {
                const dropdown = dropdowns[index];
                dropdown.classList.add("dropdownSecondeVISIBLE");

                if (!dropdown) return;
    
                dropdownContainer.addEventListener("click", function (event) {
                    event.stopPropagation();
                    dropdown.style.display = "block";
                });
    
                document.addEventListener("click", function (event) {
                    if (!dropdownContainer.contains(event.target)) {
                        dropdown.classList.add("dropdownSecondeHIDDEN");
                        setTimeout(() => {
                            dropdown.style.display = "none";
                            dropdown.classList.remove("dropdownSecondeHIDDEN");
                        }, 300);
                    }
                });

                window.addEventListener("wheel", function (event) {
                    if (event.deltaY !== 0) { 
                        dropdown.classList.add("dropdownSecondeHIDDEN");
                        setTimeout(() => {
                            dropdown.style.display = "none";
                            dropdown.classList.remove("dropdownSecondeHIDDEN");
                        }, 300);
                    }
                });                
                window.addEventListener("touchmove", function () {
                    dropdown.classList.add("dropdownSecondeHIDDEN");
                    setTimeout(() => {
                        dropdown.style.display = "none";
                        dropdown.classList.remove("dropdownSecondeHIDDEN");
                    }, 300);
                });
                

            });
        }
    }
    initDropdown();
});



// fixed le popup lors du scroll
window.addEventListener('scroll', function () {
    const popup = document.querySelector('.popup');
    const scrollY = window.scrollY;
    if (window.matchMedia("(max-width: 1190px)").matches) {

        if (scrollY > 60) {
            popup.style.position = 'fixed';
            popup.style.top = '0';
          } else {
            popup.style.position = 'absolute';
            popup.style.top = '60px';
          }

    } else {

        if (scrollY > 110) {
            popup.style.position = 'fixed';
            popup.style.top = '0';
          } else {
            popup.style.position = 'absolute';
            popup.style.top = '110px';
          }

    }
  });

  

// Responsive 1190px textContent
// const mediaQuery = window.matchMedia("(max-width: 1190px)");
// function handleMediaChange(e) {
//     const TitleH1 = document.getElementById("forresponsiveH1-mainJS");
//     const TitleP = document.getElementById("forresponsiveP-mainJS");
//     if (!TitleH1 || !TitleP) return;
//     if (e.matches) {
//         TitleH1.textContent = "Noa_chid's XMB";
//         TitleP.innerHTML = "Your favorite mods are here !<br>Dive into a world of endless possibilities and enhance your favorite games with a huge selection of mods, tools and software. Whether you're a player or a creator, everything you need is right here&nbsp;!";
//     } else {
//         TitleH1.innerHTML = "Your favorite mods are&nbsp;here&nbsp;!";
//         TitleP.innerHTML = "Dive into a world of endless possibilities and enhance your favorite games with a huge selection of mods, tools and software. Whether you're a player or a creator, everything you need is right here&nbsp;!";
//     }
// }
// mediaQuery.addEventListener("change", handleMediaChange);
// window.addEventListener('DOMContentLoaded', () => {
//     handleMediaChange(mediaQuery);
// });
