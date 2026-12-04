// public/assets/js/media-optimizer.js
// Compresión automática de imágenes en navegador + optimización / extracción de portada para Reels en video

(function (global) {
    'use strict';

    function formatBytes(bytes) {
        const b = Number(bytes) || 0;
        if (b >= 1024 * 1024) return (b / (1024 * 1024)).toFixed(2) + ' MB';
        return Math.max(1, Math.round(b / 1024)) + ' KB';
    }

    function formatDuration(sec) {
        const s = Math.max(1, Math.round(Number(sec) || 0));
        const m = Math.floor(s / 60);
        const rem = s % 60;
        return m + ':' + (rem < 10 ? '0' : '') + rem;
    }

    async function compressImageFile(file, options = {}) {
        const maxBytes = options.maxBytes ?? (380 * 1024);
        const maxDim = options.maxDim ?? 1600;
        const quality = options.quality ?? 0.84;

        if (!file || !file.type || !file.type.startsWith('image/') || file.type === 'image/gif') {
            return { file, originalBytes: file?.size || 0, finalBytes: file?.size || 0, compressed: false };
        }
        if (file.size <= maxBytes && !options.forceResize) {
            return { file, originalBytes: file.size, finalBytes: file.size, compressed: false };
        }

        try {
            const url = URL.createObjectURL(file);
            const img = await new Promise((res, rej) => {
                const i = new Image();
                i.onload = () => res(i);
                i.onerror = rej;
                i.src = url;
            });
            URL.revokeObjectURL(url);

            const maxSide = Math.max(img.naturalWidth || img.width, img.naturalHeight || img.height);
            const scale = Math.min(1, maxDim / Math.max(1, maxSide));
            const w = Math.max(1, Math.round((img.naturalWidth || img.width) * scale));
            const h = Math.max(1, Math.round((img.naturalHeight || img.height) * scale));

            if (scale >= 1 && file.size <= maxBytes) {
                return { file, originalBytes: file.size, finalBytes: file.size, compressed: false };
            }

            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(img, 0, 0, w, h);

            let outType = 'image/webp';
            let outExt = '.webp';
            let blob = await new Promise((r) => canvas.toBlob(r, outType, quality));
            if (!blob || blob.type !== outType) {
                outType = 'image/jpeg';
                outExt = '.jpg';
                blob = await new Promise((r) => canvas.toBlob(r, outType, quality));
            }
            if (!blob || blob.size >= file.size) {
                return { file, originalBytes: file.size, finalBytes: file.size, compressed: false };
            }

            const newName = (file.name || 'imagen').replace(/\.[^.]+$/, '') + outExt;
            const outFile = new File([blob], newName, { type: outType, lastModified: Date.now() });
            return {
                file: outFile,
                originalBytes: file.size,
                finalBytes: outFile.size,
                compressed: true,
            };
        } catch (err) {
            return { file, originalBytes: file.size, finalBytes: file.size, compressed: false };
        }
    }

    function showInputFeedback(inputEl, message, tone = 'emerald') {
        if (!inputEl || !inputEl.parentElement) return;
        let badge = inputEl.parentElement.querySelector('.bag-media-opt-badge[data-for="' + (inputEl.name || inputEl.id || 'file') + '"]');
        if (!badge) {
            badge = document.createElement('p');
            badge.dataset.for = inputEl.name || inputEl.id || 'file';
            inputEl.insertAdjacentElement('afterend', badge);
        }
        badge.className = 'bag-media-opt-badge mt-1 text-[10px] font-semibold ' +
            (tone === 'amber' ? 'text-amberBright' : (tone === 'red' ? 'text-red-400' : 'text-emeraldDeal'));
        badge.textContent = message;
    }

    async function optimizeInput(inputEl, options = {}) {
        if (!inputEl || !inputEl.files || !inputEl.files.length || typeof DataTransfer === 'undefined') {
            return null;
        }
        if (inputEl.dataset.optimizingSelf === '1') {
            return null;
        }

        const files = Array.from(inputEl.files);
        const maxDim = Number(inputEl.dataset.maxDim || options.maxDim || 1600);
        const maxBytes = Number(inputEl.dataset.maxKb || 0) * 1024 || options.maxBytes || (380 * 1024);

        const dt = new DataTransfer();
        let origTotal = 0;
        let finalTotal = 0;
        let anyCompressed = false;

        for (const f of files) {
            const res = await compressImageFile(f, { maxDim, maxBytes, quality: options.quality || 0.84 });
            origTotal += res.originalBytes;
            finalTotal += res.finalBytes;
            if (res.compressed) anyCompressed = true;
            dt.items.add(res.file);
        }

        if (anyCompressed) {
            inputEl.dataset.optimizingSelf = '1';
            try {
                inputEl.files = dt.files;
            } finally {
                delete inputEl.dataset.optimizingSelf;
            }
            const savedPct = Math.max(1, Math.round((1 - (finalTotal / Math.max(1, origTotal))) * 100));
            showInputFeedback(inputEl, `⚡ Imagen optimizada: ${formatBytes(origTotal)} → ${formatBytes(finalTotal)} (-${savedPct}%)`, 'emerald');
        } else if (finalTotal > 0) {
            showInputFeedback(inputEl, `✓ Lista (${formatBytes(finalTotal)})`, 'emerald');
        }
        return { origTotal, finalTotal, anyCompressed };
    }

    async function extractVideoMetadataAndPoster(videoFile) {
        const url = URL.createObjectURL(videoFile);
        const video = document.createElement('video');
        video.muted = true;
        video.playsInline = true;
        video.preload = 'auto';
        video.src = url;

        try {
            await new Promise((res, rej) => {
                video.onloadedmetadata = () => res();
                video.onerror = () => rej(new Error('No se pudo leer el video'));
            });
            const duration = Number(video.duration) || 0;
            const width = video.videoWidth || 720;
            const height = video.videoHeight || 1280;

            const seekTarget = Math.min(Math.max(0.2, duration * 0.2), Math.max(0.2, duration - 0.1));
            if (Number.isFinite(seekTarget) && duration > 0.3) {
                await new Promise((res) => {
                    const done = () => res();
                    video.onseeked = done;
                    setTimeout(done, 1200);
                    video.currentTime = seekTarget;
                });
            }

            const canvas = document.createElement('canvas');
            const maxPosterH = 960;
            const scale = Math.min(1, maxPosterH / Math.max(1, height));
            canvas.width = Math.max(1, Math.round(width * scale));
            canvas.height = Math.max(1, Math.round(height * scale));
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            const blob = await new Promise((r) => canvas.toBlob(r, 'image/jpeg', 0.85));
            const posterFile = blob
                ? new File([blob], (videoFile.name || 'portada').replace(/\.[^.]+$/, '') + '-portada.jpg', { type: 'image/jpeg', lastModified: Date.now() })
                : null;

            return {
                duration,
                durationText: formatDuration(duration),
                width,
                height,
                posterFile,
            };
        } finally {
            URL.revokeObjectURL(url);
        }
    }

    async function compressVideoFile(videoFile, options = {}) {
        if (typeof MediaRecorder === 'undefined') {
            throw new Error('Tu navegador no admite compresión directa de video.');
        }
        const maxHeight = options.maxHeight || 1080;
        const maxWidth = options.maxWidth || 720;
        const bitrate = options.videoBitsPerSecond || 950000;
        const onProgress = typeof options.onProgress === 'function' ? options.onProgress : () => {};

        const mimeCandidates = [
            'video/webm;codecs=vp9,opus',
            'video/webm;codecs=vp8,opus',
            'video/webm',
            'video/mp4',
        ];
        const chosenMime = mimeCandidates.find((m) => {
            try { return MediaRecorder.isTypeSupported(m); } catch (e) { return false; }
        }) || '';
        if (!chosenMime) {
            throw new Error('No hay códec de grabación compatible en este navegador.');
        }

        const url = URL.createObjectURL(videoFile);
        const video = document.createElement('video');
        video.src = url;
        video.playsInline = true;
        video.muted = true;
        video.preload = 'auto';

        try {
            await new Promise((res, rej) => {
                video.onloadedmetadata = () => res();
                video.onerror = () => rej(new Error('No se pudo cargar el archivo de video.'));
            });

            const duration = Math.max(0.5, Number(video.duration) || 1);
            const vw = video.videoWidth || 720;
            const vh = video.videoHeight || 1280;
            const scale = Math.min(1, maxWidth / vw, maxHeight / vh);
            const cw = Math.max(2, Math.round((vw * scale) / 2) * 2);
            const ch = Math.max(2, Math.round((vh * scale) / 2) * 2);

            const canvas = document.createElement('canvas');
            canvas.width = cw;
            canvas.height = ch;
            const ctx = canvas.getContext('2d');

            const canvasStream = canvas.captureStream(24);
            let audioTrack = null;
            try {
                const vStream = video.captureStream ? video.captureStream() : (video.mozCaptureStream ? video.mozCaptureStream() : null);
                if (vStream) {
                    const tracks = vStream.getAudioTracks();
                    if (tracks && tracks.length) {
                        audioTrack = tracks[0];
                        canvasStream.addTrack(audioTrack);
                    }
                }
            } catch (ignore) {}

            const chunks = [];
            const recorder = new MediaRecorder(canvasStream, {
                mimeType: chosenMime,
                videoBitsPerSecond: bitrate,
            });
            recorder.ondataavailable = (e) => {
                if (e.data && e.data.size > 0) chunks.push(e.data);
            };

            const stoppedPromise = new Promise((resolve) => {
                recorder.onstop = () => resolve();
            });

            let rafId = null;
            const drawLoop = () => {
                if (!video.paused && !video.ended) {
                    ctx.drawImage(video, 0, 0, cw, ch);
                    onProgress(Math.min(99, Math.round((video.currentTime / duration) * 100)));
                    rafId = requestAnimationFrame(drawLoop);
                }
            };

            recorder.start(250);
            await video.play();
            drawLoop();

            await new Promise((resolve) => {
                video.onended = () => resolve();
                setTimeout(() => resolve(), Math.ceil((duration + 4) * 1000));
            });

            if (rafId) cancelAnimationFrame(rafId);
            ctx.drawImage(video, 0, 0, cw, ch);
            if (recorder.state !== 'inactive') {
                recorder.stop();
            }
            await stoppedPromise;
            onProgress(100);

            const ext = chosenMime.indexOf('mp4') !== -1 ? '.mp4' : '.webm';
            const outType = chosenMime.split(';')[0];
            const outBlob = new Blob(chunks, { type: outType });
            const outName = (videoFile.name || 'reel').replace(/\.[^.]+$/, '') + '-opt' + ext;
            return new File([outBlob], outName, { type: outType, lastModified: Date.now() });
        } finally {
            video.pause();
            URL.revokeObjectURL(url);
        }
    }

    // Optimización automática en todos los inputs de imagen del Admin
    document.addEventListener('change', (e) => {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
        const accept = (input.getAttribute('accept') || '').toLowerCase();
        if (!accept.includes('image') || input.dataset.noAutoOpt === '1') return;
        if (!input.files || !input.files.length) return;
        optimizeInput(input);
    }, true);

    global.BagMediaOptimizer = {
        formatBytes,
        formatDuration,
        compressImageFile,
        optimizeInput,
        extractVideoMetadataAndPoster,
        compressVideoFile,
    };
})(window);
