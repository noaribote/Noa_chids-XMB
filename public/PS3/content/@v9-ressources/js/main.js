// Listener News Discord
const observer = new MutationObserver(mutations => {
  mutations.forEach(mutation => {
      mutation.addedNodes.forEach(node => {
          if (node.classList && node.classList.contains('bder')) {
              const titleElement = node.querySelector('.h1-cheats');
              const title = titleElement ? titleElement.innerText.trim() : "Titre introuvable";

              // Récupération du titre de la page et suppression de "Noa_chid's XMB "
              let pageTitle = document.title.replace("Noa_chid's XMB ", "").trim();
              let pageUrl = window.location.href;

              // Envoi des données au serveur PHP
              fetch('/detect_new_article.php', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({ title, pageTitle, pageUrl })
              });
          }
      });
  });
});

// Observer le body pour détecter l'ajout de nouveaux articles dynamiquement
observer.observe(document.body, { childList: true, subtree: true });




// navbar 
function ouvrirModal() {
  const modal = document.getElementById("myModal");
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



// pages

function changeDiv() {
  const modal = document.getElementById("myModal");
  const body = document.body;
  document.getElementById("INDEX").style.display = "block";
  document.getElementById("MODS").style.display = "none";
  document.getElementById("ISO").style.display = "none";
  document.getElementById("SCRIPTS").style.display = "none";
  document.getElementById("myModal").style.display = "none";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}
function changeDivNumero2() {
  const modal = document.getElementById("myModal");
  const body = document.body;
  document.getElementById("INDEX").style.display = "block";
  document.getElementById("OTHER").style.display = "none";
  document.getElementById("NOTES").style.display = "none";
  document.getElementById("myModal").style.display = "none";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}

function changeDiv2() {
  const modal = document.getElementById("myModal");
  const body = document.body;

  // AVRIL 
  // const sou12nd = new Audio("../sounds/NuclearAlarmSiren.mp3");
  // sou12nd.play();

  document.getElementById("INDEX").style.display = "none";
  document.getElementById("MODS").style.display = "block";
  document.getElementById("ISO").style.display = "none";
  document.getElementById("SCRIPTS").style.display = "none";
  document.getElementById("myModal").style.display = "none";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}

function changeDiv4() {
  const modal = document.getElementById("myModal");
  const body = document.body;
  document.getElementById("INDEX").style.display = "none";
  document.getElementById("MODS").style.display = "none";
  document.getElementById("ISO").style.display = "block";
  document.getElementById("SCRIPTS").style.display = "none";
  document.getElementById("myModal").style.display = "none";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}

function changeDiv5() {
  const modal = document.getElementById("myModal");
  const body = document.body;
  document.getElementById("INDEX").style.display = "none";
  document.getElementById("MODS").style.display = "none";
  document.getElementById("ISO").style.display = "none";
  document.getElementById("SCRIPTS").style.display = "block";
  document.getElementById("myModal").style.display = "none";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}

function changeDiv6() {
  const modal = document.getElementById("myModal");
  const body = document.body;
  document.getElementById("INDEX").style.display = "none";
  document.getElementById("OTHER").style.display = "block";
  document.getElementById("myModal").style.display = "none";
  document.getElementById("NOTES").style.display = "none";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}
function changeDiv8() {
  const modal = document.getElementById("myModal");
  const body = document.body;
  document.getElementById("INDEX").style.display = "none";
  document.getElementById("OTHER").style.display = "none";
  document.getElementById("myModal").style.display = "none";
  document.getElementById("NOTES").style.display = "block";
  modal.style.display = "none";
  body.style.overflowY = "auto";
  document.documentElement.scrollTop = 0;
}