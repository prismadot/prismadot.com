// ==========================
// Navbar Scroll Effect
// ==========================
window.addEventListener("scroll", () => {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});


// ==========================
// Fade-in Animation on Scroll
// ==========================
document.addEventListener("DOMContentLoaded", () => {
  const elements = document.querySelectorAll("section, .card, .testimonial-card");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = "1";
          entry.target.style.transform = "translateY(0)";
        }
      });
    },
    { threshold: 0.1 }
  );

  elements.forEach((el) => {
    el.style.opacity = "0";
    el.style.transform = "translateY(30px)";
    el.style.transition = "all 0.8s ease-out";
    observer.observe(el);
  });
});


// ==========================
// Navbar Active Link Highlight
// ==========================
document.addEventListener("DOMContentLoaded", function () {
  const navLinks = document.querySelectorAll(".navbar .nav-link");

  navLinks.forEach((link) => {
    link.addEventListener("click", function () {
      navLinks.forEach((l) => l.classList.remove("active"));
      this.classList.add("active");
    });
  });
});


// ==========================
// Contact Form Submission (AJAX + Thank You Redirect)
// ==========================
document.addEventListener("DOMContentLoaded", function () {
  const contactForm = document.getElementById("contact-form");
  const formStatus = document.getElementById("form-status");

  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(contactForm);
      const name = formData.get("name");

      // Show loading
      formStatus.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending your message...';
      formStatus.className = "form-status loading";
      formStatus.style.display = "block";

      fetch("send_email.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => {
          if (!response.ok) throw new Error("Network response was not ok");
          return response.json();
        })
        .then((data) => {
          if (data.success) {
            formStatus.innerHTML = `
              <i class="fas fa-check-circle"></i>
              <strong>Thank you, ${name}!</strong> Your message has been sent successfully.
            `;
            formStatus.className = "form-status success";
            contactForm.reset();
          } else {
            throw new Error(data.message || "Failed to send message");
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          formStatus.innerHTML = `
            <i class="fas fa-exclamation-circle"></i>
            <strong>Error:</strong> ${error.message || "There was a problem sending your message."}
          `;
          formStatus.className = "form-status error";
        })
        .finally(() => {
          setTimeout(() => {
            formStatus.style.opacity = "0";
            setTimeout(() => {
              formStatus.style.display = "none";
              formStatus.className = "form-status";
              formStatus.innerHTML = "";
              formStatus.style.opacity = "1";
            }, 500);
          }, 5000);
        });
    });
  }
});
