(function (Drupal) {
  Drupal.behaviors.tukoNavigation = {
    attach: function (context) {
      once('tuko-navigation', '.tf-menu-toggle', context).forEach(function (button) {
        button.addEventListener('click', function () {
          var navigation = document.getElementById(button.getAttribute('aria-controls'));
          var expanded = button.getAttribute('aria-expanded') === 'true';
          button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
          navigation.classList.toggle('is-open', !expanded);
        });
      });
      once('tuko-programme-filters', '.tf-filter', context).forEach(function (button) {
        button.addEventListener('click', function () {
          var filter = button.getAttribute('data-filter');
          document.querySelectorAll('.tf-filter').forEach(function (item) {
            var active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
          document.querySelectorAll('.tf-programme-list-card').forEach(function (card) {
            card.classList.toggle('is-hidden', filter !== 'all' && card.getAttribute('data-category') !== filter);
          });
        });
      });
    }
  };
})(Drupal);
