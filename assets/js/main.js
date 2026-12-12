/* Poczuj się lekko – front-end (vanilla JS, no dependencies) */
(function () {
	'use strict';

	// Header shadow after scrolling.
	var header = document.querySelector('.site-header');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	// Reveal-on-scroll (content stays visible without JS / with reduced motion).
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var revealEls = document.querySelectorAll('.reveal');
	if (!reduce && 'IntersectionObserver' in window && revealEls.length) {
		document.documentElement.classList.add('has-reveal');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					en.target.classList.add('is-in');
					io.unobserve(en.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		revealEls.forEach(function (el, i) {
			var sib = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
			el.style.setProperty('--d', (Math.min(sib, 4) * 80) + 'ms');
			io.observe(el);
		});
	}

	// Mobile navigation.
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		var header = document.querySelector('.site-header');
		var setNavTop = function () {
			if (header) {
				document.documentElement.style.setProperty('--nav-top', Math.max(0, Math.round(header.getBoundingClientRect().bottom)) + 'px');
			}
		};
		window.addEventListener('resize', setNavTop);
		window.addEventListener('scroll', function () { if (!nav.classList.contains('open')) { setNavTop(); } }, { passive: true });
		window.addEventListener('resize', function () {
			if (window.innerWidth > 960 && nav.classList.contains('open')) {
				nav.classList.remove('open');
				document.body.classList.remove('nav-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
		toggle.addEventListener('click', function () {
			setNavTop();
			var open = nav.classList.toggle('open');
			document.body.classList.toggle('nav-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'Zamknij menu' : 'Otwórz menu');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				nav.classList.remove('open');
				document.body.classList.remove('nav-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('open')) {
				nav.classList.remove('open');
				document.body.classList.remove('nav-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	}

	// Quantity steppers.
	document.querySelectorAll('[data-qty]').forEach(function (box) {
		var input = box.querySelector('input');
		box.addEventListener('click', function (e) {
			var btn = e.target.closest('button[data-step]');
			if (!btn) { return; }
			var min = parseInt(input.min || '1', 10);
			var max = parseInt(input.max || '99', 10);
			var v = (parseInt(input.value, 10) || min) + parseInt(btn.getAttribute('data-step'), 10);
			input.value = Math.min(max, Math.max(min, v));
		});
	});

	// Carousel dots (scroll-snap track).
	document.querySelectorAll('[data-carousel]').forEach(function (c) {
		var track = c.querySelector('.carousel-track');
		var dots = c.querySelector('.carousel-dots');
		if (!track || !dots) { return; }
		function pages() { return Math.max(1, Math.ceil((track.scrollWidth - 2) / track.clientWidth)); }
		function build() {
			var n = pages();
			dots.innerHTML = '';
			if (n < 2) { return; }
			for (var i = 0; i < n; i++) {
				var b = document.createElement('button');
				b.type = 'button';
				b.setAttribute('aria-label', 'Strona ' + (i + 1));
				(function (idx) {
					b.addEventListener('click', function () {
						track.scrollTo({ left: idx * track.clientWidth, behavior: 'smooth' });
					});
				})(i);
				dots.appendChild(b);
			}
			sync();
		}
		function sync() {
			var idx = Math.round(track.scrollLeft / track.clientWidth);
			if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 4) { idx = dots.children.length - 1; }
			Array.prototype.forEach.call(dots.children, function (d, i) { d.classList.toggle('active', i === idx); });
		}
		track.addEventListener('scroll', function () { window.requestAnimationFrame(sync); }, { passive: true });
		window.addEventListener('resize', build);
		build();
	});

	// Contact form: client-side check of required fields & consent (server validates too).
	document.querySelectorAll('.psl-form').forEach(function (form) {
		form.addEventListener('submit', function (e) {
			var bad = null;
			form.querySelectorAll('[required]').forEach(function (el) {
				var ok = el.type === 'checkbox' ? el.checked : el.value.trim() !== '' && (el.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim()));
				el.setAttribute('aria-invalid', ok ? 'false' : 'true');
				el.style.borderColor = ok ? '' : '#E8761E';
				if (!ok && !bad) { bad = el; }
			});
			var note = form.querySelector('.form-notice--client');
			if (bad) {
				e.preventDefault();
				if (!note) {
					note = document.createElement('div');
					note.className = 'form-notice form-notice--err form-notice--client';
					note.setAttribute('role', 'alert');
					form.appendChild(note);
				}
				note.textContent = bad.type === 'checkbox'
					? 'Aby wysłać wiadomość, zaznacz zgodę na przetwarzanie danych osobowych.'
					: 'Uzupełnij poprawnie wszystkie wymagane pola.';
				bad.focus();
			} else if (note) {
				note.remove();
			}
		});
	});

	// Offer tile with options: update price and buy link.
	document.querySelectorAll('[data-offer-options]').forEach(function (card) {
		var price = card.querySelector('[data-offer-price]');
		var buy = card.querySelector('[data-offer-buy]');
		card.addEventListener('change', function (e) {
			var r = e.target;
			if (r && r.type === 'radio' && r.checked) {
				if (price) { price.textContent = r.getAttribute('data-price'); }
				if (buy) { buy.setAttribute('href', r.getAttribute('data-url')); }
			}
		});
	});
})();
