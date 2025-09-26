<?php
require_once "Form.php";

$form = new Form("process.php", "POST");

echo $form->open();
echo $form->inputText("nama_produk", "Nama Produk");
echo $form->inputPassword("password", "Password");
echo $form->inputRadio("kategori", ["elektronik"=>"Elektronik", "fashion"=>"Fashion"]);
echo $form->inputCheckbox("fitur", ["garansi"=>"Garansi", "diskon"=>"Diskon", "asli"=>"Original"]);
echo $form->select("status", ["aktif"=>"Aktif", "nonaktif"=>"Nonaktif"]);
echo $form->textarea("deskripsi", "Deskripsi Produk");
echo $form->submit("Simpan");
echo $form->close();
