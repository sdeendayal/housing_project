<div id="ppLoading" class="pp-loading notranslate" translate="no" role="dialog" aria-modal="true" aria-labelledby="ppLoadingTitle" aria-describedby="ppLoadingSubtitle">
    <div class="pp-loading-grid" aria-hidden="true"></div>
    <div class="pp-loading-orb pp-loading-orb--1" aria-hidden="true"></div>
    <div class="pp-loading-orb pp-loading-orb--2" aria-hidden="true"></div>

    <div class="pp-loading-card">
        <div class="pp-loading-orbit" aria-hidden="true">
            <div class="pp-loading-ring pp-loading-ring--outer"></div>
            <div class="pp-loading-ring pp-loading-ring--mid"></div>
            <div class="pp-loading-ring pp-loading-ring--glow"></div>
            <div class="pp-loading-emblem">
                <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana">
            </div>
        </div>

        <div class="pp-loading-badge">
            <span class="pp-loading-live-dot"></span>
            <span>Housing For All &bull; Haryana</span>
        </div>

        <h5 id="ppLoadingTitle" class="pp-loading-title">Processing Request</h5>
        <p id="ppLoadingSubtitle" class="pp-loading-subtitle">Securing your request, please wait a moment...</p>

        <div class="pp-loading-track" aria-hidden="true">
            <div class="pp-loading-bar"></div>
        </div>

        <div class="pp-loading-foot">
            <span>Please do not refresh or close</span>
            <span class="pp-loading-dots" aria-hidden="true"><span></span><span></span><span></span></span>
        </div>
    </div>
</div>

<script>
function ppInferLoaderMeta(form) {
    if (!form) {
        return {
            title: 'Processing Request',
            subtitle: 'Securing your request, please wait a moment...'
        };
    }

    const customTitle = form.getAttribute('data-pp-loading-title');
    const customSub = form.getAttribute('data-pp-loading-sub');
    if (customTitle || customSub) {
        return {
            title: customTitle || 'Processing Request',
            subtitle: customSub || 'Please wait while we process your request...'
        };
    }

    const id = (form.id || '').toLowerCase();
    const action = (form.getAttribute('action') || '').toLowerCase();

    if (id.includes('sendotp') || action.includes('send-otp')) {
        return {
            title: 'Sending Verification OTP',
            subtitle: 'Authenticating credentials & dispatching secure OTP...'
        };
    }
    if (id.includes('verifyotp') || action.includes('login/verify')) {
        return {
            title: 'Verifying Security Code',
            subtitle: 'Validating OTP & establishing your secure session...'
        };
    }
    if (action.includes('resend-otp')) {
        return {
            title: 'Resending Verification OTP',
            subtitle: 'Generating a fresh one-time password for your mobile...'
        };
    }
    if (id.includes('dtp') || action.includes('dtp')) {
        return {
            title: 'Authenticating DTP Account',
            subtitle: 'Verifying credentials & loading district workspace...'
        };
    }
    if (id.includes('verification') || action.includes('verify-save')) {
        return {
            title: 'Submitting Site Verification',
            subtitle: 'Uploading inspection photos, GPS & remarks securely...'
        };
    }
    if (action.includes('schedule-save')) {
        return {
            title: 'Saving Visit Schedule',
            subtitle: 'Locking inspection slots & notifying the applicant...'
        };
    }
    if (id.includes('decide') || action.includes('decide')) {
        return {
            title: 'Recording Officer Decision',
            subtitle: 'Updating physical possession workflow status...'
        };
    }

    return {
        title: 'Processing Request',
        subtitle: 'Housing For All • Physical Possession Portal...'
    };
}

function ppSetLoaderText(title, subtitle) {
    const titleEl = document.getElementById('ppLoadingTitle');
    const subEl = document.getElementById('ppLoadingSubtitle');
    if (titleEl && title) titleEl.textContent = title;
    if (subEl && subtitle) subEl.textContent = subtitle;
}

function ppShowLoader(title, subtitle) {
    if (title || subtitle) {
        ppSetLoaderText(title, subtitle);
    }
    document.getElementById('ppLoading')?.classList.add('show');
}

function ppHideLoader() {
    document.getElementById('ppLoading')?.classList.remove('show');
}

function ppRestoreFormButtons(form) {
    if (!form) return;
    form.querySelectorAll('button[type="submit"], input[type="submit"], .btn-submit').forEach(function(button) {
        if (button.dataset.ppLocked === '1') {
            button.removeAttribute('disabled');
            button.disabled = false;
            button.classList.remove('disabled');
            if (button.tagName.toLowerCase() === 'button' && button.dataset.ppOriginalHtml !== undefined) {
                button.innerHTML = button.dataset.ppOriginalHtml;
            } else if (button.tagName.toLowerCase() === 'input' && button.dataset.ppOriginalValue !== undefined) {
                button.value = button.dataset.ppOriginalValue;
            }
            delete button.dataset.ppLocked;
        }
    });
}

