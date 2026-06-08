/* ========================================
   SIMKERMA - Global Navigation JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
  // User Profile Dropdown Toggle
  initUserProfileDropdown();
  
  // Navigation Dropdown (for mobile or click-based)
  initNavDropdowns();
  
  // Set Active Navigation based on current page
  setActiveNavigation();
});

/**
 * Initialize User Profile Dropdown
 */
function initUserProfileDropdown() {
  const userProfile = document.querySelector('.user-profile');
  const userProfileBtn = document.querySelector('.user-profile-btn');
  
  if (userProfileBtn && userProfile) {
    userProfileBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      userProfile.classList.toggle('active');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      if (!userProfile.contains(e.target)) {
        userProfile.classList.remove('active');
      }
    });
  }
}

/**
 * Initialize Navigation Dropdowns
 */
function initNavDropdowns() {
  const navItems = document.querySelectorAll('.nav-item.has-dropdown');
  
  navItems.forEach(function(item) {
    const link = item.querySelector('.nav-link');
    
    // For touch devices, toggle on click
    link.addEventListener('click', function(e) {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        item.classList.toggle('active');
        
        // Close other dropdowns
        navItems.forEach(function(otherItem) {
          if (otherItem !== item) {
            otherItem.classList.remove('active');
          }
        });
      }
    });
  });
}

/**
 * Set Active Navigation based on current page URL
 */
function setActiveNavigation() {
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  const navLinks = document.querySelectorAll('.nav-link');
  
  navLinks.forEach(function(link) {
    const href = link.getAttribute('href');
    if (href === currentPage) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });
}

/**
 * Format number with thousand separator
 * @param {number} num - Number to format
 * @returns {string} Formatted number
 */
function formatNumber(num) {
  return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

/**
 * Animate counter from 0 to target value
 * @param {HTMLElement} element - Element to animate
 * @param {number} target - Target value
 * @param {number} duration - Animation duration in ms
 */
function animateCounter(element, target, duration = 1000) {
  let start = 0;
  const increment = target / (duration / 16);
  
  function updateCounter() {
    start += increment;
    if (start < target) {
      element.textContent = Math.floor(start);
      requestAnimationFrame(updateCounter);
    } else {
      element.textContent = target;
    }
  }
  
  updateCounter();
}

/**
 * Initialize counters animation on page load
 */
function initCounterAnimation() {
  const counters = document.querySelectorAll('.summary-card-value');
  
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        const target = parseInt(entry.target.getAttribute('data-value')) || 0;
        animateCounter(entry.target, target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  
  counters.forEach(function(counter) {
    observer.observe(counter);
  });
}

// Export functions for use in other scripts
window.SIMKERMA = {
  formatNumber: formatNumber,
  animateCounter: animateCounter,
  initCounterAnimation: initCounterAnimation
};
