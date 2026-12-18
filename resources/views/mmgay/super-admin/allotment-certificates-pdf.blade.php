<!DOCTYPE html>
<!-- no-google-translate -->
<html lang="hi" class="notranslate" translate="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haryana Government Plot Allotment Letter</title>

    <!-- Hindi font is served locally from public/fonts; no Google Fonts/network dependency. -->
    <style>
        @font-face {
            font-family: 'HindiLocal';
            src: url("{{ asset('fonts/NotoSansDevanagari-Regular.ttf') }}") format('truetype');
            font-style: normal;
            font-weight: 400 500;
            font-display: block;
        }

        @font-face {
            font-family: 'HindiLocal';
            src: url("{{ asset('fonts/NotoSansDevanagari-Bold.ttf') }}") format('truetype');
            font-style: normal;
            font-weight: 600 900;
            font-display: block;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #d1d5db;
            font-family: 'HindiLocal', 'Nirmala UI', 'Mangal', Arial, sans-serif;
            color: #1a1a1a;
        }

        .floating-actions {
            position: fixed;
            bottom: 18px;
            right: 22px;
            z-index: 100;
        }

        #google_translate_floating_container,
        .goog-te-banner-frame,
        .skiptranslate {
            display: none !important;
            visibility: hidden !important;
        }

        .print-btn {
            background: #961a1a;
            color: #ffffff;
            border: 2px solid #e88c00;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
        }

        .print-btn:hover {
            background: #7c1414;
        }

        .pages-wrapper {
            padding: 16px 0 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        /* Exact A4 Page */
        .a4-page {
            width: 210mm;
            height: 297mm;
            background: #ffffff;
            padding: 3.5mm;
            box-shadow: 0 8px 26px rgba(15, 23, 42, 0.18);
            position: relative;
            overflow: hidden;
        }

        /* Thick Saffron-Orange Frame (#ff9d00) */
        .outer-frame {
            width: 100%;
            height: 100%;
            border: 9.5px solid #ff9d00;
            outline: 1px solid #5c4b2c;
            padding: 3.5px;
            background: #f5f3dc;
        }

        /* Inner Thin Dark Border + Pale Lemon-Cream Paper (#fdfbd4) */
        .inner-frame {
            width: 100%;
            height: 100%;
            border: 1.2px solid #373121;
            background: #fdfbd4;
            padding: 2mm 13mm 5mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        /* ==================== PAGE 1 ==================== */
        .p1-header {
            text-align: center;
        }

        .emblem-main {
            height: 68px;
            width: auto;
            display: block;
            margin: 0 auto 3px;
        }

        .gov-hi {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.24;
        }

        .dept-hi {
            font-size: 17px;
            font-weight: 500;
            color: #222222;
            line-height: 1.3;
        }

        .dept-en {
            font-size: 15px;
            font-weight: 400;
            color: #2b2b2b;
            line-height: 1.3;
        }

        .orange-rule {
            height: 2.8px;
            background: #ff9d00;
            margin: 6px auto 7px;
            border: none;
            width: 97%;
        }

        .letter-title {
            text-align: center;
            font-size: 37px;
            font-weight: 700;
            color: #aa0106;
            margin: 0 0 2px;
            line-height: 1.18;
        }

        .scheme-hi {
            text-align: center;
            font-size: 19.5px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.28;
        }

        .scheme-en {
            text-align: center;
            font-size: 16px;
            font-weight: 400;
            color: #2b2b2b;
            margin-bottom: 9px;
            line-height: 1.28;
        }

        .grant-pill {
            background: #fcfaf0;
            border: 1px solid #5c5346;
            border-radius: 10px;
            padding: 5.5px 14px;
            text-align: center;
            font-size: 13.5px;
            font-weight: 500;
            color: #1a1a1a;
            margin: 0 auto 14px;
            width: 97%;
        }

        .details-list {
            padding: 0 7px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10.5px;
        }

        .detail-item {
            line-height: 1.26;
        }

        .detail-label {
            font-size: 13.2px;
            font-weight: 400;
            color: #374151;
            margin-bottom: 1.5px;
        }

        .detail-value {
            font-size: 17.5px;
            font-weight: 600;
            color: #111111;
        }

        .qr-footer-wrap {
            display: flex;
            justify-content: center;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .qr-card {
            background: #ffffff;
            border: 1px solid #9ca3af;
            border-radius: 4px;
            padding: 9px 20px 9px 11px;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .qr-box {
            width: 72px;
            height: 72px;
            border: 1px solid #1e293b;
            padding: 2px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .qr-box img {
            width: 100%;
            height: 100%;
            display: block;
        }

        .qr-text {
            font-size: 12.2px;
            line-height: 1.38;
            color: #1f2937;
            font-weight: 400;
        }

        .qr-text .qr-reg {
            font-weight: 500;
            color: #111111;
        }

        /* ==================== PAGE 2 ==================== */
        .page-break {
            page-break-before: always;
            break-before: page;
        }

        .p2-inner {
            padding: 6.5mm 15mm 5mm;
        }

        .p2-header {
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 1px solid #cbd5e1;
            margin-bottom: 16px;
        }

        .emblem-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid #52525b;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 7px;
            padding: 4px;
        }

        .emblem-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .terms-title {
            font-size: 30px;
            font-weight: 700;
            color: #aa0106;
            margin: 0 0 2px;
            line-height: 1.2;
        }

        .terms-subtitle {
            font-size: 13.5px;
            font-weight: 400;
            color: #4b5563;
        }

        .terms-list {
            display: flex;
            flex-direction: column;
            gap: 13.5px;
        }

        .term-item {
            line-height: 1.44;
        }

        .term-heading {
            font-size: 16px;
            font-weight: 700;
            color: #111111;
            margin-bottom: 2px;
        }

        .term-body {
            font-size: 14px;
            font-weight: 400;
            color: #262626;
            text-align: left;
        }

        .p2-footer {
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            font-weight: 400;
            padding-top: 6px;
        }

        /* Keep Devanagari text on a font that contains Hindi glyphs. */
        .hindi,
        .gov-hi,
        .dept-hi,
        .letter-title,
        .scheme-hi,
        .grant-pill,
        .detail-label,
        .term-heading,
        .term-body,
        .qr-text {
            font-family: 'HindiLocal', 'Nirmala UI', 'Mangal', sans-serif !important;
        }

        @media print {

            html,
            body {
                font-family: 'HindiLocal', 'Nirmala UI', 'Mangal', sans-serif !important;
            }

            html,
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .floating-actions {
                display: none !important;
            }

            .pages-wrapper {
                padding: 0 !important;
                gap: 0 !important;
                display: block !important;
            }

            .a4-page {
                width: 210mm !important;
                height: 296mm !important;
                margin: 0 !important;
                box-shadow: none !important;
                page-break-after: always;
                break-after: page;
            }

            .a4-page:last-child {
                page-break-after: auto;
                break-after: auto;
            }
        }
    </style>
</head>

<body class="notranslate" translate="no">

    <!-- <div class="floating-actions">
        <button type="button" class="print-btn" onclick="window.print()">Print / Save A4 PDF</button>
    </div> -->

    <div class="pages-wrapper">
        @foreach ($beneficiaries as $b)

        
            <!-- PAGE 1 -->
            <section class="a4-page">
                <div class="outer-frame">
                    <div class="inner-frame">
                        <div>
                            <div class="p1-header">
                                <img src="{{ asset('Haryana_emblem.png') }}" alt="हरियाणा सरकार" class="emblem-main">
                                <div class="gov-hi">हरियाणा सरकार</div>
                                <div class="dept-hi">हाउसिंग फॉर ऑल डिपार्टमेंट, हरियाणा</div>
                                <div class="dept-en">Housing for All Department, Haryana</div>
                            </div>

                            <hr class="orange-rule">

                            <div class="letter-title">आवंटन पत्र</div>
                            <div class="scheme-hi">मुख्यमंत्री ग्रामीण आवास योजना - 2.0</div>
                            <div class="scheme-en">Mukhyamantri Gramin Awas Yojana - 2.0</div>

                            <div class="grant-pill">
                                हरियाणा सरकार द्वारा लाभार्थी को 100/50 वर्ग गज का आवासीय प्लॉट आवंटित किया जाता है।
                            </div>
                        </div>

                        <div class="details-list">
                            <div class="detail-item">
                                <div class="detail-label">आवंटन तिथि / Allotment Date</div>
                                <div class="detail-value">25/12/2026</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">पंजीकरण संख्या / Registration No.</div>
                                <div class="detail-value">{{ $b->registration_no }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">परिवार पहचान पत्र संख्या / PPP No.</div>
                                <div class="detail-value">{{ $b->ppp_id_hi ?: ($b->ppp_id_en ?: ($b->PPPId ?: '________')) }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">लाभार्थी का नाम / Beneficiary Name</div>
                                <div class="detail-value"><span class="hindi">{{ $b->owner_name_hi }}</span> /
                                    {{ $b->owner_name_en }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">पिता / पति का नाम / Father / Husband Name</div>
                                <div class="detail-value"><span class="hindi">{{ $b->father_husband_name_hi }}</span> /
                                    {{ $b->father_husband_name_en }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">प्लॉट संख्या / Plot No.</div>
                                <div class="detail-value">{{ $b->plot_no_hi }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">फेज / Phase</div>
                                <div class="detail-value">{{ $b->phase }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">गाँव / Village</div>
                                <div class="detail-value"><span class="hindi">{{ $b->village_name_hi ?? $b->village_name }}</span>@if(!empty($b->village_name_en)) / {{ $b->village_name_en }}@endif</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">ब्लॉक / Block</div>
                                <div class="detail-value"><span class="hindi">{{ $b->block_name_hi ?? $b->block_name }}</span>@if(!empty($b->block_name_en)) / {{ $b->block_name_en }}@endif</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">जिला / District</div>
                                <div class="detail-value"><span class="hindi">{{ $b->district_name_hi }}</span> /
                                    {{ $b->district_name_en }}</div>
                            </div>
                        </div>

                        <div class="qr-footer-wrap">
                            <div class="qr-card">
                                <div class="qr-box">
                                    @php
                                        $signedPath = \Illuminate\Support\Facades\URL::signedRoute(
                                            'certificate.verify',
                                            ['reg' => $b->registration_no],
                                            null,
                                            false,
                                        );
                                        $resolvedBaseUrl = ($verifyBaseUrl ?? config('app.certificate_verify_url'))
                                            ?: (request()->getSchemeAndHttpHost() ?: config('app.url'));
                                        $verifyUrl = rtrim((string) $resolvedBaseUrl, '/') . $signedPath;
                                        $qr = base64_encode(
                                            (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                                                ->size(200)
                                                ->margin(0)
                                                ->errorCorrection('M')
                                                ->generate($verifyUrl),
                                        );
                                    @endphp
                                    <img src="data:image/svg+xml;base64,{{ $qr }}" alt="QR Code">
                                </div>
                                <div class="qr-text">
                                    <div>कृपया क्यूआर कोड स्कैन करें</div>
                                    <div>और विवरण सत्यापित करें</div>
                                    <div>Scan QR to verify details</div>
                                    <div class="qr-reg">Reg: {{ $b->registration_no }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PAGE 2 -->
            <section class="a4-page page-break">
                <div class="outer-frame">
                    <div class="inner-frame p2-inner">
                        <div>
                            <div class="p2-header">
                                <div class="emblem-circle">
                                    <img src="{{ asset('Haryana_emblem.png') }}" alt="हरियाणा सरकार">
                                </div>
                                <div class="terms-title">नियम व शर्तें</div>
                                <div class="terms-subtitle">Terms &amp; Conditions &bull; MMGAY 2.0</div>
                            </div>

                            <div class="terms-list">
                                <div class="term-item">
                                    <div class="term-heading">1. अंतरिम आवंटन</div>
                                    <div class="term-body">
                                        यह पीपीपी सिस्टम द्वारा सत्यापित अंतरिम (Provisional) आवंटन पत्र है। अंतरिम
                                        आवंटन सत्यापन पूर्ण होने पर मान्य होगा।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">2. ₹1,000/- राशि</div>
                                    <div class="term-body">
                                        लाभार्थी को ₹1,000/- एकमुश्त राशि आवंटन तिथि से निर्धारित समय के भीतर विभाग
                                        द्वारा निर्धारित माध्यम से जमा करवानी होगी। समय पर जमा न होने पर आवंटन निरस्त
                                        किया जा सकेगा।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">3. 10 वर्ष प्रतिबंध</div>
                                    <div class="term-body">
                                        प्लॉट का उपयोग केवल आवास निर्माण हेतु होगा। आवंटन तिथि
<<<<<<< HEAD
                                        (25/12/2026)
=======
                                        ({{ $allotmentDate ?? '25-12-2026' }})
>>>>>>> 33a950bb53a23f1dbf52a194e07d9a64ff5101b9
                                        से 10 वर्षों तक प्लॉट को बेचा, हस्तांतरित,
                                        पट्टे पर दिया, गिरवी रखा या अन्यथा अंतरित नहीं किया जा सकेगा, सिवाय योजना /
                                        विभाग द्वारा अनुमत अपवादों के।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">4. कानूनी उत्तराधिकारी</div>
                                    <div class="term-body">
                                        लाभार्थी की मृत्यु की स्थिति में कानूनी उत्तराधिकारी को विभाग को सूचित कर,
                                        उत्तराधिकार प्रमाण प्रस्तुत कर, इन्हीं नियमों व शर्तों के अधीन आवंटन हस्तांतरित
                                        करवाना होगा।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">5. निरस्तीकरण</div>
                                    <div class="term-body">
                                        किसी शर्त के उल्लंघन पर, लाभार्थी को पर्याप्त सुनवाई का अवसर देने के पश्चात् ही
                                        विभाग प्लॉट का आवंटन / कब्जा रद्द / वापस ले सकेगा।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">6. ₹1.38 लाख सहायता</div>
                                    <div class="term-body">
                                        पात्रता के अधीन, PMAY-G के अंतर्गत घर निर्माण हेतु ₹1.38 लाख तक की सहायता का
                                        प्रावधान है। यह सहायता सभी को स्वतः देय नहीं है; पात्रता व स्वीकृति योजना के
                                        नियमों के अनुसार होगी।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">7. ₹6 लाख तक ऋण</div>
                                    <div class="term-body">
                                        पात्रता के अधीन, बैंकों / वित्तीय संस्थाओं से ₹6,00,000/- तक के गृह ऋण की सुविधा
                                        उपलब्ध हो सकेगी। ऋण की स्वीकृति बैंक की पात्रता व नियमों के अधीन होगी।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">8. पूर्व मकान / प्लॉट</div>
                                    <div class="term-body">
                                        लाभार्थी को आवेदन / सत्यापन के समय हलफनामा देना होगा कि लाभार्थी अथवा परिवार के
                                        किसी सदस्य के नाम पहले से कोई मकान / रिहायशी प्लॉट नहीं है।
                                    </div>
                                </div>

                                <div class="term-item">
                                    <div class="term-heading">9. गलत सूचना</div>
                                    <div class="term-body">
                                        लाभार्थी द्वारा दी गई सूचना सत्यापन में गलत पाए जाने पर, सत्यापन व सुनवाई की
                                        नियत प्रक्रिया के पश्चात् प्लॉट का आवंटन / कब्जा रद्द किया जा सकेगा।
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p2-footer">Page 2 of 2</div>
                    </div>
                </div>
            </section>
        @endforeach
    </div>

    <script>
        // Wait for the locally hosted Hindi font before opening the print dialog.
        async function printCertificate() {
            try {
                if (document.fonts && document.fonts.load) {
                    await Promise.all([
                        document.fonts.load('400 16px "HindiLocal"'),
                        document.fonts.load('700 16px "HindiLocal"')
                    ]);
                    await document.fonts.ready;
                }
            } catch (e) {
                console.error('Hindi font could not be loaded:', e);
            }
            window.print();
        }

        document.addEventListener('keydown', function(event) {
            if ((event.ctrlKey || event.metaKey) && (event.key || '').toLowerCase() === 'p') {
                event.preventDefault();
                printCertificate();
            }
        });
    </script>

</body>

</html>
