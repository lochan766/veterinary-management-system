// =========================
// assets/js/app.js
// Public + Admin combined
// =========================

// ✅ Expand / Collapse (Read more / Show less)
document.addEventListener("click", function(e){
  const btn = e.target.closest("[data-readmore]");
  if(!btn) return;

  const id = btn.getAttribute("data-readmore");
  const wrap = document.querySelector(`[data-morewrap="${id}"]`);
  if(!wrap) return;

  const more = wrap.querySelector(".more-text");
  const dots = wrap.querySelector(".dots");
  if(!more) return;

  const open = more.style.display === "inline";
  if(open){
    more.style.display = "none";
    if(dots) dots.style.display = "inline";
    btn.textContent = "Read more";
  }else{
    more.style.display = "inline";
    if(dots) dots.style.display = "none";
    btn.textContent = "Show less";
  }
});

// ✅ Smooth scroll (fallback)
document.addEventListener("click", function(e){
  const a = e.target.closest('a[href^="#"]');
  if(!a) return;

  const id = a.getAttribute("href");
  const el = document.querySelector(id);
  if(!el) return;

  e.preventDefault();
  el.scrollIntoView({behavior:"smooth", block:"start"});
});

// ✅ Back to top button
(function(){
  const btn = document.querySelector(".backtop");
  if(!btn) return;

  const toggle = () => {
    btn.style.display = (window.scrollY > 450) ? "grid" : "none";
  };
  window.addEventListener("scroll", toggle);
  toggle();

  btn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
})();

// ✅ Reveal on scroll (nice animation)
(function(){
  const items = document.querySelectorAll(".reveal");
  if(!items.length) return;

  const io = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if(en.isIntersecting){
        en.target.classList.add("show");
        io.unobserve(en.target);
      }
    });
  }, { threshold: 0.12 });

  items.forEach(el => io.observe(el));
})();