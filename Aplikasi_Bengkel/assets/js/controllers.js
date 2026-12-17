/* ==========================================================================
   CONTROLLER LAYER — BENGKEL BOS CIPAYUNG (SMART SERVICE)
   Mengimplementasikan 11 Sequence Diagram Kelompok 6 secara persis:
   - AuthController (SD 1 Login Admin, SD 2 Logout Admin)
   - SyncController (SD 3 Sinkronisasi Transaksi, SD 4 Kelompokkan Servis)
   - ValidasiController (SD 5 Validasi Data Transaksi)
   - BarcodeController (SD 6 Buat Barcode Unik, SD 7 Cetak Stiker, SD 9 & SD 11 Scan)
   - LaporanController (SD 8 Lihat Rekap Riwayat Servis)
   - RiwayatController (SD 10 Lihat Riwayat Servis Kendaraan)
   ========================================================================== */

// SEQUENCE DIAGRAM 1 & 2: AuthController
const AuthController = {
  validasiLogin(username, password) {
    DBStore.logTrace("SD 1", "LoginUI → AuthController: validasiLogin(user, pass)");
    const state = DBStore.load();
    DBStore.logTrace("SD 1", `AuthController → Admin: getAdmin("${username}")`);
    const admin = state.admins.find(
      (a) => a.username.toLowerCase() === String(username || "").trim().toLowerCase()
    );
    DBStore.logTrace("SD 1", "AuthController → AuthController: cekPassword()");

    if (admin && admin.password === String(password || "")) {
      const sesi = {
        username: admin.username,
        nama: admin.nama,
        role: admin.role,
        loginAt: new Date().toLocaleString("id-ID")
      };
      DBStore.setSession(sesi);
      DBStore.logTrace("SD 1", "alt [Login valid] → loginBerhasil() → tampilkanDashboard()");
      return { ok: true, sesi };
    } else {
      DBStore.logTrace("SD 1", "alt [Login tidak valid] → loginGagal() → tampilkanPesanError()");
      return {
        ok: false,
        message: "Username atau kata sandi admin tidak valid. Gunakan akun petugas berwenang (contoh: admin / 123)."
      };
    }
  },

  logout() {
    DBStore.logTrace("SD 2", "DashboardUI → AuthController: logout()");
    DBStore.logTrace("SD 2", "AuthController → Sesi: hapusSesi() → sesiDihapus");
    DBStore.clearSession();
    DBStore.logTrace("SD 2", "AuthController → DashboardUI: logoutBerhasil() → tampilkanHalamanLogin()");
    return { ok: true };
  }
};

