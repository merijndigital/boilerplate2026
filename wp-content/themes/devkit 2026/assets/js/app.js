// Hide thumbnail image when the .video-container is clicked (for pointer-events-none images)
document.querySelectorAll(".video-container").forEach((container) => {
  const thumbBtn = container.querySelector(".video-thumb-btn");
  const iframe = container.querySelector("iframe");
  if (thumbBtn && iframe) {
    // For YouTube, ensure the API is enabled and the player is ready
    // If not, reload the iframe with enablejsapi=1 and autoplay=1 on first click
    let ytFirstClick = false;
    thumbBtn.addEventListener("click", function (e) {
      e.preventDefault();
      thumbBtn.classList.add("hidden");
      // For Vimeo
      if (iframe.src.includes("vimeo.com")) {
        iframe.contentWindow.postMessage({ method: "play" }, "*");
        return;
      }
      // For YouTube
      if (iframe.src.includes("youtube.com") || iframe.src.includes("youtu.be")) {
        // If not already done, reload with autoplay and enablejsapi
        if (!ytFirstClick) {
          ytFirstClick = true;
          let src = iframe.src;
          // Remove existing autoplay or enablejsapi params
          src = src.replace(/[?&](autoplay|enablejsapi|playsinline|mute|controls)=[^&#]*/g, "");
          // Add required params
          const joiner = src.includes("?") ? "&" : "?";
          src = src + joiner + "autoplay=1&enablejsapi=1&playsinline=1&mute=0&controls=1";
          iframe.src = src;
          return;
        } else {
          // If already reloaded, try postMessage play
          iframe.contentWindow.postMessage('{"event":"command","func":"playVideo","args":""}', "*");
        }
      }
    });
  }
});

//// VIDEO EMBED
// document.querySelectorAll(":is(video-embed) button").forEach((button) =>
//   button.addEventListener("click", () => {
//     const video = button.previousElementSibling;
//     video.src = video.dataset.src;
//   })
// );

// Elegant, efficient Swiper initialization for multiple slider types

const swiperTypes = [
  {
    selector: ".swiper-imageslider",
    config: {
      centeredSlides: false,
      slidesPerView: 1,
      loop: false,
      grabCursor: true,
      spaceBetween: 20,
      breakpoints: {
        640: { slidesPerView: 1.75 },
        768: { slidesPerView: 2.5 },
        1024: { slidesPerView: 3 },
        1280: { slidesPerView: 2.5 },
        1536: { slidesPerView: 3 },
      },
    },
    navNext: ".swiper-button-next-custom",
    navPrev: ".swiper-button-prev-custom",
    pagination: ".swiper-pagination",
  },
  {
    selector: ".swiper-nieuws",
    config: {
      centeredSlides: false,
      slidesPerView: 1,
      loop: false,
      spaceBetween: 20,
      breakpoints: {
        640: { slidesPerView: 1.75 },
        768: { slidesPerView: 2.5 },
        1024: { slidesPerView: 3 },
        // 1280: { slidesPerView: 2.5 },
        // 1536: { slidesPerView: 3 },
      },
    },
    navNext: ".swiper-button-next-custom",
    navPrev: ".swiper-button-prev-custom",
    pagination: ".swiper-pagination",
  },

  {
    selector: ".navswiper-main",
    config: {
      grabCursor: true,
      autoHeight: true,
      slidesPerView: 1,
      spaceBetween: 0,
      effect: "fade",
      keyboard: {
        enabled: true,
        onlyInViewport: false,
      },
      pagination: {
        el: ".swiper-pagination-chevron",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next-new",
        prevEl: ".swiper-button-prev-new",
      },
    },
    thumbsSelector: ".navswiper-nav",
    thumbsConfig: {
      centeredSlides: false,
      slidesPerView: 1,
      loop: false,
      spaceBetween: 20,
      breakpoints: {
        640: { slidesPerView: 1.25 },
        768: { slidesPerView: 1.75 },
        1024: { slidesPerView: 2 },
      },
    },
  },
];

// Store thumbs Swiper instances by selector for flexibility
const thumbsSwipers = {};
swiperTypes.forEach(({ selector, config, navNext, navPrev, pagination, thumbsSelector, thumbsConfig }) => {
  // If this slider is a thumbs slider, initialize and store instance
  if (thumbsSelector === selector) {
    document.querySelectorAll(selector).forEach((slider) => {
      thumbsSwipers[selector] = new Swiper(slider, config);
    });
    return;
  }
  // If this slider needs a thumbs slider, initialize thumbs first if not already
  let thumbsInstance = null;
  if (thumbsSelector) {
    // If not already initialized, do it now
    if (!thumbsSwipers[thumbsSelector]) {
      const thumbsEl = document.querySelector(thumbsSelector);
      if (thumbsEl) {
        thumbsSwipers[thumbsSelector] = new Swiper(thumbsEl, thumbsConfig || {});
      }
    }
    thumbsInstance = thumbsSwipers[thumbsSelector];
  }
  document.querySelectorAll(selector).forEach((slider) => {
    const localConfig = { ...config };
    // Find navigation and pagination within the same block
    const block = slider.closest("section, .block, .image-slider-block, .swiper-block") || slider.parentElement;
    if (navNext && navPrev) {
      const nextBtn = block ? block.querySelector(navNext) : null;
      const prevBtn = block ? block.querySelector(navPrev) : null;
      if (nextBtn && prevBtn) localConfig.navigation = { nextEl: nextBtn, prevEl: prevBtn };
    }
    if (pagination) {
      const pag = slider.querySelector(pagination);
      if (pag) localConfig.pagination = { el: pag, clickable: true };
    }
    if (thumbsInstance) {
      localConfig.thumbs = { swiper: thumbsInstance };
    }
    new Swiper(slider, localConfig);
  });
});

// FANCYBOX
// Fancybox.bind('[data-fancybox="gallery"]', {
//   // Your custom options for a specific gallery
// });

// const waitForFacetWP = () => {
//   if (typeof FWP !== "undefined" && FWP.loaded) {
//     document.querySelectorAll(".facetwp-number.facetwp-number-min").forEach((element) => {
//       element.placeholder = "min salaris";
//     });
//   } else {
//     setTimeout(waitForFacetWP, 100);
//   }
// };

// GSAP - Generalized fade/slide animation function
function animateGsapFade(selector, fromProps, toProps) {
  const elements = gsap.utils.toArray(selector);
  if (!elements.length) return;
  gsap.set(elements, fromProps);
  elements.forEach((el) => {
    gsap.to(el, {
      ...toProps,
      scrollTrigger: {
        trigger: el,
        start: "top bottom",
        // end: "bottom bottom",
        // markers: true,
        ...(toProps.scrollTrigger || {}),
      },
    });
  });
}
animateGsapFade(".fade-from-bottom", { opacity: 0.01, y: 100 }, { y: 0, opacity: 1, ease: "power1.inOut" });
animateGsapFade(".fade-from-left", { opacity: 0.1, x: 500 }, { x: 0, opacity: 1, ease: "power1.out" });
animateGsapFade(".fade-from-right", { opacity: 0.1, x: -500 }, { x: 0, opacity: 1, ease: "power1.out" });

// GSAP STAGGERED FADE FROM BOTTOM
var staggeredContainers = gsap.utils.toArray(".staggered-from-bottom");
if (staggeredContainers) {
  staggeredContainers.forEach((container) => {
    var children = container.children;
    if (children.length) {
      gsap.set(children, { opacity: 0.01, y: 75 });
      gsap.to(children, {
        opacity: 1,
        y: 0,
        ease: "power1.inOut",
        stagger: 0.08,
        scrollTrigger: {
          trigger: container,
          start: "top bottom", // when 100px of the top of the trigger hits the bottom of the viewport
          // end: "bottom-=25% bottom", // end after scrolling 100px beyond the start

          // markers: true,
        },
      });
    }
  });
}

// Function to rotate the element on load
// function rotateOnLoad(elementSelector, rotation) {
//   gsap.from(elementSelector, {
//     rotate: rotation,
//     duration: 2,
//     ease: "power4.out",
//   });
// }
// document.addEventListener("DOMContentLoaded", function () {
//   // Check if at least one element with class .circle-l exists
//   const circleL = document.querySelector(".circle-l");
//   if (circleL) {
//     rotateOnLoad(".circle-l", -30);
//   }
//   // Check if at least one element with class .circle-s exists
//   const circleS = document.querySelector(".circle-s");
//   if (circleS) {
//     rotateOnLoad(".circle-s", -60);
//   }
// });

//// LAZYLOAD BANNER VIDEO
document.addEventListener("DOMContentLoaded", function () {
  var videoContainer = document.querySelector(".video-container");
  if (videoContainer) {
    var videoSrc = videoContainer.getAttribute("data-video-src");
    var videoElement = document.createElement("video");
    videoElement.className = "video w-unset absolute z-10";
    videoElement.src = videoSrc;
    videoElement.muted = true;
    videoElement.autoplay = true;
    videoElement.loop = true;
    videoElement.playsInline = true;
    videoContainer.appendChild(videoElement);
  }
});

//// SCROLL ANIMATION GSAP
//  stop css scroll animation and replace with gsap scroll animation
document.querySelectorAll("a").forEach((link) => {
  if (link.href.includes("#")) {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const href = this.getAttribute("href");
      const targetId = href.split("#")[1];
      const targetElement = document.getElementById(targetId);
      if (targetElement) {
        gsap.to(window, {
          duration: 1,
          scrollTo: {
            y: document.querySelector(`#${targetId}`).offsetTop,
            offsetY: 0,
          },
          ease: "power2.inOut",
        });
      } else {
        window.location.href = href;
      }
    });
  }
});

