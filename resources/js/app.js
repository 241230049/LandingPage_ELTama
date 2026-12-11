document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initReservationForm();
    initScrollReveal();
});

/**
 * Mengatur buka/tutup menu navigasi pada tampilan mobile.
 */
function initMobileMenu() {
    const toggleButton = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('mobile-menu-icon-open');
    const closeIcon = document.getElementById('mobile-menu-icon-close');

    if (!toggleButton || !mobileMenu) {
        return;
    }

    const setMenuState = (isOpen) => {
        mobileMenu.classList.toggle('hidden', !isOpen);
        toggleButton.setAttribute('aria-expanded', String(isOpen));
        toggleButton.setAttribute(
            'aria-label',
            isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi',
        );

        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', isOpen);
            closeIcon.classList.toggle('hidden', !isOpen);
        }
    };

    toggleButton.addEventListener('click', () => {
        const isCurrentlyOpen = !mobileMenu.classList.contains('hidden');
        setMenuState(!isCurrentlyOpen);
    });

    mobileMenu.querySelectorAll('[data-mobile-link]').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
            setMenuState(false);
        }
    });
}

/**
 * Membentuk pesan WhatsApp otomatis dari form reservasi dan memperbarui pratinjau.
 */
function initReservationForm() {
    const form = document.getElementById('reservation-form');
    if (!form) {
        return;
    }

    const nameInput = document.getElementById('res-name');
    const dateInput = document.getElementById('res-date');
    const timeInput = document.getElementById('res-time');
    const guestsInput = document.getElementById('res-guests');
    const preview = document.getElementById('reservation-preview');
    const whatsappNumber = form.dataset.whatsappNumber || '6281350056164';

    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }

    const buildMessage = () => {
        const name = nameInput?.value.trim() || '[Nama Anda]';
        const rawDate = dateInput?.value || '';
        const formattedDate = rawDate ? formatIndonesianDate(rawDate) : '[Tanggal Kedatangan]';
        const time = timeInput?.value ? `${timeInput.value} WIB` : '[Jam Kedatangan]';
        const guests = guestsInput?.value.trim()
            ? `${guestsInput.value.trim()} orang`
            : '[Jumlah Orang]';

        return [
            'Halo eL Tama, saya ingin melakukan reservasi tempat:',
            `- Nama: ${name}`,
            `- Tanggal: ${formattedDate}`,
            `- Jam: ${time}`,
            `- Jumlah Orang: ${guests}`,
        ].join('\n');
    };

    const updatePreview = () => {
        if (preview) {
            preview.textContent = buildMessage();
        }
    };

    [nameInput, dateInput, timeInput, guestsInput].forEach((input) => {
        if (input) {
            input.addEventListener('input', updatePreview);
            input.addEventListener('change', updatePreview);
        }
    });

    updatePreview();

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const message = buildMessage();
        const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank', 'noopener,noreferrer');
    });
}

function formatIndonesianDate(isoDate) {
    const parts = isoDate.split('-').map(Number);
    if (parts.length !== 3) {
        return isoDate;
    }

    const date = new Date(parts[0], parts[1] - 1, parts[2]);
    return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(date);
}

/**
 * Animasi halus saat section masuk ke area pandang layar.
 */
function initScrollReveal() {
    const elements = document.querySelectorAll('[data-reveal]');
    if (!elements.length) {
        return;
    }

    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
        !('IntersectionObserver' in window)
    ) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('reveal-pending');
                    entry.target.classList.add('reveal-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 },
    );

    elements.forEach((element) => {
        const rect = element.getBoundingClientRect();
        if (rect.top > window.innerHeight * 0.92) {
            element.classList.add('reveal-pending');
            observer.observe(element);
        }
    });
}
