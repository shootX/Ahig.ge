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

/**
 * @param {string} raw
 * @returns {{ mode: 'person', personalId: string } | { mode: 'vehicle', body: Record<string, string>, recentKind: 'vin' | 'plate' } | null}
 */
function detectSearchIntent(raw) {
    const trimmed = raw.trim();
    if (!trimmed) {
        return null;
    }

    const compact = trimmed.replace(/\s/g, '');
    const digitsOnly = /^\d+$/.test(compact);

    if (digitsOnly && compact.length >= 9 && compact.length <= 11) {
        return { mode: 'person', personalId: compact };
    }

    const vinCandidate = compact.toUpperCase();
    if (vinCandidate.length === 17 && /^[A-HJ-NPR-Z0-9]{17}$/.test(vinCandidate)) {
        return { mode: 'vehicle', body: { vin: vinCandidate }, recentKind: 'vin' };
    }

    const plate = trimmed.replace(/\s+/g, ' ');

    return { mode: 'vehicle', body: { plate_number: plate }, recentKind: 'plate' };
}

document.addEventListener('alpine:init', () => {
    Alpine.data('hubSearch', (strings = {}) => ({
        strings,
        query: '',
        loading: false,
        results: null,
        error: '',
        recent: [],

        init() {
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

        unifiedLabel() {
            return str(this.strings, 'label_unified') || str(this.strings, 'heading');
        },

        unifiedPlaceholder() {
            return str(this.strings, 'placeholder_unified');
        },

        async performSearch() {
            this.error = '';
            this.results = null;
            const q = this.query.trim();
            const intent = detectSearchIntent(q);
            if (!intent) {
                this.error = str(this.strings, 'enter_value');

                return;
            }

            this.loading = true;

            try {
                if (intent.mode === 'person') {
                    const { data } = await window.axios.post(
                        '/api/v1/search/person',
                        { personal_id: intent.personalId },
                        { headers: searchHeaders() },
                    );
                    this.results = data;
                    emitBalanceUpdate(data.balance_snapshot);
                    this.saveRecent({
                        key: `person:${intent.personalId}`,
                        label: intent.personalId,
                        sub: data.driver?.full_name ?? str(this.strings, 'person_fallback'),
                        type: 'person',
                        ts: Date.now(),
                    });
                    window.location.href = `/reports/person/${data.driver.id}`;

                    return;
                }

                const { data } = await window.axios.post('/api/v1/search/vehicle', intent.body, { headers: searchHeaders() });

                this.results = data;
                emitBalanceUpdate(data.balance_snapshot);

                const v = data.vehicle;
                const qKey = intent.recentKind === 'vin' ? intent.body.vin : intent.body.plate_number;
                this.saveRecent({
                    key: `vehicle:${intent.recentKind}:${qKey}`,
                    label: intent.recentKind === 'vin' ? v.vin : v.plate_number,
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
