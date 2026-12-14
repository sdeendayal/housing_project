<style>
   .citizen-page-loader {
      position: fixed;
      inset: 0;
      z-index: 99999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.25rem;
      background:
         radial-gradient(circle at 20% 25%, rgba(59, 130, 246, 0.24), transparent 45%),
         radial-gradient(circle at 80% 75%, rgba(124, 58, 237, 0.24), transparent 45%),
         radial-gradient(circle at 50% 50%, rgba(245, 158, 11, 0.12), transparent 55%),
         rgba(7, 13, 30, 0.80);
      backdrop-filter: blur(16px) saturate(160%);
      -webkit-backdrop-filter: blur(16px) saturate(160%);
      overflow: hidden;
      animation: cplFadeIn 0.24s cubic-bezier(0.22, 1, 0.36, 1) forwards;
   }
   .citizen-page-loader[hidden] {
      display: none !important;
   }
   .citizen-page-loader__grid {
      position: absolute;
      inset: -40px;
      background-image:
         linear-gradient(rgba(148, 163, 184, 0.06) 1px, transparent 1px),
         linear-gradient(90deg, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
      background-size: 42px 42px;
      mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.9) 15%, transparent 78%);
      -webkit-mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.9) 15%, transparent 78%);
      animation: cplGridShift 14s linear infinite;
      pointer-events: none;
   }
   .citizen-page-loader__orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(70px);
      opacity: 0.45;
      pointer-events: none;
      animation: cplPulse 4.5s ease-in-out infinite;
   }
   .citizen-page-loader__orb--1 {
      width: 340px;
      height: 340px;
      background: #2563eb;
      top: 12%;
      left: 18%;
   }
   .citizen-page-loader__orb--2 {
      width: 300px;
      height: 300px;
      background: #7c3aed;
      bottom: 12%;
      right: 18%;
      animation-delay: -2.2s;
   }
   .citizen-page-loader__card {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 390px;
      padding: 2rem 1.75rem 1.65rem;
      border-radius: 24px;
      text-align: center;
      background: linear-gradient(160deg, rgba(255, 255, 255, 0.13) 0%, rgba(15, 23, 42, 0.72) 100%);
      border: 1px solid rgba(255, 255, 255, 0.22);
      box-shadow:
         0 28px 70px rgba(2, 6, 23, 0.68),
         0 0 0 1px rgba(59, 130, 246, 0.18),
         inset 0 1px 0 rgba(255, 255, 255, 0.28);
      overflow: hidden;
      animation: cplCardIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
   }
   .citizen-page-loader__card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #f59e0b 0%, #60a5fa 50%, #10b981 100%);
   }
   .citizen-page-loader__orbit {
      position: relative;
      width: 112px;
      height: 112px;
      margin: 0 auto 1.25rem;
      display: flex;
      align-items: center;
      justify-content: center;
   }
   .citizen-page-loader__ring {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
   }
   .citizen-page-loader__ring--outer {
      inset: 0;
      border: 2.5px solid rgba(255, 255, 255, 0.08);
      border-top-color: #60a5fa;
      border-right-color: #a78bfa;
      box-shadow: 0 0 22px rgba(96, 165, 250, 0.35);
      animation: cplSpin 1.25s cubic-bezier(0.55, 0.2, 0.45, 0.85) infinite;
   }
   .citizen-page-loader__ring--mid {
      inset: 10px;
      border: 2.5px dashed rgba(255, 255, 255, 0.12);
      border-bottom-color: #fbbf24;
      border-left-color: #34d399;
      animation: cplSpinReverse 1.9s linear infinite;
   }
   .citizen-page-loader__ring--glow {
      inset: 18px;
      background: radial-gradient(circle, rgba(96, 165, 250, 0.26) 0%, transparent 72%);
      animation: cplPulse 2.2s ease-in-out infinite;
   }
   .citizen-page-loader__emblem {
      position: relative;
      z-index: 2;
      width: 58px;
      height: 58px;
      border-radius: 50%;
      background: radial-gradient(circle at 30% 30%, #ffffff 0%, #e2e8f0 100%);
      padding: 7px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow:
         0 8px 24px rgba(15, 23, 42, 0.45),
         0 0 0 3px rgba(255, 255, 255, 0.18);
      animation: cplFloat 2.6s ease-in-out infinite;
   }
   .citizen-page-loader__emblem img {
      width: 100%;
      height: 100%;
      object-fit: contain;
   }
   .citizen-page-loader__badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.22rem 0.72rem;
      border-radius: 999px;
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #dbeafe;
      background: rgba(59, 130, 246, 0.22);
      border: 1px solid rgba(96, 165, 250, 0.35);
      margin-bottom: 0.65rem;
   }
   .citizen-page-loader__live-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #34d399;
      box-shadow: 0 0 10px #34d399;
      animation: cplPulse 1.4s ease-in-out infinite;
   }
   .citizen-page-loader__text {
      margin: 0 0 0.32rem;
      font-size: 1.08rem;
      font-weight: 700;
      color: #ffffff;
      letter-spacing: -0.01em;
   }
   .citizen-page-loader__sub {
      margin: 0 0 1.1rem;
      font-size: 0.8rem;
      color: rgba(226, 232, 240, 0.86);
      line-height: 1.45;
      min-height: 1.2em;
   }
   .citizen-page-loader__track {
      position: relative;
      width: 100%;
      height: 5px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      overflow: hidden;
      margin-bottom: 0.75rem;
   }
   .citizen-page-loader__bar {
      position: absolute;
      top: 0;
      left: -45%;
      width: 45%;
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, transparent 0%, #60a5fa 35%, #a78bfa 68%, #fbbf24 100%);
      box-shadow: 0 0 14px rgba(96, 165, 250, 0.8);
      animation: cplProgress 1.35s cubic-bezier(0.4, 0, 0.2, 1) infinite;
   }
   .citizen-page-loader__foot {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      font-size: 0.72rem;
      color: rgba(148, 163, 184, 0.95);
      font-weight: 500;
   }
   .citizen-page-loader__dots span {
      display: inline-block;
      width: 4px;
      height: 4px;
      border-radius: 50%;
      background: #93c5fd;
      margin: 0 1.5px;
      animation: cplDot 1.2s ease-in-out infinite;
   }
   .citizen-page-loader__dots span:nth-child(2) { animation-delay: 0.18s; }
   .citizen-page-loader__dots span:nth-child(3) { animation-delay: 0.36s; }

   @keyframes cplFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
   }
   @keyframes cplCardIn {
      from { opacity: 0; transform: translateY(14px) scale(0.96); }
      to { opacity: 1; transform: translateY(0) scale(1); }
   }
   @keyframes cplSpin {
      to { transform: rotate(360deg); }
   }
   @keyframes cplSpinReverse {
      to { transform: rotate(-360deg); }
   }
   @keyframes cplPulse {
      0%, 100% { transform: scale(1); opacity: 0.75; }
      50% { transform: scale(1.1); opacity: 1; }
   }
   @keyframes cplFloat {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-3px); }
   }
   @keyframes cplProgress {
      0% { left: -45%; }
      100% { left: 105%; }
   }
   @keyframes cplGridShift {
      0% { transform: translate3d(0, 0, 0); }
      100% { transform: translate3d(42px, 42px, 0); }
   }
   @keyframes cplDot {
      0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
      40% { opacity: 1; transform: scale(1.25); }
   }
   @media (max-width: 480px) {
      .citizen-page-loader__card {
         padding: 1.65rem 1.25rem 1.35rem;
         border-radius: 20px;
      }
      .citizen-page-loader__orbit {
         width: 96px;
         height: 96px;
      }
      .citizen-page-loader__emblem {
         width: 50px;
         height: 50px;
      }
   }
   @media (prefers-reduced-motion: reduce) {
      .citizen-page-loader,
      .citizen-page-loader__card,
      .citizen-page-loader__grid,
      .citizen-page-loader__orb,
      .citizen-page-loader__ring--outer,
      .citizen-page-loader__ring--mid,
      .citizen-page-loader__ring--glow,
      .citizen-page-loader__emblem,
      .citizen-page-loader__bar,
      .citizen-page-loader__dots span {
         animation: none !important;
      }
   }
