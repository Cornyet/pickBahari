const toast = document.querySelector('[data-toast]');
let announcementTimer;

function announce(message) {
    toast.textContent = message;
    clearTimeout(announcementTimer);
    announcementTimer = setTimeout(() => { toast.textContent = ''; }, 3000);
}

let pending = false;

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!form.matches('[data-quick]') || !window.fetch) return;
    event.preventDefault();

    if (pending) {
        announce('Tunggu sebentar, aksi sebelumnya masih diproses.');
        return;
    }

    const button = form.querySelector('button');
    const body = new FormData(form);
    button.disabled = true;
    pending = true;
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body,
            headers: { Accept: 'application/json' },
        });
        if (response.status === 409) {
            const result = await response.json();
            if (result.picker) {
                await openBranchPicker(result.picker);
                return;
            }
        }
        if (!response.ok || response.redirected) throw new Error('Request failed');

        const result = await response.json();
        if (form.dataset.quick === 'favorite') {
            button.setAttribute('aria-pressed', String(result.favorite));
            button.firstElementChild.textContent = result.favorite ? '♥' : '♡';
            announce(result.favorite ? 'Disimpan ke favorit.' : 'Dihapus dari favorit.');
            if (!result.favorite && form.closest('[data-favorites]')) window.location.reload();
        } else {
            if (form.hasAttribute('data-refresh-cart')) {
                window.location.reload();
                return;
            }
            document.querySelector('[data-plate-count]').textContent = result.count;
            announce(result.capped
                ? 'Maksimal 30 porsi ' + form.dataset.dish + ' per pesanan.'
                : form.dataset.dish + ' masuk ke keranjang.');
        }
    } catch {
        announce('Aksi belum bisa dikonfirmasi. Muat ulang halaman sebelum mencoba lagi.');
    } finally {
        button.disabled = false;
        pending = false;
    }
});

document.querySelectorAll('[data-quantity]').forEach((group) => {
    const input = group.querySelector('input');
    group.querySelectorAll('[data-delta]').forEach((button) => {
        button.addEventListener('click', () => {
            input.value = Math.min(Number(input.max), Math.max(Number(input.min), (input.valueAsNumber || 1) + Number(button.dataset.delta)));
        });
    });
});

const quiz = document.querySelector('[data-quiz]');
if (quiz) {
    const steps = [...quiz.querySelectorAll('[data-step]')];
    const next = quiz.querySelector('[data-quiz-next]');
    const back = quiz.querySelector('[data-quiz-back]');
    const progress = quiz.querySelector('progress');
    const position = quiz.querySelector('[data-quiz-position]');
    let step = 0;
    function show(index, focus = false) {
        step = index;
        steps.forEach((field, i) => { field.hidden = i !== index; });
        position.hidden = progress.hidden = false;
        position.textContent = 'Pertanyaan ' + (index + 1) + ' dari ' + steps.length;
        progress.value = index + 1;
        back.hidden = !index;
        next.type = index < steps.length - 1 ? 'button' : 'submit';
        next.textContent = index < steps.length - 1 ? 'Lanjut' : 'Lihat pilihan menu';
        if (focus) steps[index].querySelector('input:checked, input')?.focus();
    }
    next.addEventListener('click', (event) => {
        if (step >= steps.length - 1) return;
        event.preventDefault();
        if (steps[step].querySelector('input:checked')) show(step + 1, true);
    });
    quiz.addEventListener('submit', (event) => {
        if (step < steps.length - 1) {
            event.preventDefault();
            next.click();
        }
    });
    back.addEventListener('click', () => show(step - 1, true));
    show(0);
}


const fulfillment = document.querySelector('[data-fulfillment]');
if (fulfillment) {
    const delivery = fulfillment.querySelector('input[value="delivery"]');
    const address = fulfillment.querySelector('input[name="address"]');
    function updateAddress() {
        address.disabled = !delivery.checked;
        address.required = delivery.checked;
    }
    fulfillment.addEventListener('change', updateAddress);
    updateAddress();
}

