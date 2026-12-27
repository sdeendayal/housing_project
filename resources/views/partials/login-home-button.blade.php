@php
    $homeBtnVariant = $variant ?? 'floating';
@endphp

@once
<style>
    .hfa-auth-topbar {
        position: fixed;
        top: 12px;
        right: 16px;
        z-index: 99900;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 6px 4px 4px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(15, 23, 42, 0.12);
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16), 0 1px 2px rgba(15, 23, 42, 0.06);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        font-family: 'Poppins', 'Inter', system-ui, -apple-system, sans-serif;
        max-width: calc(100vw - 20px);
    }

    .hfa-auth-topbar__sep {
        width: 1px;
        height: 20px;
        background: rgba(15, 23, 42, 0.14);
        flex-shrink: 0;
    }

    .hfa-auth-topbar__lang {
        display: inline-flex;
        align-items: center;
        padding: 0 2px;
    }

    .hfa-auth-topbar__lang #google_translate_element,
    .hfa-auth-topbar__lang #google_translate_element .skiptranslate,
    .hfa-auth-topbar__lang #google_translate_element .goog-te-gadget {
        display: inline-flex !important;
        align-items: center !important;
        margin: 0 !important;
        line-height: 1 !important;
    }

    .hfa-auth-topbar__lang #google_translate_element select,
    .hfa-auth-topbar__lang #google_translate_element .goog-te-combo {
        height: 30px !important;
        width: auto !important;
        min-width: 152px !important;
        max-width: none !important;
        padding: 0 30px 0 12px !important;
        border-radius: 9999px !important;
        border: 1px solid rgba(11, 60, 116, 0.16) !important;
        background-color: #f1f5f9 !important;
        color: #0b3c74 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        font-family: 'Poppins', 'Inter', system-ui, -apple-system, sans-serif !important;
        box-shadow: none !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }

    .hfa-auth-topbar__lang #google_translate_element select:hover,
    .hfa-auth-topbar__lang #google_translate_element .goog-te-combo:hover {
        background-color: #e2e8f0 !important;
        border-color: rgba(6, 127, 208, 0.45) !important;
    }

    .hfa-auth-topbar__lang #google_translate_element select:focus,
    .hfa-auth-topbar__lang #google_translate_element .goog-te-combo:focus {
        outline: none !important;
        border-color: #067fd0 !important;
        box-shadow: 0 0 0 2px rgba(6, 127, 208, 0.18) !important;
    }

    .hfa-home-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none !important;
        font-family: 'Poppins', 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1;
        letter-spacing: 0.01em;
        border-radius: 9999px;
        padding: 3px 13px 3px 3px;
        transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .hfa-home-btn--bar {
        color: #0b3c74 !important;
        background: transparent;
        border: 1px solid transparent;
    }

    .hfa-home-btn--bar:hover {
        color: #ffffff !important;
        background: linear-gradient(135deg, #067fd0 0%, #003358 100%);
        box-shadow: 0 6px 16px rgba(6, 127, 208, 0.28);
    }

    .hfa-home-btn--inline {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.32);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 4px 14px 4px 4px;
    }

    .hfa-home-btn--inline:hover {
        color: #003358 !important;
        background: #ffffff;
        border-color: #ffffff;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        transform: translateY(-1px);
    }

    .hfa-home-btn__icon {
        width: 26px;
        height: 26px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.22s ease;
    }

    .hfa-home-btn--bar .hfa-home-btn__icon {
        background: linear-gradient(135deg, #067fd0 0%, #0b3c74 100%);
        color: #ffffff;
    }

    .hfa-home-btn--bar:hover .hfa-home-btn__icon {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    .hfa-home-btn--inline .hfa-home-btn__icon {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    .hfa-home-btn--inline:hover .hfa-home-btn__icon {
        background: linear-gradient(135deg, #067fd0 0%, #003358 100%);
        color: #ffffff;
    }

    @media (max-width: 480px) {
        .hfa-auth-topbar {
            top: 8px;
            right: 8px;
            padding: 3px 4px 3px 3px;
            gap: 4px;
        }
        .hfa-home-btn--bar {
            padding: 2px 10px 2px 2px;
            font-size: 11.5px;
            gap: 5px;
        }
        .hfa-home-btn__icon {
            width: 23px;
            height: 23px;
        }
        .hfa-auth-topbar__sep {
            height: 16px;
        }
        .hfa-auth-topbar__lang #google_translate_element select,
        .hfa-auth-topbar__lang #google_translate_element .goog-te-combo {
            height: 27px !important;
            width: auto !important;
            min-width: 124px !important;
            max-width: 185px !important;
            font-size: 11px !important;
            padding: 0 24px 0 9px !important;
        }
    }
</style>
@endonce

@if ($homeBtnVariant === 'inline')
    <a href="{{ route('home') }}"
       class="hfa-home-btn hfa-home-btn--inline notranslate"
       translate="no"
       title="Go to Home Page">
        <span class="hfa-home-btn__icon" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10.5L12 3l9 7.5"></path>
                <path d="M5 9.5V20a1 1 0 0 0 1 1h4.5v-6h3v6H18a1 1 0 0 0 1-1V9.5"></path>
            </svg>
        </span>
        <span class="lang-show-en">Home</span>
        <span class="lang-show-hi">होम</span>
    </a>
@else
    <div class="hfa-auth-topbar notranslate" translate="no">
        <a href="{{ route('home') }}"
           class="hfa-home-btn hfa-home-btn--bar"
           title="Go to Home Page">
            <span class="hfa-home-btn__icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10.5L12 3l9 7.5"></path>
                    <path d="M5 9.5V20a1 1 0 0 0 1 1h4.5v-6h3v6H18a1 1 0 0 0 1-1V9.5"></path>
                </svg>
            </span>
            <span class="lang-show-en">Home</span>
            <span class="lang-show-hi">होम</span>
        </a>
        <span class="hfa-auth-topbar__sep" aria-hidden="true"></span>
        <div class="hfa-auth-topbar__lang">
            <div id="google_translate_element"></div>
        </div>
    </div>
@endif
