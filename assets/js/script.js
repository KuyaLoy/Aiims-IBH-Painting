window.addEventListener("load", () => {
  AOS.init({ disable: "mobile" });
});

document.querySelectorAll('a[href="#"]').forEach((link) => {
  link.addEventListener("click", (e) => e.preventDefault());
});

// Smooth scroll for anchor links without updating the URL hash
// Select all anchor links that start with # but are not just '#'
document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach((link) => {
  link.addEventListener("click", function (e) {
    const targetId = this.getAttribute("href").slice(1);
    const target = document.getElementById(targetId);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: "smooth" });
      // Do not update the URL hash
      // Optionally, you can manage focus for accessibility:
      target.setAttribute("tabindex", "-1");
      target.focus({ preventScroll: true });
    }
  });
});

// Quote form - Service checkbox and radio button styling
document.addEventListener("DOMContentLoaded", function () {
  // Service checkbox styling
  const serviceCheckboxes = document.querySelectorAll(
    '.service-option input[type="checkbox"]'
  );
  serviceCheckboxes.forEach((checkbox) => {
    checkbox.addEventListener("change", function () {
      const label = this.closest(".service-option");
      if (this.checked) {
        label.classList.add("checked");
      } else {
        label.classList.remove("checked");
      }
    });
    // Initialize state on page load
    if (checkbox.checked) {
      checkbox.closest(".service-option").classList.add("checked");
    }
  });

  // Radio button styling
  const radioButtons = document.querySelectorAll(
    '.radio-option input[type="radio"]'
  );
  radioButtons.forEach((radio) => {
    radio.addEventListener("change", function () {
      // Remove checked class from all radio options in the same group
      const groupName = this.name;
      document.querySelectorAll(`input[name="${groupName}"]`).forEach((r) => {
        const label = r.closest(".radio-option");
        if (label) {
          label.classList.remove("checked");
        }
      });
      // Add checked class to selected option
      if (this.checked) {
        this.closest(".radio-option").classList.add("checked");
      }
    });
    // Initialize state on page load
    if (radio.checked) {
      radio.closest(".radio-option").classList.add("checked");
    }
  });

  // Request reCAPTCHA token before form submission
  const quoteForm = document.getElementById("quoteForm");
  if (quoteForm) {
    quoteForm.addEventListener("submit", function (e) {
      const tokenInput = this.querySelector(".recaptchaResponse");
      if (tokenInput && !tokenInput.value) {
        e.preventDefault();
        // Wait a moment for reCAPTCHA to load
        setTimeout(() => {
          if (tokenInput.value) {
            this.submit();
          } else {
            alert("Please wait a moment and try again.");
          }
        }, 1000);
      }
    });
  }

  // Services Grid/Swiper - Simple: just initialize/destroy Swiper based on screen size
  const servicesSwiperEl = document.querySelector(".services-swiper");
  if (servicesSwiperEl) {
    let servicesSwiper = null;
    const scrollbarWrapper = document.querySelector(
      ".custom-scrollbar-wrapper"
    );
    const scrollbarTrack = document.querySelector(".custom-scrollbar-track");
    const scrollbarThumb = document.querySelector(".custom-scrollbar-thumb");

    function updateScrollbar() {
      if (!servicesSwiper || !scrollbarTrack || !scrollbarThumb) return;

      const progress = servicesSwiper.progress;
      const trackWidth = scrollbarTrack.offsetWidth;

      // Calculate thumb width based on visible slides (1.5 slides visible out of total)
      const totalSlides = servicesSwiper.slides.length;
      const visibleSlides = 1.5;
      const thumbWidth = Math.max(
        60,
        (visibleSlides / totalSlides) * trackWidth
      );
      scrollbarThumb.style.width = thumbWidth + "px";

      const maxLeft = trackWidth - thumbWidth;
      const left = progress * maxLeft;

      scrollbarThumb.style.left = left + "px";
    }

    function initScrollbarInteraction() {
      if (!scrollbarTrack || !scrollbarThumb || !servicesSwiper) return;

      let isDragging = false;

      // Click on track to jump
      scrollbarTrack.addEventListener("click", function (e) {
        if (e.target === scrollbarThumb) return;
        const rect = scrollbarTrack.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const progress = clickX / rect.width;
        const slideIndex = Math.round(
          progress * (servicesSwiper.slides.length - 1)
        );
        servicesSwiper.slideTo(slideIndex);
      });

      // Drag thumb
      scrollbarThumb.addEventListener("mousedown", function (e) {
        isDragging = true;
        e.preventDefault();
      });

      document.addEventListener("mousemove", function (e) {
        if (!isDragging) return;
        const rect = scrollbarTrack.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const progress = Math.max(0, Math.min(1, clickX / rect.width));
        const slideIndex = Math.round(
          progress * (servicesSwiper.slides.length - 1)
        );
        servicesSwiper.slideTo(slideIndex);
      });

      document.addEventListener("mouseup", function () {
        isDragging = false;
      });

      // Touch support
      scrollbarThumb.addEventListener("touchstart", function (e) {
        isDragging = true;
        e.preventDefault();
      });

      document.addEventListener("touchmove", function (e) {
        if (!isDragging) return;
        const rect = scrollbarTrack.getBoundingClientRect();
        const touchX = e.touches[0].clientX - rect.left;
        const progress = Math.max(0, Math.min(1, touchX / rect.width));
        const slideIndex = Math.round(
          progress * (servicesSwiper.slides.length - 1)
        );
        servicesSwiper.slideTo(slideIndex);
      });

      document.addEventListener("touchend", function () {
        isDragging = false;
      });
    }

    function initServicesSwiper() {
      const isMobile = window.innerWidth < 768;

      if (isMobile && !servicesSwiper) {
        // Initialize Swiper on mobile
        if (typeof Swiper !== "undefined") {
          servicesSwiper = new Swiper(".services-swiper", {
            slidesPerView: "auto",
            spaceBetween: 10,
            freeMode: true,
            loop: false,
            on: {
              progress: updateScrollbar,
              slideChange: updateScrollbar,
              setTransition: updateScrollbar,
            },
          });

          // Initialize scrollbar interaction
          setTimeout(initScrollbarInteraction, 100);
          updateScrollbar();
        }
      } else if (!isMobile && servicesSwiper) {
        // Destroy Swiper on desktop/tablet
        servicesSwiper.destroy(true, true);
        servicesSwiper = null;
      }
    }

    // Wait for Swiper library, then initialize
    function checkAndInit() {
      if (typeof Swiper !== "undefined") {
        initServicesSwiper();
      } else {
        setTimeout(checkAndInit, 100);
      }
    }

    // Initialize
    checkAndInit();
    window.addEventListener("load", checkAndInit);

    // Re-check on resize
    let resizeTimer;
    window.addEventListener("resize", function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        checkAndInit();
        if (servicesSwiper) {
          updateScrollbar();
        }
      }, 250);
    });
  }
});
