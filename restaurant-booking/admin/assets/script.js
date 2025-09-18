document.addEventListener("DOMContentLoaded", function () {
  // --- Submenu Toggle ---
  const submenuToggles = document.querySelectorAll(".submenu-toggle");

  submenuToggles.forEach(function (toggle) {
    toggle.addEventListener("click", function (event) {
      event.preventDefault(); // Prevent default link behavior

      const parentLi = this.parentElement;
      const submenu = this.nextElementSibling; // The ul.submenu

      // Close other open submenus at the same level
      const siblings = parentLi.parentNode.children;
      Array.from(siblings).forEach((sibling) => {
        if (
          sibling !== parentLi &&
          sibling.classList.contains("has-submenu") &&
          sibling.classList.contains("open")
        ) {
          sibling.classList.remove("open");
          sibling.querySelector(".submenu").style.display = "none";
          sibling.querySelector(".submenu-toggle .arrow").style.transform =
            "rotate(-90deg)";
        }
      });

      // Toggle current submenu
      parentLi.classList.toggle("open");
      if (submenu.style.display === "block") {
        submenu.style.display = "none";
        this.querySelector(".arrow").style.transform = "rotate(-90deg)";
      } else {
        submenu.style.display = "block";
        this.querySelector(".arrow").style.transform = "rotate(0deg)"; // Arrow points down when open
      }
    });
  });

  // --- Main Sidebar Toggle for Mobile ---
  const navToggle = document.getElementById("nav-toggle");
  const sidebar = document.getElementById("sidebar");

  if (navToggle && sidebar) {
    navToggle.addEventListener("click", function () {
      sidebar.classList.toggle("open");
    });

    // Close sidebar if clicking outside of it on mobile
    document.addEventListener("click", function (event) {
      if (
        window.innerWidth <= 768 &&
        !sidebar.contains(event.target) &&
        !navToggle.contains(event.target) &&
        sidebar.classList.contains("open")
      ) {
        sidebar.classList.remove("open");
      }
    });
  }

  // Set active class for current page in sidebar
  const currentPage = window.location.pathname.split("/").pop();
  const menuItems = document.querySelectorAll(".sidebar-menu .menu-item");
  menuItems.forEach((item) => {
    if (item.getAttribute("href") === currentPage) {
      item.classList.add("active");
      // If it's a submenu item, also activate its parent
      const parentSubmenu = item.closest(".submenu");
      if (parentSubmenu) {
        const parentHasSubmenu = parentSubmenu.closest(".has-submenu");
        if (parentHasSubmenu) {
          parentHasSubmenu.classList.add("active"); // Highlight parent li
          parentHasSubmenu.classList.add("open"); // Keep parent open
          parentSubmenu.style.display = "block"; // Ensure submenu is visible
          parentHasSubmenu.querySelector(
            ".submenu-toggle .arrow"
          ).style.transform = "rotate(0deg)";
        }
      }
    }
  });
});


// Add this to your existing script.js file

// --- Modal Functionality ---
const actionModal = document.getElementById('actionModal');

function showActionModal() {
    if (actionModal) {
        actionModal.style.display = 'block';
    }
}

function closeActionModal() {
    if (actionModal) {
        actionModal.style.display = 'none';
    }
}

// Close modal if user clicks outside of the modal content
window.onclick = function(event) {
    if (event.target == actionModal) {
        closeActionModal();
    }
}