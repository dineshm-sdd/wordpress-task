document.addEventListener("DOMContentLoaded", () => {

  const body = document.body;
  const nav = document.querySelector(".main-navigation");
  const toggleBtn = document.querySelector(".menu-toggle");

  if (!nav || !toggleBtn) return;

  const mq = window.matchMedia("(max-width: 960px)");

  /* -----------------------------
     Helpers
  ----------------------------- */

  function setMode(isMobile) {
    nav.classList.toggle("is-mobile", isMobile);
    nav.classList.toggle("is-desktop", !isMobile);
    resetMenu();
  }

  function resetMenu() {
    nav.classList.remove("active");
    toggleBtn.classList.remove("active");
    body.classList.remove("nav-active", "scroll-lock");

    nav.querySelectorAll(".show, .hide, .active").forEach(el => {
      el.classList.remove("show", "hide", "active");
    });
  }

 function openMenu() {
    toggleBtn.classList.add("active");
    nav.classList.add("active");
    body.classList.add("nav-active", "scroll-lock");
  }

  function closeMenu() {
    toggleBtn.classList.remove("active");
    nav.classList.remove("active");
    body.classList.remove("nav-active", "scroll-lock");
  }

  function toggleMenu(e) {
    e.stopPropagation();

    if (nav.classList.contains("active")) {
      closeMenu();
    } else {
      openMenu();
    }
  }

  /* -----------------------------
     Responsive mode
  ----------------------------- */

  setMode(mq.matches);
  mq.addEventListener("change", e => setMode(e.matches));

  /* -----------------------------
     Menu toggle
  ----------------------------- */

  toggleBtn.addEventListener("click", toggleMenu);

  document.addEventListener("keydown", e => {
    // if (e.key === "Escape" && nav.classList.contains("active")) {
    //   toggleMenu();
    // }

    if (e.key === "Escape") closeMenu();
  });

document.addEventListener("click", () => {
    if (nav.classList.contains("active")) {
      closeMenu();
    }
  });

  /* -----------------------------
     Navigation click handling
     (event delegation)
  ----------------------------- */

  nav.addEventListener("click", e => {
  e.stopPropagation();
    const link = e.target.closest("a");
    const nextBtn = e.target.closest(".submenu__btn--next");
    const backBtn = e.target.closest(".submenu__btn--back");
    
    /* First level mobile submenu */

    if (nav.classList.contains("is-mobile") && link) {

      const li = link.closest("li.has-submenu");

      if (li) {
        e.preventDefault();

        link.classList.toggle("active");

        const submenu = li.querySelector(".submenu--first-level");
        if (submenu) submenu.classList.toggle("show");
      }
    }

    /* Go to second level */

    if (nextBtn) {

      const item = nextBtn.closest("li.has-submenu");
      const id = item?.dataset.submenu;

      if (!id) return;

      if (nav.classList.contains("is-desktop")) {

        const firstLevel = nav.querySelector(".submenu--first-level");
        const secondLevel = nav.querySelector(
          `.submenu--second-level[data-submenu-id="${id}"]`
        );

        if (firstLevel) firstLevel.classList.add("hide");
        if (secondLevel) secondLevel.classList.toggle("show");
      }

      if (nav.classList.contains("is-mobile")) {

        const submenu = item.querySelector(
          `.submenu--second-level[data-submenu-id="${id}"]`
        );

        nextBtn.classList.toggle("active");

        if (submenu) submenu.classList.toggle("show");
      }
    }

    /* Back button */

    if (backBtn) {

      const secondLevel = backBtn.closest(".submenu--second-level");
      const firstLevel = nav.querySelector(".submenu--first-level");

      if (secondLevel) secondLevel.classList.remove("show");
      if (firstLevel) firstLevel.classList.remove("hide");
    }

  });

});