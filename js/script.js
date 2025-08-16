document.addEventListener("DOMContentLoaded", function () {
    let sideBarIsOpen = true;
    const toggleBtn = document.getElementById("toggleBtn");
    const dashboardSidebar = document.getElementById("dashboard_sidebar");
    const dashboardContentContainer = document.getElementById("dashboard_content_container");
    const dashboardLogo = document.getElementById("dashboard_logo");
    const userImage = document.getElementById("userImage");

    // Check if required elements exist in the DOM
    if (!toggleBtn || !dashboardSidebar || !dashboardContentContainer || !dashboardLogo || !userImage) {
        console.error("Error: One or more required elements not found in the DOM.");
        return;
    }

    // Add click event listener to the toggle button
    toggleBtn.addEventListener("click", (event) => {
        event.preventDefault();

        if (sideBarIsOpen) {
            collapseSidebar();
        } else {
            expandSidebar();
        }
        sideBarIsOpen = !sideBarIsOpen;
    });

    // Function to collapse the sidebar
    function collapseSidebar() {
        dashboardSidebar.style.width = "10%";
        dashboardSidebar.style.transition = "0.3s all";
        dashboardContentContainer.style.width = "90%";
        dashboardLogo.style.fontSize = "60px";
        userImage.style.width = "60px";

        // Hide menu text
        const menuIcons = document.getElementsByClassName("menuText");
        for (let i = 0; i < menuIcons.length; i++) {
            menuIcons[i].style.display = "none";
        }

        // Center-align menu items
        const dashboardMenuLists = document.getElementsByClassName("dashboard_menu_lists");
        if (dashboardMenuLists.length > 0) {
            dashboardMenuLists[0].style.textAlign = "center";
        }
    }

    // Function to expand the sidebar
    function expandSidebar() {
        dashboardSidebar.style.width = "20%";
        dashboardContentContainer.style.width = "80%";
        dashboardLogo.style.fontSize = "80px";
        userImage.style.width = "80px";

        // Show menu text
        const menuIcons = document.getElementsByClassName("menuText");
        for (let i = 0; i < menuIcons.length; i++) {
            menuIcons[i].style.display = "inline-block";
        }

        // Left-align menu items
        const dashboardMenuLists = document.getElementsByClassName("dashboard_menu_lists");
        if (dashboardMenuLists.length > 0) {
            dashboardMenuLists[0].style.textAlign = "left";
        }
    }
});