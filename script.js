const navLinks = document.getElementById("navLinks");
const menuToggle = document.querySelector(".menu-toggle");
const serviceModal = document.getElementById("serviceModal");
const modalTitle = document.getElementById("modalTitle");
const modalText = document.getElementById("modalText");
const complaintForm = document.getElementById("complaintForm");
const complaintMessage = document.getElementById("complaintMessage");
const fileInput = document.getElementById("photoInput");
const fileLabel = document.getElementById("fileLabel");
const locationButton = document.getElementById("locationButton");
const areaInput = document.getElementById("areaInput");

const prefersReducedMotion = window.matchMedia(
  "(prefers-reduced-motion: reduce)"
).matches;

const arabicDigits = new Intl.NumberFormat("ar-EG", {
  maximumFractionDigits: 0
});

// Dark Mode

const themeIcons = {
  moon: `
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="M21 14.2A8.8 8.8 0 0 1 9.8 3a7 7 0 1 0 11.2 11.2z"></path>
    </svg>
  `,
  sun: `
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <circle cx="12" cy="12" r="4"></circle>
      <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path>
    </svg>
  `
};

function renderThemeToggle(toggleBtn, isDark) {
  const icon = toggleBtn.querySelector(".theme-icon");

  toggleBtn.setAttribute(
    "aria-label",
    isDark ? "تفعيل الوضع النهاري" : "تفعيل الوضع الليلي"
  );

  if (icon) {
    icon.innerHTML = isDark
      ? themeIcons.sun
      : themeIcons.moon;
  }
}

function initThemeToggle() {
  const toggleBtn = document.querySelector(".theme-toggle");
  const savedTheme = localStorage.getItem("theme");

  if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
  }

  if (!toggleBtn) return;

  renderThemeToggle(
    toggleBtn,
    document.body.classList.contains("dark-mode")
  );

  toggleBtn.addEventListener("click", function () {
    document.body.classList.toggle("dark-mode");

    const isDark =
      document.body.classList.contains("dark-mode");

    localStorage.setItem("theme", isDark ? "dark" : "light");

    renderThemeToggle(toggleBtn, isDark);
  });
}

document.addEventListener("DOMContentLoaded", initThemeToggle);

// Navigation Menu

function setMenu(open) {
  navLinks.classList.toggle("is-open", open);
  document.body.classList.toggle("menu-open", open);

  menuToggle.setAttribute("aria-expanded", String(open));

  menuToggle.setAttribute(
    "aria-label",
    open ? "إغلاق القائمة" : "فتح القائمة"
  );
}

if (menuToggle && navLinks) {
  menuToggle.addEventListener("click", () => {
    setMenu(!navLinks.classList.contains("is-open"));
  });

  navLinks.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => setMenu(false));
  });
}

// Smooth Scrolling

document.querySelectorAll('a[href^="#"]').forEach((link) => {
  link.addEventListener("click", (event) => {
    const href = link.getAttribute("href");

    if (!href || href === "#") return;

    const target = document.querySelector(href);

    if (!target) return;

    event.preventDefault();

    target.scrollIntoView({
      behavior: prefersReducedMotion ? "auto" : "smooth",
      block: "start"
    });
  });
});

// Electronic Services

document.querySelectorAll(".service-action").forEach((button) => {
  button.addEventListener("click", () => {
    const serviceName = button.dataset.service;

    if (serviceName === "تقديم شكوى") {
      document.getElementById("complaints")?.scrollIntoView({
        behavior: prefersReducedMotion ? "auto" : "smooth",
        block: "start"
      });

      return;
    }

    if (!serviceModal || !modalTitle || !modalText) return;

    modalTitle.textContent = serviceName;

    modalText.textContent =
      "هذه الخدمة قيد التطوير وستتوفر في إصدار لاحق.";

    serviceModal.classList.add("is-open");
    serviceModal.setAttribute("aria-hidden", "false");
  });
});

function closeModal() {
  if (!serviceModal) return;

  serviceModal.classList.remove("is-open");
  serviceModal.setAttribute("aria-hidden", "true");
}

document.querySelectorAll("[data-close-modal]").forEach((button) => {
  button.addEventListener("click", closeModal);
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") {
    closeModal();
  }
});

// Complaint Image

if (fileInput && fileLabel) {
  fileInput.addEventListener("change", () => {
    fileLabel.textContent = fileInput.files.length
      ? "تم اختيار صورة"
      : "اختيار صورة";
  });
}

// Approximate Location

if (locationButton && areaInput) {
  locationButton.addEventListener("click", () => {
    areaInput.value = "سيلة الظهر - موقع غير محدد";

    locationButton.textContent = "تحديد الموقع قيد التطوير";
  });
}

// Complaint Form Validation

