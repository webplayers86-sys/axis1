document.addEventListener("DOMContentLoaded", () => {
  if (
    document.querySelector(".rewardSwiper") &&
    typeof Swiper !== "undefined"
  ) {
    new Swiper(".rewardSwiper", {
      loop: true,
      autoplay: { delay: 4200, disableOnInteraction: false },
      speed: 650,
      pagination: { el: ".swiper-pagination", clickable: true },
    });
  }
  document.querySelectorAll("#mainNav .nav-link").forEach((link) =>
    link.addEventListener("click", () => {
      const nav = document.getElementById("mainNav");
      if (nav && nav.classList.contains("show") && window.bootstrap)
        bootstrap.Collapse.getOrCreateInstance(nav).hide();
    }),
  );
  const back = document.getElementById("backTop");
  const toggleBack = () => {
    if (back) back.classList.toggle("visible", window.scrollY > 450);
  };
  window.addEventListener("scroll", toggleBack, { passive: true });
  toggleBack();
  if (back)
    back.addEventListener("click", () =>
      window.scrollTo({ top: 0, behavior: "smooth" }),
    );
  document.querySelectorAll('[data-safe-action="pin"]').forEach((el) =>
    el.addEventListener("click", (e) => {
      e.preventDefault();
      alert(
        "For your safety, PIN generation must only be completed in your bank’s official app or website. This independent enquiry portal does not collect or generate PINs.",
      );
    }),
  );
  const form = document.getElementById("applicationForm");
  if (form) {
    const alertBox = document.getElementById("formAlert"),
      btn = document.getElementById("submitBtn");
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      form.classList.add("was-validated");
      if (!form.checkValidity()) {
        form.querySelector(":invalid")?.focus();
        return;
      }
      btn.disabled = true;
      btn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
      alertBox.className = "alert d-none";
      alertBox.textContent = "";
      try {
        const response = await fetch(form.action, {
          method: "POST",
          body: new FormData(form),
          headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        const data = await response.json();
        if (!response.ok || !data.ok)
          throw new Error(data.message || "Unable to submit the enquiry.");
        alertBox.className = "alert alert-success";
        alertBox.innerHTML = "";
        const title = document.createElement("strong");
        title.textContent = "Enquiry received successfully";
        const p = document.createElement("p");
        p.className = "mb-1";
        p.textContent = data.message;
        const ref = document.createElement("p");
        ref.className = "mb-0";
        ref.textContent =
          "Reference: " + data.reference + " | Type: " + data.type;
        alertBox.append(title, p, ref);
        form.reset();
        form.classList.remove("was-validated");
        const csrf = form.querySelector('[name="csrf_token"]');
        if (csrf && data.csrf) csrf.value = data.csrf;
        alertBox.scrollIntoView({ behavior: "smooth", block: "center" });
      } catch (err) {
        alertBox.className = "alert alert-danger";
        alertBox.textContent = err.message;
        alertBox.scrollIntoView({ behavior: "smooth", block: "center" });
      } finally {
        btn.disabled = false;
        btn.innerHTML = 'Submit Application <i class="bi bi-arrow-right"></i>';
      }
    });
  }
});
