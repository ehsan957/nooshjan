import '@fontsource/vazirmatn/400.css';
import '@fontsource/vazirmatn/500.css';
import '@fontsource/vazirmatn/600.css';
import '@fontsource/vazirmatn/700.css';
import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* ------------------------------------------------------------------ */
/*  Charts (lazy loaded only when a canvas asks for one)               */
/* ------------------------------------------------------------------ */
const chartFont = { family: 'Vazirmatn, Tahoma, sans-serif', size: 12 };

function persianDigits(value) {
    return String(value).replace(/\d/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
}

function renderCharts(Chart) {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const type = canvas.dataset.chart;
        let datasets = [];
        let labels = [];
        let options = {};
        try {
            datasets = JSON.parse(canvas.dataset.datasets || '[]');
            labels = JSON.parse(canvas.dataset.labels || '[]');
            options = JSON.parse(canvas.dataset.options || '{}');
        } catch (e) {
            console.error('Invalid chart data', e);
        }

        const baseOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', rtl: true, labels: { font: chartFont, color: '#5b5049', usePointStyle: true, boxWidth: 8 } },
                tooltip: {
                    rtl: true,
                    bodyFont: chartFont,
                    titleFont: chartFont,
                    callbacks: {
                        label: (ctx) => {
                            const v = ctx.parsed.y ?? ctx.parsed ?? ctx.formattedValue;
                            const isMoney = canvas.dataset.money === '1';
                            const num = typeof v === 'number' ? persianDigits(v.toLocaleString('en-US')) : v;
                            return `${ctx.dataset ? ctx.dataset.label + ': ' : ''}${num}${isMoney ? ' تومان' : ''}`;
                        },
                    },
                },
            },
            scales: type === 'doughnut' || type === 'pie' ? {} : {
                x: { grid: { display: false }, ticks: { font: chartFont, color: '#72645c' } },
                y: { position: 'right', grid: { color: '#f0e9de' }, border: { display: false }, ticks: { font: chartFont, color: '#72645c', callback: (v) => persianDigits(Number(v).toLocaleString('en-US')) } },
            },
        };

        const merged = {
            ...baseOptions,
            ...options,
            plugins: { ...baseOptions.plugins, ...(options.plugins || {}) },
            scales: { ...baseOptions.scales, ...(options.scales || {}) },
        };

        if (type === 'doughnut' || type === 'pie') {
            merged.cutout = '62%';
        }

        datasets = datasets.map((ds) => ({ font: chartFont, borderRadius: 8, maxBarThickness: 28, ...ds }));

        // eslint-disable-next-line no-new
        new Chart(canvas, { type, data: { labels, datasets }, options: merged });
    });
}

if (document.querySelector('canvas[data-chart]')) {
    import('chart.js/auto').then((mod) => renderCharts(mod.default ?? mod));
}

/* ------------------------------------------------------------------ */
/*  Alpine components                                                  */
/* ------------------------------------------------------------------ */
document.addEventListener('alpine:init', () => {
    // Poll an order status endpoint and reload the page when it changes.
    Alpine.data('poll', (url, seconds = 20, options = {}) => ({
        last: null,
        timer: null,
        init() {
            if (!url) return;
            this.timer = setInterval(() => this.check(), seconds * 1000);
            this.$watch('$store.page.visible', (visible) => {
                if (visible && this.timer) this.check();
            });
            this.check();
        },
        async check() {
            try {
                const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) return;
                const data = await res.json();
                if (this.last !== null && data.signature !== this.last) {
                    if (options.reload) return window.location.reload();
                    if (typeof options.onChange === 'function') return options.onChange(data);
                    window.location.reload();
                }
                this.last = data.signature;
            } catch (e) {
                /* network hiccup – try again on the next tick */
            }
        },
    }));

    // Image gallery (dish detail)
    Alpine.data('gallery', (count) => ({
        active: 0,
        count,
        next() {
            this.active = (this.active + 1) % this.count;
        },
        prev() {
            this.active = (this.active - 1 + this.count) % this.count;
        },
    }));

    // Copy text to clipboard
    Alpine.data('copy', () => ({
        copied: false,
        async copy(text) {
            try {
                await navigator.clipboard.writeText(text);
                this.copied = true;
                setTimeout(() => (this.copied = false), 1600);
            } catch (e) {
                /* clipboard not available */
            }
        },
    }));

    // Read browser geolocation into hidden lat/lng inputs
    Alpine.data('geolocate', () => ({
        busy: false,
        error: '',
        locate() {
            if (!navigator.geolocation) {
                this.error = 'مرورگر شما از موقعیت مکانی پشتیبانی نمی‌کند.';
                return;
            }
            this.busy = true;
            this.error = '';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.querySelectorAll('[data-lat]').forEach((el) => (el.value = pos.coords.latitude.toFixed(6)));
                    document.querySelectorAll('[data-lng]').forEach((el) => (el.value = pos.coords.longitude.toFixed(6)));
                    this.busy = false;
                },
                () => {
                    this.error = 'دسترسی به موقعیت ممکن نشد؛ مکان را دستی وارد کنید.';
                    this.busy = false;
                },
                { enableHighAccuracy: true, timeout: 10000 },
            );
        },
    }));

    // Tab switcher that also syncs to a hidden input / query string
    Alpine.data('tabs', (initial = 0) => ({
        active: initial,
    }));
});

Alpine.start();
