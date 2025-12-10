// ripple effect for buttons with .btn
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.btn');
  if (!btn) return;

  // create ripple element
  const circle = document.createElement('span');
  circle.classList.add('ripple');
  // compute position
  const rect = btn.getBoundingClientRect();
  const size = Math.max(rect.width, rect.height);
  circle.style.width = circle.style.height = size + 'px';
  circle.style.left = (e.clientX - rect.left - size/2) + 'px';
  circle.style.top = (e.clientY - rect.top - size/2) + 'px';
  btn.appendChild(circle);

  // remove after animation
  setTimeout(() => {
    circle.remove();
  }, 600);
});

// MULTISTEP FORM
const nextBtns = document.querySelectorAll(".next-btn");
const prevBtns = document.querySelectorAll(".prev-btn");
const steps = document.querySelectorAll(".form-step");
const progressSteps = document.querySelectorAll(".progress-step");
const progressBar = document.getElementById("progress-bar");

let step = 0;

nextBtns.forEach(button => {
    button.addEventListener("click", () => {
        step++;
        updateForm();
    });
});

prevBtns.forEach(button => {
    button.addEventListener("click", () => {
        step--;
        updateForm();
    });
});

// UPDATE FORM
function updateForm() {
    steps.forEach((formStep, i) => {
        formStep.classList.toggle("step-active", i === step);
    });

    progressSteps.forEach((circle, i) => {
        circle.classList.toggle("step-active", i <= step);
    });

    progressBar.style.width = `${step / (progressSteps.length - 1) * 100}%`;
}
