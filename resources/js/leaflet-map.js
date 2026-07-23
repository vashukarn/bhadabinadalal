import L from 'leaflet';
import 'leaflet.markercluster';

// Default Leaflet marker icons load from CDN by default — re-point to the npm assets.
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

const KATHMANDU = { lat: 27.7172, lng: 85.3240, zoom: 12 };

function priceIcon(label, isActive = false) {
    return L.divIcon({
        className: '',
        html: `<div class="leaflet-marker-price${isActive ? ' is-active' : ''}">${label}</div>`,
        iconSize: null,
        iconAnchor: [0, 0],
    });
}

function formatPrice(npr) {
    if (npr >= 100000) return `Rs.${(npr / 100000).toFixed(1)}L`;
    if (npr >= 1000) return `Rs.${Math.round(npr / 1000)}k`;
    return `Rs.${npr}`;
}

window.UnistateMap = {
    create(elementId, properties, opts = {}) {
        const el = document.getElementById(elementId);
        if (!el) return null;

        const map = L.map(el, {
            scrollWheelZoom: true,
            zoomControl: true,
        }).setView([KATHMANDU.lat, KATHMANDU.lng], KATHMANDU.zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);

        const cluster = L.markerClusterGroup({
            showCoverageOnHover: false,
            spiderfyOnMaxZoom: true,
            disableClusteringAtZoom: 16,
        });

        const markers = {};
        properties.forEach((p) => {
            if (!p.lat || !p.lng) return;
            const marker = L.marker([p.lat, p.lng], { icon: priceIcon(formatPrice(p.rent)) });
            marker.bindPopup(
                `<a href="/properties/${p.slug}" class="block group">
                    <img src="${p.cover ?? ''}" class="w-full h-32 object-cover" alt="">
                    <div class="p-3">
                        <div class="font-semibold text-sm leading-tight text-ink-900 line-clamp-1">${p.title}</div>
                        <div class="text-xs text-ink-500 mt-0.5 line-clamp-1">${p.locality}, ${p.city}</div>
                        <div class="text-sm font-semibold text-ink-900 mt-2">${formatPrice(p.rent)}/mo</div>
                    </div>
                </a>`,
                { closeButton: false, maxWidth: 240 }
            );
            markers[p.id] = marker;
            cluster.addLayer(marker);
        });
        map.addLayer(cluster);

        if (properties.length > 0) {
            const bounds = L.latLngBounds(properties.filter((p) => p.lat && p.lng).map((p) => [p.lat, p.lng]));
            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [40, 40], maxZoom: 14 });
            }
        }

        map.on('moveend', () => {
            if (typeof opts.onMove === 'function') {
                const b = map.getBounds();
                opts.onMove({
                    south: b.getSouth(),
                    west: b.getWest(),
                    north: b.getNorth(),
                    east: b.getEast(),
                });
            }
        });

        return { map, markers, cluster };
    },

    single(elementId, lat, lng, label) {
        const el = document.getElementById(elementId);
        if (!el) return;
        const map = L.map(el, { scrollWheelZoom: false, zoomControl: true }).setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);
        L.marker([lat, lng], { icon: priceIcon(label || 'Here', true) }).addTo(map);
        return map;
    },

    picker(elementId, initialLat, initialLng, onChange) {
        const el = document.getElementById(elementId);
        if (!el) return null;
        if (el.dataset.bound) {
            return el._unistatePicker;
        }
        el.dataset.bound = '1';

        const lat = Number(initialLat) || KATHMANDU.lat;
        const lng = Number(initialLng) || KATHMANDU.lng;

        const map = L.map(el, { scrollWheelZoom: true, zoomControl: true }).setView([lat, lng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);

        const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        marker.bindTooltip('Drag me to your property', { permanent: false, direction: 'top' });

        marker.on('dragend', () => {
            const { lat, lng } = marker.getLatLng();
            if (typeof onChange === 'function') onChange(lat, lng);
        });

        map.on('click', (e) => {
            marker.setLatLng(e.latlng);
            if (typeof onChange === 'function') onChange(e.latlng.lat, e.latlng.lng);
        });

        const api = {
            map,
            marker,
            setMarker(newLat, newLng) {
                const a = Number(newLat), b = Number(newLng);
                if (!Number.isFinite(a) || !Number.isFinite(b)) return;
                const cur = marker.getLatLng();
                if (Math.abs(cur.lat - a) < 1e-6 && Math.abs(cur.lng - b) < 1e-6) return;
                marker.setLatLng([a, b]);
                map.panTo([a, b]);
            },
        };
        el._unistatePicker = api;
        return api;
    },
};
