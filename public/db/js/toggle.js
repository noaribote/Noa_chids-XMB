document.addEventListener('DOMContentLoaded', function () {
  const btns = document.querySelectorAll('.nc_param_i');
  const icons = document.querySelectorAll('.cls_icon_param');
  const element = document.getElementById('suite_options');
  const closeBtns = document.querySelectorAll('.close_btn_param');

  btns.forEach(btn => {
      btn.addEventListener('click', () => {
          const currentDisplay = window.getComputedStyle(element).display;

          if (currentDisplay === 'none') {
              element.style.display = 'grid';
              document.body.style.overflowY = "hidden";
              icons.forEach(icon => {
                  icon.style.opacity = "40%";
              });
          }
      });
  });
  closeBtns.forEach(closeBtn => {
      closeBtn.addEventListener('click', () => {
          element.style.display = 'none';
          document.body.style.overflowY = "auto";
          icons.forEach(icon => {
              icon.style.opacity = "100%";
          });
      });
  });
});




document.addEventListener("DOMContentLoaded", function () {
    const backgroundToggle = document.getElementById("background_toggle");
    const onToggle = document.getElementById("on_toggle");

    let isDarkMode_toggle = localStorage.getItem("darkMode_toggle") === "true";
    updateToggleState(isDarkMode_toggle);

    backgroundToggle.addEventListener("click", function () {
        isDarkMode_toggle = !isDarkMode_toggle;
        updateToggleState(isDarkMode_toggle);
        localStorage.setItem("darkMode_toggle", isDarkMode_toggle);
    });

    function updateToggleState(darkMode_toggle) {
        let root = document.documentElement;
        let DiscordTheme_L = document.getElementById("DS-themeLIGHT");
        let DiscordTheme_D = document.getElementById("DS-themeDARK");
        if (darkMode_toggle) {
            backgroundToggle.style.background = "magenta";
            onToggle.style.left = "calc(100% - 22px)";
            root.style.setProperty("--whiteBLANC", "#1e1e1e");
            root.style.setProperty("--whiteBLANCScripts", "#2d2d2d");
            root.style.setProperty("--blackBLACK", "#fff");
            root.style.setProperty("--colorPASblanc", "#3d3d3d");
            root.style.setProperty("--colorPASblanc2", "#3d3d3d");
            root.style.setProperty("--footerBACKGROUND", "rgb(19, 19, 19)");
            root.style.setProperty("--whiteBLANC-ART", "rgb(77, 75, 80)");
            DiscordTheme_L.style.display = "none";
            DiscordTheme_D.style.display = "block";
            root.style.setProperty("--footerPUBESPACE", "rgba(0, 0, 0, 0.100)");
            root.style.setProperty("--colorHYPERLINKS", "rgb(150, 150, 150)");
            root.style.setProperty("--colorH1_HyperLinks", "rgb(235, 235, 235)");
            root.style.setProperty("--navbarNAV3_BTN", "rgb(196, 196, 196)");
            root.style.setProperty("--colourDLH1Cheats", "#ffffff");
            root.style.setProperty("--modIndicatorYELL", "#fff530");
            root.style.setProperty("--modIndicatorYELL-shadow", "#ffffff7b");
            root.style.setProperty("--modIndicatorZM", "red");
            root.style.setProperty("--modIndicatorMUCAP", "greenyellow");
            root.style.setProperty("--jailbreaks-ofw-A", "none");
            root.style.setProperty("--jailbreaks-ofw-B", "block");
            root.style.setProperty("--urlFORchevron", "url(../images/other/chevron02.jpg)");
        } else {
            backgroundToggle.style.background = "rgb(168, 168, 168)";
            onToggle.style.left = "2px";
            root.style.setProperty("--whiteBLANC", "white");
            root.style.setProperty("--whiteBLANCScripts", "white");
            root.style.setProperty("--blackBLACK", "black");
            root.style.setProperty("--colorPASblanc", "#F8F8F8");
            root.style.setProperty("--colorPASblanc2", "#e4e4e4");
            root.style.setProperty("--footerBACKGROUND", "#f1f1f1");
            root.style.setProperty("--whiteBLANC-ART", "white");
            DiscordTheme_L.style.display = "block";
            DiscordTheme_D.style.display = "none";
            root.style.setProperty("--footerPUBESPACE", "rgb(230, 230, 230)");
            root.style.setProperty("--colorHYPERLINKS", "rgb(65, 65, 65)");
            root.style.setProperty("--colorH1_HyperLinks", "rgb(24, 24, 24)");
            root.style.setProperty("--navbarNAV3_BTN", "rgb(53, 53, 53)");
            root.style.setProperty("--colourDLH1Cheats", "#6a0dad");
            root.style.setProperty("--modIndicatorYELL", "#fbff01");
            root.style.setProperty("--modIndicatorYELL-shadow", "#757575e3");
            root.style.setProperty("--modIndicatorZM", "red");
            root.style.setProperty("--modIndicatorMUCAP", "rgb(97, 161, 0)");
            root.style.setProperty("--jailbreaks-ofw-A", "block");
            root.style.setProperty("--jailbreaks-ofw-B", "none");
            root.style.setProperty("--urlFORchevron", "url(/db/images/other/chevron01.jpg)");
        }
        onToggle.style.transition = "left 0.2s";
    }
    
});
