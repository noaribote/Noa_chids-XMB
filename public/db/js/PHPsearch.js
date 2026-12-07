// PHP SEARCHBAR
document.getElementById("searchForm").addEventListener("submit", function(event) {
    event.preventDefault();
    fetchResults();
});
function fetchResults() {
    let searchTerm = document.getElementById("searchInput").value;
    if (searchTerm.trim() === "") return;

    fetch(`?search=${encodeURIComponent(searchTerm)}`)
        .then(response => response.json())
        .then(data => {
            let resultsList = document.getElementById("resultsList");
            resultsList.innerHTML = "";

            if (data.length > 0) {
                data.forEach(result => {
                    let listItem = document.createElement("li");
                    listItem.setAttribute("onclick", `location.href='${result.file}'`);

                    fetch(result.file)
                    .then(response => response.text())
                    .then(html => {
                        let matchss = html.match(/<title>(.*?)<\/title>/);
                        let fileTitle = matchss[1];
                        fileTitle = fileTitle.replace("Noa_chid's XMB ", "").replace(' - ', ' / ');

                        let filePath = result.file.replace(/^(?:\.\.\/)+/g, '').replace(/^\//, '');
                        let urlla = `https://noachidxmb.xyz/${filePath}</a>`;
                        
                        listItem.innerHTML = `<mark>${result.match}</mark><br>
                                            <b>${fileTitle}</b><br>
                                            <a href='${result.file}'>${urlla}</a>`;

                        resultsList.appendChild(listItem);
                    })
                });
                document.getElementById("popup").style.display = "block";
            } else {
                resultsList.innerHTML = '<li class="noresFOUND404">No results found. If needed, ask for help on our <a class="a_cls_404" href="https://noachidxmb.xyz/discord" target="_blank">Discord</a>. (Code: 0x4E6F740Ab)</li>';
                document.getElementById("popup").style.display = "block";
            }
        });
}
function closePopup() {
    document.getElementById("popup").style.display = "none";
}
document.addEventListener("click", function(event) {
    let popup = document.getElementById("popup");
    if (popup.style.display === "block" && !popup.contains(event.target) && event.target.id !== "searchInput") {
        closePopup();
    }
});
