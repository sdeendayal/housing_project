@extends('physical-possession.layouts.auth-login', ['loginType' => 'officer'])

@section('title', 'Department Officer Login')

@section('authHeading', 'Department Officer Login')
@section('authSubheading', 'Department officers only — mobile & captcha to receive OTP')

@section('loginForm')
<form method="POST" action="{{ route('pp.department.login.send-otp') }}" id="ppDepartmentSendOtpForm" data-pp-loading>
    @csrf

    <div class="field">
        <label class="form-label pp-auth-label" for="ppDepartmentMobileInput">Mobile number <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">+91</span>
            <input type="text" name="mobile" id="ppDepartmentMobileInput" class="form-control @error('mobile') is-invalid @enderror"
                   value="{{ old('mobile') }}" placeholder="Enter 10-digit mobile" maxlength="10"
                   inputmode="numeric" autocomplete="tel">
        </div>
        @error('mobile')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label class="form-label pp-auth-label" for="ppDepartmentCaptchaInput">Captcha <span class="text-danger">*</span></label>
        <div class="pp-captcha-row">
            <div class="pp-captcha-box" id="ppDepartmentCaptchaText">{{ $captcha }}</div>
            <button type="button" class="btn pp-captcha-refresh" onclick="ppRefreshDepartmentCaptcha(this)" title="Refresh captcha">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>
        <input type="text" name="captcha" id="ppDepartmentCaptchaInput" class="form-control @error('captcha') is-invalid @enderror"
               placeholder="Enter captcha code" autocomplete="off">
        @error('captcha')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="pp-auth-btn pp-auth-btn--officer" id="ppDepartmentSendOtpBtn">
        <i class="bi bi-send me-1"></i> Send OTP
    </button>
</form>
@endsection

@push('scripts')
<script>
function ppRefreshDepartmentCaptcha(btn) {
    if (btn) btn.disabled = true;
    fetch('{{ url('/refresh-captcha') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
        },
    })
    .then(async r => {
        if (!r.ok) {
            throw new Error(r.status === 419 ? 'Session expired. Please refresh the page.' : 'Unable to refresh captcha.');
        }
        return r.json();
    })
    .then(data => {
        document.getElementById('ppDepartmentCaptchaText').textContent = data.captcha;
        document.getElementById('ppDepartmentCaptchaInput').value = '';
        if (btn) btn.disabled = false;
    })
    .catch((err) => {
        if (btn) btn.disabled = false;
        ppSwal({
            icon: 'warning',
            title: 'Captcha Refresh Failed',
            text: err && err.message ? err.message : 'Unable to refresh captcha. Please try again.',
        });
    });
}

(function () {
    const mobileInput = document.getElementById('ppDepartmentMobileInput');
    const captchaInput = document.getElementById('ppDepartmentCaptchaInput');
    const form = document.getElementById('ppDepartmentSendOtpForm');
    const sendBtn = document.getElementById('ppDepartmentSendOtpBtn');
    let isSubmitting = false;

    function sanitizeMobile(value) {
        let digits = String(value || '').replace(/\D/g, '');
        if (digits.length > 10) {
            digits = digits.slice(-10);
        }
        return digits;
    }

    function resetSubmitState() {
        isSubmitting = false;
        ppHideLoader();
        ppRestoreFormButtons(form);
        if (sendBtn) {
            sendBtn.disabled = false;
            sendBtn.classList.remove('disabled');
        }
    }

    if (mobileInput) {
        mobileInput.addEventListener('input', function () {
            this.value = sanitizeMobile(this.value);
        });
        mobileInput.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text');
            this.value = sanitizeMobile(pasted);
        });
    }

    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        if (isSubmitting) return;

        const mobile = sanitizeMobile(mobileInput ? mobileInput.value : '');
        const captcha = captchaInput ? captchaInput.value.trim() : '';

        if (mobileInput) {
            mobileInput.value = mobile;
        }

        if (!mobile) {
            ppSwal({ icon: 'warning', title: 'Mobile Required', text: 'Please enter your 10-digit mobile number.' });
            mobileInput && mobileInput.focus();
            return;
        }

        if (mobile.length !== 10 || !/^[6-9]\d{9}$/.test(mobile)) {
            ppSwal({ icon: 'warning', title: 'Invalid Mobile', text: 'Enter a valid 10-digit Indian mobile number starting with 6–9.' });
            mobileInput && mobileInput.focus();
            return;
        }

        if (!captcha) {
            ppSwal({ icon: 'warning', title: 'Captcha Required', text: 'Please enter the captcha code.' });
            captchaInput && captchaInput.focus();
            return;
        }

        isSubmitting = true;
        if (sendBtn) {
            sendBtn.disabled = true;
            sendBtn.classList.add('disabled');
        }
        ppShowLoader('Sending Verification OTP', 'Authenticating credentials & dispatching secure OTP...');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            let data = null;
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                data = await response.json();
            }

            if (response.ok && data && data.success && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            resetSubmitState();

            if (response.status === 419) {
                ppSwal({
                    icon: 'warning',
                    title: 'Session Expired',
                    text: 'Your session expired. Click OK to refresh the page and try again.',
                }).then(() => window.location.reload());
                return;
            }

            if (response.status === 429) {
                const msg = (data && data.message && data.message !== 'Too Many Attempts.')
                    ? data.message
                    : 'Too many OTP requests. Please wait a minute before trying again.';
                ppSwal({
                    icon: 'warning',
                    title: 'Please Wait',
                    text: msg,
                });
                return;
            }

            if (response.status === 422 && data && data.errors) {
                const firstKey = Object.keys(data.errors)[0];
                const firstError = firstKey && Array.isArray(data.errors[firstKey]) ? data.errors[firstKey][0] : (data.message || 'Please check your input.');
                ppSwal({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: firstError,
                }).then(() => {
                    if (firstKey === 'captcha' && captchaInput) captchaInput.focus();
                    if (firstKey === 'mobile' && mobileInput) mobileInput.focus();
                });
                return;
            }

            const iconType = (data && data.type === 'warning') ? 'warning' : 'error';
            const title = iconType === 'warning' ? 'Warning' : 'Unable to Send OTP';
            const message = (data && data.message)
                ? data.message
                : 'Something went wrong while sending OTP. Please try again.';

            ppSwal({
                icon: iconType,
                title: title,
                text: message,
            }).then(() => {
                if (data && data.field === 'captcha' && captchaInput) {
                    captchaInput.value = '';
                    captchaInput.focus();
                } else if (mobileInput) {
                    mobileInput.focus();
                }
            });
        } catch (err) {
            resetSubmitState();
            ppSwal({
                icon: 'error',
                title: 'Network Error',
                text: 'Unable to reach the server. Please check your connection and try again.',
            });
        }
    });
})();
</script>
@endpush
