// ============================================
// iLesen MPS — Permit Engine v2.0
// API-driven dari permitpenjaja_types + permitpenjaja_rules
// Fallback ke cache in-memory untuk offline/cepat
// ============================================

const PERMIT_ENGINE = {

  // ---- Cache selepas API load ----
  _typesCache: null,
  _rulesCache: null,
  _loaded: false,

  // ============================================
  // API LOADER — Muat dari Genspark Table API
  // ============================================

  /**
   * Muat semua permit types & rules dari API.
   * Simpan dalam cache. Panggil sekali masa init.
   */
  async loadFromAPI() {
    if (this._loaded) return;
    try {
      const [typesData, rulesData] = await Promise.all([
        API.get(TABLES.PP_TYPES,  { limit: 100, sort: 'sort_order' }),
        API.get(TABLES.PP_RULES,  { limit: 200, sort: 'sort_order' }),
      ]);
      if (typesData && rulesData) {
        this._typesCache = typesData.data || [];
        this._rulesCache = rulesData.data || [];
        this._loaded = true;
        console.log(`[PermitEngine] Loaded ${this._typesCache.length} types, ${this._rulesCache.length} rules from API`);
      } else {
        console.warn('[PermitEngine] API load failed, using fallback cache');
        this._useFallback();
      }
    } catch (e) {
      console.warn('[PermitEngine] API unreachable, using fallback cache', e);
      this._useFallback();
    }
  },

  _useFallback() {
    this._typesCache = this._fallbackTypes;
    this._rulesCache = this._fallbackRules;
    this._loaded = true;
  },

  // ============================================
  // GETTERS
  // ============================================

  /** Dapatkan semua permit types dari cache */
  getAllTypes() {
    return this._typesCache || this._fallbackTypes;
  },

  /** Dapatkan permit type by kod (P01–P14) */
  getType(kod) {
    const types = this.getAllTypes();
    return types.find(t => t.kod === kod) || null;
  },

  /** Alias untuk keserasian lama */
  getPermit(kod) {
    return this.getType(kod);
  },

  /** Dapatkan semua rules untuk kod tertentu */
  getRules(kod, ruleType = null) {
    const rules = this._rulesCache || this._fallbackRules;
    return rules.filter(r => {
      const matchKod = r.permit_kod === kod || r.permit_kod === 'ALL' ||
        (r.permit_kod && r.permit_kod.split(',').map(k => k.trim()).includes(kod));
      const matchType = ruleType ? r.rule_type === ruleType : true;
      return matchKod && matchType && r.status === 'aktif';
    });
  },

  /** Dapatkan rules dokumen untuk kod permit */
  getDocRules(kod) {
    return this.getRules(kod, 'document');
  },

  /** Dapatkan rules trigger untuk kod permit */
  getTriggerRules(kod) {
    return this.getRules(kod, 'trigger');
  },

  /** Dapatkan rules validasi untuk kod permit */
  getValidationRules(kod) {
    return this.getRules(kod, 'validation');
  },

  // ============================================
  // FEE CALCULATION
  // ============================================

  /**
   * Hitung caj permit berdasarkan kod + data borang
   * Mengembalikan: { caj_permit, caj_parking, caj_staff, cagaran, fi_proses, jumlah, breakdown[] }
   */
  hitungCaj(kod, data) {
    const p = this.getType(kod);
    if (!p) return null;

    let caj_permit = 0;
    let caj_parking = 0;
    let caj_staff = 0;
    let cagaran = 0;
    let caj_khemah = 0;
    let caj_visualiklan = 0;

    const fi_proses = 20;
    const hari = parseInt(data.bilangan_hari) || 0;
    const bulan = parseInt(data.bilangan_bulan) || 0;
    const meja = parseInt(data.bilangan_meja) || 0;
    const tapak = parseInt(data.bilangan_tapak) || 0;
    const petak = parseInt(data.bilangan_petak) || 0;
    const visualiklan = parseInt(data.bilangan_visualiklan) || 0;
    const harga_gegantung = parseFloat(data.bilangan_harga_gegantung) || 0;
    const unit_gegantung = parseInt(data.bilangan_unit_gegantung) || 0;
    const unit_pelekat = parseInt(data.bilangan_unit_pelekat) || 0;
    const bil_staff = parseInt(data.bilangan_pembantu) || 0;
    const tempoh = parseInt(data.bilangan_tempoh) || 1;
    const penjaja = parseInt(data.bilangan_penjaja_kelompok) || 1;
    const atas_parking = data.atas_parking || false;
    const fi_staff_unit = 50;

    switch (kod) {
      case 'P01':
        caj_permit = hari * 3;
        if (atas_parking) {
          caj_parking = bulan * 21;
        }
        caj_staff = bil_staff * fi_staff_unit;
        break;
      case 'P02':
        caj_permit = penjaja * meja * (bulan * 30) * 3;
        if (atas_parking) {
          caj_parking = bulan * 21;
        }
        caj_staff = bil_staff * fi_staff_unit;
        break;
      case 'P03':
        caj_permit = hari * 10;
        if (atas_parking) {
          caj_parking = bulan * 21;
        }
        if (petak > 0) {
          caj_khemah = (petak + 2) * 5 * hari;
          cagaran = caj_khemah;
        } else {
          cagaran = caj_permit;
        }
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = cagaran;
        break;
      case 'P04':
        caj_permit = hari * 5;
        caj_staff = bil_staff * fi_staff_unit;
        if (petak > 0) {
          caj_khemah = (petak + 2) * 5 * hari;
          cagaran = caj_khemah;
        }
        break;
      case 'P05':
        caj_permit = penjaja * hari * 5;
        caj_staff = bil_staff * fi_staff_unit;
        if (petak > 0) {
          caj_khemah = (petak + 2) * 5 * hari;
          cagaran = caj_khemah;
        }
        break;
      case 'P06':
        caj_permit = hari * 10;
        if (petak > 0) {
          caj_khemah = (petak + 2) * 5 * hari;
          cagaran = caj_khemah;
        }
        break;
      case 'P07':
        caj_permit = meja * 30 * bulan;
        // const caj_pelekat = meja * 2;
        cagaran = caj_permit;
        const jumlah_p07 = caj_permit + cagaran + fi_proses;
        return {
          caj_permit,
          // caj_pelekat,
          cagaran,
          fi_proses,
          jumlah: jumlah_p07,
          breakdown: [
            { label: `Caj Permit (${meja} meja × RM 30 × ${bulan} bln)`, nilai: caj_permit },
            // { label: `Unit Pelekat (${meja} × RM2)`, nilai: caj_pelekat },
            { label: 'Cagaran (dikembalikan selepas permit tamat)', nilai: cagaran },
            { label: 'Fi Proses', nilai: fi_proses },
          ],
          calculation_data: JSON.stringify({ meja, bulan, caj_permit, cagaran, fi_proses })
        };
      case 'P08': {
        caj_permit = unit_gegantung * harga_gegantung * bulan;
        // const caj_pelekat = unit_pelekat * 2;
        const jumlah_p08 = caj_permit + fi_proses;
        const display_harga_gegantung = harga_gegantung.toFixed(2);
        return {
          caj_permit,
          caj_parking: 0,
          caj_staff: 0,
          // caj_pelekat,
          fi_proses,
          jumlah: jumlah_p08,
          breakdown: [
            { label: `Unit Gegantung (${unit_gegantung} × RM ${display_harga_gegantung} × ${bulan} bln)`, nilai: caj_permit },
            // { label: `Unit Pelekat (${unit_pelekat} × RM2)`, nilai: caj_pelekat },
            { label: 'Fi Proses', nilai: fi_proses },
          ],
          calculation_data: JSON.stringify({ unit_gegantung, bulan, caj_permit, fi_proses })
        };
      }
      case 'P09':
        caj_permit = bulan * 60;
        caj_parking = bulan * 96;
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = caj_permit;
        break;
      case 'P10':
        caj_permit = 360;
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = caj_permit;
        if (visualiklan > 0) {
          caj_visualiklan = 60;
        }
        break;
      case 'P11':
        caj_permit = penjaja * 360;
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = caj_permit;
        if (visualiklan > 0) {
          caj_visualiklan = 60;
        }
        break;
      case 'P12':
        caj_permit = 1000;
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = caj_permit;
        if (visualiklan > 0) {
          caj_visualiklan = 60;
        }
        break;
      case 'P13':
        caj_permit = bulan * 200;
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = caj_permit;
        if (visualiklan > 0) {
          caj_visualiklan = 60;
        }
        break;
      case 'P14':
        caj_permit = (petak + 2) * 5 * hari;
        caj_staff = bil_staff * fi_staff_unit;
        cagaran = caj_permit;
        break;
      default:
        break;
    }

    const jumlah = caj_permit + caj_parking + caj_staff + cagaran + fi_proses + caj_khemah + caj_visualiklan;

    const breakdown = [];
    if (caj_permit > 0) breakdown.push({ label: this._labelPermit(kod, data), nilai: caj_permit });
    if (caj_parking > 0) breakdown.push({ label: `Sewaan Parking (${bulan} bln × RM${kod === 'P09' ? 96 : (p.fi_parking || 21)})`, nilai: caj_parking });
    if (caj_staff > 0) breakdown.push({ label: `Caj Pembantu (${bil_staff} × RM${fi_staff_unit})`, nilai: caj_staff });
    if (caj_khemah > 0) breakdown.push({ label: `Caj Khemah ((${petak} petak + 2) × RM5 x ${hari} hari) `, nilai: caj_khemah });
    if (cagaran > 0) breakdown.push({ label: 'Cagaran (dikembalikan selepas permit tamat)', nilai: cagaran });
    if (caj_visualiklan > 0) breakdown.push({ label: `Caj Visual Iklan 6 Bulan (RM60) `, nilai: caj_visualiklan });
    breakdown.push({ label: 'Fi Pemprosesan', nilai: fi_proses });

    const calculation_data = JSON.stringify({
      hari, bulan, meja, tapak, petak, unit_gegantung,
      bil_staff, tempoh, penjaja, caj_permit, caj_parking, caj_staff,
      cagaran, fi_proses, caj_khemah, caj_visualiklan
    });

    return { caj_permit, caj_khemah, caj_parking, caj_staff, caj_visualiklan, cagaran, fi_proses, jumlah, breakdown, calculation_data };
  },

  _labelPermit(kod, data) {
    const hari = parseInt(data.bilangan_hari) || 0;
    const bulan = parseInt(data.bilangan_bulan) || 0;
    const meja = parseInt(data.bilangan_meja) || 0;
    const tapak = parseInt(data.bilangan_tapak) || 0;
    const petak = parseInt(data.bilangan_petak) || 0;
    const tempoh = parseInt(data.bilangan_tempoh) || 1;
    const penjaja = parseInt(data.bilangan_penjaja_kelompok) || 1;
    switch (kod) {
      case 'P01': return `Caj Permit (${hari} hari × RM3)`;
      case 'P02': return `Caj Permit (${penjaja} penjaja x ${meja} meja × ${bulan * 30} hari × RM3)`;
      case 'P03': return `Caj Permit (${hari} hari × RM10)`;
      case 'P04': return `Caj Permit (${hari} hari × RM5)`;
      case 'P05': return `Caj Permit (${penjaja} penjaja × ${hari} hari × RM5)`;
      case 'P06': return `Caj Permit (${hari} hari × RM10)`;
      // case 'P07': return `Caj Permit (${meja} meja × RM30 × ${bulan} bln)`;
      case 'P09': return `Caj Permit (${bulan} bln × RM60)`;
      case 'P10': return 'Caj Permit 6 Bulan (RM360)';
      case 'P11': return `Caj Permit 6 Bulan (${penjaja} penjaja × RM360)`;
      case 'P12': return `Caj Permit 6 Bulan (RM1,000)`;
      case 'P13': return `Caj Permit (${bulan} bln × RM200)`;
      case 'P14': return `Caj Permit ((${petak}+2) × RM5 × ${hari} hari)`;
      default: return 'Caj Permit';
    }
  },

  // ============================================
  // DOCUMENT HELPERS
  // ============================================

  /**
   * Dapatkan senarai dokumen wajib simpan/upload berdasarkan permit + trigger options
   * @param {string} kod - Kod permit P01-P14
   * @param {object} options - { ada_makanan_minuman, ada_gunting_rambut, dalam_bangunan, bilangan_pembantu }
   * @returns {Array} - [{ nama, trigger, doc_key, is_required }]
   */
  getDokumenSimpan(kod, options = {}) {
    const p = this.getType(kod);
    if (!p) return [];

    const senarai = [];

    // Dokumen dari API rules
    const docRules = this.getDocRules(kod);
    docRules.forEach(rule => {
      senarai.push({
        nama: rule.nama,
        doc_key: rule.rule_key,
        trigger: null,
        is_required: rule.is_required
      });
    });

    // Trigger rules
    const triggerRules = this.getTriggerRules(kod);
    triggerRules.forEach(rule => {
      try {
        const condition = rule.condition ? JSON.parse(rule.condition) : null;
        const value = rule.rule_value ? JSON.parse(rule.rule_value) : null;

        // Trigger: wajib sijil kesihatan makanan
        if (rule.rule_key === 'trigger_doc_kesihatan_required' && options.ada_makanan_minuman) {
          senarai.push({ nama: 'Sijil Kursus Pengendali Makanan', trigger: 'makanan', doc_key: 'doc_sijil_makanan', is_required: true });
          senarai.push({ nama: 'Sijil Suntikan Tifoid (Pemohon)', trigger: 'makanan', doc_key: 'doc_tifoid_pemohon', is_required: true });
          const bil = parseInt(options.bilangan_pembantu) || 0;
          for (let i = 1; i <= bil; i++) {
            senarai.push({ nama: `Sijil Suntikan Tifoid (Pembantu ${i})`, trigger: 'makanan', doc_key: `doc_tifoid_pembantu_${i}`, is_required: true });
          }
        }
      } catch (e) { /* skip parse errors */ }
    });

    // Fallback trigger: gunting rambut (dari in-memory jika API tiada rule)
    const fallback = this._fallbackTypes.find(f => f.kod === kod);
    if (fallback) {
      if (fallback.trigger_gunting && options.ada_gunting_rambut) {
        senarai.push({ nama: 'Sijil Pemeriksaan Kesihatan HIV (Pekerja)', trigger: 'gunting', doc_key: 'doc_hiv', is_required: true });
        senarai.push({ nama: 'Sijil Pemeriksaan Kesihatan Hepatitis B (Pekerja)', trigger: 'gunting', doc_key: 'doc_hep_b', is_required: true });
        senarai.push({ nama: 'Sijil Pemeriksaan Kesihatan TIBI (Pekerja)', trigger: 'gunting', doc_key: 'doc_tibi', is_required: true });
      }
      if (fallback.trigger_bangunan && options.dalam_bangunan) {
        senarai.push({ nama: 'Surat Perjanjian Sewa dengan Pemilik Premis', trigger: 'bangunan', doc_key: 'doc_sewa_premis', is_required: true });
      }
      if (fallback.trigger_kenderaan) {
        senarai.push({ nama: 'Sijil Pemeriksaan PUSPAKOM', trigger: 'kenderaan', doc_key: 'doc_puspakom', is_required: true });
        senarai.push({ nama: 'Salinan Geran Hakmilik Kenderaan', trigger: 'kenderaan', doc_key: 'doc_geran_kenderaan', is_required: true });
      }
      if (fallback.trigger_cuci) {
        senarai.push({ nama: 'Gambar Perangkap Minyak', trigger: 'cuci', doc_key: 'doc_perangkap_minyak', is_required: true });
        senarai.push({ nama: 'Salinan Geran Tanah atau Surat Perjanjian Sewa', trigger: 'cuci', doc_key: 'doc_geran_tanah', is_required: true });
      }
      if (fallback.extra_simpan) {
        fallback.extra_simpan.forEach(d => {
          if (!senarai.find(s => s.nama === d)) {
            senarai.push({ nama: d, trigger: null, doc_key: null, is_required: false });
          }
        });
      }
    }

    return senarai;
  },

  /**
   * Jana checklist JSON untuk simpan dalam permitpenjaja_details.document_checklist_data
   */
  janaChecklist(kod, options = {}) {
    const docs = this.getDokumenSimpan(kod, options);
    const checklist = {};
    docs.forEach(d => {
      checklist[d.doc_key || d.nama] = false;
    });
    return JSON.stringify(checklist);
  },

  // ============================================
  // VALIDATION
  // ============================================

  /**
   * Validate data permohonan berdasarkan rules
   * @returns {Array} - array of error messages (kosong = valid)
   */
  validate(kod, data) {
    const errors = [];
    const p = this.getType(kod);
    if (!p) { errors.push('Jenis permit tidak sah'); return errors; }

    const validationRules = this.getValidationRules(kod);
    validationRules.forEach(rule => {
      try {
        const val = JSON.parse(rule.rule_value);
        const fieldVal = parseInt(data[val.field]) || 0;
        if (val.max && fieldVal > val.max) errors.push(val.message);
        if (val.min && fieldVal < val.min) errors.push(val.message);
      } catch (e) { /* skip */ }
    });

    // Validasi max staff
    const bil_staff = parseInt(data.bilangan_pembantu) || 0;
    if (p.max_staff !== undefined && bil_staff > p.max_staff) {
      errors.push(`Bilangan pembantu tidak boleh melebihi ${p.max_staff} untuk ${p.nama_ringkas}`);
    }

    return errors;
  },

  // ============================================
  // NO RUJUKAN & PERMIT
  // ============================================

  janaNoRujukan() {
    const now = new Date();
    const tahun = now.getFullYear();
    const bulan = String(now.getMonth() + 1).padStart(2, '0');
    const rnd = Math.floor(Math.random() * 90000) + 10000;
    return `PP-${tahun}${bulan}-${rnd}`;
  },

  /** Alias lama */
  janaNoPermohonan() { return this.janaNoRujukan(); },

  janaNoPermit(kod) {
    const now = new Date();
    const tahun = now.getFullYear();
    const bulan = String(now.getMonth() + 1).padStart(2, '0');
    const rnd = Math.floor(Math.random() * 9000) + 1000;
    return `${kod}-${tahun}${bulan}-${rnd}`;
  },

  // ============================================
  // HELPERS
  // ============================================

  formatRM(nilai) {
    return 'RM ' + parseFloat(nilai || 0).toLocaleString('ms-MY', {
      minimumFractionDigits: 2, maximumFractionDigits: 2
    });
  },

  hitungTarikhTamat(tarikhMula, hari = 0, bulan = 0, tempoh6Bulan = 0) {
    if (!tarikhMula) return '';
    const d = new Date(tarikhMula);
    if (tempoh6Bulan > 0) {
      d.setMonth(d.getMonth() + tempoh6Bulan * 6);
    } else if (bulan > 0) {
      d.setMonth(d.getMonth() + bulan);
    } else if (hari > 0) {
      d.setDate(d.getDate() + hari - 1);
    }
    return d.toISOString().split('T')[0];
  },

  formatTarikh(tStr) {
    if (!tStr) return '-';
    const d = new Date(tStr);
    return d.toLocaleDateString('ms-MY', { day: '2-digit', month: 'long', year: 'numeric' });
  },

  validateIC(ic) {
    const clean = ic.replace(/-/g, '');
    return /^\d{12}$/.test(clean);
  },

  statusBadge(status) {
    const map = {
      'draf': 'badge-gray',
      'dikemukakan': 'badge-yellow',
      'dalam_semakan': 'badge-blue',
      'lulus_bersyarat': 'badge-orange',
      'diluluskan': 'badge-green',
      'ditolak': 'badge-red',
      'dibatalkan': 'badge-red',
      'tamat': 'badge-gray',
      // Status lama (backward compat)
      'Menunggu Semakan Pegawai': 'badge-yellow',
      'Diluluskan - Menunggu Bayaran': 'badge-orange',
      'Permit Dikeluarkan': 'badge-green',
      'Ditolak': 'badge-red',
      'Menunggu Bayaran': 'badge-orange',
      'Pemeriksaan Tapak': 'badge-blue',
      'Patuh': 'badge-green',
      'Tidak Patuh': 'badge-red',
      'Tindakan Susulan': 'badge-yellow',
      'Selesai': 'badge-teal',
      'Auto-Lulus': 'badge-purple',
      // Status baru pematuhan
      'patuh': 'badge-green',
      'tidak_patuh': 'badge-red',
      'dalam_susulan': 'badge-yellow',
      'aktif': 'badge-green',
      'menunggu': 'badge-yellow',
      'berjaya': 'badge-green',
      'gagal': 'badge-red',
    };
    const cls = map[status] || 'badge-gray';
    const label = status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    return `<span class="badge ${cls}">${label}</span>`;
  },

  statusLabel(status) {
    const map = {
      'draf': 'Draf',
      'dikemukakan': 'Menunggu Semakan',
      'dalam_semakan': 'Dalam Semakan',
      'lulus_bersyarat': 'Lulus Bersyarat',
      'diluluskan': 'Diluluskan',
      'ditolak': 'Ditolak',
      'dibatalkan': 'Dibatalkan',
      'tamat': 'Tamat',
      'patuh': 'Patuh',
      'tidak_patuh': 'Tidak Patuh',
      'dalam_susulan': 'Dalam Susulan',
      'aktif': 'Aktif',
      'menunggu': 'Menunggu',
      'berjaya': 'Berjaya',
      'gagal': 'Gagal',
    };
    return map[status] || status;
  },

  // ============================================
  // FALLBACK IN-MEMORY DATA (jika API gagal)
  // ============================================

  _fallbackTypes: [
    { id:'type-p01', kod:'P01', nama:'Permit Gerai Kereta Tolak / Barrow', nama_ringkas:'Gerai Kereta Tolak', kategori:'bergerak', approval_type:'manual', ssm_diperlukan:false, tempoh_hari:365, fi_asas:120, fi_proses:30, fi_staff:50, fi_parking:0, cagaran:200, max_staff:1, status:'aktif', sort_order:1, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
    { id:'type-p02', kod:'P02', nama:'Permit Penjaja Pasar Tani / Pasar Malam', nama_ringkas:'Pasar Tani / Pasar Malam', kategori:'bergerak', approval_type:'manual', ssm_diperlukan:false, tempoh_hari:365, fi_asas:150, fi_proses:30, fi_staff:50, fi_parking:0, cagaran:200, max_staff:2, status:'aktif', sort_order:2, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
    { id:'type-p03', kod:'P03', nama:'Permit Penjaja Bergerak (Van / Lori)', nama_ringkas:'Penjaja Bergerak Van/Lori', kategori:'bergerak', approval_type:'manual', ssm_diperlukan:true, tempoh_hari:365, fi_asas:200, fi_proses:30, fi_staff:50, fi_parking:0, cagaran:300, max_staff:2, status:'aktif', sort_order:3, trigger_makanan:false, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:true, trigger_cuci:false },
    { id:'type-p04', kod:'P04', nama:'Permit Jualan Terus / Promosi', nama_ringkas:'Jualan Terus / Promosi', kategori:'promosi', approval_type:'auto', ssm_diperlukan:true, tempoh_hari:14, fi_asas:50, fi_proses:10, fi_staff:20, fi_parking:0, cagaran:0, max_staff:5, status:'aktif', sort_order:4, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:true, trigger_kenderaan:false, trigger_cuci:false, extra_simpan:['Semua dokumen penjaja (IC / SSM)','Senarai Peniaga dan Aktiviti'] },
    { id:'type-p05', kod:'P05', nama:'Permit Pameran / Ekspo', nama_ringkas:'Pameran / Ekspo', kategori:'promosi', approval_type:'manual', ssm_diperlukan:true, tempoh_hari:30, fi_asas:100, fi_proses:30, fi_staff:20, fi_parking:0, cagaran:0, max_staff:10, status:'aktif', sort_order:5, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:true, trigger_kenderaan:false, trigger_cuci:false, extra_simpan:['Semua dokumen penjaja (IC / SSM)','Senarai Peniaga dan Aktiviti'] },
    { id:'type-p06', kod:'P06', nama:'Permit Bazar Ramadan / Musim Perayaan', nama_ringkas:'Bazar Ramadan / Perayaan', kategori:'promosi', approval_type:'manual', ssm_diperlukan:false, tempoh_hari:30, fi_asas:80, fi_proses:20, fi_staff:30, fi_parking:0, cagaran:100, max_staff:3, status:'aktif', sort_order:6, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
    { id:'type-p07', kod:'P07', nama:'Permit Gerai Tetap (Premis Terbuka)', nama_ringkas:'Gerai Tetap Premis Terbuka', kategori:'statik', approval_type:'manual', ssm_diperlukan:false, tempoh_hari:365, fi_asas:180, fi_proses:30, fi_staff:50, fi_parking:30, cagaran:300, max_staff:2, status:'aktif', sort_order:7, trigger_makanan:false, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
    { id:'type-p08', kod:'P08', nama:'Permit Papan Tanda / Bunting / Banner', nama_ringkas:'Papan Tanda / Bunting', kategori:'papan_tanda', approval_type:'auto', ssm_diperlukan:true, tempoh_hari:30, fi_asas:30, fi_proses:10, fi_staff:0, fi_parking:0, cagaran:0, max_staff:0, status:'aktif', sort_order:8, trigger_makanan:false, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
    { id:'type-p09', kod:'P09', nama:'Permit Penjaja Kelompok (Foodcourt Terbuka)', nama_ringkas:'Penjaja Kelompok', kategori:'bergerak', approval_type:'manual', ssm_diperlukan:false, tempoh_hari:365, fi_asas:100, fi_proses:30, fi_staff:50, fi_parking:20, cagaran:200, max_staff:2, status:'aktif', sort_order:9, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false, extra_simpan:['Senarai Ahli Kelompok (IC + nama)'] },
    { id:'type-p10', kod:'P10', nama:'Permit Penjaja Dalam Bangunan (Indoor)', nama_ringkas:'Penjaja Indoor', kategori:'statik', approval_type:'manual', ssm_diperlukan:true, tempoh_hari:365, fi_asas:250, fi_proses:50, fi_staff:50, fi_parking:0, cagaran:500, max_staff:3, status:'aktif', sort_order:10, trigger_makanan:true, trigger_gunting:true, trigger_bangunan:true, trigger_kenderaan:false, trigger_cuci:false, extra_simpan:['Maklumat Kawalan Serangga / Pest Control'] },
    { id:'type-p11', kod:'P11', nama:'Permit Kedai Gunting Rambut / Barber', nama_ringkas:'Gunting Rambut / Barber', kategori:'statik', approval_type:'manual', ssm_diperlukan:true, tempoh_hari:365, fi_asas:200, fi_proses:50, fi_staff:50, fi_parking:0, cagaran:300, max_staff:3, status:'aktif', sort_order:11, trigger_makanan:false, trigger_gunting:true, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
    { id:'type-p12', kod:'P12', nama:'Permit Gerai Makanan Berhawa Dingin', nama_ringkas:'Gerai Makanan Berhawa Dingin', kategori:'statik', approval_type:'manual', ssm_diperlukan:true, tempoh_hari:365, fi_asas:300, fi_proses:50, fi_staff:50, fi_parking:0, cagaran:500, max_staff:5, status:'aktif', sort_order:12, trigger_makanan:true, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false, extra_simpan:['Maklumat Kawalan Serangga / Pest Control'] },
    { id:'type-p13', kod:'P13', nama:'Permit Cuci Kenderaan Luar Premis', nama_ringkas:'Cuci Kenderaan Luar Premis', kategori:'statik', approval_type:'manual', ssm_diperlukan:true, tempoh_hari:365, fi_asas:150, fi_proses:30, fi_staff:50, fi_parking:0, cagaran:300, max_staff:3, status:'aktif', sort_order:13, trigger_makanan:false, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:true, extra_simpan:['Gambar Perangkap Minyak','Surat Kebenaran Guna Tanah dari Pemilik'] },
    { id:'type-p14', kod:'P14', nama:'Permit Jualan Bunga / Tanaman', nama_ringkas:'Jualan Bunga / Tanaman', kategori:'promosi', approval_type:'manual', ssm_diperlukan:false, tempoh_hari:365, fi_asas:100, fi_proses:30, fi_staff:50, fi_parking:0, cagaran:150, max_staff:2, status:'aktif', sort_order:14, trigger_makanan:false, trigger_gunting:false, trigger_bangunan:false, trigger_kenderaan:false, trigger_cuci:false },
  ],

  _fallbackRules: [],

};

// Export for use in other scripts
if (typeof module !== 'undefined') module.exports = PERMIT_ENGINE;
