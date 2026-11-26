<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitación - Promoción de Educación Técnica | Centro Tecnológico Olof Palme</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #04102e;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding: 24px 20px;
        }

        .font-serif-title {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
        }

        .invitation-card {
            width: 540px;
            max-width: 100%;
            aspect-ratio: 2 / 3;
            background-image: url("{{ asset('fondo-invitacion.png') }}");
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
            border-radius: 26px;
            box-shadow: 0 28px 65px -12px rgba(0, 0, 0, 0.72), 0 0 0 1px rgba(255, 255, 255, 0.16);
            padding: 30px 52px 72px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            cursor: pointer;
        }

        @media (max-width: 520px) {
            .invitation-card {
                padding: 24px 32px 62px 32px;
            }
        }

        .logo-olof-clean {
            filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.9)) drop-shadow(0 3px 8px rgba(0, 15, 55, 0.45));
        }

        .info-panel {
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 18px 38px rgba(0, 16, 58, 0.42);
            border-top: 4px solid #00AEEF;
        }

        .icon-badge-fecha {
            background: linear-gradient(135deg, #003893 0%, #00AEEF 100%);
            box-shadow: 0 6px 14px rgba(0, 56, 147, 0.28);
        }

        .icon-badge-hora {
            background: linear-gradient(135deg, #4E8B1E 0%, #7AC143 100%);
            box-shadow: 0 6px 14px rgba(122, 193, 67, 0.32);
        }

        .icon-badge-lugar {
            background: linear-gradient(135deg, #0066B2 0%, #00B4D8 100%);
            box-shadow: 0 6px 14px rgba(0, 174, 239, 0.3);
        }

        .logo-4719 {
            filter: drop-shadow(0 4px 10px rgba(0, 15, 55, 0.42));
        }

        @keyframes fadeUpReveal {
            0% {
                opacity: 0;
                transform: translateY(18px) scale(0.97);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes floatGentle {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-3px);
            }
        }

        .reveal-1 {
            opacity: 0;
            animation: fadeUpReveal 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.1s forwards;
        }

        .reveal-2 {
            opacity: 0;
            animation: fadeUpReveal 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.22s forwards;
        }

        .reveal-badge {
            opacity: 0;
            animation:
                fadeUpReveal 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.34s forwards,
                floatGentle 4s ease-in-out 1.15s infinite;
        }

        .reveal-3 {
            opacity: 0;
            animation: fadeUpReveal 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.44s forwards;
        }

        .reveal-4 {
            opacity: 0;
            animation: fadeUpReveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.56s forwards;
        }

        .reveal-5 {
            opacity: 0;
            animation: fadeUpReveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.68s forwards;
        }
    </style>
</head>
<body>

    <main id="card" class="invitation-card select-none" title="Haz clic para repetir la celebración">
        
        <header class="w-full z-10">
            <div class="reveal-1 flex items-center justify-center gap-4">
                <img 
                    id="img-gobierno"
                    src="{{ asset('logo-gobierno.png') }}" 
                    alt="Gobierno de Reconciliación y Unidad Nacional" 
                    class="h-11 w-auto max-w-[45%] object-contain drop-shadow-[0_2px_6px_rgba(0,0,0,0.3)]"
                >
                <span class="h-8 w-[1.5px] bg-white/40 rounded-full shrink-0"></span>
                <img 
                    id="img-inatec"
                    src="{{ asset('inatec-blanco.png') }}" 
                    alt="INATEC - Tecnológico Nacional" 
                    class="h-11 w-auto max-w-[45%] object-contain drop-shadow-[0_2px_6px_rgba(0,0,0,0.3)]"
                >
            </div>

            <div class="reveal-2 mt-2.5 flex justify-center">
                <img 
                    id="img-olof"
                    src="{{ asset('logo-olof.png') }}" 
                    alt="Centro Tecnológico Olof Palme" 
                    class="logo-olof-clean h-[76px] w-auto max-w-[92%] object-contain"
                >
            </div>
        </header>

        <section class="w-full z-10 text-center my-auto">

            <div class="reveal-3 mt-2">
                <p class="text-[#7CE0FF] text-[11.5px] font-extrabold uppercase tracking-[0.22em]">
                    Invitación Oficial
                </p>
                <h1 class="font-serif-title text-white text-[32px] font-extrabold leading-[1.12] mt-0.5 drop-shadow-[0_3px_10px_rgba(0,18,65,0.45)]">
                    Promoción de<br>
                    <span>Educación Técnica</span>
                </h1>
                <div class="mx-auto mt-2 flex items-center justify-center gap-1.5">
                    <span class="h-1 w-8 rounded-full bg-[#00AEEF]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                    <span class="h-1 w-8 rounded-full bg-[#7AC143]"></span>
                </div>
            </div>

            <p class="reveal-4 text-white/95 text-[12.5px] leading-relaxed mx-auto mt-2 font-medium drop-shadow-[0_1px_4px_rgba(0,0,0,0.3)]">
                Tenemos el honor de invitarle a celebrar el esfuerzo, dedicación y culminación exitosa de nuestros nuevos Técnicos Profesionales.
            </p>

            <div class="reveal-4 info-panel mt-3 rounded-2xl p-3.5 text-left space-y-2">
                
                <div class="flex items-center gap-3.5">
                    <div class="icon-badge-fecha w-9 h-9 rounded-xl text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="block text-[9.5px] font-extrabold uppercase tracking-wider text-[#003893]">Fecha</span>
                        <p class="text-[#051B47] text-[13.5px] font-extrabold leading-snug whitespace-nowrap">
                            Sábado 12 de diciembre del 2026
                        </p>
                    </div>
                </div>

                <div class="h-px bg-slate-200 w-full"></div>

                <div class="flex items-center gap-3.5">
                    <div class="icon-badge-hora w-9 h-9 rounded-xl text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"></circle>
                            <polyline points="12 7 12 12 15.5 14"></polyline>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="block text-[9.5px] font-extrabold uppercase tracking-wider text-[#4E8B1E]">Hora</span>
                        <p class="text-[#051B47] text-[13.5px] font-extrabold leading-snug whitespace-nowrap">
                            10:00 AM
                        </p>
                    </div>
                </div>

                <div class="h-px bg-slate-200 w-full"></div>

                <div class="flex items-center gap-3.5">
                    <div class="icon-badge-lugar w-9 h-9 rounded-xl text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="block text-[9.5px] font-extrabold uppercase tracking-wider text-[#0077B6]">Lugar</span>
                        <p class="text-[#051B47] text-[13.5px] font-extrabold leading-snug whitespace-nowrap">
                            Centro Tecnológico Olof Palme
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <footer class="reveal-5 text-center z-10 flex flex-col items-center">
            <p class="text-white text-[12px] font-bold tracking-wide drop-shadow-[0_2px_4px_rgba(0,0,0,0.4)] whitespace-nowrap">
                ¡Su presencia dará mayor realce a este logro!
            </p>
            <p class="text-[#9BE858] text-[10px] font-extrabold uppercase tracking-[0.14em] mt-1 leading-tight whitespace-nowrap">
                Tecnológico Nacional • Educación Gratuita y de Calidad
            </p>
            <div class="mt-3 h-[106px] flex items-center justify-center">
                <img 
                    id="img-4719"
                    src="{{ asset('logo-4719.png') }}" 
                    alt="47/19 Viva Sandino Siempre Más Allá 2026" 
                    class="logo-4719 h-[168px] max-w-none w-auto object-contain translate-y-4"
                >
            </div>
        </footer>

    </main>

    <button
        id="btn-download"
        type="button"
        onclick="descargarInvitacion()"
        class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-gradient-to-r from-[#00AEEF] to-[#0077B6] hover:from-[#38BDF8] hover:to-[#00AEEF] text-white text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-[0_12px_28px_rgba(0,174,239,0.4)] hover:shadow-[0_16px_34px_rgba(0,174,239,0.55)] transform hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
        </svg>
        <span id="btn-download-text">Descargar Invitación (PNG HD)</span>
    </button>

    <script>
        const RUTA_FONDO = @json(asset('fondo-invitacion.png'));

        function lanzarCelebracion() {
            const colors = ['#00AEEF', '#7AC143', '#FFFFFF', '#38BDF8'];
            confetti({
                particleCount: 55,
                spread: 65,
                origin: { y: 0.58 },
                colors: colors,
                disableForReducedMotion: true
            });
        }

        function verificarFondoNegro(imgElement) {
            if (!imgElement || !imgElement.naturalWidth) return false;
            const probe = document.createElement('canvas');
            probe.width = 4;
            probe.height = 4;
            const pCtx = probe.getContext('2d');
            pCtx.drawImage(imgElement, 0, 0, 4, 4);
            const px = pCtx.getImageData(0, 0, 1, 1).data;
            return px[3] > 240 && px[0] < 20 && px[1] < 20 && px[2] < 20;
        }

        window.addEventListener('load', () => {
            const img4719 = document.getElementById('img-4719');
            if (verificarFondoNegro(img4719)) {
                img4719.style.mixBlendMode = 'lighten';
            }
            setTimeout(lanzarCelebracion, 650);
        });

        document.getElementById('card').addEventListener('click', lanzarCelebracion);

        function cargarImagen(src) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
        }

        function trazarRectanguloRedondeado(ctx, x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y);
            ctx.lineTo(x + w - r, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + r);
            ctx.lineTo(x + w, y + h - r);
            ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
            ctx.lineTo(x + r, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - r);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.closePath();
        }

        async function descargarInvitacion() {
            const btn = document.getElementById('btn-download');
            const btnText = document.getElementById('btn-download-text');

            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-wait');
            btnText.textContent = 'Generando Imagen HD...';

            try {
                await document.fonts.ready;

                const W = 1620;
                const H = 2430;
                const canvas = document.createElement('canvas');
                canvas.width = W;
                canvas.height = H;
                const ctx = canvas.getContext('2d');

                const fondo = await cargarImagen(RUTA_FONDO);
                const imgGob = document.getElementById('img-gobierno');
                const imgInatec = document.getElementById('img-inatec');
                const imgOlof = document.getElementById('img-olof');
                const img4719 = document.getElementById('img-4719');

                if (fondo) {
                    ctx.drawImage(fondo, 0, 0, W, H);
                } else {
                    ctx.fillStyle = '#003893';
                    ctx.fillRect(0, 0, W, H);
                }

                const topLogoY = 92;
                const topLogoH = 132;
                const maxLogoW = 630;

                if (imgGob && imgGob.naturalWidth > 0) {
                    const ratioGob = imgGob.naturalWidth / imgGob.naturalHeight;
                    let wGob = topLogoH * ratioGob;
                    let hGob = topLogoH;
                    if (wGob > maxLogoW) {
                        wGob = maxLogoW;
                        hGob = wGob / ratioGob;
                    }
                    ctx.save();
                    ctx.shadowColor = 'rgba(0, 0, 0, 0.3)';
                    ctx.shadowBlur = 18;
                    ctx.shadowOffsetY = 6;
                    ctx.drawImage(imgGob, W / 2 - 48 - wGob, topLogoY + (topLogoH - hGob) / 2, wGob, hGob);
                    ctx.restore();
                }

                ctx.fillStyle = 'rgba(255, 255, 255, 0.4)';
                ctx.fillRect(W / 2 - 2.25, topLogoY + 18, 4.5, 96);

                if (imgInatec && imgInatec.naturalWidth > 0) {
                    const ratioIna = imgInatec.naturalWidth / imgInatec.naturalHeight;
                    let wIna = topLogoH * ratioIna;
                    let hIna = topLogoH;
                    if (wIna > maxLogoW) {
                        wIna = maxLogoW;
                        hIna = wIna / ratioIna;
                    }
                    ctx.save();
                    ctx.shadowColor = 'rgba(0, 0, 0, 0.3)';
                    ctx.shadowBlur = 18;
                    ctx.shadowOffsetY = 6;
                    ctx.drawImage(imgInatec, W / 2 + 48, topLogoY + (topLogoH - hIna) / 2, wIna, hIna);
                    ctx.restore();
                }

                if (imgOlof && imgOlof.naturalWidth > 0) {
                    const ratioOlof = imgOlof.naturalWidth / imgOlof.naturalHeight;
                    let hOlof = 228;
                    let wOlof = hOlof * ratioOlof;
                    if (wOlof > 1200) {
                        wOlof = 1200;
                        hOlof = wOlof / ratioOlof;
                    }
                    ctx.save();
                    ctx.shadowColor = 'rgba(255, 255, 255, 0.9)';
                    ctx.shadowBlur = 24;
                    ctx.drawImage(imgOlof, (W - wOlof) / 2, 254, wOlof, hOlof);
                    ctx.restore();
                }

                const pillW = 735;
                const pillH = 82;
                const pillX = (W - pillW) / 2;
                const pillY = 532;

                trazarRectanguloRedondeado(ctx, pillX, pillY, pillW, pillH, pillH / 2);
                ctx.fillStyle = 'rgba(255, 255, 255, 0.15)';
                ctx.fill();
                ctx.lineWidth = 3;
                ctx.strokeStyle = 'rgba(255, 255, 255, 0.25)';
                ctx.stroke();

                ctx.save();
                ctx.translate(pillX + 44, pillY + 20);
                ctx.scale(1.75, 1.75);
                ctx.fillStyle = '#8CE043';
                ctx.fill(new Path2D('M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z'));
                ctx.restore();

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '700 31.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';
                ctx.letterSpacing = '2.5px';
                ctx.fillText('ACTO SOLEMNE DE GRADUACIÓN', pillX + 104, pillY + pillH / 2 + 2);
                ctx.letterSpacing = '0px';

                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';
                ctx.fillStyle = '#7CE0FF';
                ctx.font = '800 34.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.letterSpacing = '7px';
                ctx.fillText('INVITACIÓN OFICIAL', W / 2, 682);
                ctx.letterSpacing = '0px';

                ctx.save();
                ctx.shadowColor = 'rgba(0, 18, 65, 0.45)';
                ctx.shadowBlur = 28;
                ctx.shadowOffsetY = 9;
                ctx.fillStyle = '#FFFFFF';
                ctx.font = '800 96px "Playfair Display", Georgia, serif';
                ctx.fillText('Promoción de', W / 2, 778);
                ctx.fillText('Educación Técnica', W / 2, 886);
                ctx.restore();

                trazarRectanguloRedondeado(ctx, W / 2 - 122, 922, 96, 12, 6);
                ctx.fillStyle = '#00AEEF';
                ctx.fill();

                ctx.beginPath();
                ctx.arc(W / 2, 928, 7, 0, Math.PI * 2);
                ctx.fillStyle = '#FFFFFF';
                ctx.fill();

                trazarRectanguloRedondeado(ctx, W / 2 + 26, 922, 96, 12, 6);
                ctx.fillStyle = '#7AC143';
                ctx.fill();

                ctx.save();
                ctx.shadowColor = 'rgba(0, 0, 0, 0.3)';
                ctx.shadowBlur = 12;
                ctx.shadowOffsetY = 3;
                ctx.fillStyle = 'rgba(255, 255, 255, 0.96)';
                ctx.font = '500 37.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.fillText('Tenemos el honor de invitarle a celebrar el esfuerzo, dedicación y', W / 2, 996);
                ctx.fillText('culminación exitosa de nuestros nuevos Técnicos Profesionales.', W / 2, 1054);
                ctx.restore();

                const cardX = 156;
                const cardY = 1106;
                const cardW = W - 312;
                const cardH = 552;
                const cardR = 48;

                ctx.save();
                ctx.shadowColor = 'rgba(0, 16, 58, 0.42)';
                ctx.shadowBlur = 85;
                ctx.shadowOffsetY = 42;
                trazarRectanguloRedondeado(ctx, cardX, cardY, cardW, cardH, cardR);
                ctx.fillStyle = '#FFFFFF';
                ctx.fill();
                ctx.restore();

                ctx.save();
                trazarRectanguloRedondeado(ctx, cardX, cardY, cardW, cardH, cardR);
                ctx.clip();
                ctx.fillStyle = '#00AEEF';
                ctx.fillRect(cardX, cardY, cardW, 12);
                ctx.restore();

                const rowX = cardX + 42;
                const textX = rowX + 148;
                const r1Y = cardY + 46;

                const gradFecha = ctx.createLinearGradient(rowX, r1Y, rowX + 108, r1Y + 108);
                gradFecha.addColorStop(0, '#003893');
                gradFecha.addColorStop(1, '#00AEEF');
                trazarRectanguloRedondeado(ctx, rowX, r1Y, 108, 108, 30);
                ctx.fillStyle = gradFecha;
                ctx.fill();

                ctx.save();
                ctx.translate(rowX + 30, r1Y + 30);
                ctx.scale(2, 2);
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 2.3;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.stroke(new Path2D('M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z M16 2v4 M8 2v4 M3 10h18'));
                ctx.restore();

                ctx.textAlign = 'left';
                ctx.fillStyle = '#003893';
                ctx.font = '800 28.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.letterSpacing = '1.5px';
                ctx.fillText('FECHA', textX, r1Y + 40);
                ctx.letterSpacing = '0px';

                ctx.fillStyle = '#051B47';
                ctx.font = '800 40.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.fillText('Sábado 12 de diciembre del 2026', textX, r1Y + 90);

                ctx.fillStyle = '#E2E8F0';
                ctx.fillRect(rowX, cardY + 186, cardW - 84, 3);

                const r2Y = cardY + 220;
                const gradHora = ctx.createLinearGradient(rowX, r2Y, rowX + 108, r2Y + 108);
                gradHora.addColorStop(0, '#4E8B1E');
                gradHora.addColorStop(1, '#7AC143');
                trazarRectanguloRedondeado(ctx, rowX, r2Y, 108, 108, 30);
                ctx.fillStyle = gradHora;
                ctx.fill();

                ctx.save();
                ctx.translate(rowX + 30, r2Y + 30);
                ctx.scale(2, 2);
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 2.3;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.stroke(new Path2D('M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z M12 7v5l3.5 2'));
                ctx.restore();

                ctx.fillStyle = '#4E8B1E';
                ctx.font = '800 28.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.letterSpacing = '1.5px';
                ctx.fillText('HORA', textX, r2Y + 40);
                ctx.letterSpacing = '0px';

                ctx.fillStyle = '#051B47';
                ctx.font = '800 40.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.fillText('10:00 AM', textX, r2Y + 90);

                ctx.fillStyle = '#E2E8F0';
                ctx.fillRect(rowX, cardY + 360, cardW - 84, 3);

                const r3Y = cardY + 394;
                const gradLugar = ctx.createLinearGradient(rowX, r3Y, rowX + 108, r3Y + 108);
                gradLugar.addColorStop(0, '#0066B2');
                gradLugar.addColorStop(1, '#00B4D8');
                trazarRectanguloRedondeado(ctx, rowX, r3Y, 108, 108, 30);
                ctx.fillStyle = gradLugar;
                ctx.fill();

                ctx.save();
                ctx.translate(rowX + 30, r3Y + 30);
                ctx.scale(2, 2);
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 2.3;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.stroke(new Path2D('M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z'));
                ctx.restore();

                ctx.fillStyle = '#0077B6';
                ctx.font = '800 28.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.letterSpacing = '1.5px';
                ctx.fillText('LUGAR', textX, r3Y + 40);
                ctx.letterSpacing = '0px';

                ctx.fillStyle = '#051B47';
                ctx.font = '800 40.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.fillText('Centro Tecnológico Olof Palme', textX, r3Y + 90);

                ctx.textAlign = 'center';
                ctx.save();
                ctx.shadowColor = 'rgba(0, 0, 0, 0.4)';
                ctx.shadowBlur = 12;
                ctx.shadowOffsetY = 4;
                ctx.fillStyle = '#FFFFFF';
                ctx.font = '700 36px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.fillText('¡Su presencia dará mayor realce a este logro!', W / 2, 1732);
                ctx.restore();

                ctx.fillStyle = '#9BE858';
                ctx.font = '800 29.5px "Plus Jakarta Sans", "Segoe UI", sans-serif';
                ctx.letterSpacing = '3.5px';
                ctx.fillText('TECNOLÓGICO NACIONAL • EDUCACIÓN GRATUITA Y DE CALIDAD', W / 2, 1784);
                ctx.letterSpacing = '0px';

                if (img4719 && img4719.naturalWidth > 0) {
                    const ratio4719 = img4719.naturalWidth / img4719.naturalHeight;
                    const h4719 = 475;
                    const w4719 = h4719 * ratio4719;
                    ctx.save();
                    if (verificarFondoNegro(img4719)) {
                        ctx.globalCompositeOperation = 'lighten';
                    }
                    ctx.drawImage(img4719, (W - w4719) / 2, 1785, w4719, h4719);
                    ctx.restore();
                }

                const dataUrl = canvas.toDataURL('image/png', 1.0);
                const link = document.createElement('a');
                link.download = 'Invitacion-Promocion-Olof-Palme-2026-HD.png';
                link.href = dataUrl;
                link.click();
            } catch (error) {
                console.error('Error al exportar:', error);
                alert('No se pudo exportar la imagen. Verifica que los archivos estén en la carpeta public.');
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-80', 'cursor-wait');
                btnText.textContent = 'Descargar Invitación (PNG HD)';
            }
        }
    </script>
</body>
</html>