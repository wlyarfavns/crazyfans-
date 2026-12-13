import { Canvas, IText, FabricImage, loadSVGFromURL, util } from 'fabric';

const root = document.getElementById('cf-editor');

if (root) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const saveUrl = root.dataset.saveUrl;
    const uploadUrl = root.dataset.uploadUrl;
    const existingFront = root.dataset.frontJson || '';
    const existingBack = root.dataset.backJson || '';
    const initialColor = root.dataset.initialColor || '#14161C';
    const initialProduk = root.dataset.produkId || '';
    let frontMask = root.dataset.frontMask || '';
    let backMask = root.dataset.backMask || frontMask;
    let printArea = { left: 28.5, top: 24, width: 43, height: 54 };

    const canvas = new Canvas('cf-canvas', {
        width: 200,
        height: 250,
        preserveObjectStacking: true,
        selectionColor: 'rgba(220, 38, 38, 0.12)',
        selectionBorderColor: '#DC2626',
    });

    const shirtTint = document.getElementById('cf-shirt-tint');
    const shirtShading = document.getElementById('cf-shirt-shading');
    const printAreaEl = document.getElementById('cf-print-area');
    const thumbFrontTint = document.getElementById('cf-thumb-front-tint');
    const thumbFrontImg = document.getElementById('cf-thumb-front-img');
    const thumbBackTint = document.getElementById('cf-thumb-back-tint');
    const thumbBackImg = document.getElementById('cf-thumb-back-img');
    const thumbTints = root.querySelectorAll('.cf-thumb-tint');
    const frontPreviewImg = document.getElementById('cf-preview-front');
    const backPreviewImg = document.getElementById('cf-preview-back');
    const layerList = document.getElementById('cf-layer-list');
    const statusText = document.getElementById('cf-editor-status');
    const textProps = document.getElementById('cf-text-props');
    const objControls = document.getElementById('cf-obj-controls');
    const textInputEl = document.getElementById('cf-text-input');
    const fontFamilyEl = document.getElementById('cf-font-family');
    const fontSizeEl = document.getElementById('cf-font-size');
    const fontSizeRange = document.getElementById('cf-font-size-range');
    const fontSizeVal = document.getElementById('cf-font-size-val');
    const charSpacingEl = document.getElementById('cf-char-spacing');
    const charSpacingVal = document.getElementById('cf-char-spacing-val');
    const lineHeightEl = document.getElementById('cf-line-height');
    const lineHeightVal = document.getElementById('cf-line-height-val');
    const textColorEl = document.getElementById('cf-text-color');
    const strokeColorEl = document.getElementById('cf-stroke-color');
    const strokeWidthEl = document.getElementById('cf-stroke-width');
    const clipartColorEl = document.getElementById('cf-clipart-color');
    const customShirtColor = document.getElementById('cf-custom-shirt-color');
    const objOpacityEl = document.getElementById('cf-obj-opacity');
    const objOpacityVal = document.getElementById('cf-obj-opacity-val');
    const objAngleEl = document.getElementById('cf-obj-angle');
    const objAngleVal = document.getElementById('cf-obj-angle-val');
    const produkSelect = document.getElementById('cf-produk-select');
    const ukuranSelect = document.getElementById('cf-ukuran-select');
    const saveBtn = document.getElementById('cf-save-btn');
    const undoBtn = document.getElementById('cf-undo-btn');
    const redoBtn = document.getElementById('cf-redo-btn');
    const sideBadge = document.getElementById('cf-side-badge');
    const stageWrap = document.getElementById('cf-stage-wrap');
    const zoomLabel = document.getElementById('cf-zoom-label');
    const colorNameEl = document.getElementById('cf-color-name');
    const headerColorDot = document.getElementById('cf-header-color-dot');
    const headerProductName = document.getElementById('cf-header-product-name');
    const headerSize = document.getElementById('cf-header-size');
    const specBahan = document.getElementById('cf-spec-bahan');
    const specGsm = document.getElementById('cf-spec-gsm');
    const specDesc = document.getElementById('cf-spec-desc');
    const specHarga = document.getElementById('cf-spec-harga');
    const downloadToggle = document.getElementById('cf-download-toggle');
    const downloadMenu = document.getElementById('cf-download-menu');
    const downloadBtn = document.getElementById('cf-download-btn');
    const exportFormatEl = document.getElementById('cf-export-format');
    const exportScopeEl = document.getElementById('cf-export-scope');

    let activeSide = 'depan';
    let shirtColor = initialColor;
    let isRestoring = false;
    let zoomLevel = 1;

    const draftKey = 'cf_editor_draft_v1';
    const sideState = {
        depan: existingFront || null,
        belakang: existingBack || null,
    };

    const history = {
        depan: { undo: [], redo: [] },
        belakang: { undo: [], redo: [] },
    };

    const switchPanel = (tabName) => {
        root.querySelectorAll('[data-panel-tab]').forEach((btn) => {
            btn.dataset.active = btn.dataset.panelTab === tabName ? 'true' : 'false';
        });
        root.querySelectorAll('[data-panel-content]').forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.panelContent !== tabName);
        });
    };

    root.querySelectorAll('[data-panel-tab]').forEach((btn) => {
        btn.addEventListener('click', () => switchPanel(btn.dataset.panelTab));
    });

    downloadToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        downloadMenu?.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (downloadMenu && !downloadMenu.contains(e.target) && e.target !== downloadToggle) {
            downloadMenu.classList.add('hidden');
        }
    });

    const applyZoom = (next) => {
        zoomLevel = Math.min(1.35, Math.max(0.75, Math.round(next * 100) / 100));
        if (stageWrap) stageWrap.style.transform = `scale(${zoomLevel})`;
        if (zoomLabel) zoomLabel.textContent = `${Math.round(zoomLevel * 100)}%`;
    };

    document.getElementById('cf-zoom-in')?.addEventListener('click', () => applyZoom(zoomLevel + 0.1));
    document.getElementById('cf-zoom-out')?.addEventListener('click', () => applyZoom(zoomLevel - 0.1));
    document.getElementById('cf-zoom-reset')?.addEventListener('click', () => applyZoom(1));

    const setStatus = (msg, isError = false) => {
        if (!statusText) return;
        statusText.textContent = msg;
        statusText.className = isError
            ? 'hidden lg:inline text-xs font-medium text-[#DC2626] mr-1'
            : 'hidden lg:inline text-xs text-[#737373] mr-1';
    };

    const setShirtMask = (maskUrl) => {
        if (shirtTint && maskUrl) {
            shirtTint.style.webkitMaskImage = `url('${maskUrl}')`;
            shirtTint.style.maskImage = `url('${maskUrl}')`;
        }
        if (shirtShading && maskUrl) {
            shirtShading.src = maskUrl;
        }
    };

    const setShirtColor = (hex, label = '') => {
        shirtColor = hex;
        if (shirtTint) shirtTint.style.backgroundColor = hex;
        thumbTints.forEach((el) => { el.style.backgroundColor = hex; });
        if (headerColorDot) headerColorDot.style.backgroundColor = hex;
        if (customShirtColor) customShirtColor.value = hex;
        let matchedName = label;
        root.querySelectorAll('[data-swatch]').forEach((btn) => {
            const active = btn.dataset.swatch.toLowerCase() === hex.toLowerCase();
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-[#111111]', active);
            btn.classList.toggle('ring-offset-2', active);
            if (active && !matchedName) matchedName = btn.dataset.swatchName || '';
        });
        if (colorNameEl) colorNameEl.textContent = matchedName || hex.toUpperCase();
        saveDraft();
    };

    customShirtColor?.addEventListener('input', () => {
        setShirtColor(customShirtColor.value, customShirtColor.value.toUpperCase());
    });

    const updateProductSpecs = () => {
        const opt = produkSelect?.selectedOptions?.[0];
        if (!opt) return;
        if (headerProductName) headerProductName.textContent = opt.dataset.nama || opt.textContent.trim();
        if (specBahan) specBahan.textContent = opt.dataset.bahan || '-';
        if (specGsm) specGsm.textContent = opt.dataset.gsm ? `${opt.dataset.gsm} gsm` : '-';
        if (specDesc) specDesc.textContent = opt.dataset.deskripsi || '';
        if (specHarga) {
            const num = Number(opt.dataset.harga || 0);
            specHarga.textContent = `Rp ${num.toLocaleString('id-ID')}`;
        }
        if (opt.dataset.frontMask) frontMask = opt.dataset.frontMask;
        if (opt.dataset.backMask) backMask = opt.dataset.backMask;
        if (opt.dataset.areaLeft) {
            printArea = {
                left: Number(opt.dataset.areaLeft),
                top: Number(opt.dataset.areaTop),
                width: Number(opt.dataset.areaWidth),
                height: Number(opt.dataset.areaHeight),
            };
            if (printAreaEl) {
                printAreaEl.style.left = `${printArea.left}%`;
                printAreaEl.style.top = `${printArea.top}%`;
                printAreaEl.style.width = `${printArea.width}%`;
                printAreaEl.style.height = `${printArea.height}%`;
            }
        }
        if (thumbFrontTint && frontMask) {
            thumbFrontTint.style.webkitMaskImage = `url('${frontMask}')`;
            thumbFrontTint.style.maskImage = `url('${frontMask}')`;
        }
        if (thumbFrontImg && frontMask) thumbFrontImg.src = frontMask;
        if (thumbBackTint && backMask) {
            thumbBackTint.style.webkitMaskImage = `url('${backMask}')`;
            thumbBackTint.style.maskImage = `url('${backMask}')`;
        }
        if (thumbBackImg && backMask) thumbBackImg.src = backMask;
        setShirtMask(activeSide === 'depan' ? frontMask : backMask);
    };

    produkSelect?.addEventListener('change', () => {
        updateProductSpecs();
        saveDraft();
    });

    ukuranSelect?.addEventListener('change', () => {
        if (headerSize) headerSize.textContent = ukuranSelect.value;
    });

    const constrainObject = (obj) => {
        if (!obj) return;
        obj.setCoords();
        const bound = obj.getBoundingRect();
        if (bound.left < 0) obj.left -= bound.left;
        if (bound.top < 0) obj.top -= bound.top;
        if (bound.left + bound.width > canvas.width) obj.left -= bound.left + bound.width - canvas.width;
        if (bound.top + bound.height > canvas.height) obj.top -= bound.top + bound.height - canvas.height;
    };

    const serializeCanvas = () => JSON.stringify(canvas.toJSON());

    const renderThumb = (side) => {
        const img = side === 'depan' ? frontPreviewImg : backPreviewImg;
        if (!img) return;
        if (canvas.getObjects().length === 0 && side === activeSide) {
            img.classList.add('hidden');
            return;
        }
        const url = canvas.toDataURL({ format: 'png', multiplier: 1 });
        img.src = url;
        img.classList.remove('hidden');
    };

    const saveDraft = () => {
        sideState[activeSide] = serializeCanvas();
        try {
            localStorage.setItem(
                draftKey,
                JSON.stringify({
                    shirtColor,
                    produkId: produkSelect?.value || initialProduk,
                    depan: sideState.depan,
                    belakang: sideState.belakang,
                })
            );
        } catch {}
    };

    const pushHistory = () => {
        if (isRestoring) return;
        const stack = history[activeSide];
        const snap = serializeCanvas();
        if (stack.undo[stack.undo.length - 1] !== snap) {
            stack.undo.push(snap);
            if (stack.undo.length > 30) stack.undo.shift();
            stack.redo = [];
        }
        saveDraft();
        renderThumb(activeSide);
        refreshLayers();
        updateUndoRedoButtons();
    };

    const updateUndoRedoButtons = () => {
        const stack = history[activeSide];
        if (undoBtn) undoBtn.disabled = stack.undo.length <= 1;
        if (redoBtn) redoBtn.disabled = stack.redo.length === 0;
    };

    const refreshLayers = () => {
        if (!layerList) return;
        const objs = [...canvas.getObjects()].reverse();
        layerList.innerHTML = '';

        if (objs.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'text-xs text-[#737373] py-2';
            empty.textContent = 'Belum ada objek pada sisi ini.';
            layerList.appendChild(empty);
            return;
        }

        objs.forEach((obj, idx) => {
            const row = document.createElement('div');
            const isActive = canvas.getActiveObject() === obj;
            row.className = isActive
                ? 'flex items-center justify-between gap-2 rounded-md border border-[#111111] bg-[#F5F5F5] px-2.5 py-2 text-xs'
                : 'flex items-center justify-between gap-2 rounded-md border border-[#E5E5E5] bg-white px-2.5 py-2 text-xs';

            const labelBtn = document.createElement('button');
            labelBtn.type = 'button';
            labelBtn.className = 'flex-1 text-left font-medium truncate cursor-pointer';
            labelBtn.textContent = obj.type === 'i-text' ? (obj.text || 'Teks').slice(0, 18) : `Objek ${objs.length - idx}`;
            labelBtn.addEventListener('click', () => {
                canvas.setActiveObject(obj);
                canvas.renderAll();
                syncControls();
                refreshLayers();
            });

            const controls = document.createElement('div');
            controls.className = 'flex items-center gap-1';

            const upBtn = document.createElement('button');
            upBtn.type = 'button';
            upBtn.className = 'px-1.5 py-0.5 rounded border border-[#E5E5E5] bg-white hover:bg-[#F5F5F5] cursor-pointer';
            upBtn.textContent = '↑';
            upBtn.title = 'Majukan layer';
            upBtn.addEventListener('click', () => {
                canvas.bringObjectForward(obj);
                canvas.renderAll();
                pushHistory();
            });

            const downBtn = document.createElement('button');
            downBtn.type = 'button';
            downBtn.className = 'px-1.5 py-0.5 rounded border border-[#E5E5E5] bg-white hover:bg-[#F5F5F5] cursor-pointer';
            downBtn.textContent = '↓';
            downBtn.title = 'Mundurkan layer';
            downBtn.addEventListener('click', () => {
                canvas.sendObjectBackwards(obj);
                canvas.renderAll();
                pushHistory();
            });

            controls.appendChild(upBtn);
            controls.appendChild(downBtn);
            row.appendChild(labelBtn);
            row.appendChild(controls);
            layerList.appendChild(row);
        });
    };

    const syncFontSizeDisplay = (size) => {
        const val = String(Math.round(size || 24));
        if (fontSizeEl) fontSizeEl.value = val;
        if (fontSizeRange) fontSizeRange.value = val;
        if (fontSizeVal) fontSizeVal.textContent = `${val} px`;
    };

    const syncControls = () => {
        const active = canvas.getActiveObject();

        if (objControls) {
            if (active) {
                objControls.classList.remove('opacity-50', 'pointer-events-none');
                const op = typeof active.opacity === 'number' ? active.opacity : 1;
                const ang = Math.round(active.angle || 0);
                if (objOpacityEl) objOpacityEl.value = String(op);
                if (objOpacityVal) objOpacityVal.textContent = `${Math.round(op * 100)}%`;
                if (objAngleEl) objAngleEl.value = String(ang > 180 ? ang - 360 : ang);
                if (objAngleVal) objAngleVal.textContent = `${ang > 180 ? ang - 360 : ang}°`;
            } else {
                objControls.classList.add('opacity-50', 'pointer-events-none');
            }
        }

        if (textProps) {
            if (active && active.type === 'i-text') {
                textProps.classList.remove('opacity-50', 'pointer-events-none');
                if (fontFamilyEl) fontFamilyEl.value = active.fontFamily || 'Plus Jakarta Sans';
                syncFontSizeDisplay(active.fontSize || 24);
                if (charSpacingEl) {
                    const cs = Math.round(active.charSpacing || 0);
                    charSpacingEl.value = String(cs);
                    if (charSpacingVal) charSpacingVal.textContent = String(cs);
                }
                if (lineHeightEl) {
                    const lh = Number(active.lineHeight || 1.15).toFixed(2);
                    lineHeightEl.value = lh;
                    if (lineHeightVal) lineHeightVal.textContent = lh;
                }
                if (textColorEl && typeof active.fill === 'string') textColorEl.value = active.fill;
                if (strokeColorEl && typeof active.stroke === 'string') strokeColorEl.value = active.stroke;
                if (strokeWidthEl) strokeWidthEl.value = String(active.strokeWidth || 0);
            } else {
                textProps.classList.add('opacity-50', 'pointer-events-none');
            }
        }
    };

    const FONT_SYSTEM = new Set(['Georgia', 'Courier New', 'Arial', 'Times New Roman', 'sans-serif', 'serif', 'monospace']);

    const ensureFontLoaded = async (family, weight = 400, style = 'normal') => {
        if (!family || FONT_SYSTEM.has(family) || !document.fonts?.load) return;
        const safeFamily = `"${family.replace(/"/g, '')}"`;
        const w = weight === 'bold' ? 700 : (weight || 400);
        const s = style === 'italic' ? 'italic ' : '';
        try {
            await Promise.allSettled([
                document.fonts.load(`${s}400 28px ${safeFamily}`),
                document.fonts.load(`${s}700 28px ${safeFamily}`),
                document.fonts.load(`${s}${w} 28px ${safeFamily}`),
            ]);
            await document.fonts.ready;
        } catch {}
    };

    const refreshTextObject = (obj) => {
        if (!obj) return;
        obj.set('dirty', true);
        if (typeof obj.clearContextTop === 'function') obj.clearContextTop();
        if (typeof obj._clearCache === 'function') obj._clearCache();
        if (typeof obj.initDimensions === 'function') obj.initDimensions();
        obj.setCoords();
        canvas.requestRenderAll();
        canvas.renderAll();
    };

    const isTextObj = (obj) => Boolean(obj && (obj.type === 'i-text' || obj.type === 'text' || obj.type === 'textbox'));

    const loadSide = async (side) => {
        isRestoring = true;
        canvas.clear();
        const json = sideState[side];
        if (json) {
            try {
                await canvas.loadFromJSON(json);
                const textObjs = canvas.getObjects().filter(isTextObj);
                if (textObjs.length > 0) {
                    await Promise.allSettled(
                        textObjs.map((t) => ensureFontLoaded(t.fontFamily, t.fontWeight, t.fontStyle))
                    );
                    textObjs.forEach((t) => refreshTextObject(t));
                }
            } catch {}
        }
        canvas.renderAll();
        if (history[side].undo.length === 0) {
            history[side].undo.push(serializeCanvas());
        }
        isRestoring = false;
        renderThumb(side);
        refreshLayers();
        syncControls();
        updateUndoRedoButtons();
    };

    const switchSide = async (side) => {
        if (side === activeSide) return;
        sideState[activeSide] = serializeCanvas();
        renderThumb(activeSide);
        activeSide = side;
        root.querySelectorAll('[data-side]').forEach((btn) => {
            btn.dataset.active = btn.dataset.side === side ? 'true' : 'false';
        });
        if (sideBadge) sideBadge.textContent = side === 'depan' ? 'Depan' : 'Belakang';
        setShirtMask(side === 'depan' ? frontMask : backMask);
        await loadSide(side);
        saveDraft();
    };

    canvas.on('object:moving', (e) => constrainObject(e.target));
    canvas.on('object:modified', () => {
        syncControls();
        pushHistory();
    });
    canvas.on('selection:created', () => {
        syncControls();
        refreshLayers();
        if (canvas.getActiveObject()?.type === 'i-text') switchPanel('teks');
    });
    canvas.on('selection:updated', () => {
        syncControls();
        refreshLayers();
        if (canvas.getActiveObject()?.type === 'i-text') switchPanel('teks');
    });
    canvas.on('selection:cleared', () => {
        syncControls();
        refreshLayers();
    });

    root.querySelectorAll('[data-swatch]').forEach((btn) => {
        btn.addEventListener('click', () => setShirtColor(btn.dataset.swatch, btn.dataset.swatchName || ''));
    });

    root.querySelectorAll('[data-side]').forEach((btn) => {
        btn.addEventListener('click', () => switchSide(btn.dataset.side));
    });

    document.getElementById('cf-add-text')?.addEventListener('click', async () => {
        const rawText = (textInputEl?.value || '').trim();
        const isLightShirt = ['#F7F7F5', '#FFFFFF', '#E8DFD1', '#D1D5DB'].includes(shirtColor.toUpperCase());
        const family = fontFamilyEl?.value || 'Plus Jakarta Sans';
        await ensureFontLoaded(family, 700, 'normal');
        const text = new IText(rawText || 'TEKS ANDA', {
            left: 36,
            top: 70,
            fontFamily: family,
            fontSize: Number(fontSizeEl?.value || 24),
            fill: isLightShirt ? '#111111' : (textColorEl?.value || '#FFFFFF'),
            fontWeight: 700,
        });
        canvas.add(text);
        canvas.setActiveObject(text);
        refreshTextObject(text);
        if (textInputEl) textInputEl.value = '';
        pushHistory();
        setStatus('Teks ditambahkan');
    });

    const applySelectedFont = async () => {
        const active = canvas.getActiveObject();
        if (!isTextObj(active) || !fontFamilyEl) return;
        const family = fontFamilyEl.value;
        active.set('fontFamily', family);
        if (active.isEditing && typeof active.removeStyle === 'function') {
            active.removeStyle('fontFamily');
        } else if (active.styles && Object.keys(active.styles).length > 0 && typeof active.setSelectionStyles === 'function') {
            active.setSelectionStyles({ fontFamily: family }, 0, (active.text || '').length);
        }
        refreshTextObject(active);
        setStatus(`Memuat font ${family}...`);
        await ensureFontLoaded(family, active.fontWeight, active.fontStyle);
        refreshTextObject(active);
        pushHistory();
        setStatus(`Font: ${family}`);
    };

    fontFamilyEl?.addEventListener('change', applySelectedFont);

    fontSizeRange?.addEventListener('input', () => {
        const val = Number(fontSizeRange.value) || 24;
        syncFontSizeDisplay(val);
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            active.set('fontSize', val);
            canvas.renderAll();
            pushHistory();
        }
    });

    charSpacingEl?.addEventListener('input', () => {
        const val = Number(charSpacingEl.value) || 0;
        if (charSpacingVal) charSpacingVal.textContent = String(val);
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            active.set('charSpacing', val);
            canvas.renderAll();
            pushHistory();
        }
    });

    lineHeightEl?.addEventListener('input', () => {
        const val = Number(lineHeightEl.value) || 1.15;
        if (lineHeightVal) lineHeightVal.textContent = val.toFixed(2);
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            active.set('lineHeight', val);
            canvas.renderAll();
            pushHistory();
        }
    });

    textColorEl?.addEventListener('input', () => {
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            active.set('fill', textColorEl.value);
            canvas.renderAll();
            pushHistory();
        }
    });

    const applyStroke = () => {
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            const w = Number(strokeWidthEl?.value || 0);
            active.set({
                stroke: w > 0 ? (strokeColorEl?.value || '#111111') : null,
                strokeWidth: w,
                paintFirst: 'stroke',
            });
            canvas.renderAll();
            pushHistory();
        }
    };

    strokeColorEl?.addEventListener('input', applyStroke);
    strokeWidthEl?.addEventListener('input', applyStroke);

    root.querySelectorAll('[data-quick-text-color]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const hex = btn.dataset.quickTextColor;
            if (textColorEl) textColorEl.value = hex;
            const active = canvas.getActiveObject();
            if (active && active.type === 'i-text') {
                active.set('fill', hex);
                canvas.renderAll();
                pushHistory();
            }
        });
    });

    document.getElementById('cf-bold-btn')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            const isBold = Number(active.fontWeight) >= 700 || active.fontWeight === 'bold';
            active.set('fontWeight', isBold ? 400 : 700);
            canvas.renderAll();
            pushHistory();
        }
    });

    document.getElementById('cf-italic-btn')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            active.set('fontStyle', active.fontStyle === 'italic' ? 'normal' : 'italic');
            canvas.renderAll();
            pushHistory();
        }
    });

    document.getElementById('cf-underline-btn')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (active && active.type === 'i-text') {
            active.set('underline', !active.underline);
            canvas.renderAll();
            pushHistory();
        }
    });

    root.querySelectorAll('[data-align]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const active = canvas.getActiveObject();
            if (active && active.type === 'i-text') {
                active.set('textAlign', btn.dataset.align);
                canvas.renderAll();
                pushHistory();
            }
        });
    });

    const recolorObject = (obj, hex) => {
        if (!obj) return;
        if (obj._objects && Array.isArray(obj._objects)) {
            obj._objects.forEach((child) => recolorObject(child, hex));
        } else {
            if (obj.fill && obj.fill !== 'none') obj.set('fill', hex);
            if (obj.stroke && obj.stroke !== 'none') obj.set('stroke', hex);
        }
    };

    clipartColorEl?.addEventListener('input', () => {
        const active = canvas.getActiveObject();
        if (active && active.type !== 'i-text' && active.type !== 'image') {
            recolorObject(active, clipartColorEl.value);
            canvas.renderAll();
            pushHistory();
        }
    });

    objOpacityEl?.addEventListener('input', () => {
        const val = Number(objOpacityEl.value);
        if (objOpacityVal) objOpacityVal.textContent = `${Math.round(val * 100)}%`;
        const active = canvas.getActiveObject();
        if (active) {
            active.set('opacity', val);
            canvas.renderAll();
            pushHistory();
        }
    });

    objAngleEl?.addEventListener('input', () => {
        const val = Number(objAngleEl.value) || 0;
        if (objAngleVal) objAngleVal.textContent = `${val}°`;
        const active = canvas.getActiveObject();
        if (active) {
            active.rotate(val);
            canvas.renderAll();
            pushHistory();
        }
    });

    document.getElementById('cf-flip-x')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (!active) return;
        active.set('flipX', !active.flipX);
        canvas.renderAll();
        pushHistory();
    });

    document.getElementById('cf-flip-y')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (!active) return;
        active.set('flipY', !active.flipY);
        canvas.renderAll();
        pushHistory();
    });

    document.getElementById('cf-center-h')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (!active) return;
        canvas.centerObjectH(active);
        active.setCoords();
        canvas.renderAll();
        pushHistory();
    });

    document.getElementById('cf-center-v')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (!active) return;
        canvas.centerObjectV(active);
        active.setCoords();
        canvas.renderAll();
        pushHistory();
    });

    document.getElementById('cf-duplicate-btn')?.addEventListener('click', async () => {
        const active = canvas.getActiveObject();
        if (!active) return;
        const cloned = await active.clone();
        cloned.set({ left: active.left + 12, top: active.top + 12 });
        canvas.add(cloned);
        canvas.setActiveObject(cloned);
        canvas.renderAll();
        pushHistory();
    });

    document.getElementById('cf-delete-btn')?.addEventListener('click', () => {
        const active = canvas.getActiveObject();
        if (!active) return;
        canvas.remove(active);
        canvas.discardActiveObject();
        canvas.renderAll();
        pushHistory();
    });

    document.getElementById('cf-clear-side')?.addEventListener('click', () => {
        if (canvas.getObjects().length === 0) return;
        canvas.clear();
        canvas.renderAll();
        pushHistory();
        setStatus('Sisi aktif dikosongkan');
    });

    const uploadInput = document.getElementById('cf-upload-image');
    const dropzone = document.getElementById('cf-dropzone');

    const handleUploadFile = async (file) => {
        if (!file) return;
        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            setStatus('Format file harus JPG atau PNG.', true);
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            setStatus('Ukuran gambar maksimal 5 MB.', true);
            return;
        }

        const fd = new FormData();
        fd.append('gambar', file);
        setStatus('Mengunggah gambar...');

        try {
            const res = await fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok) {
                setStatus(data.message || 'Gagal mengunggah gambar.', true);
                return;
            }
            const img = await FabricImage.fromURL(data.url, { crossOrigin: 'anonymous' });
            const scale = Math.min(140 / img.width, 160 / img.height, 1);
            img.scale(scale);
            img.set({
                left: (canvas.width - img.width * scale) / 2,
                top: (canvas.height - img.height * scale) / 2,
            });
            canvas.add(img);
            canvas.setActiveObject(img);
            canvas.renderAll();
            pushHistory();
            setStatus('Gambar ditambahkan');
        } catch {
            setStatus('Gagal mengunggah gambar.', true);
        }
    };

    uploadInput?.addEventListener('change', async () => {
        await handleUploadFile(uploadInput.files?.[0]);
        uploadInput.value = '';
    });

    dropzone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-[#111111]', 'bg-[#F5F5F5]');
    });

    dropzone?.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-[#111111]', 'bg-[#F5F5F5]');
    });

    dropzone?.addEventListener('drop', async (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-[#111111]', 'bg-[#F5F5F5]');
        await handleUploadFile(e.dataTransfer?.files?.[0]);
    });

    const clipartSearch = document.getElementById('cf-clipart-search');
    clipartSearch?.addEventListener('input', () => {
        const keyword = clipartSearch.value.trim().toLowerCase();
        root.querySelectorAll('[data-clipart-name]').forEach((btn) => {
            const match = !keyword || btn.dataset.clipartName.includes(keyword);
            btn.classList.toggle('hidden', !match);
        });
    });

    root.querySelectorAll('[data-clipart]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.clipart;
            try {
                const { objects, options } = await loadSVGFromURL(url);
                const group = util.groupSVGElements(objects, options);
                const scale = Math.min(80 / group.width, 80 / group.height, 1);
                group.scale(scale);
                group.set({
                    left: (canvas.width - group.width * scale) / 2,
                    top: (canvas.height - group.height * scale) / 2,
                });
                if (clipartColorEl?.value) {
                    recolorObject(group, clipartColorEl.value);
                }
                canvas.add(group);
                canvas.setActiveObject(group);
                canvas.renderAll();
                pushHistory();
                setStatus('Clip art ditambahkan');
            } catch {
                setStatus('Gagal memuat clip art.', true);
            }
        });
    });

    undoBtn?.addEventListener('click', async () => {
        const stack = history[activeSide];
        if (stack.undo.length <= 1) return;
        const current = stack.undo.pop();
        stack.redo.push(current);
        const prev = stack.undo[stack.undo.length - 1];
        isRestoring = true;
        await canvas.loadFromJSON(prev);
        canvas.renderAll();
        isRestoring = false;
        saveDraft();
        renderThumb(activeSide);
        refreshLayers();
        updateUndoRedoButtons();
    });

    redoBtn?.addEventListener('click', async () => {
        const stack = history[activeSide];
        if (stack.redo.length === 0) return;
        const next = stack.redo.pop();
        stack.undo.push(next);
        isRestoring = true;
        await canvas.loadFromJSON(next);
        canvas.renderAll();
        isRestoring = false;
        saveDraft();
        renderThumb(activeSide);
        refreshLayers();
        updateUndoRedoButtons();
    });

    const loadHtmlImage = (src) =>
        new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });

    downloadBtn?.addEventListener('click', async () => {
        const format = exportFormatEl?.value || 'png';
        const scope = exportScopeEl?.value || 'mockup';
        const mime = format === 'jpeg' ? 'image/jpeg' : (format === 'webp' ? 'image/webp' : 'image/png');
        const ext = format === 'jpeg' ? 'jpg' : format;

        canvas.discardActiveObject();
        canvas.renderAll();

        try {
            let dataUrl = '';

            if (scope === 'design') {
                if (format === 'jpeg') {
                    const out = document.createElement('canvas');
                    out.width = canvas.width * 3;
                    out.height = canvas.height * 3;
                    const ctx = out.getContext('2d');
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, out.width, out.height);
                    const designUrl = canvas.toDataURL({ format: 'png', multiplier: 3 });
                    const designImg = await loadHtmlImage(designUrl);
                    ctx.drawImage(designImg, 0, 0, out.width, out.height);
                    dataUrl = out.toDataURL(mime, 0.94);
                } else {
                    dataUrl = canvas.toDataURL({ format, multiplier: 3, quality: 0.94 });
                }
            } else {
                const size = 1024;
                const out = document.createElement('canvas');
                out.width = size;
                out.height = size;
                const ctx = out.getContext('2d');

                ctx.fillStyle = '#F5F5F5';
                ctx.fillRect(0, 0, size, size);

                const maskUrl = activeSide === 'depan' ? frontMask : backMask;
                const maskImg = await loadHtmlImage(maskUrl);

                const tintCanvas = document.createElement('canvas');
                tintCanvas.width = size;
                tintCanvas.height = size;
                const tCtx = tintCanvas.getContext('2d');
                tCtx.drawImage(maskImg, 0, 0, size, size);
                tCtx.globalCompositeOperation = 'source-in';
                tCtx.fillStyle = shirtColor;
                tCtx.fillRect(0, 0, size, size);

                ctx.drawImage(tintCanvas, 0, 0);

                ctx.save();
                ctx.globalCompositeOperation = 'multiply';
                ctx.filter = 'brightness(1.62) contrast(1.08)';
                ctx.drawImage(maskImg, 0, 0, size, size);
                ctx.restore();

                const designUrl = canvas.toDataURL({ format: 'png', multiplier: 3 });
                const designImg = await loadHtmlImage(designUrl);
                ctx.drawImage(
                    designImg,
                    size * (printArea.left / 100),
                    size * (printArea.top / 100),
                    size * (printArea.width / 100),
                    size * (printArea.height / 100)
                );

                dataUrl = out.toDataURL(mime, 0.94);
            }

            const a = document.createElement('a');
            a.href = dataUrl;
            a.download = `crazyfans-${activeSide}-${Date.now()}.${ext}`;
            document.body.appendChild(a);
            a.click();
            a.remove();

            downloadMenu?.classList.add('hidden');
            setStatus(`Desain diunduh (${ext.toUpperCase()})`);
        } catch {
            setStatus('Gagal mengunduh desain.', true);
        }
    });

    const renderOffscreenPng = async (json) => {
        if (!json) return null;
        const el = document.createElement('canvas');
        el.width = canvas.width;
        el.height = canvas.height;
        const temp = new Canvas(el, { width: canvas.width, height: canvas.height });
        try {
            await temp.loadFromJSON(json);
            temp.renderAll();
            return temp.toDataURL({ format: 'png', multiplier: 2 });
        } finally {
            temp.dispose();
        }
    };

    saveBtn?.addEventListener('click', async () => {
        saveBtn.disabled = true;
        setStatus('Menyimpan desain...');
        sideState[activeSide] = serializeCanvas();

        try {
            const frontPreview = await renderOffscreenPng(sideState.depan);
            const backPreview = await renderOffscreenPng(sideState.belakang);

            const res = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    warna_kaos: shirtColor,
                    front_json: sideState.depan,
                    back_json: sideState.belakang,
                    front_preview: frontPreview,
                    back_preview: backPreview,
                    produk_id: produkSelect?.value || initialProduk,
                    ukuran: ukuranSelect?.value || 'L',
                }),
            });

            const data = await res.json();
            if (!res.ok) {
                setStatus(data.message || 'Gagal menyimpan desain.', true);
                saveBtn.disabled = false;
                return;
            }

            try {
                localStorage.removeItem(draftKey);
            } catch {}

            window.location.href = data.redirect;
        } catch {
            setStatus('Koneksi terganggu. Draf tersimpan di browser.', true);
            saveBtn.disabled = false;
        }
    });

    if (!existingFront && !existingBack) {
        try {
            const saved = JSON.parse(localStorage.getItem(draftKey) || 'null');
            if (saved) {
                if (saved.shirtColor) shirtColor = saved.shirtColor;
                if (saved.depan) sideState.depan = saved.depan;
                if (saved.belakang) sideState.belakang = saved.belakang;
            }
        } catch {}
    }

    setShirtColor(shirtColor);
    updateProductSpecs();
    loadSide('depan');
}