// SEQUENCE DIAGRAM 3 & 4: SyncController
const SyncController = {
  mulaiSinkronisasi(simulateFailure = false) {
    DBStore.logTrace("SD 3", "SinkronisasiUI → SyncController: mulaiSinkronisasi()");
    DBStore.logTrace("SD 3", "SyncController → DB Transaksi Utama: requestDataTransaksi()");

    if (simulateFailure) {
      DBStore.logTrace("SD 3", "alt [Data gagal diterima] → sinkronisasiGagal() → tampilkanPesanGagal()");
      return {
        ok: false,
        message: "Gagal terhubung ke Database Transaksi Utama. Periksa jaringan lokal bengkel dan coba sinkronkan kembali."
      };
    }

    const state = DBStore.load();
    const pool = state.incomingSourcePool || [];
    const pulled = [];

    if (pool.length > 0) {
      const nextItem = pool.shift();
      pulled.push(nextItem);
      state.transactions.unshift(nextItem);
    }

    state.syncCount = (state.syncCount || 0) + 1;
    const now = new Date();
    const jam = String(now.getHours()).padStart(2, "0") + "." + String(now.getMinutes()).padStart(2, "0");
    state.lastSync = `16 Nov 2026, ${jam} WIB`;

    DBStore.logTrace("SD 3", "alt [Data diterima] → kelompokkanPerKendaraan() → simpanTransaksi(data)");
    DBStore.save(state);

    // Jalankan SD 4: Kelompokkan Servis Per Kendaraan
    const groupSummary = this.kelompokkanServis(pulled);
    DBStore.logTrace("SD 3", "SyncController → SinkronisasiUI: sinkronisasiBerhasil() → tampilkanNotifikasiBerhasil()");

    return {
      ok: true,
      pulledCount: pulled.length,
      groupSummary,
      lastSync: state.lastSync
    };
  },

  // SEQUENCE DIAGRAM 4: Kelompokkan Servis Per Kendaraan
  kelompokkanServis(newTrxList = []) {
    DBStore.logTrace("SD 4", "SinkronisasiUI → SyncController: kelompokkanServis()");
    DBStore.logTrace("SD 4", "SyncController → Transaksi: getTransaksiBaru()");
    const state = DBStore.load();
    let createdVehicles = 0;
    let updatedVehicles = 0;

    const targetList = newTrxList.length > 0 ? newTrxList : state.transactions.slice(0, 3);

    targetList.forEach((trx) => {
      DBStore.logTrace("SD 4", `SyncController: bacaNomorPolisi() → "${trx.noPolisi}"`);
      DBStore.logTrace("SD 4", `SyncController → Kendaraan: cariKendaraan("${trx.noPolisi}")`);
      let v = state.vehicles.find((item) => item.noPolisi.toUpperCase() === trx.noPolisi.toUpperCase());

      if (v) {
        DBStore.logTrace("SD 4", `alt [Kendaraan terdaftar] → tambahRiwayat(${v.id}, "${trx.layanan}")`);
        v.odometer = trx.odometer;
        v.currentService = trx.layanan;
        v.serviceStatus = trx.statusPengerjaan || "Dikerjakan";
        updatedVehicles++;
      } else {
        const nextNum = 249 + state.vehicles.length;
        const newId = `KND-0${nextNum}`;
        const newBarcode = `BOS-0${nextNum}`;
        DBStore.logTrace("SD 4", `alt [Kendaraan belum terdaftar] → buatKendaraan("${trx.noPolisi}")`);
        const parts = (trx.kendaraan || "Kendaraan Umum · 2021").split("·");
        v = {
          id: newId,
          noPolisi: trx.noPolisi,
          model: (parts[0] || "Kendaraan").trim(),
          tahun: (parts[1] || "2021").trim(),
          odometer: trx.odometer,
          barcode: newBarcode,
          barcodeStatus: "Belum dibuat",
          currentService: trx.layanan,
          serviceStatus: trx.statusPengerjaan || "Menunggu",
          updatedAt: state.lastSync
        };
        state.vehicles.unshift(v);
        state.totalVehiclesBase += 1;
        DBStore.logTrace("SD 4", `SyncController → Kendaraan: tambahRiwayat(${newId}, "${trx.layanan}")`);
        createdVehicles++;
      }
    });

    DBStore.save(state);
    DBStore.logTrace("SD 4", "SyncController → SinkronisasiUI: selesaiPengelompokan()");
    return { createdVehicles, updatedVehicles };
  }
};

// SEQUENCE DIAGRAM 5: ValidasiController
const ValidasiController = {
  getTransaksi() {
    DBStore.logTrace("SD 5", "ValidasiUI → ValidasiController: getTransaksi() → getDataTransaksi()");
    const state = DBStore.load();
    return state.transactions;
  },

  validasiData(trxId, isValid, issueNote = "") {
    DBStore.logTrace("SD 5", `ValidasiUI → ValidasiController: validasiData("${trxId}")`);
    DBStore.logTrace("SD 5", "ValidasiController: cekKelengkapanKesesuaian()");
    const state = DBStore.load();
    const trx = state.transactions.find((t) => t.id === trxId);
    if (!trx) return { ok: false, message: "Transaksi tidak ditemukan." };

    if (isValid) {
      trx.statusValidasi = "Valid";
      trx.catatanMasalah = "";
      DBStore.logTrace("SD 5", `alt [Data valid] → updateStatus(valid) → statusTersimpan → hasilValid()`);

      // Publikasikan ke RiwayatServis pelanggan & rekap
      const existsInHistory = state.serviceHistory.some((h) => h.trxId === trx.id);
      if (!existsInHistory) {
        state.serviceHistory.unshift({
          id: "SRV-" + Date.now().toString().slice(-4),
          trxId: trx.id,
          noPolisi: trx.noPolisi,
          tanggal: trx.tanggal,
          tanggalBadge: trx.tanggal.toUpperCase(),
          periode: trx.periode || "2026-11",
          layanan: trx.layanan,
          judulCatatan: `${trx.layanan} (${trx.odometer})`,
          odometer: trx.odometer,
          status: trx.statusPengerjaan || "Selesai",
          rincian: trx.detailPekerjaan || [trx.layanan]
        });
        state.rekapBaseline.totalServis += 1;
        if ((trx.statusPengerjaan || "Selesai") === "Selesai") {
          state.rekapBaseline.selesai += 1;
        } else {
          state.rekapBaseline.dalamPerawatan += 1;
        }
      }

      // Update kendaraan terkait
      const veh = state.vehicles.find((v) => v.noPolisi === trx.noPolisi);
      if (veh) {
        veh.odometer = trx.odometer;
        veh.currentService = trx.layanan;
        veh.serviceStatus = trx.statusPengerjaan || "Dikerjakan";
        veh.updatedAt = state.lastSync;
      }

      DBStore.save(state);
      return {
        ok: true,
        status: "Valid",
        message: `Transaksi ${trx.id} (${trx.noPolisi}) dinyatakan VALID dan langsung tampil di riwayat pelanggan.`
      };
    } else {
      const reason = issueNote.trim() || "Ketidaksesuaian nomor polisi / rincian layanan dengan SPK";
      trx.statusValidasi = "Tidak valid";
      trx.catatanMasalah = reason;
      DBStore.logTrace("SD 5", `alt [Data tidak valid] → updateStatus(tidakValid) → daftarMasalah() → tampilkanDataBermasalah()`);
      DBStore.save(state);
      return {
        ok: true,
        status: "Tidak valid",
        message: `Transaksi ${trx.id} (${trx.noPolisi}) ditandai TIDAK VALID: ${reason}.`
      };
    }
  }
};

