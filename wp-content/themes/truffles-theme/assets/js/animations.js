document.addEventListener("DOMContentLoaded", function () {

  const elements = document.querySelectorAll(".animate");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {

      if (entry.isIntersecting) {
        entry.target.classList.add("in-view");
      } else {
        entry.target.classList.remove("in-view");
      }

    });
  }, {
    threshold: 0.2
  });

  elements.forEach(el => observer.observe(el));

});