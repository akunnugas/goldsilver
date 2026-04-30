const triggers = document.querySelectorAll('.code-action [data-toggle="collapse"]');

triggers.forEach((trigger) => {
  trigger.addEventListener('click', (ev) => {
    const elm = ev.target.closest('[data-toggle="collapse"]');
    const selector = elm.getAttribute('data-target');
    const show = collapse(selector, 'toggle');
    if (show) {
      elm.style.cssText = "background-color: #141414; border-radius: 0.375rem 0.375rem 0 0;";
      elm.querySelector(".icon").style.cssText = "color: white !important;";
    } else {
      elm.removeAttribute("style");
      elm.querySelector(".icon").removeAttribute("style");
    }
  });
});


const fnmap = {
  'toggle': 'toggle',
  'show': 'add',
  'hide': 'remove'
};
const collapse = (selector, cmd) => {
  const target = document.querySelector(selector);
  target.classList[fnmap[cmd]]('show');
  if(target.classList.contains("show")) {
    return true;
  }
  return false;
}