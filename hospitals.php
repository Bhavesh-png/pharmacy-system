<?php
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';
?>

<div class="card" style="margin-bottom: 2rem; max-width: 1000px; margin-left: auto; margin-right: auto;">
    <div class="card-header" style="justify-content: space-between; display: flex; align-items: center;">
        <h2 class="card-title"><i class="fas fa-hospital" style="color: var(--primary-color);"></i> Nearby Hospitals & Clinics</h2>
        <button class="btn btn-sm btn-yellow" onclick="findNearbyHospitals()" id="btnFindHospitals" style="font-weight: 600;">
            <i class="fas fa-location-arrow"></i> Find Near Me
        </button>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 1.5rem; color: var(--text-muted);">Allow location access to find medical facilities within a 5km radius.</p>
        
        <div id="hospitals-container" style="display: none; padding: 1.5rem; background: var(--white); border-radius: 16px; border: 1px solid var(--border-color);">
            <p id="hospitals-loading" style="text-align: center; color: var(--text-muted); padding: 1rem 0;"><i class="fas fa-spinner fa-spin"></i> Locating facilities near you...</p>
            <div id="hospitals-list" class="grid-cards" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); display: none; gap: 1.5rem;">
                <!-- Hospitals will be injected here via JS -->
            </div>
        </div>
    </div>
</div>

<script>
    function findNearbyHospitals() {
        const container = document.getElementById('hospitals-container');
        const loading = document.getElementById('hospitals-loading');
        const list = document.getElementById('hospitals-list');
        const btn = document.getElementById('btnFindHospitals');
        
        container.style.display = 'block';
        loading.style.display = 'block';
        list.style.display = 'none';
        btn.disabled = true;

        if (!navigator.geolocation) {
            loading.innerHTML = '<i class="fas fa-exclamation-circle" style="color: var(--danger);"></i> Geolocation is not supported by your browser.';
            btn.disabled = false;
            return;
        }

        navigator.geolocation.getCurrentPosition(async (position) => {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            const radius = 5000; // 5km search radius

            // Overpass API query to find hospitals and clinics
            const query = `
                [out:json][timeout:25];
                (
                  node["amenity"="hospital"](around:${radius},${lat},${lon});
                  way["amenity"="hospital"](around:${radius},${lat},${lon});
                  relation["amenity"="hospital"](around:${radius},${lat},${lon});
                  node["amenity"="clinic"](around:${radius},${lat},${lon});
                  way["amenity"="clinic"](around:${radius},${lat},${lon});
                  relation["amenity"="clinic"](around:${radius},${lat},${lon});
                );
                out body;
                >;
                out skel qt;
            `;

            try {
                const response = await fetch('https://overpass-api.de/api/interpreter', {
                    method: 'POST',
                    body: query
                });

                if (!response.ok) throw new Error('Failed to fetch data');

                const data = await response.json();
                
                // Filter and deduplicate places with names
                const places = [];
                const seen = new Set();
                
                if (data.elements) {
                    data.elements.forEach(el => {
                        if (el.tags && el.tags.name) {
                            if (!seen.has(el.tags.name)) {
                                seen.add(el.tags.name);
                                
                                let address = 'Location available on map';
                                if (el.tags['addr:full']) {
                                    address = el.tags['addr:full'];
                                } else if (el.tags['addr:street']) {
                                    address = `${el.tags['addr:street']}, ${el.tags['addr:city'] || ''}`;
                                } else if (el.tags['addr:city']) {
                                    address = el.tags['addr:city'];
                                }

                                places.push({
                                    name: el.tags.name,
                                    type: el.tags.amenity === 'clinic' ? 'Clinic' : 'Hospital',
                                    address: address,
                                    lat: el.lat || (el.bounds ? (el.bounds.minlat + el.bounds.maxlat)/2 : lat),
                                    lon: el.lon || (el.bounds ? (el.bounds.minon + el.bounds.maxlon)/2 : lon),
                                });
                            }
                        }
                    });
                }

                loading.style.display = 'none';
                list.style.display = 'grid';

                if (places.length === 0) {
                    list.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--text-muted);"><i class="fas fa-info-circle"></i> No hospitals or clinics found within 5km.</div>';
                } else {
                    list.innerHTML = places.slice(0, 12).map(place => `
                        <div style="background: var(--secondary-color); border-radius: 12px; padding: 1.2rem; border: 2px solid var(--primary-color); display: flex; flex-direction: column; gap: 0.5rem; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'" onclick="window.open('https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(place.name)}', '_blank')">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <h4 style="color: var(--text-main); font-size: 1.05rem; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <i class="fas ${place.type === 'Hospital' ? 'fa-hospital-alt' : 'fa-clinic-medical'}" style="color: var(--primary-color);"></i> ${place.name}
                                </h4>
                                <span style="font-size: 0.75rem; padding: 2px 8px; border-radius: 12px; background: ${place.type === 'Hospital' ? '#e0f2fe; color: #0284c7' : '#ecfccb; color: #4d7c0f'}; font-weight: 600;">${place.type}</span>
                            </div>
                            <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                                <i class="fas fa-map-marker-alt"></i> ${place.address}
                            </p>
                            <div style="margin-top: auto; padding-top: 0.5rem;">
                                <span style="color: var(--primary-color); font-size: 0.85rem; font-weight: 600;"><i class="fas fa-directions"></i> Get Directions</span>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (err) {
                loading.innerHTML = '<i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Failed to load nearby hospitals. Please try again later.';
            } finally {
                btn.disabled = false;
            }
        }, (error) => {
            let msg = 'Failed to get location.';
            if (error.code === error.PERMISSION_DENIED) msg = 'Location access denied.';
            loading.innerHTML = `<i class="fas fa-exclamation-circle" style="color: var(--danger);"></i> ${msg}`;
            btn.disabled = false;
        });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
