import Alpine from 'alpinejs';

const RECENT_KEY = 'hubRecentSearches';
const MAX_RECENT = 12;

function searchHeaders() {
    const headers = {};
    const bearer = document.head.querySelector('meta[name="api-bearer-token"]');
    if (bearer?.content) {
        headers.Authorization = `Bearer ${bearer.content}`;
    }

    return headers;
}

function emitBalanceUpdate(snapshot) {
    if (!snapshot || typeof window === 'undefined') {
        return;
    }
    window.dispatchEvent(new CustomEvent('hub:balance-update', { detail: snapshot }));
}

function str(obj, key, fallback = '') {
    return obj && typeof obj[key] === 'string' ? obj[key] : fallback;
}

document.addEventListener('alpine:init', () => {
    Alpine.data('hubSearch', (strings = {}) => ({
        strings,
        query: '',
        searchType: 'vin',
        loading: false,
        results: null,
        error: '',
        recent: [],

        init() {
            const p = new URLSearchParams(window.location.search);
            if (p.get('tab') === 'person') {
                this.searchType = 'person_id';
            }
            this.loadRecent();
        },

        loadRecent() {
            try {
                const raw = localStorage.getItem(RECENT_KEY);
                this.recent = raw ? JSON.parse(raw) : [];
            } catch {
                this.recent = [];
            }
        },

        saveRecent(entry) {
            const next = [entry, ...this.recent.filter((r) => r.key !== entry.key)].slice(0, MAX_RECENT);
            this.recent = next;
            localStorage.setItem(RECENT_KEY, JSON.stringify(next));
        },

        labelForType() {
            if (this.searchType === 'person_id') {
                return str(this.strings, 'label_personal_id');
            }

            return this.searchType === 'vin' ? str(this.strings, 'label_vin') : str(this.strings, 'label_plate');
        },

        placeholderForType() {
            if (this.searchType === 'person_id') {
                return str(this.strings, 'placeholder_person');
            }

            return this.searchType === 'vin' ? str(this.strings, 'placeholder_vin') : str(this.strings, 'placeholder_plate');
        },

        async performSearch() {
            this.error = '';
            this.results = null;
            const q = this.query.trim();
            if (!q) {
                this.error = str(this.strings, 'enter_value');

                return;
            }

            this.loading = true;

            try {
                if (this.searchType === 'person_id') {
                    const { data } = await window.axios.post(
                        '/api/v1/search/person',
                        { personal_id: q },
                        { headers: searchHeaders() },
                    );
                    this.results = data;
                    emitBalanceUpdate(data.balance_snapshot);
                    this.saveRecent({
                        key: `person:${q}`,
                        label: q,
                        sub: data.driver?.full_name ?? str(this.strings, 'person_fallback'),
                        type: 'person',
                        ts: Date.now(),
                    });
                    window.location.href = `/reports/person/${data.driver.id}`;

                    return;
                }

                const body = this.searchType === 'vin' ? { vin: q } : { plate_number: q };

                const { data } = await window.axios.post('/api/v1/search/vehicle', body, { headers: searchHeaders() });

                this.results = data;
                emitBalanceUpdate(data.balance_snapshot);

                const v = data.vehicle;
                this.saveRecent({
                    key: `vehicle:${this.searchType}:${q}`,
                    label: this.searchType === 'vin' ? v.vin : v.plate_number,
                    sub: `${v.plate_number} · ${v.vin}`,
                    type: 'vehicle',
                    ts: Date.now(),
                });

                const vinEnc = encodeURIComponent(v.vin);
                window.location.href = `/reports/vehicle/${vinEnc}`;
            } catch (e) {
                if (e.response?.status === 404) {
                    this.error = str(this.strings, 'not_found');
                } else {
                    const msg =
                        e.response?.data?.message ??
                        (e.response?.data?.errors ? JSON.stringify(e.response.data.errors) : e.message);
                    this.error = typeof msg === 'string' ? msg : str(this.strings, 'search_failed');
                }
            } finally {
                this.loading = false;
            }
        },
    }));
});
