function mainSelectorForBDER() {
  document.querySelectorAll('.bder').forEach(container => {
    const dropdownBtn = container.querySelector('.btn-cheats-dropdown');
    const versionsList = container.querySelector('.cheats-versions-lists');
    const downloadBtn = container.querySelector('.btn-cheats');

    dropdownBtn.addEventListener('click', () => {
      versionsList.style.display = versionsList.style.display === 'flex' ? 'none' : 'flex';
    });

    document.addEventListener('click', (e) => {
      if (!container.contains(e.target)) {
        versionsList.style.display = 'none';
      }
    });

    const liItems = versionsList.querySelectorAll('.listt');
    liItems.forEach(li => {

      li.addEventListener('click', () => {
        const newUrl = li.getAttribute('data-url');
        const newInner = li.getAttribute('data-name');
        
        dropdownBtn.innerHTML = `<i class="fa-solid fa-chevron-right"></i> ${newInner}`;
        downloadBtn.setAttribute('href', newUrl);

        versionsList.style.display = 'none';
      });

    });
  });
}

document.addEventListener('DOMContentLoaded', () => {  mainSelectorForBDER();  });