function boot() {
    initClock();
    initShell();
    initSearch();
    initDashboard();
    initSwitches();
    initExport();
    initStaticActions();

    if (window.lucide) {
        window.lucide.createIcons();
    }
}

function initClock() {
    const clock = document.getElementById('ops-clock');
    if (!clock) {
        return;
    }

    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const tick = () => {
        const now = new Date();
        const day = String(now.getUTCDate()).padStart(2, '0');
        const hours = String(now.getUTCHours()).padStart(2, '0');
        const minutes = String(now.getUTCMinutes()).padStart(2, '0');
        clock.textContent = `${months[now.getUTCMonth()]} ${day}, ${now.getUTCFullYear()} · ${hours}:${minutes} GMT`;
    };

    tick();
    window.setInterval(tick, 30000);
}

function initShell() {
    const menu = document.getElementById('mobile-menu');
    document.getElementById('open-menu')?.addEventListener('click', () => menu?.classList.remove('hidden'));
    document.getElementById('close-menu')?.addEventListener('click', () => menu?.classList.add('hidden'));
    menu?.addEventListener('click', (event) => {
        if (event.target === menu) {
            menu.classList.add('hidden');
        }
    });

    const banner = document.getElementById('alert-banner');
    document.getElementById('dismiss-alerts')?.addEventListener('click', () => banner?.classList.add('hidden'));

    const bellMenu = document.getElementById('alerts-menu');
    document.getElementById('alerts-bell')?.addEventListener('click', (event) => {
        event.stopPropagation();
        bellMenu?.classList.toggle('hidden');
    });
    document.addEventListener('click', (event) => {
        if (!bellMenu || bellMenu.classList.contains('hidden')) {
            return;
        }
        if (!event.target.closest('#alerts-wrap')) {
            bellMenu.classList.add('hidden');
        }
    });
}

function initSearch() {
    const inputs = [...document.querySelectorAll('[data-ops-search]')];
    const clear = document.getElementById('clear-search');
    const clearLabel = document.getElementById('clear-search-label');
    if (inputs.length === 0) {
        return;
    }

    const apply = (value) => {
        const query = value.trim().toLowerCase();
        inputs.forEach((input) => {
            if (input.value !== value) {
                input.value = value;
            }
        });
        document.querySelectorAll('[data-search]').forEach((row) => {
            const haystack = (row.getAttribute('data-search') || '').toLowerCase();
            row.classList.toggle('hidden', query !== '' && !haystack.includes(query));
        });
        if (clear && clearLabel) {
            clear.classList.toggle('hidden', query === '');
            clearLabel.textContent = value.trim();
        }
    };

    inputs.forEach((input) => input.addEventListener('input', () => apply(input.value)));
    clear?.addEventListener('click', () => apply(''));
}