// Warteg terdekat: urutkan daftar berdasarkan jarak dari lokasi browser.
function setupNearby(box) {
    const list = box.querySelector('[data-nearby-list]');
    const status = box.querySelector('[data-nearby-status]');
    const locate = box.querySelector('[data-nearby-locate]');
    if (!list || !locate || !navigator.geolocation || !window.isSecureContext) return;

    const rad = (deg) => deg * Math.PI / 180;
    function km(lat1, lng1, lat2, lng2) {
        const a = Math.sin(rad(lat2 - lat1) / 2) ** 2
            + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
        return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(Math.max(0, 1 - a)));
    }
    const format = (d) => d < 1 ? Math.round(d * 1000) + ' m' : d.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km';

    function sortFrom(position) {
        const { latitude, longitude } = position.coords;
        const items = [...list.querySelectorAll('[data-warteg]')].map((el) => ({
            el,
            d: km(latitude, longitude, Number(el.dataset.lat), Number(el.dataset.lng)),
        }));
        items.sort((a, b) => Number(b.el.dataset.open !== '0') - Number(a.el.dataset.open !== '0') || a.d - b.d);
        items.forEach(({ el, d }, i) => {
            el.querySelector('[data-distance]').textContent = format(d) + (i === 0 && el.dataset.open !== '0' ? ' · Terdekat' : '');
            list.appendChild(el);
        });
        if (items.some(({ el }) => el.dataset.open !== '0')) {
            status.textContent = 'Cabang yang buka ditampilkan dulu, dari yang paling dekat.';
        }
        locate.hidden = true;
    }

    function request() {
        status.textContent = 'Mencari lokasimu…';
        navigator.geolocation.getCurrentPosition(sortFrom, () => {
            status.textContent = 'Lokasi tidak bisa dipakai. Daftar ditampilkan sesuai nama.';
            locate.hidden = false;
        }, { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 });
    }

    locate.hidden = false;
    locate.addEventListener('click', request);

    // Kalau izin lokasi sudah pernah diberikan, langsung urutkan tanpa menunggu klik.
    navigator.permissions?.query({ name: 'geolocation' })
        .then((p) => { if (p.state === 'granted') request(); })
        .catch(() => {});
}

function setupBranchForm(box) {
    const confirmation = box.querySelector('[data-branch-confirm]');
    if (!confirmation) return;
    const checkbox = confirmation.querySelector('input');
    const description = confirmation.querySelector('[data-branch-losses]');

    function updateLosses() {
        const selected = box.querySelector('input[name="warteg_id"]:checked');
        const losses = selected?.closest('[data-warteg]').dataset.cartLosses || '';
        checkbox.checked = false;
        checkbox.required = Boolean(losses);
        confirmation.hidden = !losses;
        description.textContent = losses ? ' · ' + losses : '';
    }

    box.addEventListener('change', (event) => {
        if (event.target.name === 'warteg_id') updateLosses();
    });
    updateLosses();
}

function setupBranchPickers(container) {
    container.querySelectorAll('[data-nearby]').forEach(setupNearby);
    container.querySelectorAll('[data-branch-form]').forEach(setupBranchForm);
}

const branchDialog = document.querySelector('[data-branch-dialog]');
async function openBranchPicker(url) {
    if (!branchDialog?.showModal) {
        window.location.assign(url);
        return;
    }
    const body = branchDialog.querySelector('[data-branch-content]');
    try {
        const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!response.ok || response.redirected) throw new Error('Warteg belum bisa ditampilkan');
        body.innerHTML = await response.text();
        setupBranchPickers(body);
        if (!branchDialog.open) branchDialog.showModal();
    } catch {
        window.location.assign(url);
    }
}

if (branchDialog) {
    branchDialog.querySelector('[data-branch-close]').addEventListener('click', () => branchDialog.close());
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-branch-picker]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        openBranchPicker(link.href);
    });
}
setupBranchPickers(document);