//// TABS
// Ensure first tab and content are active on load
document.querySelectorAll(".tab-container").forEach(function (tabContainer) {
  const tabLinks = tabContainer.querySelectorAll(".tab-link");
  const tabContents = tabContainer.querySelectorAll(".tab-content");

  // Set first tab and content active on load
  if (tabLinks.length && tabContents.length) {
    tabLinks[0].classList.add("active");
    tabContents[0].classList.add("active");
  }

  tabLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      // Remove active from all links and contents in this container
      tabLinks.forEach((l) => l.classList.remove("active"));
      tabContents.forEach((c) => c.classList.remove("active"));
      // Add active to clicked link and corresponding content
      this.classList.add("active");
      const tabId = this.getAttribute("data-tab-id");
      const target = tabContainer.querySelector('.tab-content[data-tab-id="' + tabId + '"]');
      if (target) target.classList.add("active");
    });
  });
});

//// ACCORDION (toggle active class on item, with option for single or multiple open, and animated content)
// Set to true for only one open at a time, false for multiple open
// Set to true if you want the first item open by default
const accordionSingleOpen = false;
const accordionFirstActive = false;

const accordions = document.querySelectorAll(".accordion-container");
accordions.forEach((container) => {
  const items = container.querySelectorAll(".accordion-item");
  // Set first item active if option enabled
  if (accordionFirstActive && items.length) {
    items[0].classList.add("active");
  }
  items.forEach((item, idx) => {
    const btn = item.querySelector(".accordion-link");
    const content = item.querySelector(".accordion-content");
    if (!btn || !content) return;

    // Set initial state
    if (item.classList.contains("active")) {
      content.style.maxHeight = content.scrollHeight + "px";
    } else {
      content.style.maxHeight = "0px";
    }
    content.style.overflow = "hidden";
    // content.style.transition = "max-height 0.3s cubic-bezier(0.4,0,0.2,1)";

    btn.addEventListener("click", function () {
      const isActive = item.classList.contains("active");
      if (accordionSingleOpen) {
        // Remove active from all and collapse
        items.forEach((i) => {
          i.classList.remove("active");
          const c = i.querySelector(".accordion-content");
          if (c) c.style.maxHeight = "0px";
        });
        // Toggle current
        if (!isActive) {
          item.classList.add("active");
          content.style.maxHeight = content.scrollHeight + "px";
        }
      } else {
        // Just toggle this one
        if (isActive) {
          item.classList.remove("active");
          content.style.maxHeight = "0px";
        } else {
          item.classList.add("active");
          content.style.maxHeight = content.scrollHeight + "px";
        }
      }
    });
  });
});

