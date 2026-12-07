<?php
/** Helper tampilan yang dipakai banyak halaman (DRY). */

function formatTanggal(?string $tanggal): string
{
    if (empty($tanggal)) {
        return '-';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

function formatRupiah(float $angka): string
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

function formatKm(?int $km): string
{
    return number_format((int) $km, 0, ',', '.') . ' km';
}

/**
 * Baris paginasi: "1-3 dari 12 | Page 1 | << First < Prev Next > Last >>"
 * @param array $param parameter query lain yang dipertahankan (tab, q, dst.)
 */
function paginasi(int $total, int $halaman, int $perHalaman, array $param = []): string
{
    $jumlahHalaman = max(1, (int) ceil($total / $perHalaman));
    $dari   = $total === 0 ? 0 : ($halaman - 1) * $perHalaman + 1;
    $sampai = min($total, $halaman * $perHalaman);

    $link = function (string $label, int $tujuan) use ($param, $halaman, $jumlahHalaman): string {
        if ($tujuan < 1 || $tujuan > $jumlahHalaman || $tujuan === $halaman) {
            return '<span class="mati">' . $label . '</span>';
        }
        $query = http_build_query($param + ['hal' => $tujuan]);
        return '<a href="?' . e($query) . '">' . $label . '</a>';
    };

    return '<div class="paginasi">' . $dari . '&ndash;' . $sampai . ' dari ' . $total
         . ' &nbsp;|&nbsp; Page ' . $halaman . ' &nbsp; '
         . $link('&lt;&lt; First', 1) . ' ' . $link('&lt; Prev', $halaman - 1) . ' '
         . $link('Next &gt;', $halaman + 1) . ' ' . $link('Last &gt;&gt;', $jumlahHalaman) . '</div>';
}
