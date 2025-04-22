document.addEventListener("DOMContentLoaded", function () {
    function loadLoty() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "rezerwacje.php", true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                document.getElementById("rezerwacja-container").innerHTML = xhr.responseText;
            } else {
                document.getElementById("rezerwacja-container").innerHTML = "Błąd ładowania lotów.";
            }
        };
        xhr.send();
    }
    document.querySelector('[data-target="rezerwacje"]').addEventListener("click", function () {
        loadLoty();
    });

    if (document.querySelector(".nav-link.active") && document.querySelector(".nav-link.active").getAttribute("data-target") === "rezerwacje") {
        loadLoty();
    }
});