// SEQUENCE DIAGRAM 6, 7, 9, 11: BarcodeController
const BarcodeController = {
  // SD 6: Buat Barcode Unik Per Kendaraan
  cekDanBuatBarcode(idKendaraan) {
    DBStore.logTrace("SD 6", `BarcodeUI → BarcodeController: cekBarcode("${idKendaraan}")`);
    const state = DBStore.load();
    const veh = state.vehicles.find((v) => v.id === idKendaraan || v.noPolisi === idKendaraan);
    if (!veh) return { ok: false, message: "Kendaraan tidak ditemukan." };

    if (veh.barcodeStatus === "Aktif" && veh.barcode) {
      DBStore.logTrace("SD 6", `alt [Barcode sudah ada] → barcodeLama("${veh.barcode}") → tampilkanBarcode()`);
      return {
        ok: true,
        isNew: false,
        vehicle: veh,
        message: `Kendaraan ${veh.noPolisi} sudah memiliki barcode aktif (${veh.barcode}). Sistem menggunakan kembali identitas yang ada.`
      };
    } else {
      DBStore.logTrace("SD 6", "alt [Barcode belum ada] → generateKodeUnik()");
      if (!veh.barcode) {
        veh.barcode = "BOS-" + String(Math.floor(1000 + Math.random() * 9000));
      }
      veh.barcodeStatus = "Aktif";
      state.activeBarcodesBase = Math.min(state.totalVehiclesBase, state.activeBarcodesBase + 1);
      DBStore.logTrace("SD 6", `BarcodeController → Barcode: simpanBarcode("${veh.barcode}") → barcodeTersimpan → barcodeBaru()`);
      DBStore.save(state);
      return {
        ok: true,
        isNew: true,
        vehicle: veh,
        message: `Barcode unik ${veh.barcode} berhasil dibuat untuk kendaraan ${veh.noPolisi}.`
      };
    }
  },

  // SD 7: Cetak Stiker Barcode
  cetakStiker(vehicleId, labelSize = "60 × 60 mm", qty = 1, simulatePrinterError = false) {
    DBStore.logTrace("SD 7", `CetakUI → BarcodeController: getBarcode("${vehicleId}") → getDataBarcode()`);
    const state = DBStore.load();
    const veh = state.vehicles.find((v) => v.id === vehicleId || v.noPolisi === vehicleId);
    if (!veh) return { ok: false, message: "Data kendaraan tidak ditemukan." };

    DBStore.logTrace("SD 7", `BarcodeController: susunLayoutStiker("${labelSize}", qty=${qty})`);
    DBStore.logTrace("SD 7", `CetakUI → BarcodeController: cetakStiker() → kirimKePrinter(layout)`);

    if (simulatePrinterError) {
      DBStore.logTrace("SD 7", "alt [Cetak gagal] → cetakGagal() → tampilkanPesanGagal()");
      return {
        ok: false,
        message: "Gagal mengirim stiker ke printer label. Periksa koneksi printer thermal."
      };
    }

    DBStore.logTrace("SD 7", "alt [Cetak berhasil] → cetakBerhasil() → tampilkanNotifikasiBerhasil()");
    return {
      ok: true,
      vehicle: veh,
      labelSize,
      qty,
      message: `Layout stiker ${veh.noPolisi} (${veh.barcode}) ukuran ${labelSize} sebanyak ${qty} lembar siap dicetak.`
    };
  },

  // SD 9 & SD 11: Validasi Barcode Saat Pelanggan Memindai
  validasiBarcode(rawCode) {
    const clean = String(rawCode || "").trim().toUpperCase();
    DBStore.logTrace("SD 9 / SD 11", `ScannerUI → BarcodeController: validasiBarcode("${clean}")`);
    if (!clean) {
      DBStore.logTrace("SD 11", "barcodeTidakDitemukan → barcodeTidakValid() → tampilkanPesanTidakValid()");
      return { valid: false, code: "(Kosong)" };
    }

    const state = DBStore.load();
    // Cocokkan berdasarkan kode barcode (mis. BOS-0248) atau nomor polisi (mis. B 2431 TKR / B2431TKR)
    const normalizedInput = clean.replace(/\s+/g, "");
    const veh = state.vehicles.find((v) => {
      const codeMatch = v.barcode && v.barcode.toUpperCase() === clean && v.barcodeStatus === "Aktif";
      const plateMatch = v.noPolisi.replace(/\s+/g, "").toUpperCase() === normalizedInput && v.barcodeStatus === "Aktif";
      return codeMatch || plateMatch;
    });

    if (veh) {
      DBStore.logTrace("SD 9", `alt [Barcode valid] → barcodeValid() → arahkanKeRiwayat("${veh.id}")`);
      return { valid: true, vehicle: veh };
    } else {
      DBStore.logTrace("SD 9 / SD 11", `alt [Barcode tidak valid] → barcodeTidakValid() → tampilkanPesanTidakValid()`);
      return { valid: false, code: clean };
    }
  }
};

