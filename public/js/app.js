// Sistem Pakar Penyakit Mangga Harum Manis — Frontend UI Helpers

document.addEventListener('DOMContentLoaded', function () {
    // 1. Responsive Sidebar Toggle
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const hamburger = document.getElementById('sidebarToggle');

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('open');
        if (backdrop) backdrop.classList.remove('open');
    }

    if (hamburger && sidebar && backdrop) {
        hamburger.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('open');
        });
        backdrop.addEventListener('click', closeSidebar);
    }

    // 2. Modal Management
    window.openModal = function (id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = function (id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('open');
            document.body.style.overflow = '';
        }
    };

    // Close modal when clicking overlay or pressing Escape
    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach(function (overlay) {
                overlay.classList.remove('open');
            });
            document.body.style.overflow = '';
        }
    });

    // 3. Global Delete Confirmation Modal
    window.confirmDelete = function (actionUrl, itemLabel) {
        const form = document.getElementById('deleteConfirmForm');
        const msg = document.getElementById('deleteConfirmText');
        if (form && msg) {
            form.setAttribute('action', actionUrl);
            msg.textContent = 'Apakah Anda yakin ingin menghapus ' + itemLabel + '? Tindakan ini tidak dapat dibatalkan.';
            window.openModal('deleteConfirmModal');
        }
    };

    // 4. Toggle Password Visibility
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
});

// 5. Image Zoom Lightbox Helper
window.openImageLightbox = function (src, caption, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    const img = document.getElementById('lightboxImage');
    const cap = document.getElementById('lightboxCaption');
    if (img && cap) {
        img.src = src;
        img.alt = caption || 'Foto Gejala';
        cap.textContent = caption || '';
        window.openModal('imageLightboxModal');
    }
};
