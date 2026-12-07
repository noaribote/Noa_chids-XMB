// GeoON
function enableGeoOnID() {
    const geoElement = document.getElementById("geo");
  
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(position => {
        const message = "Latitude: " + position.coords.latitude + ", Longitude: " + position.coords.longitude;
        geoElement.textContent = message;
        geoElement.style.color = "#fff"; 
      });
    } else {
      geoElement.textContent = "not available";
      geoElement.style.color = "#fff"; 
    }
  
    geoElement.addEventListener('mouseover', function () {
      geoElement.style.color = 'black';
    });
    geoElement.addEventListener('mouseout', function () {
      geoElement.style.color = '#fff';
    });
  }
  
  
  
  // DELETE CACHE
  document.getElementById('viderCacheBtn').addEventListener('click', function() {
    if(confirm('Are you sure you want to clear your browser cache ?')) {
        caches.keys().then(function(names) {
            for (let name of names)
                caches.delete(name);
        });
        alert('All cache has been deleted.');
    }
  });
  
  
  // Cookies
  document.getElementById('supprimerCookiesBtn').addEventListener('click', function() {
    if(confirm('Are you sure you want to delete all cookies ?')) {
        var cookies = document.cookie.split("; ");
        for (var c = 0; c < cookies.length; c++) {
            var d = window.location.hostname.split(".");
            while (d.length > 0) {
                var cookieBase = encodeURIComponent(cookies[c].split(";")[0].split("=")[0]) + '=; expires=Thu, 01-Jan-1970 00:00:01 GMT; domain=' + d.join('.');
                var p = location.pathname.split('/');
                document.cookie = cookieBase + ('; path=' + p.join('/') + '/');
                while (d.shift()) {
                    document.cookie = cookieBase + ('; path=' + p.join('/') + '/');
                }
            }
        }
        alert('All cookies have been deleted.');
    }
  });
  
  
  
  // nav
  setTimeout(() => {
    const browserElement = document.getElementById("browser");
  
    const message = "Details: " + navigator.userAgent;
    browserElement.textContent = message;
    browserElement.style.color = "#fff"; 
  
    browserElement.addEventListener('mouseover', function () {
      browserElement.style.color = 'black';
    });
    browserElement.addEventListener('mouseout', function () {
      browserElement.style.color = '#fff';
    });
  }, 8000);
  
  
  
  
  // ip
  setTimeout(() => {
    const yipElement = document.getElementById("yip");
  
    fetch('https://api.ipify.org?format=json')
      .then(response => response.json())
      .then(data => {
        const message2 = "IP: " + data.ip;
        // console.log(message2);
        yipElement.textContent = message2;
        yipElement.style.color = "#fff"; 
      })
      .catch(error => console.error(error));
  
    yipElement.addEventListener('mouseover', function () {
      yipElement.style.color = 'black';
    });
  
    yipElement.addEventListener('mouseout', function () {
      yipElement.style.color = '#fff';
    });
  
  }, 4000);
  
  
  //date
  setTimeout(() => {
    function updateDate() {
      const date = new Date();
      const options = { hour: 'numeric', minute: 'numeric', second: 'numeric' };
      const formattedDate = date.toLocaleDateString('en-US', options);
      const dateButton = document.getElementById('dateButton');
      dateButton.textContent = formattedDate;
      dateButton.style.color = '#fff';
    }
    setInterval(updateDate, 1000);
    const dateButton = document.getElementById('dateButton'); 
    dateButton.addEventListener('mouseover', function () {
      dateButton.style.color = 'black';
    });
    dateButton.addEventListener('mouseout', function () {
      dateButton.style.color = '#fff';
    });
    document.addEventListener('DOMContentLoaded', function () {
      updateDate();
    });
  }, 3000);







// WEBRTM
function showSelfMenu() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("selftmenuss").style.display = "block";
}
function closeSelftMenu() {
document.getElementById("selftmenuss").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showPremiMenu() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("premimenu").style.display = "block";
}
function closePremiMenu2() {
document.getElementById("premimenu").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showPremiMenu2() {
document.getElementById("premimenu").style.display = "none";
document.getElementById("premimenu2").style.display = "block";
}
function closePremiMenu() {
document.getElementById("premimenu2").style.display = "none";
document.getElementById("premimenu").style.display = "block";
}



function showWebsitemenu() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("webmenu").style.display = "block";
}
function closeWebsitemenu() {
document.getElementById("webmenu").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showmenusett() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("menusett").style.display = "block";
}
function closemenusett() {
document.getElementById("menusett").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showTrollmenu() {
document.getElementById("webmenu").style.display = "none";
document.getElementById("trollmenu").style.display = "block";
}
function closeTrollmenu() {
document.getElementById("trollmenu").style.display = "none";
document.getElementById("webmenu").style.display = "block";
}



function showRecuMenu() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("recoverymenuss").style.display = "block";
}
function closeRecuMenu() {
document.getElementById("recoverymenuss").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showchangeslogs() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("changelogs").style.display = "block";
}
function closechangeslogs() {
document.getElementById("changelogs").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showCreditsMenu() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("creditsmenus").style.display = "block";
}
function closeCreditsMenu() {
document.getElementById("creditsmenus").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showPlayersMenu() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("playersmenus").style.display = "block";
}
function closePlayersMenu() {
document.getElementById("playersmenus").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showDebugSettings() {
document.getElementById("divdisplaynonefuture").style.display = "none";
document.getElementById("debugsettings").style.display = "block";
}
function closeDebugSettings() {
document.getElementById("debugsettings").style.display = "none";
document.getElementById("divdisplaynonefuture").style.display = "block";
}



function showModelChangerMenu() {
document.getElementById("selftmenuss").style.display = "none";
document.getElementById("modelchangermenu").style.display = "block";
}
function closemodelchangeMenu() {
document.getElementById("modelchangermenu").style.display = "none";
document.getElementById("selftmenuss").style.display = "block";
}



function showPlayerListPlayerMenu() {
document.getElementById("playersmenus").style.display = "none";
document.getElementById("playermenuplayer").style.display = "block";
}
function closeplayerlistplayerMenu() {
document.getElementById("playermenuplayer").style.display = "none";
document.getElementById("playersmenus").style.display = "block";
}