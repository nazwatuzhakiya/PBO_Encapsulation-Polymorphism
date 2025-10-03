<?php
class Tabungan {
    protected $nama;
    private $saldo;

    public function __construct($nama, $saldoAwal) {
        $this->nama = $nama;
        $this->saldo = $saldoAwal;
    }

    public function lihatSaldo() {
        return $this->saldo;
    }

    public function setor($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            echo "✅ Setor berhasil. Saldo sekarang: Rp {$this->saldo}\n";
        } else {
            echo "❌ Jumlah setor harus lebih dari 0.\n";
        }
    }

    public function tarik($jumlah) {
        if ($jumlah > $this->saldo) {
            echo "❌ Saldo tidak cukup untuk tarik tunai.\n";
        } elseif ($jumlah > 0) {
            $this->saldo -= $jumlah;
            echo "✅ Tarik tunai berhasil. Saldo sekarang: Rp {$this->saldo}\n";
        } else {
            echo "❌ Jumlah tarik harus lebih dari 0.\n";
        }
    }

    public function getNama() {
        return $this->nama;
    }
}

class Siswa1 extends Tabungan {}
class Siswa2 extends Tabungan {}
class Siswa3 extends Tabungan {}
$siswa = [
    new Siswa1("Siswa 1", 100000),
    new Siswa2("Siswa 2", 150000),
    new Siswa3("Siswa 3", 200000),
];

$file = fopen("riwayat_tabungan.txt", "a");

echo "=== Saldo Awal Tabungan Sekolah ===\n";
foreach ($siswa as $s) {
    echo "{$s->getNama()} : Rp {$s->lihatSaldo()}\n";
}
echo "====================================\n\n";

while (true) {
    echo "Pilih siswa (1-3) atau 0 untuk keluar: ";
    $pilih = trim(fgets(STDIN));

    if ($pilih == 0) {
        echo "👋 Program selesai.\n";
        break;
    }

    if ($pilih < 1 || $pilih > 3) {
        echo "❌ Pilihan tidak valid.\n";
        continue;
    }

    $selected = $siswa[$pilih - 1];
    echo "\n📌 Anda mengelola tabungan milik {$selected->getNama()}.\n";
    echo "Saldo saat ini: Rp {$selected->lihatSaldo()}\n";

    echo "Pilih aksi (1. Setor | 2. Tarik): ";
    $aksi = trim(fgets(STDIN));

    if ($aksi == 1) {
        echo "Masukkan jumlah setor: ";
        $jumlah = (int)trim(fgets(STDIN));
        $selected->setor($jumlah);
        fwrite($file, "{$selected->getNama()} setor: Rp {$jumlah}\n");
    } elseif ($aksi == 2) {
        echo "Masukkan jumlah tarik: ";
        $jumlah = (int)trim(fgets(STDIN));
        $selected->tarik($jumlah);
        fwrite($file, "{$selected->getNama()} tarik: Rp {$jumlah}\n");
    } else {
        echo "❌ Aksi tidak valid.\n";
    }

    echo "\n";
}

fclose($file);
?>
