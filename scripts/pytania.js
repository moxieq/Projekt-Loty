document.addEventListener("DOMContentLoaded", function () {
    // Funkcja do ładowania danych za pomocą AJAX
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

    // Ustawienie nasłuchiwania na kliknięcie zakładki "WYŚWIETL LOTY"
    document.querySelector('[data-target="pytania"]').addEventListener("click", function () {
        loadLoty();  // Załaduj loty, kiedy zakładka jest aktywowana
    });

    // Załaduj loty domyślnie, jeśli zakładka jest aktywna przy załadowaniu strony
    if (document.querySelector(".nav-link.active") && document.querySelector(".nav-link.active").getAttribute("data-target") === "pytania") {
        loadLoty();
    }
});