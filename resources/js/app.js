import Alpine from 'alpinejs';
import {
    createIcons,
    Activity,
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Award,
    BadgeCheck,
    Building2,
    Calendar,
    CalendarClock,
    Camera,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ClipboardCheck,
    ClipboardList,
    Clock,
    Clock3,
    Compass,
    Copy,
    Download,
    Eye,
    EyeOff,
    FileCheck2,
    FileText,
    FolderDown,
    Image,
    KeyRound,
    Layers,
    LayoutDashboard,
    Lock,
    LogIn,
    LogOut,
    Mail,
    MapPin,
    Maximize2,
    Menu,
    Minus,
    MonitorPlay,
    Newspaper,
    Pause,
    Pencil,
    Phone,
    Play,
    Plus,
    Radio,
    RefreshCw,
    RotateCcw,
    Save,
    Search,
    Settings,
    Share2,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    Tent,
    Trash2,
    Trophy,
    Tv,
    Unlock,
    Upload,
    UserPlus,
    UserRound,
    UserRoundCheck,
    Users,
    X,
    XCircle,
} from 'lucide';

const lt4Icons = {
    Activity,
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Award,
    BadgeCheck,
    Building2,
    Calendar,
    CalendarClock,
    Camera,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ClipboardCheck,
    ClipboardList,
    Clock,
    Clock3,
    Compass,
    Copy,
    Download,
    Eye,
    EyeOff,
    FileCheck2,
    FileText,
    FolderDown,
    Image,
    KeyRound,
    Layers,
    LayoutDashboard,
    Lock,
    LogIn,
    LogOut,
    Mail,
    MapPin,
    Maximize2,
    Menu,
    Minus,
    MonitorPlay,
    Newspaper,
    Pause,
    Pencil,
    Phone,
    Play,
    Plus,
    Radio,
    RefreshCw,
    RotateCcw,
    Save,
    Search,
    Settings,
    Share2,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    Tent,
    Trash2,
    Trophy,
    Tv,
    Unlock,
    Upload,
    UserPlus,
    UserRound,
    UserRoundCheck,
    Users,
    X,
    XCircle,
};

window.Alpine = Alpine;

let swalPromise = null;
const loadSwal = async () => {
    if (!swalPromise) {
        swalPromise = import('sweetalert2').then((mod) => {
            const Swal = mod.default || mod;
            window.Swal = Swal;
            return Swal;
        });
    }
    return swalPromise;
};
window.lt4LoadSwal = loadSwal;

const lt4SwalConfig = {
    toast: false,
    position: 'center',
    backdrop: 'rgba(36, 19, 10, 0.56)',
    showClass: {
        popup: 'lt4-swal-in',
    },
    customClass: {
        popup: 'lt4-swal-popup',
        title: 'lt4-swal-title',
        htmlContainer: 'lt4-swal-html',
        actions: 'lt4-swal-actions',
        confirmButton: 'lt4-swal-confirm',
        cancelButton: 'lt4-swal-cancel',
        closeButton: 'lt4-swal-close',
    },
    buttonsStyling: false,
};

const mergeSwalCustomClass = (opts = {}) => {
    const custom = opts.customClass || {};
    const isDanger = opts.danger === true || custom.confirmButton === 'danger';
    return {
        popup: ['lt4-swal-popup', custom.popup].filter(Boolean).join(' '),
        title: ['lt4-swal-title', custom.title].filter(Boolean).join(' '),
        htmlContainer: ['lt4-swal-html', custom.htmlContainer].filter(Boolean).join(' '),
        actions: ['lt4-swal-actions', custom.actions].filter(Boolean).join(' '),
        confirmButton: [
            isDanger ? 'lt4-swal-danger' : 'lt4-swal-confirm',
            custom.confirmButton && custom.confirmButton !== 'danger' ? custom.confirmButton : '',
        ].filter(Boolean).join(' '),
        cancelButton: ['lt4-swal-cancel', custom.cancelButton].filter(Boolean).join(' '),
        closeButton: ['lt4-swal-close', custom.closeButton].filter(Boolean).join(' '),
    };
};

