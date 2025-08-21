document.addEventListener("DOMContentLoaded", () => {
    // Add responsive menu toggle functionality
    const mobileMenuButton = document.getElementById("mobile-menu-button")
    const mobileMenu = document.getElementById("mobile-menu")
  
    if (mobileMenuButton && mobileMenu) {
      mobileMenuButton.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden")
      })
    }
  
    // Add responsive dropdown functionality for mobile
    const dropdownButtons = document.querySelectorAll("[data-dropdown-toggle]")
  
    dropdownButtons.forEach((button) => {
      button.addEventListener("click", function () {
        const targetId = this.getAttribute("data-dropdown-toggle")
        const targetElement = document.getElementById(targetId)
  
        if (targetElement) {
          targetElement.classList.toggle("hidden")
        }
      })
    })
  
    // Add responsive image handling
    const responsiveImages = document.querySelectorAll(".responsive-img")
  
    responsiveImages.forEach((img) => {
      // Set loading="lazy" for better performance
      img.setAttribute("loading", "lazy")
  
      // Add error handling
      img.addEventListener("error", function () {
        this.src = "/images/placeholder.jpg"
      })
    })
  
    // Add responsive table handling
    const tables = document.querySelectorAll("table")
  
    tables.forEach((table) => {
      // Wrap tables in a div with overflow-x-auto for horizontal scrolling on small screens
      const wrapper = document.createElement("div")
      wrapper.classList.add("overflow-x-auto")
      table.parentNode.insertBefore(wrapper, table)
      wrapper.appendChild(table)
    })
  })
  