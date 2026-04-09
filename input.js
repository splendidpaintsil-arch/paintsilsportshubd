
// OPTIONAL AUTO SLIDE
setInterval(() => {
  products.scrollLeft += 200;
}, 4000);

const accountBtn = document.querySelector(".account-btn");
const dropdown = document.querySelector(".account-dropdown");

accountBtn.addEventListener("click", () => {
  dropdown.style.display =
    dropdown.style.display === "block" ? "none" : "block";
});

document.addEventListener("click", (e) => {
  if (!accountBtn.contains(e.target) && !dropdown.contains(e.target)) {
    dropdown.style.display = "none";
  }
});
let slides = document.querySelectorAll(".slide");
let dots = document.querySelectorAll(".dot");

function showSlide(i) {
  slides.forEach(s => s.classList.remove("active"));
  dots.forEach(d => d.classList.remove("active"));

  slides[i].classList.add("active");
  dots[i].classList.add("active");
  index = i;
}


dots.forEach((dot, i) => {
  dot.addEventListener("click", () => showSlide(i));
});

setInterval(() => {
  index = (index + 1) % slides.length;
  showSlide(index);
}, 4000);

document.addEventListener("DOMContentLoaded", () => {

  const slides = document.querySelectorAll(".slide");
  const dots = document.querySelectorAll(".dot");
  let current = 0;


  if (slides.length === 0) return;

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove("active"));
    dots.forEach(dot => dot.classList.remove("active"));

    slides[index].classList.add("active");
    dots[index].classList.add("active");

    current = index;
  }

  dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
      showSlide(index);
    });
  });

  setInterval(() => {
    let next = (current + 1) % slides.length;
    showSlide(next);
  }, 4000);

});
function register() {
    localStorage.setItem("user", JSON.stringify({
        email: email.value,
        password: password.value
    }));
    alert("Registered successfully");
    window.location.href = "login.html";
}

function login() {
    let user = JSON.parse(localStorage.getItem("user"));
    if (user && user.email === email.value && user.password === password.value) {
        localStorage.setItem("loggedIn", true);
        alert("Login successful");
        window.location.href = "index.html";
    } else {
        alert("Invalid credentials");
    }
}


const helpBtn = document.querySelector(".help-btn");
const helpDropdown = document.querySelector(".help-dropdown");

helpBtn.addEventListener("click", () => {
    helpDropdown.style.display =
        helpDropdown.style.display === "block" ? "none" : "block";
});

// Close when clicking outside
document.addEventListener("click", (e) => {
    if (!e.target.closest(".help-container")) {
        helpDropdown.style.display = "none";
    }
});


const texts = [
    "Add Your Name",
    "Add Your Number",
    "Perfect for Gifts",
    "Stand Out on the Pitch"
];

let index = 0;
let charIndex = 0;
const speed = 100;
const typedText = document.getElementById("typed-text");

function typeEffect() {
    if (charIndex < texts[index].length) {
        typedText.textContent += texts[index].charAt(charIndex);
        charIndex++;
        setTimeout(typeEffect, speed);
    } else {
        setTimeout(eraseEffect, 1500);
    }
}

function eraseEffect() {
    if (charIndex > 0) {
        typedText.textContent = texts[index].substring(0, charIndex - 1);
        charIndex--;
        setTimeout(eraseEffect, speed / 2);
    } else {
        index = (index + 1) % texts.length;
        setTimeout(typeEffect, 500);
    }
}

typeEffect();


let cartCount = 0;

const cartDisplay = document.getElementById("cart-count");

const buttons = document.querySelectorAll(".add-cart");

buttons.forEach(button => {

    button.addEventListener("click", () => {

        cartCount++;

        cartDisplay.textContent = cartCount;

    });

});