// SweetAlert - always hide loader & restore buttons, sirf OK button se band hoga
function ppSwal(options) {
    ppHideLoader();
    document.querySelectorAll('form').forEach(ppRestoreFormButtons);

    if (typeof Swal === 'undefined') {
        const opts = options || {};
        const msg = [opts.title, opts.text].filter(Boolean).join('\n');
        window.alert(msg || 'Please check and try again.');
        return Promise.resolve({ isConfirmed: true });
    }

    return Swal.fire(Object.assign({
        confirmButtonText: 'OK',
        confirmButtonColor: '#1e40af',
        showConfirmButton: true,
        allowOutsideClick: false,
        allowEscapeKey: false,
        timer: undefined,
        timerProgressBar: false,
    }, options || {}));
}

function ppToggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-bs-theme') || 'light';
    const next = current === 'light' ? 'dark' : 'light';
    html.setAttribute('data-bs-theme', next);
    localStorage.setItem('pp-theme', next);
}

(function() {
    const saved = localStorage.getItem('pp-theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', saved);
})();

// Listen to all form submissions to disable buttons and show full-page loader
document.querySelectorAll('form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        // Prevent spinner if form validation fails (for standard HTML5 validation)
        if (form.checkValidity && !form.checkValidity()) {
            return;
        }

        // Pre-populate contextual loader message before page-specific submit handlers run
        const meta = ppInferLoaderMeta(form);
        ppSetLoaderText(meta.title, meta.subtitle);

        // Defer locking & showing overlay until all synchronous submit listeners finish
        // so validation errors calling e.preventDefault() never leave buttons/loader stuck.
        Promise.resolve().then(function() {
            if (e.defaultPrevented) {
                return;
            }

            const submitButtons = form.querySelectorAll('button[type="submit"], input[type="submit"], .btn-submit');
            submitButtons.forEach(function(button) {
                if (button.hasAttribute('disabled') || button.classList.contains('disabled')) {
                    return;
                }

                button.dataset.ppLocked = '1';
                button.setAttribute('disabled', 'true');
                button.classList.add('disabled');

                if (button.tagName.toLowerCase() === 'button') {
                    button.dataset.ppOriginalHtml = button.innerHTML;
                    button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> ' + button.dataset.ppOriginalHtml;
                } else if (button.tagName.toLowerCase() === 'input') {
                    button.dataset.ppOriginalValue = button.value;
                    button.value = 'Please wait...';
                }
            });

            if (form.hasAttribute('data-pp-loading')) {
                ppShowLoader(meta.title, meta.subtitle);
            }
        });
    });
});

// Clear loader & button locks when navigating back via browser bfcache
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        ppHideLoader();
        document.querySelectorAll('form').forEach(ppRestoreFormButtons);
    }
});

@if(session('success'))
    ppSwal({ icon: 'success', title: 'Success', text: @json(session('success')) });
@elseif(session('warning'))
    ppSwal({ icon: 'warning', title: 'Warning', text: @json(session('warning')) });
@elseif(session('error'))
    ppSwal({ icon: 'error', title: 'Error', text: @json(session('error')) });
@elseif(session('info'))
    ppSwal({ icon: 'info', title: 'Information', text: @json(session('info')) });
@elseif($errors->any())
    ppSwal({ icon: 'warning', title: 'Validation Error', text: @json($errors->first()) });
@endif

document.querySelectorAll('.pp-counter').forEach(function(el) {
    const target = parseInt(el.getAttribute('data-target') || el.textContent);
    let current = 0;
    const step = Math.max(1, Math.ceil(target / 40));
    const timer = setInterval(function() {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = current.toLocaleString('en-IN');
    }, 30);
});

function ppToggleSidebar() {
    document.getElementById('ppSidebar')?.classList.toggle('show');
    document.getElementById('ppSidebarOverlay')?.classList.toggle('show');
}

document.querySelectorAll('.pp-sidebar-link, .pp-sidebar-logout').forEach(function(link) {
    link.addEventListener('click', function() {
        if (window.innerWidth < 992) {
            document.getElementById('ppSidebar')?.classList.remove('show');
            document.getElementById('ppSidebarOverlay')?.classList.remove('show');
        }
    });
});

function ppInitUploadZone(zoneId, inputId, previewId) {
    const zone = document.getElementById(zoneId);
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    if (!zone || !input) return;

    zone.addEventListener('click', () => input.click());
    zone.addEventListener('dragover', (e) => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', (e) => {
        e.preventDefault();
        zone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            ppShowPreview(input, preview);
        }
    });
    input.addEventListener('change', () => ppShowPreview(input, preview));
}

function ppShowPreview(input, previewEl) {
    if (!previewEl || !input.files.length) return;
    const file = input.files[0];
    previewEl.innerHTML = '<div class="alert alert-info py-1 px-2 mb-0 small"><i class="bi bi-file-earmark-check me-1"></i>' + file.name + '</div>';
}
</script>