//// MENU BUTTON TOGGLE & MOBILE MENU DROPDOWN
const menuButton = document.getElementById("mobile-menu-button");
const mobileMenu = document.getElementById("mobile-menu");
function toggleMobileMenu() {
  if (menuButton) menuButton.classList.toggle("active");
  if (mobileMenu) mobileMenu.classList.toggle("active");
  document.body.classList.toggle("mobile-menu-active");
}

// Close mobile menu on Escape key if open
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape" && document.body.classList.contains("mobile-menu-active")) {
    toggleMobileMenu();
  }
});
if (menuButton) {
  menuButton.addEventListener("click", toggleMobileMenu);
}
if (mobileMenu) {
  const overlay = mobileMenu.querySelector(".overlay");
  if (overlay) {
    overlay.addEventListener("click", toggleMobileMenu);
  }
}

//// MOBILE MENU: Toggle .expanded on menu-item-has-children when first <a> is clicked, prevent link navigation
if (mobileMenu) {
  mobileMenu.querySelectorAll(".menu-item-has-children").forEach((item) => {
    const firstLink = item.querySelector("a");
    if (firstLink) {
      firstLink.addEventListener("click", function (e) {
        e.preventDefault();
        item.classList.toggle("expanded");
      });
    }
  });
}

//// STICKY NAVBAR
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  let lastScrollTop = 0;
  const navbar = document.querySelector(".stickynav");

  const handleScroll = () => {
    const scrollTop = window.scrollY;
    const navbarHeight = navbar ? navbar.offsetHeight : 100;

    if (scrollTop > navbarHeight) {
      navbar?.classList.add("stickybetween");
    } else {
      navbar?.classList.remove("stickybetween");
    }
    if (scrollTop > lastScrollTop && scrollTop > navbarHeight * 2) {
      navbar?.classList.add("stickyhidden");
    } else if (scrollTop < lastScrollTop && scrollTop > navbarHeight) {
      navbar?.classList.remove("stickyhidden");
    }

    lastScrollTop = scrollTop;
  };

  window.addEventListener("scroll", handleScroll);
});
