<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat - {{ $siswa->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="shortcut icon" href="{{ asset('assets/img/logo2.png') }}" type="image/x-icon">

    <style>
        /* =================================
           VARIABEL TEMA (sama dengan index)
        ================================= */
        :root {
            --navy: #142344;
            --red: #C82036;
            --pink: #F5A8B7;
            --bg: #F1F4F9;
            --soft-blue: #EAF0FA;
            --muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 16px;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--navy);
            overflow: hidden;
        }

        /* =================================
           TOMBOL CETAK
        ================================= */
        .print-button {
            flex-shrink: 0;
            padding: 11px 24px;
            border: none;
            border-radius: 12px;
            background: var(--navy);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(20, 35, 68, 0.18);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .print-button:hover {
            background: var(--red);
            transform: translateY(-1px);
        }

        /* =================================
           KANVAS (semua ukuran mengikuti lebar kanvas via cqw)
        ================================= */
        .stage {
            width: min(100%, 900px, calc((100dvh - 96px) * 1.414));
            aspect-ratio: 1.414 / 1;
            container-type: inline-size;
        }

        .certificate {
            position: relative;
            width: 100%;
            height: 100%;
            background: #fff;
            border-radius: 1.6cqw;
            box-shadow: 0 14px 40px rgba(20, 35, 68, 0.14);
            overflow: hidden;
        }

        /* =================================
           BINGKAI & HIASAN
        ================================= */
        .frame {
            position: absolute;
            inset: max(8px, 2.2cqw);
            border: 1.5px solid var(--navy);
            border-radius: 1cqw;
            overflow: hidden;
            pointer-events: none;
        }

        .frame::after {
            content: "";
            position: absolute;
            inset: max(3px, 0.6cqw);
            border: 1px solid rgba(200, 32, 54, 0.45);
            border-radius: 0.6cqw;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 42cqw;
            transform: translate(-50%, -50%);
            opacity: 0.05;
        }

        .corner {
            position: absolute;
            top: 0;
            width: max(80px, 21cqw);
            height: auto;
        }

        .corner.left {
            left: 0;
        }

        .corner.right {
            right: 0;
            transform: scaleX(-1);
        }

        .waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: max(16px, 3.6cqw);
            opacity: 0.16;
            -webkit-mask-image: linear-gradient(to top, #000 30%, transparent);
            mask-image: linear-gradient(to top, #000 30%, transparent);
        }

        /* =================================
           ISI SERTIFIKAT
        ================================= */
        .content {
            position: relative;
            z-index: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: max(36px, 5cqw) max(28px, 8cqw) max(36px, 5.6cqw);
            text-align: center;
        }

        /* HEADER: logo + nama lembaga */
        .head {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo {
            width: max(64px, 9cqw);
            height: auto;
            margin-bottom: max(4px, 0.6cqw);
        }

        .organization {
            color: var(--navy);
            font-size: max(12px, 1.5cqw);
            font-weight: 800;
            letter-spacing: max(2px, 0.4cqw);
        }

        .subtitle {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: max(10px, 1.25cqw);
        }

        /* BAGIAN TENGAH */
        .body {
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: max(6px, 1cqw);
        }

        .certificate h1 {
            margin: 0;
            color: var(--navy);
            font-size: max(26px, 4.6cqw);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: max(4px, 0.9cqw);
            padding-left: max(4px, 0.9cqw);
            /* menyeimbangkan letter-spacing */
        }

        /* garis pemisah dengan bunga sakura */
        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: max(8px, 1.2cqw);
        }

        .divider::before,
        .divider::after {
            content: "";
            width: max(36px, 9cqw);
            height: 1.5px;
            background: linear-gradient(90deg, transparent, var(--red));
        }

        .divider::after {
            background: linear-gradient(90deg, var(--red), transparent);
        }

        .divider svg {
            width: max(14px, 2.2cqw);
            height: max(14px, 2.2cqw);
        }

        .name {
            max-width: 100%;
            margin-top: max(2px, 0.4cqw);
            padding: 0 max(8px, 2cqw) max(4px, 0.7cqw);
            border-bottom: 2px solid rgba(200, 32, 54, 0.25);
            color: var(--red);
            font-size: max(19px, 3.5cqw);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: 1px;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .description {
            width: 100%;
            max-width: 62cqw;
            margin: 0;
            color: #475569;
            font-size: max(11px, 1.4cqw);
            line-height: 1.65;
        }

        .level {
            padding: max(5px, 0.8cqw) max(16px, 2.6cqw);
            border-radius: 999px;
            background: var(--soft-blue);
            color: var(--navy);
            font-size: max(12px, 1.8cqw);
            font-weight: 700;
        }

        /* FOOTER: nomor di kiri, tanda tangan di kanan */
        .footer {
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: max(10px, 2cqw);
        }

        .certificate-number {
            padding: max(6px, 0.9cqw) max(12px, 1.8cqw);
            border: 1px solid rgba(20, 35, 68, 0.1);
            border-left: 4px solid var(--red);
            border-radius: 8px;
            background: #F8FAFC;
            color: var(--muted);
            font-size: max(10px, 1.2cqw);
            text-align: left;
            line-height: 1.5;
        }

        .certificate-number strong {
            display: block;
            color: var(--navy);
            font-size: max(11px, 1.4cqw);
            letter-spacing: 0.3px;
        }

        .signature {
            width: max(130px, 23cqw);
            color: #475569;
            font-size: max(10px, 1.25cqw);
            text-align: center;
        }

        .signature p {
            margin: 0;
        }

        .signature strong {
            color: var(--navy);
        }

        .signature-space {
            height: max(18px, 3cqw);
        }

        .signature hr {
            margin: 3px 0;
            border: none;
            border-top: 1px solid rgba(20, 35, 68, 0.4);
        }

        .signature small {
            color: var(--muted);
            font-size: max(9px, 1.05cqw);
        }

        /* =================================
           MOBILE
        ================================= */
        @media screen and (max-width: 600px) {
            body {
                padding: 10px;
                gap: 10px;
                overflow: auto;
                justify-content: flex-start;
            }

            .stage {
                width: 100%;
                aspect-ratio: auto;
            }

            .certificate {
                height: auto;
                min-height: 0;
            }

            .content {
                gap: 16px;
                padding: 40px 28px 44px;
            }

            .body {
                gap: 10px;
            }

            .footer {
                flex-direction: column;
                align-items: center;
                gap: 14px;
            }

            .certificate-number {
                text-align: center;
            }
        }

        /* =================================
           CETAK / PDF
        ================================= */
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }

            body {
                display: block;
                min-height: auto;
                padding: 0;
                background: #fff;
                overflow: visible;
            }

            .print-button {
                display: none;
            }

            .stage {
                width: 274mm;
                max-width: 100%;
                margin: 0 auto;
                page-break-inside: avoid;
            }

            .certificate {
                box-shadow: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <!-- Sprite bunga sakura (dipakai berulang sebagai hiasan) -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
            <symbol id="sakura" viewBox="-50 -50 100 100">
                <g fill="#F8B4C2" stroke="#EE8FA3" stroke-width="1.2" stroke-linejoin="round">
                    <path id="petal" d="M0 0 C-16 -10 -20 -34 -7 -46 L0 -39 L7 -46 C20 -34 16 -10 0 0Z" />
                    <use href="#petal" transform="rotate(72)" />
                    <use href="#petal" transform="rotate(144)" />
                    <use href="#petal" transform="rotate(216)" />
                    <use href="#petal" transform="rotate(288)" />
                </g>
                <g stroke="#C82036" stroke-width="1.6" stroke-linecap="round">
                    <path d="M0 0 L0 -15" transform="rotate(36)" />
                    <path d="M0 0 L0 -15" transform="rotate(108)" />
                    <path d="M0 0 L0 -15" transform="rotate(180)" />
                    <path d="M0 0 L0 -15" transform="rotate(252)" />
                    <path d="M0 0 L0 -15" transform="rotate(324)" />
                </g>
                <circle r="4" fill="#C82036" />
            </symbol>

            <symbol id="corner" viewBox="0 0 200 150">
                <path d="M-6 28 C38 34 78 56 128 112" stroke="#142344" stroke-width="2.4" fill="none"
                    stroke-linecap="round" opacity="0.55" />
                <path d="M62 44 C74 30 92 24 112 26" stroke="#142344" stroke-width="1.6" fill="none"
                    stroke-linecap="round" opacity="0.45" />
                <path d="M96 70 C104 88 114 98 126 104" stroke="#142344" stroke-width="1.4" fill="none"
                    stroke-linecap="round" opacity="0.4" />
                <use href="#sakura" x="22" y="18" width="44" height="44" />
                <use href="#sakura" x="72" y="46" width="34" height="34" />
                <use href="#sakura" x="108" y="88" width="28" height="28" />
                <use href="#sakura" x="104" y="12" width="24" height="24" opacity="0.9" />
                <ellipse cx="156" cy="62" rx="5" ry="3" fill="#F8B4C2"
                    transform="rotate(30 156 62)" />
                <ellipse cx="170" cy="100" rx="4" ry="2.4" fill="#F8B4C2"
                    transform="rotate(-20 170 100)" />
                <ellipse cx="60" cy="104" rx="4.5" ry="2.6" fill="#F8B4C2"
                    transform="rotate(50 60 104)" />
            </symbol>
        </defs>
    </svg>

    {{-- TOMBOL DOWNLOAD --}}
    <div class="print:hidden flex justify-center px-4 pb-3 pt-4 lg:fixed lg:right-6 lg:top-6 lg:z-50 lg:p-0">
        <button type="button" id="btnDownload" onclick="downloadSertifikat()"
            class="group inline-flex w-full items-center justify-center gap-2.5 rounded-xl bg-[#142344] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-[#142344]/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#C82036] hover:shadow-xl hover:shadow-[#C82036]/25 focus:outline-none focus:ring-4 focus:ring-[#C82036]/20 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto">

            <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-y-0.5" fill="none"
                stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>

            <span id="btnDownloadText">Download</span>
        </button>
    </div>

    <div id="sertifikat" class="stage">
        <div class="certificate">

            <!-- Bingkai + hiasan -->
            <div class="frame">
                <img class="watermark" src="{{ asset('assets/img/logo2.png') }}" alt="">

                <svg class="corner left" viewBox="0 0 200 150" aria-hidden="true">
                    <use href="#corner" />
                </svg>
                <svg class="corner right" viewBox="0 0 200 150" aria-hidden="true">
                    <use href="#corner" />
                </svg>

                <svg class="waves" aria-hidden="true">
                    <defs>
                        <pattern id="seigaiha" width="40" height="20" patternUnits="userSpaceOnUse">
                            <g fill="#fff" stroke="#142344" stroke-width="1">
                                <g id="wave">
                                    <circle cx="20" cy="0" r="20" />
                                    <circle cx="20" cy="0" r="15" />
                                    <circle cx="20" cy="0" r="10" />
                                    <circle cx="20" cy="0" r="5" />
                                </g>
                                <g transform="translate(-20 10)">
                                    <use href="#wave" />
                                </g>
                                <g transform="translate(20 10)">
                                    <use href="#wave" />
                                </g>
                                <g transform="translate(0 20)">
                                    <use href="#wave" />
                                </g>
                            </g>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#seigaiha)" />
                </svg>
            </div>

            <!-- Isi -->
            <div class="content">

                <div class="head">
                    <img class="logo" src="{{ asset('assets/img/logo2.png') }}" alt="Logo LPK Konoha">

                    <div class="organization">
                        LPK KONOHA
                    </div>

                    <p class="subtitle">Japanese Language Center</p>
                </div>

                <div class="body">
                    <h1>SERTIFIKAT</h1>

                    <div class="divider">
                        <svg viewBox="0 0 100 100" aria-hidden="true">
                            <use href="#sakura" width="100" height="100" />
                        </svg>
                    </div>

                    <p class="subtitle">Diberikan kepada:</p>

                    <div class="name">
                        {{ $sertifikat->nama }}
                    </div>

                    <div class="description">
                        Sebagai bentuk penghargaan atas keberhasilan dalam
                        menyelesaikan program pembelajaran dan memenuhi
                        persyaratan sertifikasi di LPK Konoha.
                    </div>

                    <div class="level">
                        Tingkat: {{ $sertifikat->tingkat }}
                    </div>
                </div>

                <div class="footer">
                    <div class="certificate-number">
                        Nomor Sertifikat:
                        <strong>{{ $sertifikat->nomor_sertifikat }}</strong>
                    </div>

                    <div class="signature">
                        <p>
                            Diterbitkan pada:
                            <br>
                            <strong>
                                {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->translatedFormat('d F Y') }}
                            </strong>
                        </p>

                        <div class="signature-space"></div>

                        <strong>Mujibur Rahman Qiyami, S. Kom</strong>
                        <hr>
                        <small>Direktur Utama</small>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadSertifikat() {
            const el = document.getElementById('sertifikat');
            const btn = document.getElementById('btnDownload');
            const txt = document.getElementById('btnDownloadText');

            btn.disabled = true;
            txt.textContent = 'Memproses...';

            window.scrollTo(0, 0);

            const w = el.offsetWidth;
            const h = el.offsetHeight;

            const opt = {
                margin: 0,
                filename: `Sertifikat-LPK-Konoha-{{ Str::slug($siswa->nama) }}.pdf`,
                image: {
                    type: 'jpeg',
                    quality: 1
                },
                html2canvas: {
                    scale: 3,
                    useCORS: true,
                    scrollX: 0,
                    scrollY: 0,
                    backgroundColor: '#ffffff'
                },
                jsPDF: {
                    unit: 'px',
                    format: [w, h],
                    orientation: w > h ? 'landscape' : 'portrait',
                    hotfixes: ['px_scaling']
                }
            };

            html2pdf().set(opt).from(el).save()
                .catch(() => alert('Gagal membuat PDF, coba lagi.'))
                .finally(() => {
                    btn.disabled = false;
                    txt.textContent = 'Download';
                });
        }
    </script>
</body>

</html>
