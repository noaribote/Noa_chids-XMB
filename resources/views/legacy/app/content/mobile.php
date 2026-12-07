
<!DOCTYPE html>
<html lang="en-US" translate="no">
<head>
<meta charset="utf-8">
<title>Noa_chid's XMB - MOBILE APPs</title>
<link rel="icon" type="image/png" sizes="16x16" href="../../db/images/nc.ico">
<link rel="stylesheet" href="../../db/css/style.css">
<link rel="stylesheet" href="../../db/css/content.css">
<link rel="stylesheet" href="../../db/css/navbar.css">
<link rel="stylesheet" href="../../db/css/searchbar.css">
<link rel="stylesheet" href="../../db/css/footer.css">
<link rel="stylesheet" href="../../db/css/toggle.css">
<link rel="stylesheet" href="../../db/css/pages/index.css">
<link rel="stylesheet" href="../../db/css/pages/UNDERindex.css">
<link rel="stylesheet" href="../../db/css/pages/DLindex.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Suez+One&display=swap" rel="stylesheet">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="MOBILE APPs">
<script src="/db/js/lozad.min.js"></script>
<link rel="icon" href="../../favicon.ico" type="image/x-icon">
<link rel="shortcut icon" href="../../favicon.ico" type="image/x-icon">
<meta property="og:type" content="website">
<meta property="og:url" content="https://noachidxmb.xyz">
<meta property="og:image" content="https://noachidxmb.xyz/db/images/nc.ico">
<meta name="theme-color" content="#8e0bff">
<meta name="twitter:card" content="summary_large_image">
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8054103152453534" crossorigin="anonymous"></script>
<meta name="author" content="Noa_chid">
<script async src="https://fundingchoicesmessages.google.com/i/pub-8054103152453534?ers=1" nonce="Un7pbDxBL0YKudShjl2LvQ"></script><script nonce="Un7pbDxBL0YKudShjl2LvQ">(function() {function signalGooglefcPresent() {if (!window.frames['googlefcPresent']) {if (document.body) {const iframe = document.createElement('iframe'); iframe.style = 'width: 0; height: 0; border: none; z-index: -1000; left: -1000px; top: -1000px;'; iframe.style.display = 'none'; iframe.name = 'googlefcPresent'; document.body.appendChild(iframe);} else {setTimeout(signalGooglefcPresent, 0);}}}signalGooglefcPresent();})();</script>
<meta name="color-scheme" content="light">
</head>
<body>
<?php include NoaXmb\Support\Paths::projectRoot() . '/src/Views/components/header-legacy.php'; ?>

    <main class="FlexCenter">

    <div class="POST_div">
      <div class="div_modmenuTEXT" id="diplsayNONE-Special">
        <div>
          <h1>Noa_chid's XMB</h1>

          <?php
            $directory = __DIR__;

            $totalMods = 0;
            $totalPages = 0;

            $numMods = \NoaXmb\Models\BderCatalog::titleCount('app/content/mobile.php');
            $totalMods += $numMods;
            $totalPages++;

            $totalPages = "this";
            $totalMods++; // Account for the removed shared search marker.
            $totalMods -= 2;

            echo "<p>There are <mark class=\"totalModsMark\">$totalMods</mark> downloadable items for $totalPages game/categorie.<br>Create the ultimate gaming experience with our selection of Mods & Tools&nbsp;!</p>";
          ?>

        </div>
      </div>
      <div class="div_modmenuLOGO">
        <img class="img_modmenuLOGO" src="../../db/images/gameslogo/Android_robot.png" alt="MOBILE APPs">
      </div>
    </div>

<div class="section_cls_modsrtm-2">

