// Search bar

function search_pseudos() {
    let input = document.getElementById('searchbar').value;
    input = input.toLowerCase();
    let x = document.getElementsByClassName('bder');
    let offElement = document.querySelector('.OFFelement');
    let isAvailable = false;
    
    for (let i = 0; i < x.length; i++) {
        if (!x[i].innerHTML.toLowerCase().includes(input)) {
            x[i].style.display = "none";
        } else {
            x[i].style.display = "list-item"; // block
            isAvailable = true;
        }
    }

    if (isAvailable) {
        offElement.style.display = "none";
    } else {
        offElement.style.display = "block";
    }
}





// Elements display
document.addEventListener("DOMContentLoaded", function() {
    const divs = document.querySelectorAll('#AllContentIDforSearch > div');
    const loadMoreButton = document.getElementById('loadMore');
    let currentIndex = 0;
    const divsPerPage = 12;

    function showNextDivs() {
        const nextIndex = currentIndex + divsPerPage;
        for (let i = currentIndex; i < nextIndex && i < divs.length; i++) {
            divs[i].classList.remove('hidden');
        }
        currentIndex = nextIndex;

        if (currentIndex >= divs.length) {
            loadMoreButton.style.display = 'none';
        }
    }

    function initializeDivs() {
        divs.forEach((div, index) => {
            if (index >= divsPerPage) {
                div.classList.add('hidden');
            }
        });
    }

    initializeDivs();
    loadMoreButton.addEventListener('click', showNextDivs);
});
