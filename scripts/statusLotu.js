document.addEventListener("DOMContentLoaded", function() {
    const statusContainer = document.getElementById('status-container');
    
    function loadLoty() {
        fetch("statusLotuPanel.php")
            .then(response => response.text())
            .then(data => {
                if (statusContainer) {
                    statusContainer.innerHTML = data;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (statusContainer) {
                    statusContainer.innerHTML = "Błąd ładowania lotów.";
                }
            });
    }
    if (statusContainer) {
        statusContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('status-btn')) {
                e.preventDefault();
                const dropdown = e.target.nextElementSibling;
                const allDropdowns = document.querySelectorAll('.dropdown-content');
                
                allDropdowns.forEach(d => {
                    if (d !== dropdown) d.style.display = 'none';
                });
                
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            }
            else if (e.target.classList.contains('status-option')) {
                e.preventDefault();
                const lotId = e.target.getAttribute('data-lot-id');
                const newStatus = e.target.getAttribute('data-new-status');
                
                console.log('Próba zmiany statusu:', lotId, newStatus);
                
                fetch('statusLotuPanel.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `lot_id=${encodeURIComponent(lotId)}&new_status=${encodeURIComponent(newStatus)}`
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    console.log('Odpowiedź serwera:', data);
                    if (data.success) {
                        alert(data.message);
                        loadLoty();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Wystąpił błąd podczas komunikacji z serwerem');
                });
            }
        });
    }
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.status-dropdown')) {
            document.querySelectorAll('.dropdown-content').forEach(d => {
                d.style.display = 'none';
            });
        }
    });
    const statusTab = document.querySelector('[data-target="status-lotow"]');
    if (statusTab) {
        statusTab.addEventListener("click", function(e) {
            e.preventDefault();
            loadLoty();
        });
    }
    const activeTab = document.querySelector(".nav-link.active");
    if (activeTab && activeTab.getAttribute("data-target") === "status-lotow") {
        loadLoty();
    }
});