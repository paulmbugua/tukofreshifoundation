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
    }
  };
})(Drupal);
