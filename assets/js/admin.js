// assets/js/admin.js

// ✅ Expand / Collapse (Read more / Show less)
document.addEventListener("click", function(e){
  const btn = e.target.closest("[data-readmore]");
  if(!btn) return;

  const id = btn.getAttribute("data-readmore");
  const wrap = document.querySelector(`[data-morewrap="${id}"]`);
  if(!wrap) return;

  const more = wrap.querySelector(".more-text");
  const dots = wrap.querySelector(".dots");

  const isOpen = more.style.display === "inline";
  if(isOpen){
    more.style.display = "none";
    dots.style.display = "inline";
    btn.textContent = "Read more";
  } else {
    more.style.display = "inline";
    dots.style.display = "none";
    btn.textContent = "Show less";
  }
});