function initDashboard() {
    const root = document.getElementById('ops-dashboard');
    if (!root) {
        return;
    }

    const svg = document.getElementById('tactical-map');
    const siteSelect = document.getElementById('site-filter');
    const siteLabel = document.getElementById('map-site-label');
    const routesButton = document.getElementById('toggle-routes');
    const routes = document.getElementById('patrol-routes');
    let zoom = 1;
    let statusFilter = 'all';
    let deploymentFilter = 'all';
    let feedFilter = 'all';

    const markers = () => [...root.querySelectorAll('.map-marker')];

    const applyMap = () => {
        const siteId = siteSelect?.value || 'all';
        const siteName = siteSelect?.selectedOptions?.[0]?.textContent || 'All Active Sectors';
        if (siteLabel) {
            siteLabel.textContent = siteId === 'all' ? 'All Active Sectors' : siteName;
        }

        const visible = markers().filter((marker) => {
            const siteMatch = siteId === 'all' || marker.dataset.site === siteId;
            const status = marker.dataset.status;
            let statusMatch = true;
            if (statusFilter === 'active') {
                statusMatch = status === 'Patrolling' || status === 'Stationary';
            } else if (statusFilter === 'alert') {
                statusMatch = status === 'Responding to Alert';
            } else if (statusFilter === 'break') {
                statusMatch = status === 'On Break';
            }
            const show = siteMatch && statusMatch;
            marker.classList.toggle('hidden', !show);
            return show;
        });

        if (!visible.some((marker) => marker.dataset.selected === 'true')) {
            selectMarker(visible[0] || null);
        }

        const empty = document.getElementById('map-empty');
        empty?.classList.toggle('hidden', visible.length > 0);
    };

    const selectMarker = (marker) => {
        markers().forEach((item) => {
            item.dataset.selected = item === marker ? 'true' : 'false';
            item.querySelector('.selection-ring')?.classList.toggle('hidden', item !== marker);
        });

        const callsign = document.getElementById('selected-callsign');
        const name = document.getElementById('selected-name');
        const meta = document.getElementById('selected-meta');
        const weapon = document.getElementById('selected-weapon');
        const channel = document.getElementById('selected-channel');
        const details = document.getElementById('selected-details');
        const empty = document.getElementById('selected-empty');

        if (!marker) {
            details?.classList.add('hidden');
            empty?.classList.remove('hidden');
            return;
        }

        details?.classList.remove('hidden');
        empty?.classList.add('hidden');
        if (callsign) callsign.textContent = marker.dataset.callsign || '';
        if (name) name.textContent = marker.dataset.name || '';
        if (meta) meta.textContent = `${marker.dataset.status} · ${marker.dataset.siteName} (${marker.dataset.location})`;
        if (weapon) weapon.textContent = marker.dataset.weapon || '';
        if (channel) channel.textContent = marker.dataset.channel || '';
    };

    markers().forEach((marker) => {
        marker.addEventListener('click', () => selectMarker(marker));
    });

    siteSelect?.addEventListener('change', applyMap);

    root.querySelectorAll('[data-status-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            statusFilter = button.dataset.statusFilter;
            root.querySelectorAll('[data-status-filter]').forEach((item) => {
                const active = item === button;
                item.classList.toggle('bg-[#1D2A3D]', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('text-slate-400', !active);
            });
            applyMap();
        });
    });

    const setZoom = (next) => {
        zoom = Math.min(1.45, Math.max(0.85, next));
        if (svg) {
            svg.style.transform = `scale(${zoom})`;
        }
    };

    document.getElementById('zoom-in')?.addEventListener('click', () => setZoom(Number((zoom + 0.15).toFixed(2))));
    document.getElementById('zoom-out')?.addEventListener('click', () => setZoom(Number((zoom - 0.15).toFixed(2))));
    document.getElementById('reset-map')?.addEventListener('click', () => {
        setZoom(1);
        statusFilter = 'all';
        if (siteSelect) siteSelect.value = 'all';
        root.querySelectorAll('[data-status-filter]').forEach((item) => {
            const active = item.dataset.statusFilter === 'all';
            item.classList.toggle('bg-[#1D2A3D]', active);
            item.classList.toggle('text-white', active);
            item.classList.toggle('text-slate-400', !active);
        });
        applyMap();
    });
    document.getElementById('map-show-all')?.addEventListener('click', () => {
        document.getElementById('reset-map')?.click();
    });

    routesButton?.addEventListener('click', () => {
        const showing = routesButton.dataset.on !== 'false';
        routesButton.dataset.on = showing ? 'false' : 'true';
        routes?.classList.toggle('hidden', showing);
        routesButton.classList.toggle('bg-blue-500/15', !showing);
        routesButton.classList.toggle('border-blue-500/40', !showing);
        routesButton.classList.toggle('text-blue-300', !showing);
        routesButton.classList.toggle('bg-[#0B111B]', showing);
        routesButton.classList.toggle('border-[#26354B]', showing);
        routesButton.classList.toggle('text-slate-400', showing);
    });

    const applyDeployment = () => {
        const rows = [...root.querySelectorAll('[data-deployment-row]')];
        rows.forEach((row, index) => {
            const posture = row.dataset.posture;
            let show = index < 5;
            if (deploymentFilter === 'secure') {
                show = posture === 'Secure' || posture === 'Active';
            } else if (deploymentFilter === 'alert') {
                show = posture === 'Alert';
            } else if (deploymentFilter === 'critical') {
                show = posture === 'Critical';
            }
            row.classList.toggle('hidden', !show);
        });

        root.querySelectorAll('[data-deployment-filter]').forEach((button) => {
            const active = button.dataset.deploymentFilter === deploymentFilter && deploymentFilter !== 'all';
            button.classList.toggle('bg-sky-500/15', active && deploymentFilter === 'secure');
            button.classList.toggle('bg-amber-500/15', active && deploymentFilter === 'alert');
            button.classList.toggle('bg-rose-500/15', active && deploymentFilter === 'critical');
            button.classList.toggle('text-white', active);
        });
    };

    const toggleDeployment = (filter) => {
        deploymentFilter = deploymentFilter === filter ? 'all' : filter;
        applyDeployment();
    };

    root.querySelectorAll('[data-deployment-filter]').forEach((button) => {
        button.addEventListener('click', () => toggleDeployment(button.dataset.deploymentFilter));
    });

    root.querySelectorAll('[data-deployment-row]').forEach((row) => {
        row.addEventListener('click', () => {
            const selected = row.dataset.selected === 'true';
            root.querySelectorAll('[data-deployment-row]').forEach((item) => {
                item.dataset.selected = 'false';
                item.classList.remove('bg-[#1A273A]');
            });
            if (!selected && siteSelect) {
                siteSelect.value = row.dataset.siteId;
                row.dataset.selected = 'true';
                row.classList.add('bg-[#1A273A]');
            } else if (siteSelect) {
                siteSelect.value = 'all';
            }
            applyMap();
        });
    });

    const applyFeed = () => {
        let shown = 0;
        root.querySelectorAll('[data-feed-row]').forEach((row) => {
            const status = row.dataset.feedStatus;
            let match = true;
            if (feedFilter === 'patrol') match = status === 'Patrolling';
            if (feedFilter === 'alert') match = status === 'Responding to Alert';
            if (feedFilter === 'break') match = status === 'On Break';
            const show = match && shown < 5;
            if (show) {
                shown += 1;
            }
            row.classList.toggle('hidden', !show);
        });
        root.querySelectorAll('[data-feed-filter]').forEach((button) => {
            const active = button.dataset.feedFilter === feedFilter;
            button.classList.toggle('bg-[#1D2A3D]', active);
            button.classList.toggle('text-white', active);
            button.classList.toggle('text-slate-400', !active);
        });
    };

    root.querySelectorAll('[data-feed-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            feedFilter = button.dataset.feedFilter;
            applyFeed();
        });
    });

    applyMap();
    applyDeployment();
    applyFeed();
}