<div>
  <div class="FlexCenter">
    <input id="searchbarElements" onkeyup="search_pseudos()" type="text" name="search" placeholder="Search..." style="user-select: none;">

      <div class="searchselectElements">
        <select id="options">
          <option value="all">Type</option>
          <option value="sprx" disabled>SPRX</option>
          <option value="rtm" disabled>RTM</option>
          <option value="patch" disabled>PATCH</option>
          <option value="pkg" disabled>PKG</option>
          <option value="loader" disabled>LOADER</option>
          <option value="eboot" disabled>EBOOT</option>
          <option value="elf" disabled>ELF</option>
          <option value="gsc" disabled>GSC</option>
          <option value="gsx" disabled>GSX</option>
          <option value="xex" disabled>XEX</option>
          <option value="other">OTHER</option>
        </select>
      </div>
  </div>
</div>

    <div class="FlexCenter">
      <div class="FlexCenterGRIDArticles" style="margin-top: 70px;">

      <?php
$pageItems = \NoaXmb\Models\BderCatalog::forPage('app/content/mobile.php');
include \NoaXmb\Support\Paths::projectRoot() . '/src/Views/components/bder-list.php';
?>

      </div>

      
        <div class="FlexCenter showLOADING">
          <div class="FlexCenter" id="circ1">
            <div id="circ2"></div>
          </div>
        </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var selectElement = document.getElementById('options');
      selectElement.addEventListener('change', function() {
        var selectedValue = selectElement.value.toLowerCase();
        filterItems(selectedValue);
      });

      function filterItems(category) {
        var items = document.querySelectorAll('.bder');
        items.forEach(function(item) {
          if (category === 'all' || item.classList.contains(category)) {
            item.style.display = 'flex';
          } else {
            item.style.display = 'none';
          }
        });
      }
    });
  </script>

  <div class="OFFelement">
    <div class="title_OFFelement">
      <h1>Error</h1>
    </div>
    <div class="text_OFFelement">
      <p>Content Not Found
        <br>The name you entered is not recognized by our services. Please try again, making sure to write the name correctly, including special characters, hyphens, spaces, and numbers (capital letters do not affect the search). If the issue persists, contact us on our <a href="https://noachidxmb.xyz/discord" target="_blank">Discord server</a>. Code: 0x4E6F740A
      </p>
    </div>
    <div class="footer_OFFelement">
      <a href="#" onclick="location.reload(); return false;">ok</a>
    </div>
  </div>

  <div class="PUBSelector_UnderItems">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8054103152453534"
    crossorigin="anonymous"></script>
    <ins class="adsbygoogle"
    style="display:block"
    data-ad-client="ca-pub-8054103152453534"
    data-ad-slot="2869085463"
    data-ad-format="auto"
    data-full-width-responsive="true"></ins>
    <script>
    (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
  </div>


    </div>

</div>

    <div class="div_content2">
      <div class="FlexCenter2">
        <div class="discordTEXT">
          <h1>Need&nbsp;help&nbsp;?</h1>
          <p>Get help with installation, injection, usage...</p>
        </div>
        <img class="needhelp-resp" src="../../db/images/other/needhelp.png" alt="discord">
        <a class="discordLINK" href="https://noachidxmb.xyz/discord" target="_blank">Join Discord</a>
      </div>
    </div>

    </main>

    <footer class="FlexCenter">
      <?php include NoaXmb\Support\Paths::projectRoot() . '/src/Views/components/footer-widget.php'; ?>
      
      <div class="class_url_footer FlexCenter2">
        <a href="../../index.php">Home</a>
        <span><i class="fa-solid fa-angles-right"></i></span>
        <a href="../../index.php">content</a>
        <span><i class="fa-solid fa-angles-right"></i></span>
        <a href="#">MOBILE APPs</a>
      </div>

      <div class="footer_div">
        <div class="footer_options">
          <div>
            <h1>Stay connected</h1>
            <ul>
              <li><a href="https://noachidxmb.xyz/discord" target="_blank"><i class="fa-brands fa-discord"></i>&nbsp;&nbsp;Discord</a></li>
              <li><a href="https://www.youtube.com/@Noa_chid" target="_blank"><i class="fa-brands fa-youtube"></i>&nbsp;&nbsp;YouTube</a></li>
              <li><a href="https://paypal.me/yncbfoundernc?country.x=FR&locale.x=fr_FR" target="_blank"><i class="fa-brands fa-paypal"></i>&nbsp;&nbsp;Paypal</a></li>
            </ul>
          </div>
          <div>
            <h1>Tools & Apps</h1>
            <ul>
              <li><a href="https://youtu.be/7Oi8q9DLPSE?si=vOItix3dK40gIDAP" target="_blank">PS3 Compatibility Tool</a></li>
              <li><a href="../../app/content/mobile.php" target="_self">Android Application</a></li>
              <li><a href="https://youtu.be/TmcjbBF2J9M?si=uQR0OkwdkGDqQhKi" target="_blank">NC V1 ModLoader V2</a></li>
            </ul>
          </div>
          <div>
            <h1>Help & Contact</h1>
            <ul>
              <li><a href="https://discord.gg/DZTmKNmzJf" target="_blank">Discord Help</a></li>
              <li><a href="https://noachidxmb.xyz/discord" target="_blank">Discord Contact</a></li>
              <li><address>contact@noachidxmb.xyz</address></li>
            </ul>
          </div>
          <div>
            <h1>Community</h1>
            <ul>
              <li><a href="https://discord.gg/vg4NyzJUeP" target="_blank">Public Chat</a></li>
              <li><a href="https://discord.gg/JcCegYpJN3" target="_blank">Announcements</a></li>
              <li><a href="https://discord.gg/PfMmsguJkf" target="_blank">Giveaways & Events</a></li>
            </ul>
          </div>
          <div>
            <h1>Website</h1>
            <ul>
              <li><a href="../../docs/content/cgu.html" target="_blank">Terms of Use</a></li>
              <li><a href="../../docs/content/cgv.html" target="_blank">Terms of Sale</a></li>
              <li><a href="https://paypal.me/yncbfoundernc?country.x=FR&locale.x=fr_FR" target="_blank">Donations</a></li>
            </ul>
          </div>
          <div>
            <h1>Partnerships</h1>
            <ul>
              <li><a href="https://discord.gg/zG7fXrz645" target="_blank">ZeyFox Store</a></li>
              <li><a href="https://discord.gg/N4zGVKu482" target="_blank">TchikaModz Projects</a></li>
              <li><a href="https://noachidxmb.xyz/discord" target="_blank">Estarook Services</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="PUB_espace FlexCenter" style="background: transparent !important;">
        <!-- <img style="height: auto; width: 80%; position: relative; top: 0; left: 0;" src="db/images/logo/t.png" alt=""> -->
         <iframe src="https://alous.fr/src/widgets/002.html" style="border:none; width:100%; height:100%; overflow:hidden;" loading="lazy" allowfullscreen></iframe>
      </div>
      <div class="div_footerrights">
          <span class="footer_rights">©&nbsp;2023-2025&nbsp;Noa_chid's&nbsp;XMB&nbsp;Copyright&nbsp;Reserved.</span>
          <hr class="hr-vertic">
          <span class="footer_rights">Noa_chid's&nbsp;XMB&nbsp;is&nbsp;not&nbsp;affiliated&nbsp;with&nbsp;PlayStation®&nbsp;,&nbsp;Microsoft,&nbsp;Nintendo.</span>
          <hr class="hr-vertic">
          <span class="footer_rights">Made&nbsp;in&nbsp;France.</span>
          <hr class="hr-vertic">
          <span class="footer_rights">Noa_chid.</span>
      </div>
    </footer>
</body>
<script>
// LOZAD
document.addEventListener("DOMContentLoaded", function() {
  const observer = lozad('.lozad'); // lazy loads with '.lozad'
  observer.observe();
});
</script>
<script src="../../db/js/PHPsearch.js"></script>
<script src="../../db/js/toggle.js"></script>
<script src="../../db/js/main.js"></script>
</html>