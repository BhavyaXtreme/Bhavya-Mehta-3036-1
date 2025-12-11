// ============================================
// public/assets/js/app.js
// ============================================
// Basic frontend enhancements for College Voting System
// ============================================

// Wait for DOM to load
document.addEventListener("DOMContentLoaded", () => {
  
  // Auto-hide flash messages after 3 seconds
  const flash = document.querySelector(".flash");
  if (flash) {
    setTimeout(() => {
      flash.style.transition = "opacity 0.5s ease";
      flash.style.opacity = "0";
      setTimeout(() => flash.remove(), 500);
    }, 3000);
  }

  // Add confirmation for delete buttons (if not already handled)
  document.querySelectorAll("form[action*='delete'] button").forEach(btn => {
    btn.addEventListener("click", e => {
      if (!confirm("Are you sure you want to delete this item?")) {
        e.preventDefault();
      }
    });
  });

  // Optional: highlight selected candidate radio button
  const radios = document.querySelectorAll("input[name='candidate_id']");
  radios.forEach(radio => {
    radio.addEventListener("change", () => {
      radios.forEach(r => {
        const label = r.closest("div");
        if (label) label.style.background = "";
      });
      const selected = radio.closest("div");
      if (selected) selected.style.background = "#e8f9f0";
    });
  });
});
