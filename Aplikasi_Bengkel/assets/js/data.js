/* ==========================================================================
   ENTITY & STORAGE LAYER — BENGKEL BOS CIPAYUNG (SMART SERVICE)
   Merepresentasikan Entitas pada Sequence Diagram:
   Admin, Sesi, DB Transaksi Utama, Transaksi, Kendaraan, Barcode, RiwayatServis
   ========================================================================== */

const BOS_STORAGE_KEY = "bos_cipayung_dms_state_v1";
const BOS_SESSION_KEY = "bos_cipayung_admin_session_v1";
const BOS_TRACE_KEY   = "bos_cipayung_sd_trace_v1";

const INITIAL_STATE = {
  lastSync: "16 Nov 2026, 09.42 WIB",
  sourceConnected: true,
  totalVehiclesBase: 248,
  activeBarcodesBase: 236,
  rekapBaseline: {
    totalServis: 126,
    selesai: 98,
    dalamPerawatan: 28,
    kendaraanDilayani: 112
  },
  admins: [
    { username: "admin", password: "123", nama: "Admin Bengkel", role: "Kepala Admin Cabang Cipayung" },
    { username: "adminbos", password: "admin123", nama: "Admin Bengkel", role: "Service Advisor BOS Cipayung" }
  ],
  vehicles: [
    {
      id: "KND-0248",
      noPolisi: "B 2431 TKR",
      model: "Toyota Avanza",
      tahun: "2021",
      odometer: "10.000 km",
      barcode: "BOS-0248",
      barcodeStatus: "Aktif",
      currentService: "Servis berkala",
      serviceStatus: "Dikerjakan",
      updatedAt: "16 Nov 2026, 09.40 WIB"
    },
    {
      id: "KND-0247",
      noPolisi: "B 1890 SJP",
      model: "Honda Brio",
      tahun: "2022",
      odometer: "36.200 km",
      barcode: "BOS-0247",
      barcodeStatus: "Aktif",
      currentService: "Ganti oli mesin",
      serviceStatus: "Selesai",
      updatedAt: "16 Nov 2026, 09.15 WIB"
    },
    {
      id: "KND-0246",
      noPolisi: "B 3152 UYK",
      model: "Suzuki Ertiga",
      tahun: "2020",
      odometer: "51.400 km",
      barcode: "BOS-0246",
      barcodeStatus: "Belum dibuat",
      currentService: "Pemeriksaan rem",
      serviceStatus: "Dikerjakan",
      updatedAt: "16 Nov 2026, 09.30 WIB"
    },
    {
      id: "KND-0245",
      noPolisi: "B 2678 FDK",
      model: "Daihatsu Xenia",
      tahun: "2021",
      odometer: "40.000 km",
      barcode: "BOS-0245",
      barcodeStatus: "Aktif",
      currentService: "Servis berkala",
      serviceStatus: "Selesai",
      updatedAt: "16 Nov 2026, 08.50 WIB"
    },
    {
      id: "KND-0244",
      noPolisi: "B 4276 RFS",
      model: "Honda Mobilio",
      tahun: "2019",
      odometer: "72.800 km",
      barcode: "BOS-0244",
      barcodeStatus: "Aktif",
      currentService: "Servis berkala",
      serviceStatus: "Menunggu",
      updatedAt: "16 Nov 2026, 09.42 WIB"
    },
    {
      id: "KND-0243",
      noPolisi: "B 4421 TJN",
      model: "Mitsubishi Xpander",
      tahun: "2022",
      odometer: "62.100 km",
      barcode: "BOS-0243",
      barcodeStatus: "Aktif",
      currentService: "Ganti kampas rem",
      serviceStatus: "Selesai",
      updatedAt: "12 Nov 2026, 15.10 WIB"
    }
  ],
  transactions: [
    {
      id: "TRX-1611-018",
      noPolisi: "B 4276 RFS",
      kendaraan: "Honda Mobilio · 2019",
      layanan: "Servis berkala",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "72.800 km",
      total: "Rp850.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Menunggu",
      catatanMasalah: "",
      detailPekerjaan: ["Pemeriksaan berkala 70.000 km", "Penggantian oli mesin & filter oli", "Pengecekan sistem pengereman"]
    },
    {
      id: "TRX-1611-017",
      noPolisi: "B 1890 SJP",
      kendaraan: "Honda Brio · 2022",
      layanan: "Ganti oli mesin",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "36.200 km",
      total: "Rp420.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Penggantian oli mesin sintetik 0W-20", "Penggantian filter oli standar"]
    },
    {
      id: "TRX-1611-016",
      noPolisi: "B 3152 UYK",
      kendaraan: "Suzuki Ertiga · 2020",
      layanan: "Pemeriksaan rem",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "51.400 km",
      total: "Rp310.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Dikerjakan",
      catatanMasalah: "",
      detailPekerjaan: ["Pembersihan kampas rem depan & belakang", "Penyetelan rem parkir & minyak rem"]
    },
    {
      id: "TRX-1611-015",
      noPolisi: "B 2431 TKR",
      kendaraan: "Toyota Avanza · 2021",
      layanan: "Servis berkala",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "10.000 km",
      total: "Rp780.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Dikerjakan",
      catatanMasalah: "",
      detailPekerjaan: ["Servis berkala 10.000 km", "Ganti oli mesin & filter oli", "Pemeriksaan rem dan cairan kendaraan"]
    },
    {
      id: "TRX-1611-014",
      noPolisi: "B 1945 KLM",
      kendaraan: "Toyota Yaris · 2020",
      layanan: "Spooring & balancing",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "44.500 km",
      total: "Rp350.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Spooring 4 roda komputerisasi", "Balancing ban depan & belakang"]
    },
    {
      id: "TRX-1611-013",
      noPolisi: "B 2810 PQR",
      kendaraan: "Honda HR-V · 2021",
      layanan: "Tune up mesin",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "38.900 km",
      total: "Rp650.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Pembersihan throttle body & injektor", "Pemeriksaan busi & filter udara"]
    },
    {
      id: "TRX-1611-012",
      noPolisi: "B 1102 WXY",
      kendaraan: "Daihatsu Terios · 2021",
      layanan: "Ganti aki & cek kelistrikan",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "49.100 km",
      total: "Rp980.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Penggantian aki MF NS60", "Pengujian alternator & arus pengisian"]
    },
    {
      id: "TRX-1611-011",
      noPolisi: "B 3098 ZAB",
      kendaraan: "Nissan Livina · 2019",
      layanan: "Servis AC kabin",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "67.300 km",
      total: "Rp490.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Dikerjakan",
      catatanMasalah: "",
      detailPekerjaan: ["Flushing freon R134a", "Penggantian filter kabin AC"]
    },
    {
      id: "TRX-1611-010",
      noPolisi: "B 2714 CDE",
      kendaraan: "Toyota Rush · 2022",
      layanan: "Ganti oli & filter udara",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "25.600 km",
      total: "Rp510.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Ganti oli mesin 5W-30", "Penggantian elemen filter udara"]
    },
    {
      id: "TRX-1611-009",
      noPolisi: "B 1587 FGH",
      kendaraan: "Honda Jazz · 2018",
      layanan: "Pemeriksaan suspensi",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "81.200 km",
      total: "Rp275.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Dikerjakan",
      catatanMasalah: "",
      detailPekerjaan: ["Pengecekan shock absorber & ball joint", "Kencangkan baut kaki-kaki"]
    },
    {
      id: "TRX-1611-008",
      noPolisi: "B 2290 IJK",
      kendaraan: "Suzuki Ignis · 2021",
      layanan: "Servis berkala",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "31.000 km",
      total: "Rp620.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Servis berkala 30.000 km", "Ganti oli mesin & inspeksi rem"]
    },
    {
      id: "TRX-1611-007",
      noPolisi: "B 4019 LMN",
      kendaraan: "Mitsubishi Xpander · 2020",
      layanan: "Ganti minyak rem & kopling",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "58.400 km",
      total: "Rp340.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Bleeding minyak rem DOT 4", "Pengecekan master silinder"]
    },
    // 6 Transaksi Sudah Valid (Sesuai Tab Valid (6) pada Mockup Halaman 3)
    {
      id: "TRX-1611-006",
      noPolisi: "B 2678 FDK",
      kendaraan: "Daihatsu Xenia · 2021",
      layanan: "Servis berkala",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "40.000 km",
      total: "Rp890.000",
      statusValidasi: "Valid",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Servis berkala 40.000 km", "Ganti oli mesin, oli gardan & filter oli"]
    },
    {
      id: "TRX-1611-005",
      noPolisi: "B 2431 TKR",
      kendaraan: "Toyota Avanza · 2021",
      layanan: "Servis berkala",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "10.000 km",
      total: "Rp760.000",
      statusValidasi: "Valid",
      statusPengerjaan: "Dikerjakan",
      catatanMasalah: "",
      detailPekerjaan: ["Servis berkala 10.000 km", "Ganti oli mesin & filter oli", "Pemeriksaan rem dan cairan kendaraan"]
    },
    {
      id: "TRX-1611-004",
      noPolisi: "B 1890 SJP",
      kendaraan: "Honda Brio · 2022",
      layanan: "Ganti oli mesin",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "36.200 km",
      total: "Rp420.000",
      statusValidasi: "Valid",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Ganti oli mesin & filter oli"]
    },
    {
      id: "TRX-1611-003",
      noPolisi: "B 3152 UYK",
      kendaraan: "Suzuki Ertiga · 2020",
      layanan: "Pemeriksaan rem",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "51.400 km",
      total: "Rp310.000",
      statusValidasi: "Valid",
      statusPengerjaan: "Dikerjakan",
      catatanMasalah: "",
      detailPekerjaan: ["Pemeriksaan sistem rem depan & belakang"]
    },
    {
      id: "TRX-1611-002",
      noPolisi: "B 4421 TJN",
      kendaraan: "Mitsubishi Xpander · 2022",
      layanan: "Ganti kampas rem",
      tanggal: "12 Nov 2026",
      tanggalShort: "12 Nov",
      periode: "2026-11",
      odometer: "62.100 km",
      total: "Rp680.000",
      statusValidasi: "Valid",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Penggantian brake pad depan OEM", "Pembersihan kaliper & piringan cakram"]
    },
    {
      id: "TRX-1611-001",
      noPolisi: "B 1765 OPQ",
      kendaraan: "Toyota Innova · 2021",
      layanan: "Servis berkala",
      tanggal: "10 Nov 2026",
      tanggalShort: "10 Nov",
      periode: "2026-11",
      odometer: "55.000 km",
      total: "Rp1.150.000",
      statusValidasi: "Valid",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Servis berkala 55.000 km", "Ganti oli diesel & filter solar"]
    }
  ],
  serviceHistory: [
    {
      id: "SRV-101",
      noPolisi: "B 2431 TKR",
      tanggal: "16 Nov 2026",
      tanggalBadge: "16 NOV 2026",
      periode: "2026-11",
      layanan: "Servis berkala",
      judulCatatan: "Servis berkala 10.000 km",
      odometer: "10.000 km",
      status: "Dikerjakan",
      rincian: [
        "Ganti oli mesin & filter oli",
        "Pemeriksaan rem dan cairan kendaraan"
      ]
    },
    {
      id: "SRV-102",
      noPolisi: "B 1890 SJP",
      tanggal: "16 Nov 2026",
      tanggalBadge: "16 NOV 2026",
      periode: "2026-11",
      layanan: "Ganti oli mesin",
      judulCatatan: "Ganti oli mesin 36.200 km",
      odometer: "36.200 km",
      status: "Selesai",
      rincian: [
        "Ganti oli mesin sintetik & filter oli",
        "Pemeriksaan tekanan angin ban & aki"
      ]
    },
    {
      id: "SRV-103",
      noPolisi: "B 3152 UYK",
      tanggal: "16 Nov 2026",
      tanggalBadge: "16 NOV 2026",
      periode: "2026-11",
      layanan: "Pemeriksaan rem",
      judulCatatan: "Pemeriksaan rem 51.400 km",
      odometer: "51.400 km",
      status: "Dikerjakan",
      rincian: [
        "Inspeksi ketebalan kampas rem depan & belakang",
        "Penyetelan rem tangan"
      ]
    },
    {
      id: "SRV-104",
      noPolisi: "B 2678 FDK",
      tanggal: "16 Nov 2026",
      tanggalBadge: "16 NOV 2026",
      periode: "2026-11",
      layanan: "Servis berkala",
      judulCatatan: "Servis berkala 40.000 km",
      odometer: "40.000 km",
      status: "Selesai",
      rincian: [
        "Servis berkala 40.000 km lengkap",
        "Penggantian oli mesin, filter oli, dan busi"
      ]
    },
    {
      id: "SRV-105",
      noPolisi: "B 4421 TJN",
      tanggal: "12 Nov 2026",
      tanggalBadge: "12 NOV 2026",
      periode: "2026-11",
      layanan: "Ganti kampas rem",
      judulCatatan: "Ganti kampas rem depan 62.100 km",
      odometer: "62.100 km",
      status: "Selesai",
      rincian: [
        "Penggantian kampas rem depan set",
        "Pembersihan piringan cakram"
      ]
    },
    {
      id: "SRV-106",
      noPolisi: "B 2431 TKR",
      tanggal: "20 Agu 2026",
      tanggalBadge: "20 AGU 2026",
      periode: "2026-08",
      layanan: "Pemeriksaan berkala",
      judulCatatan: "Pemeriksaan berkala",
      odometer: "7.500 km",
      status: "Selesai",
      rincian: [
        "Inspeksi multi-point kendaraan",
        "Penambahan cairan washer & pengecekan baterai"
      ]
    },
    {
      id: "SRV-107",
      noPolisi: "B 2431 TKR",
      tanggal: "15 Mei 2026",
      tanggalBadge: "15 MEI 2026",
      periode: "2026-05",
      layanan: "Ganti oli & filter oli",
      judulCatatan: "Ganti oli & filter oli",
      odometer: "5.000 km",
      status: "Selesai",
      rincian: [
        "Penggantian oli mesin perdana 5.000 km",
        "Penggantian filter oli standar"
      ]
    }
  ],
  incomingSourcePool: [
    {
      id: "TRX-1611-019",
      noPolisi: "B 5120 KRT",
      kendaraan: "Toyota Calya · 2022",
      layanan: "Ganti oli mesin",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "29.400 km",
      total: "Rp410.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Ganti oli mesin 5W-30 & filter oli"]
    },
    {
      id: "TRX-1611-020",
      noPolisi: "B 2431 TKR",
      kendaraan: "Toyota Avanza · 2021",
      layanan: "Spooring & balancing",
      tanggal: "16 Nov 2026",
      tanggalShort: "16 Nov",
      periode: "2026-11",
      odometer: "10.050 km",
      total: "Rp325.000",
      statusValidasi: "Menunggu",
      statusPengerjaan: "Selesai",
      catatanMasalah: "",
      detailPekerjaan: ["Spooring 4 roda & balancing"]
    }
  ],
  syncCount: 0
};