function initSwitches() {
    document.querySelectorAll('[data-switch]').forEach((button) => {
        button.addEventListener('click', () => {
            const on = button.dataset.on !== 'true';
            button.dataset.on = on ? 'true' : 'false';
            button.setAttribute('aria-checked', on ? 'true' : 'false');
            button.classList.toggle('bg-blue-600', on);
            button.classList.toggle('bg-[#26354B]', !on);
            button.querySelector('[data-knob]')?.classList.toggle('translate-x-5', on);
            button.querySelector('[data-knob]')?.classList.toggle('translate-x-0', !on);
        });
    });
}

function initExport() {
    document.getElementById('export-audit')?.addEventListener('click', () => {
        const rows = [...document.querySelectorAll('#audit-table tbody tr')].map((row) =>
            [...row.querySelectorAll('td')].map((cell) => `"${cell.textContent.trim().replaceAll('"', '""')}"`).join(',')
        );
        const csv = ['"Time","Category","Actor","Action","Target"', ...rows].join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'securewatch_shift_audit.csv';
        link.click();
        URL.revokeObjectURL(url);
    });
}

function initStaticActions() {
    let timer;
    document.querySelectorAll('[data-static-action]').forEach((button) => {
        button.addEventListener('click', () => {
            const toast = document.getElementById('ops-toast');
            if (!toast) {
                return;
            }
            toast.textContent = 'Shown for the prototype. This action is not saved yet.';
            toast.classList.remove('hidden');
            window.clearTimeout(timer);
            timer = window.setTimeout(() => toast.classList.add('hidden'), 2200);
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
