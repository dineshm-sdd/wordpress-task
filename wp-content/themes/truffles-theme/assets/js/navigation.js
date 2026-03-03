document.addEventListener("DOMContentLoaded", () => {

  const toggle = document.querySelector(".menu-toggle");
  const nav = document.getElementById("main-navigation");
  const body = document.body;


  if (!toggle || !nav) {
    console.warn("Toggle or Nav not found");
    return;
  }

  /* =========================
     MAIN MENU TOGGLE
  ========================= */

document.addEventListener("click", function (e) {

  const toggle = e.target.closest(".menu-toggle");
  if (!toggle) return;

  const nav = document.getElementById("main-navigation");
  const body = document.body;

  const willOpen = !toggle.classList.contains("active");
  
  toggle.classList.toggle("active", willOpen);
  nav.classList.toggle("active", willOpen);
  body.classList.toggle("menu-open", willOpen);
  body.classList.toggle("nav-active", willOpen);

  toggle.setAttribute("aria-expanded", willOpen);

});


  /* =========================
     MOBILE SUBMENU TOGGLE
  ========================= */

  const menuItemsWithChildren = nav.querySelectorAll(".menu-item-has-children");

  menuItemsWithChildren.forEach(item => {
    const link = item.querySelector("a");
    const submenu = item.querySelector(".sub-menu");

    if (!link || !submenu) return;

    // Create toggle button
    const submenuToggle = document.createElement("button");
    submenuToggle.classList.add("submenu-toggle");
    submenuToggle.setAttribute("aria-expanded", "false");
    submenuToggle.setAttribute("type", "button");
    submenuToggle.innerHTML = "+";

    link.after(submenuToggle);

    submenuToggle.addEventListener("click", (e) => {
      e.preventDefault();

      const isOpen = item.classList.toggle("submenu-open");
      submenuToggle.setAttribute("aria-expanded", isOpen);

      submenuToggle.innerHTML = isOpen ? "−" : "+";
    });
  });

});