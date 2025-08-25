(function () {
  const slider = document.getElementById("fw-slider");
  if(!slider) return;
  const track = slider.querySelector(".slides");
  const slides = Array.from(track.children);
  const dotsWrap = document.getElementById("fw-dots");
  let dots = [];
  let index = 0;
  const intervalMs = 4000;
  let timer = null;
  let startX = 0;
  let isDragging = false;
  function buildDots() {
    dotsWrap.innerHTML = "";
    slides.forEach((_, i) => {
      const b = document.createElement("button");
      b.className = "dot";
      b.type = "button";
      b.addEventListener("click", () => goTo(i));
      dotsWrap.appendChild(b);
    });
    dots = Array.from(dotsWrap.children);
  }
  function updateUI() {
    track.style.transform = `translateX(${-index * 100}%)`;
    dots.forEach(d => d.classList.remove("active"));
    if (dots[index]) dots[index].classList.add("active");
  }
  function goTo(i) {
    index = (i + slides.length) % slides.length;
    updateUI();
    resetAuto();
  }
  function next() { goTo(index + 1); }
  function prev() { goTo(index - 1); }
  function startAuto() {
    stopAuto();
    timer = setInterval(next, intervalMs);
  }
  function stopAuto() {
    if (timer) clearInterval(timer);
    timer = null;
  }
  function resetAuto() { startAuto(); }
  slider.addEventListener("mouseenter", stopAuto);
  slider.addEventListener("mouseleave", startAuto);
  slider.addEventListener("mousedown", (e) => {
    startX = e.pageX;
    isDragging = true;
    stopAuto();
  });
  slider.addEventListener("mouseup", (e) => {
    if (!isDragging) return;
    let endX = e.pageX;
    if (startX - endX > 50) next();
    else if (endX - startX > 50) prev();
    isDragging = false;
    resetAuto();
  });
  slider.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
    isDragging = true;
    stopAuto();
  });
  slider.addEventListener("touchend", (e) => {
    if (!isDragging) return;
    let endX = e.changedTouches[0].clientX;
    if (startX - endX > 50) next();
    else if (endX - startX > 50) prev();
    isDragging = false;
    resetAuto();
  });
  buildDots();
  index = 0;
  updateUI();
  startAuto();
})();