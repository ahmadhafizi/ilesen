@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Lokasi</span>
        <span id="stepCounter">5 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:55%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step5/store') }}" method="post" id="myForm">
    @csrf
    <div class="pemohon-card">
        <div id="step5" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">5</div>
                <h2>Lokasi Perniagaan</h2>
                <p>Pilih kaedah untuk menentukan lokasi perniagaan anda.</p>
            </div>
            <div class="pemohon-card-body">
                <!-- Mode selector buttons -->
                <div class="lokasi-mode-selector">
                    <button class="lokasi-mode-btn active" type="button" id="btnModeGPS" onclick="setLokasiMode('gps')">
                        <span class="mode-icon">📍</span>
                        <span class="mode-label">Saya Di Lokasi</span>
                        <span class="mode-desc">Tangkap GPS semasa</span>
                    </button>
                    <button class="lokasi-mode-btn" type="button" id="btnModeAlamat" onclick="setLokasiMode('alamat')">
                        <span class="mode-icon">🏠</span>
                        <span class="mode-label">Saya Tidak Di Lokasi</span>
                        <span class="mode-desc">Isi alamat perniagaan</span>
                    </button>
                </div>
                <!-- MODE A: GPS capture -->
                <div id="panelModeGPS">
                    <button class="gps-capture-btn" type="button" onclick="tangkapGPS()" id="btnGPS">
                        <i class="fas fa-map-marker-alt"></i> Tangkap Lokasi GPS
                    </button>
                    <div id="gpsStatus" style="display:none" class="alert alert-info mb-2">
                        <i class="fas fa-spinner fa-spin"></i> <span>Mendapatkan lokasi GPS...</span>
                    </div>
                    <div id="gpsError" style="display:none" class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>GPS tidak dapat diakses. Sila masukkan koordinat secara manual atau aktifkan GPS telefon anda.</span>
                    </div>
                    <!-- Manual coordinate fallback (GPS mode) -->
                    <div id="manualLokasi" style="display:none">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Latitud</label>
                                <input type="number" id="manualLat" name="gpsLat" class="form-control" step="0.000001" placeholder="3.200000" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Longitud</label>
                                <input type="number" id="manualLng" name="gpsLng" class="form-control" step="0.000001" placeholder="101.600000" required>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-block" type="button" onclick="gunaManualLokasi()">
                            <i class="fas fa-map-pin"></i> Guna Koordinat Manual
                        </button>
                    </div>
                    <button class="btn btn-secondary btn-sm mt-1" type="button" onclick="toggleManualLokasi()" id="btnManualToggle">
                        <i class="fas fa-keyboard"></i> Masukkan Koordinat Manual
                    </button>
                </div>

                <!-- MODE B: Address search trigger -->
                <div id="panelModeAlamat" style="display:none">
                    <div class="alamat-form-card">
                        <div class="form-group">
                            <label class="form-label">No. &amp; Nama Jalan <span class="required-star">*</span></label>
                            <input type="text" id="addrJalan" name="resJalan" class="form-control" placeholder="cth: No. 12, Jalan Besar" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Taman / Kawasan</label>
                            <input type="text" id="addrTaman" name="resTaman" class="form-control" placeholder="cth: Taman Sri Muda" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Poskod <span class="required-star">*</span></label>
                                <input type="text" id="addrPoskod" name="resPoskod" class="form-control" maxlength="5" placeholder="cth: 68100" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,5)" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bandar <span class="required-star">*</span></label>
                                <input type="text" id="addrBandar" name="resBandar" class="form-control" placeholder="cth: Batu Caves" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Daerah <span class="required-star">*</span></label>
                            <select id="addrNegeri" name="resNegeri" class="form-control" required>
                                <option value="">-- Pilih Daerah --</option>
                                <option value="Gombak">Gombak</option>
                                <option value="Rawang">Rawang</option>
                                <option value="Selayang">Selayang</option>
                                <option value="Kepong">Kepong</option>
                            </select>
                        </div>
                        <button class="btn btn-primary btn-block mt-1" type="button" onclick="cariAlamat()" id="btnCariAlamat">
                            <i class="fas fa-search"></i> Cari &amp; Tunjuk di Peta
                        </button>
                        <div id="alamatCariStatus" style="display:none" class="alert alert-info mt-1">
                            <i class="fas fa-spinner fa-spin"></i> <span id="alamatCariStatusMsg">Mencari lokasi...</span>
                        </div>
                        <div id="alamatCariError" style="display:none" class="alert alert-warning mt-1">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span id="alamatCariErrorMsg">Alamat tidak dijumpai. Sila semak semula maklumat yang dimasukkan.</span>
                        </div>
                    </div>
                </div>
                <!-- Shared result: shown after EITHER mode captures a location -->
                <div id="gpsDapat" style="display:none">
                    <!-- Success banner -->
                    <div class="ocr-success mb-2">
                        <i class="fas fa-check-circle"></i>
                        <span id="lokasiDapatMsg">Lokasi berjaya ditangkap!</span>
                        <span id="lokasiPrecisionBadge" style="margin-left:auto;font-size:.72rem;padding:2px 8px;border-radius:20px;background:#d1fae5;color:#065f46;font-weight:700;"></span>
                    </div>
                    <!-- Lat/Lng only (X/Y stored in state, not shown to pemohon) -->
                    <div class="gps-info-grid" style="grid-template-columns:1fr 1fr;">
                        <div class="gps-info-item">
                            <div class="gps-label">Latitud</div>
                            <div class="gps-value" id="gpsLat">-</div>
                            <input type="hidden" id="gpsLat1" name="gpsLat">
                        </div>
                        <div class="gps-info-item">
                            <div class="gps-label">Longitud</div>
                            <div class="gps-value" id="gpsLng">-</div>
                            <input type="hidden" id="gpsLng1" name="gpsLng">
                        </div>
                    </div>
                    <!-- Hidden spans to keep X/Y in DOM for JS references -->
                    <span id="gpsX" style="display:none"></span>
                    <span id="gpsY" style="display:none"></span>
                    <!-- Map -->
                    <div class="map-container mb-1" id="lokasiMap"></div>
                    <p class="form-hint mb-2"><i class="fas fa-hand-pointer" style="color:#6c757d;"></i> Seret pin pada peta untuk laraskan kedudukan jika tidak tepat.</p>
                    <!-- Unified editable structured address fields -->
                    <div class="lokasi-result-fields">
                        <div class="lrf-title"><i class="fas fa-map-marker-alt"></i> Semak &amp; pinda alamat jika perlu</div>
                        <div class="form-group">
                            <label class="form-label">No. &amp; Nama Jalan</label>
                            <input type="text" id="resJalan" name="resJalan" class="form-control" placeholder="cth: No. 12, Jalan Besar" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Taman / Kawasan</label>
                            <input type="text" id="resTaman" name="resTaman" class="form-control" placeholder="cth: Taman Sri Muda" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Poskod</label>
                                <input type="text" id="resPoskod" name="resPoskod" class="form-control" maxlength="5" inputmode="numeric" placeholder="68000" oninput="this.value=this.value.replace(/\D/g,'').slice(0,5)" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bandar</label>
                                <input type="text" id="resBandar" name="resBandar" class="form-control" placeholder="cth: Batu Caves" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Daerah</label>
                            <select id="resNegeri" name="resNegeri" class="form-control" required>
                                <option value="">-- Pilih Daerah --</option>
                                <option value="Gombak">Gombak</option>
                                <option value="Rawang">Rawang</option>
                                <option value="Selayang">Selayang</option>
                                <option value="Kepong">Kepong</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step4') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-primary" id="btnStep5Next" type="button" onclick="simpanLokasi()" disabled>
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let _lokasiMode = 'gps';

    // Match daerah dropdown value from a free-text string
    // Only daerah within MPS Selayang jurisdiction
    const SELANGOR_DAERAH = ['Gombak','Petaling','Hulu Selangor'];
    function _matchDaerah(str) {
        if (!str) return '';
        const s = str.toLowerCase();
        return SELANGOR_DAERAH.find(d => s.includes(d.toLowerCase())) || '';
    }

    // Reconstruct lokasi_alamat blob from structured fields
    function _buildAlamatBlob(j, t, p, b, n) {
        return [j, t, (p && b) ? p + ' ' + b : (p || b), n, 'Selangor']
        .map(s => (s || '').trim()).filter(Boolean).join(', ');
    }

    // Populate the unified result fields (#resJalan etc.) from a structured object
    function _fillResultFields(s) {
        document.getElementById('resJalan').value  = s.jalan  || '';
        document.getElementById('resTaman').value  = s.taman  || '';
        document.getElementById('resPoskod').value = s.poskod || '';
        document.getElementById('resBandar').value = s.bandar || '';
        // Set select — match by value
        const sel = document.getElementById('resNegeri');
        const matched = _matchDaerah(s.negeri || '');
        sel.value = matched || s.negeri || '';
    }

    // Read the unified result fields back into state.lokasi
    function _syncResultFields() {
        state.lokasi.jalan  = (document.getElementById('resJalan').value  || '').trim();
        state.lokasi.taman  = (document.getElementById('resTaman').value  || '').trim();
        state.lokasi.poskod = (document.getElementById('resPoskod').value || '').trim();
        state.lokasi.bandar = (document.getElementById('resBandar').value || '').trim();
        state.lokasi.negeri = (document.getElementById('resNegeri').value || '').trim();
        // Rebuild blob from whatever user has in the fields
        state.lokasi.alamat = _buildAlamatBlob(
        state.lokasi.jalan, state.lokasi.taman,
        state.lokasi.poskod, state.lokasi.bandar, state.lokasi.negeri
        );
    }

    function setLokasiMode(mode) {
        _lokasiMode = mode;

        // Toggle active styles on mode buttons
        document.getElementById('btnModeGPS').classList.toggle('active', mode === 'gps');
        document.getElementById('btnModeAlamat').classList.toggle('active', mode === 'alamat');

        // Show/hide mode panels
        document.getElementById('panelModeGPS').style.display    = mode === 'gps'    ? 'block' : 'none';
        document.getElementById('panelModeAlamat').style.display = mode === 'alamat' ? 'block' : 'none';

        // Hide shared result panel & disable Next when switching modes
        document.getElementById('gpsDapat').style.display = 'none';
        document.getElementById('btnStep5Next').disabled  = true;

        // Clear previous lokasi state when switching
        state.lokasi = {};

        // Reset result fields visibility
        const resultFields = document.querySelector('.lokasi-result-fields');
        if (resultFields) resultFields.style.display = 'block';

        // Clear address-mode errors
        document.getElementById('alamatCariError').style.display  = 'none';
        document.getElementById('alamatCariStatus').style.display = 'none';

        // Destroy stale map instance so initMap() can start fresh
        if (state.mapObj) {
        state.mapObj.off();
        state.mapObj.remove();
        state.mapObj    = null;
        state.mapMarker = null;
        }
    }

    function initMap() {
        // Destroy previous instance cleanly
        if (state.mapObj) {
        state.mapObj.off();
        state.mapObj.remove();
        state.mapObj    = null;
        state.mapMarker = null;
        }
        const el = document.getElementById('lokasiMap');
        if (!el) return;
        // #gpsDapat must be visible before Leaflet can measure container dimensions
        document.getElementById('gpsDapat').style.display = 'block';
        const lat  = parseFloat(state.lokasi.lat) || 3.2048;
        const lng  = parseFloat(state.lokasi.lng) || 101.6018;
        const zoom = state.lokasi.lat ? 17 : 14;
        state.mapObj = L.map('lokasiMap', { zoomControl: true }).setView([lat, lng], zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19, referrerPolicy: 'strict-origin-when-cross-origin'
        }).addTo(state.mapObj);
        if (state.lokasi.lat) {
        state.mapMarker = L.marker([lat, lng], { draggable: true }).addTo(state.mapObj);
        state.mapMarker.on('dragend', onMarkerDrag);
        state.mapMarker.bindPopup('<b>Lokasi Perniagaan</b><br>Seret pin untuk laraskan.').openPopup();
        }
        // Give browser one frame to paint the visible container, then force Leaflet to measure it
        requestAnimationFrame(() => {
        setTimeout(() => { if (state.mapObj) state.mapObj.invalidateSize(); }, 100);
        });
    }

    function updateGoogleMap() {
        if (!state.mapObj) return;
        const lat = parseFloat(state.lokasi.lat);
        const lng = parseFloat(state.lokasi.lng);
        if (!lat || !lng) return;
        state.mapObj.setView([lat, lng], 17);
        if (state.mapMarker) {
        state.mapMarker.setLatLng([lat, lng]);
        } else {
        state.mapMarker = L.marker([lat, lng], { draggable: true }).addTo(state.mapObj);
        state.mapMarker.on('dragend', onMarkerDrag);
        }
        state.mapMarker.bindPopup('<b>Lokasi Perniagaan</b><br>Seret pin untuk laraskan.').openPopup();
        setTimeout(() => { if (state.mapObj) state.mapObj.invalidateSize(); }, 200);
    }

    // ---- MODE A: GPS capture ----

    function tangkapGPS() {
        document.getElementById('gpsStatus').style.display = 'flex';
        document.getElementById('gpsError').style.display  = 'none';
        if (!navigator.geolocation) {
        showGPSError(); return;
        }
        navigator.geolocation.getCurrentPosition(
        pos => {
            document.getElementById('gpsStatus').style.display = 'none';
            setLokasiData(pos.coords.latitude, pos.coords.longitude, 'gps');
        },
        () => {
            document.getElementById('gpsStatus').style.display = 'none';
            // Demo fallback — Selayang area
            setLokasiData(3.2048 + (Math.random()-0.5)*0.02, 101.6018 + (Math.random()-0.5)*0.02, 'gps');
            TOAST.info('GPS tidak tersedia — menggunakan lokasi demo kawasan Selayang.');
        },
        { timeout: 8000, enableHighAccuracy: true }
        );
    }

    function setLokasiData(lat, lng, source, structured, precisionLabel) {
        const x = (lng * 20037508.34 / 180).toFixed(2);
        const y = (Math.log(Math.tan((90 + lat) * Math.PI / 360)) / (Math.PI / 180) * 20037508.34 / 180).toFixed(2);

        state.lokasi = {
        ...state.lokasi,
        lat:  lat.toFixed(6),
        lng:  lng.toFixed(6),
        x, y,
        mode: source || _lokasiMode,
        ...(structured || {})
        };

        // Update coord display
        document.getElementById('gpsLat').textContent = lat.toFixed(6);
        document.getElementById('gpsLng').textContent = lng.toFixed(6);
        document.getElementById('gpsLat1').value = lat.toFixed(6);
        document.getElementById('gpsLng1').value = lng.toFixed(6);
        document.getElementById('gpsX').textContent   = x;
        document.getElementById('gpsY').textContent   = y;

        // Success banner
        document.getElementById('gpsDapat').style.display    = 'block';
        document.getElementById('btnStep5Next').disabled      = false;
        document.getElementById('lokasiDapatMsg').textContent =
        source === 'alamat' ? 'Lokasi ditemui berdasarkan alamat!' : 'Lokasi berjaya ditangkap!';

        // Precision badge
        const badge = document.getElementById('lokasiPrecisionBadge');
        if (precisionLabel) {
        badge.textContent = precisionLabel;
        badge.style.display = 'inline';
        } else {
        badge.style.display = 'none';
        }

        // Init map on first call (gpsDapat is now visible); update marker on subsequent calls
        if (!state.mapObj) {
        // Small delay so browser paints the visible container before Leaflet measures it
        setTimeout(() => initMap(), 50);
        } else {
        updateGoogleMap();
        }

        // Show/hide result fields block — only needed for GPS mode (auto-filled by Nominatim)
        // Mode B already has the address visible in the form above — no need to repeat it
        const resultFields = document.querySelector('.lokasi-result-fields');
        if (resultFields) resultFields.style.display = source === 'alamat' ? 'none' : 'block';

        if (source === 'alamat' && structured) {
        // MODE B — no reverse geocode needed; use structured fields directly
        state.lokasi.jalan  = structured.jalan  || '';
        state.lokasi.taman  = structured.taman  || '';
        state.lokasi.poskod = structured.poskod || '';
        state.lokasi.bandar = structured.bandar || '';
        state.lokasi.negeri = structured.negeri || '';
        state.lokasi.alamat = _buildAlamatBlob(
            structured.jalan, structured.taman,
            structured.poskod, structured.bandar, structured.negeri
        );
        // Still populate fields in the background (for simpanLokasi to read)
        _fillResultFields(state.lokasi);

        } else {
        // MODE A (GPS) or marker drag — reverse geocode to fill structured fields
        // Show placeholders while loading
        _fillResultFields({ jalan:'', taman:'', poskod:'', bandar:'', negeri:'' });

        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&accept-language=ms`)
        .then(r => r.json())
        .then(data => {
            const a = data.address || {};
            const jalan  = [a.house_number, a.road || a.pedestrian || a.footway].filter(Boolean).join(', ');
            const taman  = a.neighbourhood || a.quarter || a.suburb || a.village || '';
            const poskod = a.postcode || '';
            const bandar = a.city || a.town || a.city_district || a.county || '';
            const negeri = _matchDaerah(a.county || a.state_district || a.state || '');

            state.lokasi.jalan  = jalan;
            state.lokasi.taman  = taman;
            state.lokasi.poskod = poskod;
            state.lokasi.bandar = bandar;
            state.lokasi.negeri = negeri;
            state.lokasi.alamat = _buildAlamatBlob(jalan, taman, poskod, bandar, negeri)
                                || data.display_name
                                || `${lat.toFixed(5)}, ${lng.toFixed(5)}, Malaysia`;

            _fillResultFields(state.lokasi);
        })
        .catch(() => {
            state.lokasi.alamat = `Lat ${lat.toFixed(5)}, Lng ${lng.toFixed(5)}, Malaysia`;
        });
        }
    }

    function onMarkerDrag(e) {
        const pos = e.target.getLatLng();
        if (_lokasiMode === 'alamat') {
        // Mode B drag: keep current structured fields, just update coordinates
        const s = {
            jalan:  (document.getElementById('resJalan').value  || '').trim(),
            taman:  (document.getElementById('resTaman').value  || '').trim(),
            poskod: (document.getElementById('resPoskod').value || '').trim(),
            bandar: (document.getElementById('resBandar').value || '').trim(),
            negeri: (document.getElementById('resNegeri').value || '').trim(),
        };
        setLokasiData(pos.lat, pos.lng, 'alamat', s, '📍 Koordinat dilaraskan');
        } else {
        // Mode A drag: re-reverse-geocode to refresh structured fields
        setLokasiData(pos.lat, pos.lng, 'gps');
        }
    }

    function showGPSError() {
        document.getElementById('gpsError').style.display     = 'flex';
        document.getElementById('manualLokasi').style.display = 'block';
    }

    function toggleManualLokasi() {
        const el = document.getElementById('manualLokasi');
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }

    function gunaManualLokasi() {
        const lat = parseFloat(document.getElementById('manualLat').value);
        const lng = parseFloat(document.getElementById('manualLng').value);
        if (!lat || !lng) { TOAST.error('Sila masukkan koordinat yang sah.'); return; }
        setLokasiData(lat, lng, 'gps');
        document.getElementById('manualLokasi').style.display = 'none';
    }

    // ---- MODE B: Structured address → Nominatim structured geocode ----

    async function cariAlamat() {
        const jalan  = (document.getElementById('addrJalan').value  || '').trim();
        const taman  = (document.getElementById('addrTaman').value  || '').trim();
        const poskod = (document.getElementById('addrPoskod').value || '').trim();
        const bandar = (document.getElementById('addrBandar').value || '').trim();
        const negeri = (document.getElementById('addrNegeri').value || '').trim();

        if (!jalan)  { TOAST.warning('Sila masukkan No. & Nama Jalan.'); document.getElementById('addrJalan').focus(); return; }
        if (!poskod) { TOAST.warning('Sila masukkan Poskod.'); document.getElementById('addrPoskod').focus(); return; }
        if (!bandar) { TOAST.warning('Sila masukkan Bandar.'); document.getElementById('addrBandar').focus(); return; }
        if (!negeri) { TOAST.warning('Sila pilih Daerah.'); document.getElementById('addrNegeri').focus(); return; }

        const statusEl = document.getElementById('alamatCariStatus');
        const statusMsg = document.getElementById('alamatCariStatusMsg');
        const errorEl  = document.getElementById('alamatCariError');
        const errorMsg  = document.getElementById('alamatCariErrorMsg');
        const btnCari   = document.getElementById('btnCariAlamat');

        statusEl.style.display = 'flex';
        errorEl.style.display  = 'none';
        btnCari.disabled        = true;

        const structured = { jalan, taman, poskod, bandar, negeri };

        // Helper: Nominatim structured query
        async function nominatimStructured(street, city, postalcode, county) {
        const params = new URLSearchParams({
            format: 'json', limit: '1', countrycodes: 'my',
            'accept-language': 'ms', state: 'Selangor', country: 'Malaysia'
        });
        if (street)     params.set('street', street);
        if (city)       params.set('city', city);
        if (postalcode) params.set('postalcode', postalcode);
        if (county)     params.set('county', county);
        const res  = await fetch(`https://nominatim.openstreetmap.org/search?${params}`);
        const data = await res.json();
        return data && data.length ? data[0] : null;
        }

        try {
        // Level 1: full structured query (street + postalcode + city + county)
        statusMsg.textContent = 'Mencari alamat tepat...';
        let result = await nominatimStructured(
            [jalan, taman].filter(Boolean).join(', '),
            bandar, poskod, negeri
        );

        if (result) {
            statusEl.style.display = 'none';
            btnCari.disabled = false;
            setLokasiData(parseFloat(result.lat), parseFloat(result.lon), 'alamat', structured);
            return;
        }

        // Level 2: poskod + bandar + daerah (drop street)
        statusMsg.textContent = 'Cuba carian kawasan...';
        result = await nominatimStructured('', bandar, poskod, negeri);

        if (result) {
            statusEl.style.display = 'none';
            btnCari.disabled = false;
            setLokasiData(parseFloat(result.lat), parseFloat(result.lon), 'alamat', structured, '📍 Anggaran kawasan poskod');
            TOAST.info('Lokasi berdasarkan kawasan poskod. Pin mungkin tidak tepat — seret untuk laraskan.');
            return;
        }

        // Level 3: bandar + daerah only
        statusMsg.textContent = 'Cuba carian bandar...';
        result = await nominatimStructured('', bandar, '', negeri);

        if (result) {
            statusEl.style.display = 'none';
            btnCari.disabled = false;
            setLokasiData(parseFloat(result.lat), parseFloat(result.lon), 'alamat', structured, '📍 Anggaran peringkat bandar');
            TOAST.info('Lokasi berdasarkan bandar sahaja. Sila seret pin ke kedudukan yang lebih tepat.');
            return;
        }

        // All levels failed
        statusEl.style.display  = 'none';
        btnCari.disabled = false;
        errorMsg.textContent = 'Alamat tidak dijumpai. Cuba semak semula poskod atau bandar yang dimasukkan.';
        errorEl.style.display = 'flex';

        } catch (err) {
        statusEl.style.display = 'none';
        btnCari.disabled = false;
        errorMsg.textContent = 'Gagal menghubungi perkhidmatan lokasi. Sila semak sambungan internet anda.';
        errorEl.style.display = 'flex';
        }
    }

    function simpanLokasi() {
        const addrNegeri = document.getElementById('addrNegeri').value;
        const resNegeri = document.getElementById('resNegeri').value;
        if (addrNegeri == '' && resNegeri == '') {
            TOAST.error('Sila masukkan daerah');
            return;
        }
        if (!state.lokasi.lat) {
            TOAST.error(_lokasiMode === 'alamat'
                ? 'Sila klik "Cari & Tunjuk di Peta" untuk mendapatkan koordinat lokasi terlebih dahulu.'
                : 'Sila tangkap lokasi GPS terlebih dahulu.'
            );
            return;
        }
        document.getElementById("myForm").submit();
    }
</script>
@endpush
