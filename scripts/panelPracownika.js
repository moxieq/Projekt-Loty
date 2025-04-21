document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll(".nav-link");
    const tabContents = document.querySelectorAll(".tab-pane");
  
    tabs.forEach((tab) => {
      tab.addEventListener("click", function () {
        tabs.forEach((t) => t.classList.remove("active"));
        this.classList.add("active");
  
        tabContents.forEach((pane) => {
          pane.classList.remove("show", "active");
        });
  
        const targetId = this.getAttribute("data-target");
        const targetPane = document.getElementById(targetId);
        if (targetPane) {
          targetPane.classList.add("show", "active");
        }
      });
    });
  
    const defaultTab = document.querySelector(".nav-link.active");
    if (defaultTab) {
      const defaultTarget = defaultTab.getAttribute("data-target");
      const defaultPane = document.getElementById(defaultTarget);
      if (defaultPane) {
        defaultPane.classList.add("show", "active");
      }
    }
  });