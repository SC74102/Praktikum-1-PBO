<?php

require_once('./Jasa.php');
require_once('./virtualAccount.php');
require_once('./qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\virtualAccount;
use Pbo\Marketplace\qris;

$produk = new Jasa();
$produk->setKode('P001')
    ->setNama('Laptop')
    ->setHarga(10000000)
    ->setStok(5);

echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: ". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak(). "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp.". $produk->total();
echo "<br/>";

echo "Metode pembayaran: ". $produk->payment(new virtualAccount());
echo "<br/>";
echo "Metode: ". $produk->payment(new qris());

?>