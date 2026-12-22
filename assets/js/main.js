(() => {
  const roles = [
    ['Writer', 'finds the right words for your next big idea.'],
    ['Designer', 'brings your ideas to life, beautifully.'],
    ['Researcher', 'connects the dots and gets you the answers.'],
    ['Planner', 'turns the big picture into your next step.'],
    ['Teacher', 'makes the hard things feel simple.'],
    ['Developer', 'helps you make something real.'],
    ['Whatever you need', 'gets curious and figures it out with you.'],
  ];
  let active = 0;
  const title = document.querySelector('#role-title');
  const desc = document.querySelector('#role-desc');
  const count = document.querySelector('#role-count');
  const dots = [...document.querySelectorAll('.role-dot')];
  function showRole(index) {
    active = (index + roles.length) % roles.length;
    title.textContent = roles[active][0];
    desc.textContent = roles[active][1];
    count.textContent = `${String(active + 1).padStart(2, '0')} / ${String(roles.length).padStart(2, '0')}`;
    dots.forEach((dot, i) => {
      const selected = i === active;
      dot.classList.toggle('active', selected);
      dot.setAttribute('aria-pressed', String(selected));
    });
  }
  document.querySelector('#role-prev').addEventListener('click', () => showRole(active - 1));
  document.querySelector('#role-next').addEventListener('click', () => showRole(active + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => showRole(i)));

  document.querySelectorAll('.faq-item button').forEach(button => {
    button.addEventListener('click', () => {
      const item = button.closest('.faq-item');
      const isOpen = item.classList.toggle('open');
      button.setAttribute('aria-expanded', String(isOpen));
    });
  });

  const form = document.querySelector('#ask-form');
  const input = document.querySelector('#role');
  const hint = document.querySelector('#ask-hint');
  form.addEventListener('submit', event => {
    event.preventDefault();
    const need = input.value.trim();
    if (!need) {
      hint.textContent = 'Try “writer”, “designer”, or anything you need.';
      input.focus();
      return;
    }
    hint.textContent = `Jelly’s ready to be your ${need}. Tell it what you’re dreaming up!`;
  });
})();
