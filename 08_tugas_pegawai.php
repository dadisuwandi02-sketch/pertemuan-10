<?php
declare(strict_types=1);
class Pegawai
{
    private string $nip;
    private string $nama;

    public function __construct(string $nip, string $nama)
    {
        $this->nip  = $nip;
        $this->nama = $nama;
    }

    // Final method: tidak boleh di-override oleh subclass
    final public function getNip(): string
    {
        return $this->nip;
    }

    public function setNip(string $nip): void
    {
        $this->nip = $nip;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = $nama;
    }

    public function getJenis(): string
    {
        return 'Umum';
    }

    // Method yang akan di-override
    public function hitungGaji(): int
    {
        return 0;
    }
}

class PegawaiTetap extends Pegawai
{
    private int $gajiPokok;
    private int $tunjangan;

    public function __construct(string $nip, string $nama, int $gajiPokok = 5000000, int $tunjangan = 1000000)
    {
        parent::__construct($nip, $nama);
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    public function getJenis(): string
    {
        return 'Tetap';
    }

    // Overriding: gaji pokok + tunjangan
    public function hitungGaji(): int
    {
        return $this->gajiPokok + $this->tunjangan;
    }
}

class PegawaiKontrak extends Pegawai
{
    private int $upahBulanan;

    public function __construct(string $nip, string $nama, int $upahBulanan = 4000000)
    {
        parent::__construct($nip, $nama);
        $this->upahBulanan = $upahBulanan;
    }

    public function getJenis(): string
    {
        return 'Kontrak';
    }

    // Overriding: upah bulanan tanpa tunjangan
    public function hitungGaji(): int
    {
        return $this->upahBulanan;
    }
}

// Final class: tidak boleh diwarisi
final class LaporanPegawai
{
    private static function rupiah(int $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    /** @param Pegawai[] $daftar */
    public static function tampil(array $daftar): void
    {
        $terakhir = count($daftar) - 1;

        foreach ($daftar as $i => $pegawai) {
            // Polymorphism: hitungGaji() dan getJenis() dipanggil sesuai tipe objek
            echo "NIP : " . htmlspecialchars($pegawai->getNip()) . "<br>";
            echo "Nama : " . htmlspecialchars($pegawai->getNama()) . "<br>";
            echo "Jenis : " . $pegawai->getJenis() . "<br>";
            echo "Gaji : " . self::rupiah($pegawai->hitungGaji()) . "<br>";

            if ($i !== $terakhir) {
                echo "<hr>";
            }
        }
    }
}

// Simpan objek dalam array
$daftarPegawai = [
    new PegawaiTetap('P001', 'Rayen'),
    new PegawaiKontrak('P002', 'Siti'),
    new PegawaiTetap('P003', 'Phoenix'),
];

LaporanPegawai::tampil($daftarPegawai);