const DBStore = {
  load() {
    try {
      const raw = localStorage.getItem(BOS_STORAGE_KEY);
      if (!raw) {
        this.save(INITIAL_STATE);
        return JSON.parse(JSON.stringify(INITIAL_STATE));
      }
      return JSON.parse(raw);
    } catch (e) {
      return JSON.parse(JSON.stringify(INITIAL_STATE));
    }
  },
  save(state) {
    try {
      localStorage.setItem(BOS_STORAGE_KEY, JSON.stringify(state));
    } catch (e) {
      console.warn("Storage unavailable", e);
    }
  },
  reset() {
    this.save(INITIAL_STATE);
    return this.load();
  },
  getSession() {
    try {
      const raw = localStorage.getItem(BOS_SESSION_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  },
  setSession(sessionObj) {
    localStorage.setItem(BOS_SESSION_KEY, JSON.stringify(sessionObj));
  },
  clearSession() {
    localStorage.removeItem(BOS_SESSION_KEY);
  },
  logTrace(sdCode, stepText) {
    try {
      const raw = localStorage.getItem(BOS_TRACE_KEY);
      const list = raw ? JSON.parse(raw) : [];
      const now = new Date();
      const timeStr = now.toTimeString().slice(0, 8);
      list.unshift({ time: timeStr, sd: sdCode, step: stepText });
      localStorage.setItem(BOS_TRACE_KEY, JSON.stringify(list.slice(0, 30)));
    } catch (e) {}
  },
  getTraces() {
    try {
      const raw = localStorage.getItem(BOS_TRACE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      return [];
    }
  },
  clearTraces() {
    localStorage.removeItem(BOS_TRACE_KEY);
  }
};
