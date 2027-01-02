const dashboard = document.querySelector('.account-page[data-account-scope]');
const savedCount = document.querySelector('#dashboard-saved');
const draftCount = document.querySelector('#dashboard-draft');

if (dashboard && savedCount && draftCount) {
    const update = () => {
        const scope = dashboard.dataset.accountScope;
        const read = (kind) => JSON.parse(localStorage.getItem(`aurea:${scope}:${kind}:v1`) ?? 'null');
        try {
            const saved = read('saved');
            const draft = read('draft');
            savedCount.textContent = Array.isArray(saved)
                ? new Set(saved.filter(item => Number.isInteger(item?.id)).map(item => item.id)).size
                : '0';
            draftCount.textContent = draft && Array.isArray(draft.works) ? '1' : '0';
        } catch {
            savedCount.textContent = '—';
            draftCount.textContent = '—';
            document.querySelector('#dashboard-storage-note').textContent = 'Browser storage is unavailable. Your account information is unaffected.';
        }
    };
    update();
    window.addEventListener('pageshow', update);
    window.addEventListener('storage', update);
}
