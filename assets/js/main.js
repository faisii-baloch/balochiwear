$(function () {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
      }
    });
  }, { threshold: 0.15 });

  $('.reveal').each(function () {
    observer.observe(this);
  });

  $('.navbar-nav .nav-link').on('click', function () {
    $('.navbar-collapse').collapse('hide');
  });

  $('.counter-value').each(function () {
    const $el = $(this);
    const target = parseInt($el.data('target'), 10) || 0;
    const suffix = $el.data('suffix') || '';
    let current = 0;
    const step = Math.max(1, Math.ceil(target / 60));

    const timer = setInterval(function () {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      $el.text(current.toLocaleString() + suffix);
    }, 24);
  });
});