</style>

<div id="citizenPageLoader" class="citizen-page-loader notranslate" translate="no" hidden role="dialog" aria-modal="true" aria-labelledby="citizenPageLoaderText" aria-describedby="citizenPageLoaderSub" aria-live="polite" aria-busy="true">
   <div class="citizen-page-loader__grid" aria-hidden="true"></div>
   <div class="citizen-page-loader__orb citizen-page-loader__orb--1" aria-hidden="true"></div>
   <div class="citizen-page-loader__orb citizen-page-loader__orb--2" aria-hidden="true"></div>

   <div class="citizen-page-loader__card">
      <div class="citizen-page-loader__orbit" aria-hidden="true">
         <div class="citizen-page-loader__ring citizen-page-loader__ring--outer"></div>
         <div class="citizen-page-loader__ring citizen-page-loader__ring--mid"></div>
         <div class="citizen-page-loader__ring citizen-page-loader__ring--glow"></div>
         <div class="citizen-page-loader__emblem">
            <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana">
         </div>
      </div>

      <div class="citizen-page-loader__badge">
         <span class="citizen-page-loader__live-dot"></span>
         <span>Housing For All &bull; Haryana</span>
      </div>

      <h5 id="citizenPageLoaderText" class="citizen-page-loader__text">{{ $loaderTitle ?? 'Processing Request' }}</h5>
      <p id="citizenPageLoaderSub" class="citizen-page-loader__sub">{{ $loaderSubtitle ?? 'Securing your request, please wait a moment...' }}</p>

      <div class="citizen-page-loader__track" aria-hidden="true">
         <div class="citizen-page-loader__bar"></div>
      </div>

      <div class="citizen-page-loader__foot">
         <span>Please do not refresh or close</span>
         <span class="citizen-page-loader__dots" aria-hidden="true"><span></span><span></span><span></span></span>
      </div>
   </div>
</div>

<script>
   window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
         var loader = document.getElementById('citizenPageLoader');
         if (loader) {
            loader.setAttribute('hidden', '');
         }
         document.body.style.overflow = '';
         document.querySelectorAll('.cl-btn.is-loading, .cl-btn-resend.is-loading').forEach(function (el) {
            el.classList.remove('is-loading');
            el.disabled = false;
         });
      }
   });
</script>