window.Lt4Swal = {
    fire: async (options = {}, ...rest) => {
        const Swal = await loadSwal();
        if (typeof options === 'string') {
            return Swal.fire({
                ...lt4SwalConfig,
                title: options,
                text: rest[0] || undefined,
                icon: rest[1] || undefined,
            });
        }
        const { danger, ...swalOpts } = options;
        return Swal.fire({
            ...lt4SwalConfig,
            ...swalOpts,
            toast: false,
            position: 'center',
            customClass: mergeSwalCustomClass({ ...swalOpts, danger }),
        });
    },
    success: (message, title = 'Berhasil') => window.Lt4Swal.fire({
        icon: 'success',
        title,
        text: message,
        confirmButtonText: 'Selesai',
        timer: 3800,
        timerProgressBar: true,
    }),
    error: (message, title = 'Perhatian') => window.Lt4Swal.fire({
        icon: 'error',
        title,
        text: message,
        confirmButtonText: 'Tutup',
    }),
    warning: (message, title = 'Informasi') => window.Lt4Swal.fire({
        icon: 'warning',
        title,
        text: message,
        confirmButtonText: 'Mengerti',
    }),
    info: (message, title = 'Informasi') => window.Lt4Swal.fire({
        icon: 'info',
        title,
        text: message,
        confirmButtonText: 'Mengerti',
    }),
    confirm: async ({
        title = 'Konfirmasi Tindakan',
        text = 'Pastikan data sudah benar sebelum melanjutkan.',
        confirmText = 'Ya, Lanjutkan',
        cancelText = 'Batal',
        icon = 'question',
        danger = false,
    } = {}) => {
        const res = await window.Lt4Swal.fire({
            icon,
            title,
            text,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            reverseButtons: true,
            danger,
            focusCancel: danger,
        });
        return Boolean(res?.isConfirmed);
    },
};

// Seluruh panggilan legacy Lt4Toast diarahkan ke modal terpusat di tengah layar
window.Lt4Toast = {
    fire: async (options = {}, ...rest) => {
        if (typeof options === 'string') {
            return window.Lt4Swal.info(options);
        }
        const icon = options.icon || 'info';
        const message = options.text || options.title || '';
        const customTitle = options.text ? options.title : undefined;
        if (icon === 'success') {
            return window.Lt4Swal.success(message, customTitle || 'Berhasil');
        }
        if (icon === 'error') {
            return window.Lt4Swal.error(message, customTitle || 'Perhatian');
        }
        if (icon === 'warning') {
            return window.Lt4Swal.warning(message, customTitle || 'Informasi');
        }
        return window.Lt4Swal.info(message, customTitle || 'Informasi');
    },
};

window.lt4ConfirmSubmit = (formOrEvent, options = {}) => {
    const form = formOrEvent instanceof HTMLFormElement
        ? formOrEvent
        : formOrEvent?.target?.closest?.('form') || formOrEvent?.currentTarget?.closest?.('form');

    if (!form) return;

    window.Lt4Swal.confirm({
        title: options.title || 'Konfirmasi Tindakan',
        text: options.text || 'Pastikan data sudah benar sebelum melanjutkan.',
        icon: options.icon || 'question',
        confirmText: options.confirmText || 'Ya, Lanjutkan',
        cancelText: options.cancelText || 'Batal',
        danger: Boolean(options.danger),
    }).then((confirmed) => {
        if (confirmed) {
            form.submit();
        }
    });
};

