document.addEventListener("DOMContentLoaded", () => {
  const menu = document.querySelector(".menu");
  const nav = document.querySelector(".nav-links");

  if (menu && nav) {
    menu.addEventListener("click", () => {
      nav.classList.toggle("open");
      menu.setAttribute("aria-expanded", nav.classList.contains("open") ? "true" : "false");
    });

    nav.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => nav.classList.remove("open"));
    });
  }

  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll(".reveal").forEach(el => revealObserver.observe(el));

  document.querySelectorAll(".faq-q").forEach(button => {
    button.addEventListener("click", () => {
      const answer = button.nextElementSibling;
      const open = button.getAttribute("aria-expanded") === "true";
      button.setAttribute("aria-expanded", String(!open));
      answer.style.maxHeight = open ? "0px" : answer.scrollHeight + "px";
    });
  });

  const params = new URLSearchParams(window.location.search);
  const status = params.get("status");
  const ticket = params.get("ticket");
  const box = document.getElementById("form-status");

  if (box && status) {
    if (status === "success") {
      box.className = "status success";
      box.innerHTML = "<strong>Inquiry received.</strong><br>Your ticket reference is <strong>" +
        escapeHtml(ticket || "created") +
        "</strong>. A Grey Hat Investigators representative will contact you.";
    } else if (status === "invalid") {
      box.className = "status error";
      box.innerHTML = "<strong>Please check the required fields.</strong><br>Make sure your name, valid email, message, and privacy acknowledgment are completed.";
    } else {
      box.className = "status error";
      box.innerHTML = "<strong>We could not send the inquiry.</strong><br>Please call 720-507-1441 or email Info@greyhat.com.";
    }
    box.scrollIntoView({ behavior: "smooth", block: "center" });
  }

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, char => ({
      "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"
    }[char]));
  }
});