if (complaintForm) {
  complaintForm.addEventListener("submit", (event) => {
    const requiredFields =
      complaintForm.querySelectorAll("[required]");

    let valid = true;

    requiredFields.forEach((field) => {
      const hasValue = field.value.trim().length > 0;

      field.classList.toggle("invalid", !hasValue);

      if (!hasValue) valid = false;
    });

    if (!valid) {
      event.preventDefault();

      if (complaintMessage) {
        complaintMessage.textContent =
          "يرجى تعبئة الحقول المطلوبة قبل الإرسال.";
      }
    }
  });
}

// Contact Form

document.querySelectorAll(".contact-form").forEach((form) => {
  form.addEventListener("submit", (event) => {
    event.preventDefault();

    const button = form.querySelector("button[type='submit']");

    if (!button) return;

    button.textContent = "خدمة التواصل قيد التطوير";

    window.setTimeout(() => {
      button.textContent = "إرسال الرسالة";
    }, 2500);
  });
});

// Statistics Animation

function animateCount(element) {
  const target = Number(element.dataset.target || 0);

  if (prefersReducedMotion) {
    element.textContent = arabicDigits.format(target);
    return;
  }

  const duration = 1100;
  const start = performance.now();

  function tick(now) {
    const progress = Math.min(
      (now - start) / duration,
      1
    );

    const eased = 1 - Math.pow(1 - progress, 3);

    element.textContent = arabicDigits.format(
      Math.round(target * eased)
    );

    if (progress < 1) {
      requestAnimationFrame(tick);
    }
  }

  requestAnimationFrame(tick);
}

const statsGrid = document.getElementById("statsGrid");

if (statsGrid) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      entry.target
        .querySelectorAll(".count")
        .forEach(animateCount);

      observer.disconnect();
    });
  }, {
    threshold: 0.3
  });

  observer.observe(statsGrid);
}

// Silat Al-Dhahr Map

function createMapMarker(type = "default") {
  if (!window.L) return null;

  return L.divIcon({
    className: "",
    html: `<span class="municipal-map-marker ${type}"></span>`,
    iconSize: [26, 26],
    iconAnchor: [13, 26],
    popupAnchor: [0, -24]
  });
}

function initializeSilatMap() {
  const mapElement = document.getElementById("qabatiyaMap");

  if (
    !mapElement ||
    !window.L ||
    mapElement.dataset.loaded === "true"
  ) {
    return;
  }

  mapElement.dataset.loaded = "true";

  const silatCoords = [32.31965, 35.18517];

  const map = L.map("qabatiyaMap", {
    scrollWheelZoom: false,
    attributionControl: false
  }).setView(silatCoords, 15);

  L.tileLayer(
    "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
      maxZoom: 19
    }
  ).addTo(map);

  L.control.attribution({
    prefix: false
  })
    .addAttribution(
      '© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
    )
    .addTo(map);

  L.marker(silatCoords, {
    icon: createMapMarker()
  })
    .addTo(map)
    .bindPopup(`
      <strong>سيلة الظهر</strong>
      مركز البلدة التقريبي - محافظة جنين، فلسطين
    `);

  const refreshMap = () => {
    window.setTimeout(() => map.invalidateSize(), 250);
  };

  refreshMap();

  window.addEventListener("resize", refreshMap);

  const mapObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        refreshMap();
      }
    });
  }, {
    threshold: 0.25
  });

  mapObserver.observe(mapElement);
}

initializeSilatMap();

if (window.location.hash === "#map") {
  window.setTimeout(() => {
    document.getElementById("map")?.scrollIntoView({
      behavior: "auto",
      block: "start"
    });
  }, 700);
}

// Website Animations

if (
  window.gsap &&
  window.ScrollTrigger &&
  !prefersReducedMotion
) {
  gsap.registerPlugin(window.ScrollTrigger);

  gsap.from(".site-header", {
    y: -40,
    opacity: 0,
    duration: 0.7,
    ease: "power3.out"
  });

  gsap.timeline({
    defaults: {
      duration: 0.85,
      ease: "power3.out"
    }
  })
    .from(".hero-kicker", {
      y: 28,
      opacity: 0
    })
    .from(".hero h1", {
      y: 34,
      opacity: 0
    }, "-=0.55")
    .from(".hero-subtitle", {
      y: 32,
      opacity: 0
    }, "-=0.55")
    .from(".hero-description", {
      y: 28,
      opacity: 0
    }, "-=0.5")
    .from(".hero-actions .btn", {
      y: 24,
      opacity: 0,
      stagger: 0.12
    }, "-=0.45");

  gsap.utils.toArray(".reveal").forEach((element) => {
    gsap.from(element, {
      scrollTrigger: {
        trigger: element,
        start: "top 86%"
      },
      y: 34,
      opacity: 0,
      duration: 0.78,
      ease: "power3.out"
    });
  });

  gsap.from(".stat-card", {
    scrollTrigger: {
      trigger: ".stats-grid",
      start: "top 84%"
    },
    scale: 0.94,
    opacity: 0,
    duration: 0.65,
    stagger: 0.08,
    ease: "power3.out"
  });
}