// SEQUENCE DIAGRAM 8: LaporanController
const LaporanController = {
  getRekap(filter = { periode: "2026-11", kendaraan: "ALL", status: "ALL" }) {
    DBStore.logTrace(
      "SD 8",
      `RekapUI → LaporanController: getRekap(periode="${filter.periode}", kendaraan="${filter.kendaraan}", status="${filter.status}")`
    );
    DBStore.logTrace("SD 8", "LaporanController → RiwayatServis: queryRiwayat(filter)");
    const state = DBStore.load();

    let rows = state.serviceHistory.slice();

    if (filter.periode && filter.periode !== "ALL") {
      rows = rows.filter((r) => r.periode === filter.periode);
    }
    if (filter.kendaraan && filter.kendaraan !== "ALL") {
      rows = rows.filter((r) => r.noPolisi === filter.kendaraan);
    }
    if (filter.status && filter.status !== "ALL") {
      rows = rows.filter((r) => r.status === filter.status);
    }

    if (rows.length === 0) {
      DBStore.logTrace("SD 8", "alt [Data tidak ditemukan] → dataKosong() → tampilkanDataTidakAda()");
    } else {
      DBStore.logTrace("SD 8", `alt [Data ditemukan] → tampilkanRekap(${rows.length} baris) → tampilkanRekapServis()`);
    }

    return {
      rows,
      baseline: state.rekapBaseline
    };
  }
};

// SEQUENCE DIAGRAM 10: RiwayatController
const RiwayatController = {
  getRiwayat(idOrPlate) {
    DBStore.logTrace("SD 10", `RiwayatUI → RiwayatController: getRiwayat("${idOrPlate}")`);
    DBStore.logTrace("SD 10", `RiwayatController → RiwayatServis: queryRiwayat("${idOrPlate}")`);
    const state = DBStore.load();
    const key = String(idOrPlate || "B 2431 TKR").trim().toUpperCase();

    const vehicle =
      state.vehicles.find(
        (v) =>
          v.id.toUpperCase() === key ||
          v.noPolisi.toUpperCase() === key ||
          (v.barcode && v.barcode.toUpperCase() === key)
      ) || state.vehicles[0];

    const history = state.serviceHistory.filter(
      (h) => h.noPolisi.toUpperCase() === vehicle.noPolisi.toUpperCase()
    );

    DBStore.logTrace("SD 10", `RiwayatController → RiwayatUI: daftarRiwayat(${history.length} item) → tampilkanDaftarRiwayat()`);
    return {
      vehicle,
      history
    };
  }
};
