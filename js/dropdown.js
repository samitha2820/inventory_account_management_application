// Dropdown functionality for "User Management" submenu
function initializeDropdown() {
    let menuItems = document.querySelectorAll(".liMainMenu_link");

    menuItems.forEach(function (menuItem) {
        let parentLi = menuItem.closest("li"); // Get parent <li> element
        let subMenu = parentLi.querySelector(".subMenus"); // Get submenu inside this <li>
        let arrowIcon = menuItem.querySelector(".triggerMenu"); // Get arrow icon inside the link

        // Toggle submenu on click
        menuItem.addEventListener("click", function (event) {
            event.preventDefault(); // Prevent default link behavior
            toggleSubMenu(subMenu, arrowIcon);
        });

        // Close submenu when mouse leaves the "User Management" section
        parentLi.addEventListener("mouseleave", function () {
            closeSubMenu(subMenu, arrowIcon);
        });
    });

    // Ensure clicking "View Users" or "Add User" redirects to the respective pages
    let subMenuLinks = document.querySelectorAll(".subMenuLink");
    subMenuLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            // Allow default link behavior (redirect to the href)
            return true;
        });
    });
}

// Function to toggle submenu visibility
function toggleSubMenu(subMenu, arrowIcon) {
    if (subMenu) {
        if (subMenu.style.display === "block") {
            closeSubMenu(subMenu, arrowIcon);
        } else {
            openSubMenu(subMenu, arrowIcon);
        }
    }
}

// Function to open the submenu
function openSubMenu(subMenu, arrowIcon) {
    subMenu.style.display = "block";
    arrowIcon.classList.add("rotate");
}

// Function to close the submenu
function closeSubMenu(subMenu, arrowIcon) {
    subMenu.style.display = "none";
    arrowIcon.classList.remove("rotate");
}

// Initialize dropdown functionality when the DOM is fully loaded
document.addEventListener("DOMContentLoaded", function () {
    initializeDropdown();
});