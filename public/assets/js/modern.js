/* BCPAD — interactions du site vitrine moderne */
(function () {
    'use strict';

    function initHeroSlider(root) {
        var slides = Array.prototype.slice.call(root.querySelectorAll('[data-slide]'));
        if (slides.length === 0) {
            return;
        }

        var dots = Array.prototype.slice.call(root.querySelectorAll('[data-slide-to]'));
        var current = 0;
        var timer = null;
        var delay = 6500;
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        slides.forEach(function (slide, index) {
            if (slide.classList.contains('is-active')) {
                current = index;
            }
        });

        function show(index) {
            var target = (index + slides.length) % slides.length;

            if (target === current) {
                return;
            }

            slides.forEach(function (slide, i) {
                var active = i === target;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });

            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === target);
                dot.setAttribute('aria-selected', i === target ? 'true' : 'false');
            });

            current = target;
        }

        function next() {
            show(current + 1);
        }

        function prev() {
            show(current - 1);
        }

        function stop() {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        function start() {
            stop();

            if (reduceMotion || slides.length < 2) {
                return;
            }

            timer = window.setInterval(next, delay);
        }

        dots.forEach(function (dot, index) {
            dot.setAttribute('role', 'tab');
            dot.setAttribute('aria-selected', index === current ? 'true' : 'false');
            dot.addEventListener('click', function () {
                show(parseInt(dot.getAttribute('data-slide-to'), 10) || 0);
                start();
            });
        });

        var nextButton = root.querySelector('[data-slide-next]');
        var prevButton = root.querySelector('[data-slide-prev]');

        if (nextButton) {
            nextButton.addEventListener('click', function () {
                next();
                start();
            });
        }

        if (prevButton) {
            prevButton.addEventListener('click', function () {
                prev();
                start();
            });
        }

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', function (event) {
            if (!root.contains(event.relatedTarget)) {
                start();
            }
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stop();
            } else {
                start();
            }
        });

        // Navigation tactile
        var touchStartX = null;

        root.addEventListener('touchstart', function (event) {
            touchStartX = event.touches[0].clientX;
        }, { passive: true });

        root.addEventListener('touchend', function (event) {
            if (touchStartX === null) {
                return;
            }

            var delta = event.changedTouches[0].clientX - touchStartX;
            touchStartX = null;

            if (Math.abs(delta) > 45) {
                if (delta < 0) {
                    next();
                } else {
                    prev();
                }
                start();
            }
        }, { passive: true });

        // Navigation clavier lorsque le focus est dans le carrousel
        root.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowRight') {
                next();
                start();
            }

            if (event.key === 'ArrowLeft') {
                prev();
                start();
            }
        });

        start();
    }

    /**
     * Visionneuse de photos partagée (galeries et photo d'article).
     * Chaque élément fournit : src, caption, category.
     */
    function createLightbox(lightbox) {
        var lbImage = lightbox.querySelector('[data-lb-img]');
        var lbCaption = lightbox.querySelector('[data-lb-caption]');
        var lbCategory = lightbox.querySelector('[data-lb-category]');
        var lbCounter = lightbox.querySelector('[data-lb-counter]');
        var lbClose = lightbox.querySelector('[data-lb-close]');
        var lbPrev = lightbox.querySelector('[data-lb-prev]');
        var lbNext = lightbox.querySelector('[data-lb-next]');
        var items = [];
        var index = 0;
        var lastTrigger = null;

        function show(target) {
            if (items.length === 0) {
                return;
            }

            index = (target + items.length) % items.length;
            var item = items[index];

            lbImage.src = item.src;
            lbImage.alt = item.caption || '';
            lbCaption.textContent = item.caption || '';
            lbCategory.textContent = item.category || '';
            lbCounter.textContent = items.length > 1 ? (index + 1) + ' / ' + items.length : '';

            var multiple = items.length > 1;
            lbPrev.hidden = !multiple;
            lbNext.hidden = !multiple;
        }

        function close() {
            lightbox.hidden = true;
            lbImage.src = '';
            document.documentElement.classList.remove('m-lb-open');

            if (lastTrigger) {
                lastTrigger.focus();
            }
        }

        function open(list, startIndex, trigger) {
            items = list;
            lastTrigger = trigger || null;
            lightbox.hidden = false;
            document.documentElement.classList.add('m-lb-open');
            show(startIndex || 0);
            lbClose.focus();
        }

        lbClose.addEventListener('click', close);
        lbPrev.addEventListener('click', function () {
            show(index - 1);
        });
        lbNext.addEventListener('click', function () {
            show(index + 1);
        });

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                close();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (lightbox.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                close();
            } else if (event.key === 'ArrowLeft' && items.length > 1) {
                show(index - 1);
            } else if (event.key === 'ArrowRight' && items.length > 1) {
                show(index + 1);
            }
        });

        return {
            open: open,
            close: close
        };
    }

    function initGallery(root, lightboxController) {
        var items = Array.prototype.slice.call(root.querySelectorAll('[data-gallery-item]'));
        var filters = Array.prototype.slice.call(root.querySelectorAll('[data-gallery-filter]'));
        var moreButton = root.querySelector('[data-gallery-more]');
        var countLabel = root.querySelector('[data-gallery-count]');
        var perPage = parseInt(root.getAttribute('data-per-page') || '12', 10);
        var activeFilter = 'all';
        var visibleLimit = perPage;

        if (items.length === 0) {
            return;
        }

        function matchingItems() {
            return items.filter(function (item) {
                return activeFilter === 'all' || item.getAttribute('data-category') === activeFilter;
            });
        }

        function render() {
            var matches = matchingItems();
            var shown = 0;

            items.forEach(function (item) {
                item.hidden = true;
            });

            matches.forEach(function (item, index) {
                if (index < visibleLimit) {
                    item.hidden = false;
                    shown++;
                }
            });

            if (moreButton) {
                moreButton.hidden = matches.length <= visibleLimit;
            }

            if (countLabel) {
                countLabel.textContent = shown + ' photo' + (shown > 1 ? 's' : '') + ' affichée' + (shown > 1 ? 's' : '') + ' sur ' + matches.length;
            }
        }

        filters.forEach(function (button) {
            button.addEventListener('click', function () {
                activeFilter = button.getAttribute('data-gallery-filter') || 'all';
                visibleLimit = perPage;

                filters.forEach(function (other) {
                    var active = other === button;
                    other.classList.toggle('is-active', active);
                    other.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                render();
            });
        });

        if (moreButton) {
            moreButton.addEventListener('click', function () {
                visibleLimit += perPage;
                render();
            });
        }

        if (lightboxController) {
            items.forEach(function (item) {
                item.addEventListener('click', function () {
                    var visibleItems = items.filter(function (candidate) {
                        return !candidate.hidden;
                    });
                    var list = visibleItems.map(function (candidate) {
                        return {
                            src: candidate.getAttribute('data-src'),
                            caption: candidate.getAttribute('data-caption'),
                            category: candidate.getAttribute('data-category-label')
                        };
                    });

                    lightboxController.open(list, Math.max(0, visibleItems.indexOf(item)), item);
                });
            });
        }

        render();
    }

    function initZoomableImages(lightboxController) {
        var triggers = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-src]'));

        if (!lightboxController || triggers.length === 0) {
            return;
        }

        triggers.forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                lightboxController.open([
                    {
                        src: trigger.getAttribute('data-lightbox-src'),
                        caption: trigger.getAttribute('data-lightbox-caption'),
                        category: trigger.getAttribute('data-lightbox-category')
                    }
                ], 0, trigger);
            });
        });
    }

    function initVideoCards() {
        var facades = Array.prototype.slice.call(document.querySelectorAll('[data-video-embed]'));

        facades.forEach(function (facade) {
            facade.addEventListener('click', function () {
                var embedUrl = facade.getAttribute('data-video-embed');

                if (!embedUrl) {
                    return;
                }

                var iframe = document.createElement('iframe');
                iframe.setAttribute('src', embedUrl + '?autoplay=1&rel=0');
                iframe.setAttribute('title', facade.getAttribute('data-video-title') || 'Vidéo');
                iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
                iframe.setAttribute('allowfullscreen', '');
                iframe.className = 'm-video-card__iframe';
                facade.replaceWith(iframe);
            });
        });
    }

    function initMobileNavDrawer() {
        var toggle = document.querySelector('.slicknav_btn');
        var overlay = document.querySelector('[data-nav-overlay]');
        var closeButton = document.querySelector('[data-nav-close]');

        if (!toggle) {
            return;
        }

        function isOpen() {
            return toggle.classList.contains('slicknav_open');
        }

        function sync() {
            document.body.classList.toggle('m-nav-open', isOpen());
            if (overlay) {
                overlay.setAttribute('aria-hidden', isOpen() ? 'false' : 'true');
            }
        }

        function close() {
            if (isOpen()) {
                toggle.click();
            }
            sync();
        }

        // Le plugin slicknav bascule la classe .slicknav_open sur le bouton au clic.
        toggle.addEventListener('click', function () {
            window.setTimeout(sync, 0);
        });

        if (overlay) {
            overlay.addEventListener('click', close);
        }

        if (closeButton) {
            closeButton.addEventListener('click', close);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && isOpen()) {
                close();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992 && isOpen()) {
                close();
            }
        });

        sync();
    }

    document.addEventListener('DOMContentLoaded', function () {
        initVideoCards();
        initMobileNavDrawer();

        document.querySelectorAll('[data-slider]').forEach(initHeroSlider);

        var lightboxElement = document.querySelector('[data-lightbox]');
        var lightboxController = lightboxElement ? createLightbox(lightboxElement) : null;

        document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
            initGallery(gallery, lightboxController);
        });

        initZoomableImages(lightboxController);
    });
})();
