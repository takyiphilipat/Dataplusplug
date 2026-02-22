(function () {
  'use strict';

  // Animate On Scroll
  AOS.init({
    duration: 800,
    easing: 'slide',
    once: true
  });

  // Preloader
  var preloader = function () {
    var loader = document.querySelector('.loader');
    var overlay = document.getElementById('overlayer');

    function fadeOut(el) {
      el.style.opacity = 1;
      (function fade() {
        if ((el.style.opacity -= 0.1) < 0) {
          el.style.display = "none";
        } else {
          requestAnimationFrame(fade);
        }
      })();
    }

    setTimeout(function () {
      fadeOut(loader);
      fadeOut(overlay);
    }, 200);
  };
  preloader();

  // Sliders
  var tinySlider = function () {
    if (document.querySelector('.hero-slide')) {
      tns({
        container: '.hero-slide',
        mode: 'carousel',
        speed: 700,
        autoplay: true,
        controls: false,
        nav: false,
        autoplayButtonOutput: false,
        // remove or ensure #hero-nav exists
        // controlsContainer: '#hero-nav',
      });
    }

    if (document.querySelector('.img-property-slide')) {
      tns({
        container: '.img-property-slide',
        mode: 'carousel',
        speed: 700,
        items: 1,
        gutter: 30,
        autoplay: true,
        controls: false,
        nav: true,
        autoplayButtonOutput: false
      });
    }

    if (document.querySelector('.property-slider')) {
      tns({
        container: '.property-slider',
        mode: 'carousel',
        speed: 700,
        gutter: 30,
        items: 3,
        autoplay: true,
        autoplayButtonOutput: false,
        controlsContainer: '#property-nav',
        responsive: {
          0: { items: 1 },
          700: { items: 2 },
          900: { items: 3 }
        }
      });
    }

    if (document.querySelector('.testimonial-slider')) {
      tns({
        container: '.testimonial-slider',
        mode: 'carousel',
        speed: 700,
        items: 3,
        gutter: 50,
        autoplay: true,
        autoplayButtonOutput: false,
        controlsContainer: '#testimonial-nav',
        responsive: {
          0: { items: 1 },
          700: { items: 2 },
          900: { items: 3 }
        }
      });
    }
  };
  tinySlider();

  // Global modal functions
  window.openTermsModal = function () {
    var terms = document.getElementById('termsModal');
    if (terms) {
      terms.classList.remove('hidden');
      terms.showModal();
    }
  };

  window.openAgentModal = function () {
    var agent = document.getElementById('agentModal');
    if (agent) {
      agent.classList.remove('hidden');
      agent.showModal();
    }
  };


    window.openServiceModal = function () {
    var agent = document.getElementById('serviceModal');
    if (agent) {
      agent.classList.remove('hidden');
      agent.showModal();
    }
  };


  window.openAboutModal = function () {
    var agent = document.getElementById('aboutModal');
    if (agent) {
      agent.classList.remove('hidden');
      agent.showModal();
    }
  };



 window.openPrivacyModal = function () {
    var agent = document.getElementById('privacyModal');
    if (agent) {
      agent.classList.remove('hidden');
      agent.showModal();
    }
  };




  // Backdrop click closes + hide with CSS
  document.querySelectorAll('#agentModal, #termsModal, #serviceModal, #aboutModal, #privacyModal').forEach(function (dialog) {
    dialog.addEventListener('click', function (e) {
      var rect = dialog.getBoundingClientRect();
      var clickedOutside = (
        e.clientX < rect.left || e.clientX > rect.right ||
        e.clientY < rect.top || e.clientY > rect.bottom
      );
      if (clickedOutside) dialog.close();
    });

    dialog.addEventListener('close', function () {
      dialog.classList.add('hidden');
    });
  });

})();