window.lt4RejectPrompt = (formOrEvent, noteFieldName = 'note', options = {}) => {
    const form = formOrEvent instanceof HTMLFormElement
        ? formOrEvent
        : formOrEvent?.target?.closest?.('form') || formOrEvent?.currentTarget?.closest?.('form');

    if (!form) return;

    window.Lt4Swal.fire({
        title: options.title || 'Catat Alasan Penolakan',
        text: options.text || 'Tuliskan catatan perbaikan agar operator dapat langsung menindaklanjuti.',
        icon: 'warning',
        input: 'textarea',
        inputPlaceholder: options.placeholder || 'Mis. Tanggal lahir belum sesuai atau foto dokumen kurang jelas...',
        showCancelButton: true,
        confirmButtonText: options.confirmText || 'Tolak & Simpan Catatan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        inputValidator: (value) => {
            if (!value || !value.trim()) {
                return 'Catatan penolakan wajib diisi.';
            }
            return null;
        },
    }).then((result) => {
        if (result.isConfirmed) {
            const noteInput = form.querySelector(`[name="${noteFieldName}"]`);
            if (noteInput) {
                noteInput.value = result.value.trim();
            }
            form.submit();
        }
    });
};

window.lt4CompressFileInput = async (inputEl, maxDim = 1280, quality = 0.72) => {
    const file = inputEl?.files?.[0];
    if (!file) return null;

    const statusEl = inputEl.closest('form')?.querySelector('[data-upload-status]');
    const formatSize = (bytes) => bytes >= 1048576 ? (bytes / 1048576).toFixed(2) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';

    if (file.type === 'application/pdf') {
        if (file.size > 3145728) {
            window.Lt4Toast?.fire({ icon: 'error', title: 'Ukuran PDF maksimal 3 MB (' + formatSize(file.size) + ')' });
            inputEl.value = '';
            if (statusEl) statusEl.textContent = '';
            return null;
        }
        if (statusEl) statusEl.textContent = 'PDF siap unggah (' + formatSize(file.size) + ')';
        return { originalSize: file.size, finalSize: file.size, compressed: false, formatSize };
    }

    if (!file.type.startsWith('image/')) {
        window.Lt4Toast?.fire({ icon: 'error', title: 'Format file wajib PDF, JPG, PNG, atau WebP.' });
        inputEl.value = '';
        return null;
    }

    if (file.size <= 184320) {
        if (statusEl) statusEl.textContent = 'Gambar siap unggah (' + formatSize(file.size) + ')';
        return { originalSize: file.size, finalSize: file.size, compressed: false, formatSize };
    }

    try {
        const bitmap = await createImageBitmap(file);
        const scale = Math.min(1, maxDim / Math.max(bitmap.width, bitmap.height));
        const width = Math.max(1, Math.round(bitmap.width * scale));
        const height = Math.max(1, Math.round(bitmap.height * scale));

        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(bitmap, 0, 0, width, height);

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality));
        if (blob && blob.size < file.size) {
            const baseName = file.name.replace(/\.[^.]+$/, '');
            const compressed = new File([blob], baseName + '.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(compressed);
            inputEl.files = dt.files;

            if (statusEl) {
                statusEl.textContent = 'Terkompres: ' + formatSize(file.size) + ' → ' + formatSize(compressed.size);
            }
            return { originalSize: file.size, finalSize: compressed.size, compressed: true, formatSize };
        }
        if (statusEl) {
            statusEl.textContent = 'Gambar siap (' + formatSize(file.size) + ')';
        }
        return { originalSize: file.size, finalSize: file.size, compressed: false, formatSize };
    } catch (e) {
        if (file.size > 3145728) {
            window.Lt4Toast?.fire({ icon: 'error', title: 'Ukuran file maksimal 3 MB.' });
            inputEl.value = '';
            return null;
        }
        return { originalSize: file.size, finalSize: file.size, compressed: false, formatSize };
    }
};

window.refreshLucide = () => {
    createIcons({ icons: lt4Icons });
};

document.addEventListener('DOMContentLoaded', () => {
    window.refreshLucide();

    const revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length > 0) {
        const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        } else {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });
            revealEls.forEach((el) => revealObserver.observe(el));
        }
    }

    const flashEl = document.getElementById('lt4-flash-data');
    if (flashEl) {
        try {
            const flash = JSON.parse(flashEl.textContent || '{}');
            if (flash.success) {
                window.Lt4Swal.success(flash.success, flash.title || 'Berhasil');
            } else if (flash.error) {
                window.Lt4Swal.error(flash.error, 'Perhatian');
            }
        } catch (e) {}
    }

    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
});

Alpine.start();
