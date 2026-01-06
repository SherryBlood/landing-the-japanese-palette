document.addEventListener("DOMContentLoaded", () => {
  const dayNightToggle = document.getElementById("dayNightToggle");
  const body = document.body;

  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark-mode") {
    body.classList.remove("light-mode");
    body.classList.add("dark-mode");
    dayNightToggle.checked = true;
  } else {
    body.classList.remove("dark-mode");
    body.classList.add("light-mode");
    dayNightToggle.checked = false;
  }

  dayNightToggle.addEventListener("change", () => {
    if (dayNightToggle.checked) {
      body.classList.add("dark-mode");
      body.classList.remove("light-mode");
      localStorage.setItem("theme", "dark-mode");
    } else {
      body.classList.remove("dark-mode");
      body.classList.add("light-mode");
      localStorage.setItem("theme", "light-mode");
    }
  });
});
