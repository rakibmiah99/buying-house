(function ($) {
    'use strict';

    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    $(function () {
        var $navbar = $('#bhNavbar');
        var $backToTop = $('#bhBackToTop');

        function handleScrollState() {
            var scrolled = $(window).scrollTop() > 24;
            $navbar.toggleClass('is-scrolled', scrolled);
            $backToTop.css('display', scrolled ? 'inline-flex' : 'none');
        }

        handleScrollState();
        $(window).on('scroll', handleScrollState);

        $backToTop.on('click', function () {
            $('html, body').animate({ scrollTop: 0 }, 400);
        });

        if (prefersReducedMotion) {
            $('[data-bh-animate]').addClass('bh-in-view animate__animated');
            return;
        }

        if (!('IntersectionObserver' in window)) {
            $('[data-bh-animate]').addClass('bh-in-view animate__animated');
            return;
        }

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    var el = entry.target;
                    var animation = el.getAttribute('data-bh-animate') || 'fadeInUp';
                    var delay = el.getAttribute('data-bh-delay');

                    if (delay) {
                        el.style.animationDelay = delay + 'ms';
                    }

                    el.classList.add('bh-in-view', 'animate__animated', 'animate__' + animation);
                    observer.unobserve(el);
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
        );

        document.querySelectorAll('[data-bh-animate]').forEach(function (el) {
            observer.observe(el);
        });
    });

    $(function () {
        document.querySelectorAll('.bh-gallery-modal').forEach(function (modalEl) {
            var carouselEl = modalEl.querySelector('.bh-gallery-carousel');
            var counterEl = modalEl.querySelector('.bh-gallery-counter');

            if (!carouselEl || typeof bootstrap === 'undefined') {
                return;
            }

            var carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, { interval: false, keyboard: true, wrap: true });
            var slides = carouselEl.querySelectorAll('.carousel-item');

            function updateCounter() {
                if (!counterEl) {
                    return;
                }

                var activeIndex = Array.prototype.indexOf.call(slides, carouselEl.querySelector('.carousel-item.active'));
                counterEl.textContent = (activeIndex + 1) + ' / ' + slides.length;
            }

            modalEl.addEventListener('show.bs.modal', function (event) {
                var trigger = event.relatedTarget;
                var slideTo = trigger ? parseInt(trigger.getAttribute('data-bh-slide-to'), 10) : 0;
                carousel.to(slideTo || 0);
                updateCounter();
            });

            carouselEl.addEventListener('slid.bs.carousel', updateCounter);
        });
    });
})(jQuery);
