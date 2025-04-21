document.addEventListener("DOMContentLoaded", function () {
    function loadLoty() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "pytania.php", true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                document.getElementById("pytania-container").innerHTML = xhr.responseText;
            } else {
                document.getElementById("pytania-container").innerHTML = "Błąd ładowania lotów.";
            }
        };
        xhr.send();
    }
    document.querySelector('[data-target="pytania"]').addEventListener("click", function () {
        loadLoty();
    });

    if (document.querySelector(".nav-link.active") && document.querySelector(".nav-link.active").getAttribute("data-target") === "pytania") {
        loadLoty();
    }
});