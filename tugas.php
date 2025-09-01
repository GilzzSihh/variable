<?php
$namaPelanggan = "Asep";
$judulBuku = "Pemrograman PHP";
$jumlah = 5;
$hargaBuku = 50000;
$member = true; // true jika member, false jika non-member

function hitungTotal($jml, $hargaBuku){
    return $jml * $hargaBuku;
}

function hitungBayar($total, $member){
    if($member){
        $total = $total - ($total * 0.1);
    }
    return $total;
}

$totalAwal = hitungTotal($jumlah, $hargaBuku);
$totalAkhir = hitungBayar($totalAwal, $member);

echo "=====STRUK PEMBAYARAN=====\n";
echo "Nama Pelanggan : $namaPelanggan\n";
echo "Judul Buku     : $judulBuku\n";
echo "Jumlah Buku    : $jumlah\n";
echo "Harga Satuan   : Rp $hargaBuku\n";
echo "Total Awal     : Rp $totalAwal\n";
echo "Status         : ".($member ? "Member (Diskon 10%)" : "Non-Member")."\n";
echo "Total Bayar    : Rp $totalAkhir\n";
?>