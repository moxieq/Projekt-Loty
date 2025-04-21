document.addEventListener("DOMContentLoaded", function () {
    function loadLoty() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "statusLotu.php", true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                document.getElementById("status-container").innerHTML = xhr.responseText;
            } else {
                document.getElementById("status-container").innerHTML = "Błąd ładowania lotów.";
            }
        };
        xhr.send();
    }
    document.querySelector('[data-target="status-lotow"]').addEventListener("click", function () {
        loadLoty();
    });
    if (document.querySelector(".nav-link.active") && document.querySelector(".nav-link.active").getAttribute("data-target") === "status-lotow") {
        loadLoty();
    }
});