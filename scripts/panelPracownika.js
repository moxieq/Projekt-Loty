document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll(".nav-link");
    const tabContents = document.querySelectorAll(".tab-pane");
  
    tabs.forEach((tab) => {
      tab.addEventListener("click", function () {
        // Usuwamy klasę "active" z wszystkich zakładek
        tabs.forEach((t) => t.classList.remove("active"));
        this.classList.add("active");
  
        // Ukrywamy wszystkie treści zakładek
        tabContents.forEach((pane) => {
          pane.classList.remove("show", "active");
        });
  
        // Pokazujemy wybraną
        const targetId = this.getAttribute("data-target");
        const targetPane = document.getElementById(targetId);
        if (targetPane) {
          targetPane.classList.add("show", "active");
        }
      });
    });
  
    // Dodaj klasę "show active" do pierwszej domyślnej zakładki
    const defaultTab = document.querySelector(".nav-link.active");
    if (defaultTab) {
      const defaultTarget = defaultTab.getAttribute("data-target");
      const defaultPane = document.getElementById(defaultTarget);
      if (defaultPane) {
        defaultPane.classList.add("show", "active");
      }
    }
  });