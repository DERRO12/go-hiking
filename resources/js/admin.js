// Lightweight admin helpers: rich text editor, itinerary rows, tabs, confirm deletes.

document.querySelectorAll('[data-rte]').forEach((wrap) => {
    const textarea = wrap.querySelector('textarea');
    const editor = wrap.querySelector('.rte');
    const bar = wrap.querySelector('.rte-bar');
    editor.innerHTML = textarea.value;
    let sourceMode = false;
    const sync = () => { if (!sourceMode) textarea.value = editor.innerHTML; };
    editor.addEventListener('input', sync);
    bar.querySelectorAll('[data-cmd]').forEach((b) => b.addEventListener('click', (e) => {
        e.preventDefault();
        const [cmd, arg] = b.dataset.cmd.split(':');
        if (cmd === 'createLink') {
            const url = prompt('Link URL');
            if (url) document.execCommand('createLink', false, url);
        } else if (cmd === 'insertImage') {
            const url = prompt('Image URL');
            if (url) document.execCommand('insertImage', false, url);
        } else if (cmd === 'source') {
            sourceMode = !sourceMode;
            if (sourceMode) { textarea.value = editor.innerHTML; textarea.hidden = false; editor.hidden = true; }
            else { editor.innerHTML = textarea.value; textarea.hidden = true; editor.hidden = false; }
        } else {
            document.execCommand(cmd, false, arg || null);
        }
        sync();
    }));
    wrap.closest('form')?.addEventListener('submit', () => { if (!sourceMode) textarea.value = editor.innerHTML; });
});

document.querySelectorAll('[data-itinerary]').forEach((box) => {
    const list = box.querySelector('[data-rows]');
    const tpl = box.querySelector('template');
    const renumber = () => list.querySelectorAll('.itin-row').forEach((r, i) => {
        const label = r.querySelector('span');
        label.textContent = label.textContent.startsWith('Q') ? 'Q' + (i + 1) : 'Day ' + (i + 1);
        r.querySelectorAll('[data-name]').forEach((inp) => inp.name = inp.dataset.name.replace('__i__', i));
    });
    box.querySelector('[data-add]').addEventListener('click', (e) => {
        e.preventDefault();
        list.appendChild(tpl.content.cloneNode(true));
        renumber();
    });
    list.addEventListener('click', (e) => {
        if (e.target.closest('[data-del]')) { e.preventDefault(); e.target.closest('.itin-row').remove(); renumber(); }
    });
    renumber();
});

document.querySelectorAll('[data-confirm]').forEach((f) => f.addEventListener('submit', (e) => {
    if (!confirm(f.dataset.confirm)) e.preventDefault();
}));

document.querySelectorAll('[data-tabs]').forEach((t) => {
    const btns = t.querySelectorAll('[data-tab]');
    const show = (id) => {
        btns.forEach((b) => b.classList.toggle('on', b.dataset.tab === id));
        t.querySelectorAll('[data-panel]').forEach((p) => p.hidden = p.dataset.panel !== id);
        history.replaceState(null, '', '#' + id);
    };
    btns.forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); show(b.dataset.tab); }));
    const initial = location.hash.slice(1);
    show([...btns].some((b) => b.dataset.tab === initial) ? initial : btns[0]?.dataset.tab);
});

document.querySelectorAll('[data-audience]').forEach((sel) => {
    const update = () => document.querySelectorAll('[data-for-audience]').forEach((el) => el.hidden = el.dataset.forAudience !== sel.value);
    sel.addEventListener('change', update);
    update();
});

document.querySelectorAll('[data-sms-count]').forEach((ta) => {
    const out = document.querySelector(ta.dataset.smsCount);
    const upd = () => { const n = ta.value.length; out.textContent = `${n} chars · ${Math.max(1, Math.ceil(n / 153))} SMS`; };
    ta.addEventListener('input', upd);
    upd();
});

// generic repeater (page content items)
document.querySelectorAll('[data-repeater]').forEach((box) => {
    const list = box.querySelector('[data-rows]');
    const tpl = box.querySelector('template');
    const renumber = () => list.querySelectorAll('.rep-row').forEach((r, i) =>
        r.querySelectorAll('[data-name]').forEach((inp) => inp.name = inp.dataset.name.replace('__i__', i)));
    box.querySelector('[data-add]').addEventListener('click', (e) => { e.preventDefault(); list.appendChild(tpl.content.cloneNode(true)); renumber(); });
    list.addEventListener('click', (e) => { if (e.target.closest('[data-del]')) { e.preventDefault(); e.target.closest('.rep-row').remove(); renumber(); } });
    renumber();
});

// colour fields: picker and hex box stay in sync; "Default" clears back to the theme colour
document.querySelectorAll('[data-color-field]').forEach((w) => {
    const pick = w.querySelector('input[type=color]');
    const text = w.querySelector('input[type=text]');
    pick.addEventListener('input', () => { text.value = pick.value; });
    text.addEventListener('input', () => { if (/^#[0-9a-fA-F]{6}$/.test(text.value)) pick.value = text.value; });
    w.querySelector('[data-color-clear]').addEventListener('click', () => { text.value = ''; pick.value = '#ffffff'; });
});

// Settings → Fonts & colours: presets fill the font boxes; live preview
(() => {
    const preview = document.querySelector('[data-font-preview]');
    const presetsEl = document.getElementById('font-presets');
    if (!preview) return;
    const presets = presetsEl ? JSON.parse(presetsEl.textContent) : {};
    const $ = (k) => document.querySelector(`[name="${k}"]`);
    const preset = $('font_preset'), head = $('font_heading'), body = $('font_body'), acc = $('font_accent');
    const update = () => {
        const h = head.value || 'Archivo', b = body.value || 'Inter', a = acc.value || h;
        preview.querySelector('.fp-h').style.fontFamily = `'${h}'`;
        preview.querySelector('.fp-a').style.fontFamily = `'${a}'`;
        preview.querySelector('.fp-b').style.fontFamily = `'${b}'`;
        preview.querySelector('.fp-btn').style.fontFamily = `'${h}'`;
        const w = $('heading_weight').value; preview.querySelector('.fp-h').style.fontWeight = w || 900;
        preview.querySelector('.fp-h').style.textTransform = $('heading_uppercase').checked ? 'uppercase' : 'none';
        const col = (k, d) => (/^#[0-9a-fA-F]{6}$/.test($(k).value) ? $(k).value : d);
        preview.style.background = col('color_primary', '#173C32');
        preview.querySelector('.fp-a').style.color = col('color_accent', '#C86A3B');
        preview.querySelector('.fp-btn').style.background = col('color_accent', '#C86A3B');
        const r = { pill: '999px', rounded: '10px', square: '2px' }[$('button_style').value];
        preview.querySelector('.fp-btn').style.borderRadius = r || '8px';
    };
    preset.addEventListener('change', () => {
        const p = presets[preset.value];
        if (p) { head.value = p.h; body.value = p.b; acc.value = p.a || ''; }
        update();
    });
    [head, body, acc].forEach((s) => s.addEventListener('change', () => { preset.value = 'custom'; update(); }));
    document.querySelectorAll('[data-panel="design"] input, [data-panel="design"] select').forEach((el) => el.addEventListener('input', update));
    document.querySelectorAll('[data-panel="design"] [data-color-clear]').forEach((el) => el.addEventListener('click', () => setTimeout(update)));
    update();
})();
