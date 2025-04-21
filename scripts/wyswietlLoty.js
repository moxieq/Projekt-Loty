document.addEventListener("DOMContentLoaded", function () {
    function loadLoty() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "wyswietlLoty.php", true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                document.getElementById("loty-container").innerHTML = xhr.responseText;
            } else {
                document.getElementById("loty-container").innerHTML = "Błąd ładowania lotów.";
            }
        };
        xhr.send();
    }
    document.querySelector('[data-target="wyswietl-loty"]').addEventListener("click", function () {
        loadLoty();
    });
    if (document.querySelector(".nav-link.active") && document.querySelector(".nav-link.active").getAttribute("data-target") === "wyswietl-loty") {
        loadLoty();
    }
});