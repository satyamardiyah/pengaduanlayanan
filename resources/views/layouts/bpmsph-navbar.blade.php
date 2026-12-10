@php
    $navigationItems = $navigationItems ?? [];
    $serviceName = $serviceName ?? null;
    $themeName = $themeName ?? 'home';
@endphp

<header class="bpmsph-site-header bpmsph-site-header--{{ $themeName }}">
    <div class="bpmsph-identity">
        <a class="bpmsph-brand" href="{{ route('home') }}">
            <img src="{{ asset('img/logo-bpmsph.jpeg') }}" alt="Logo BPMSPH">
            <span class="bpmsph-brand-copy">
                <span class="bpmsph-agency-name">Balai Pengujian Mutu dan Sertifikasi Produk Hewan</span>
            </span>
        </a>

        <button class="bpmsph-menu-toggle" type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="bpmsph-primary-navigation">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="bpmsph-navigation" id="bpmsph-primary-navigation" aria-label="Navigasi utama">
        <div class="bpmsph-nav-links">
            @foreach ($navigationItems as $item)
                @if (!empty($item['children']))
                    <div class="bpmsph-nav-dropdown">
                        <button class="bpmsph-nav-dropdown-toggle" type="button"
                                aria-expanded="false" aria-haspopup="true">
                            <i class="{{ $item['icon'] ?? 'bi bi-circle' }}" aria-hidden="true"></i>
                            {{ $item['label'] }}
                            <i class="bi bi-chevron-down bpmsph-nav-dropdown-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="bpmsph-nav-dropdown-menu">
                            @foreach ($item['children'] as $child)
                                <a href="{{ $child['url'] }}">
                                    <i class="{{ $child['icon'] ?? 'bi bi-circle' }}" aria-hidden="true"></i>
                                    {{ $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item['url'] }}"
                       @class([
                           'is-active' => $item['active'] ?? false,
                           'bpmsph-nav-action' => $item['action'] ?? false,
                       ])>
                        <i class="{{ $item['icon'] ?? 'bi bi-circle' }}" aria-hidden="true"></i>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.bpmsph-site-header');
    const toggle = header?.querySelector('.bpmsph-menu-toggle');
    const navigation = header?.querySelector('.bpmsph-navigation');

    if (!toggle || !navigation) {
        return;
    }

    function setMenuOpen(isOpen) {
        header.classList.toggle('is-menu-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        toggle.querySelector('i').className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
    }

    const highlightTimers = new WeakMap();

    function highlightService(target) {
        window.clearTimeout(highlightTimers.get(target));
        target.classList.remove('is-navigation-highlight');
        void target.offsetWidth;
        target.classList.add('is-navigation-highlight');
        target.addEventListener('animationend', function () {
            target.classList.remove('is-navigation-highlight');
        }, { once: true });
        highlightTimers.set(target, window.setTimeout(function () {
            target.classList.remove('is-navigation-highlight');
        }, 2300));
    }

    function scrollToSection(target) {
        const headerOffset = header.getBoundingClientRect().height + 8;
        const destination = Math.max(
            0,
            target.getBoundingClientRect().top + window.scrollY - headerOffset
        );

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            window.scrollTo({ top: destination, left: 0, behavior: 'instant' });
            return;
        }

        const start = window.scrollY;
        const distance = destination - start;
        const duration = 650;
        const startTime = performance.now();

        function animateScroll(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const easedProgress = 1 - Math.pow(1 - progress, 3);
            window.scrollTo({
                top: start + distance * easedProgress,
                left: 0,
                behavior: 'instant',
            });

            if (progress < 1) {
                window.requestAnimationFrame(animateScroll);
            }
        }

        window.requestAnimationFrame(animateScroll);
        window.setTimeout(function () {
            if (Math.abs(window.scrollY - destination) > 2) {
                window.scrollTo({ top: destination, left: 0, behavior: 'instant' });
            }
        }, duration + 100);
    }

    function navigateToSection(url, shouldUpdateHistory) {
        const target = document.querySelector(url.hash);
        if (!target) {
            return false;
        }

        if (shouldUpdateHistory && window.location.hash !== url.hash) {
            window.history.pushState(null, '', url.hash);
        }
        navigation.querySelectorAll('.bpmsph-nav-links a').forEach(function (link) {
    const linkUrl = new URL(link.href, window.location.href);

    const isActive = linkUrl.hash
        ? linkUrl.hash === url.hash
        : !url.hash && linkUrl.pathname === url.pathname;

    link.classList.toggle('is-active', isActive);
});

        scrollToSection(target);

        if (url.hash === '#layanan-pakta' || url.hash === '#layanan-pengaduan') {
            highlightService(target);
        }

        return true;
    }

    toggle.addEventListener('click', function () {
        setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    navigation.addEventListener('click', function (event) {
        const sectionLink = event.target.closest('.bpmsph-nav-links a[href*="#"]');
        if (sectionLink) {
            const url = new URL(sectionLink.href, window.location.href);
            if (url.pathname === window.location.pathname && navigateToSection(url, true)) {
                event.preventDefault();
            }
        }

        const dropdownToggle = event.target.closest('.bpmsph-nav-dropdown-toggle');
        if (dropdownToggle) {
            const dropdown = dropdownToggle.closest('.bpmsph-nav-dropdown');
            const isOpen = dropdown.classList.toggle('is-open');
            dropdownToggle.setAttribute('aria-expanded', String(isOpen));
            return;
        }

        if (event.target.closest('.bpmsph-nav-dropdown-menu a')) {
            navigation.querySelectorAll('.bpmsph-nav-dropdown.is-open').forEach(function (dropdown) {
                dropdown.classList.remove('is-open');
                dropdown.querySelector('.bpmsph-nav-dropdown-toggle').setAttribute('aria-expanded', 'false');
            });
        }
    });

    const initialHash = new URL(window.location.href);
    if (initialHash.hash && initialHash.pathname === window.location.pathname) {
        window.requestAnimationFrame(function () {
            navigateToSection(initialHash, false);
        });
    }

    navigation.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            setMenuOpen(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            navigation.querySelectorAll('.bpmsph-nav-dropdown.is-open').forEach(function (dropdown) {
                dropdown.classList.remove('is-open');
                const dropdownToggle = dropdown.querySelector('.bpmsph-nav-dropdown-toggle');
                dropdownToggle.setAttribute('aria-expanded', 'false');
                dropdownToggle.focus();
            });

            if (toggle.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                toggle.focus();
            }
        }
    });

    window.addEventListener('resize', function () {
        if (window.matchMedia('(min-width: 801px)').matches) {
            setMenuOpen(false);
        }
    });
});
</script>
