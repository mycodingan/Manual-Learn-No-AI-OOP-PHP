$ php -S localhost:8000 -t {{path}}


Catatan OOP (Object-Oriented Programming) — PHP


1. Konsep Dasar

• OOP (Object-Oriented Programming) adalah paradigma pemrograman yang menyusun kode dalam bentuk class dan object.
• Object adalah bentuk nyata dari suatu konsep yang memiliki data (ciri-ciri) dan perilaku.
	• Gaun berwarna putih. 
	• Meja memiliki tinggi 1 meter dan lebar 2 meter.
	• Rumah memiliki 3 kamar tidur dan 1 kamar mandi.
	• Siswa: nama, kelas.
	• Buku: judul, pengarang, tahun, jumlah halaman.
• Reusable Code adalah method atau function yang bisa dipakai berulang kali tanpa menulis ulang kode yang sama.
• Instance adalah objek nyata yang dibuat dari sebuah class, dan dari satu class kamu bisa membuat lebih dari satu variabel instance.

2. Tips Pembuatan Class

• Awali nama class dengan huruf kapital (PascalCase / UpperCamelCase, misalnya Person atau StudentProfile).
• Gunakan bentuk kata tunggal (misalnya Book, bukan Books).
• Definisikan setiap class di dalam file masing-masing agar struktur proyek rapi.

3. Property & Method

• Property adalah variabel di dalam class yang menyimpan nilai.
php
<?php

class Person
{
    public $first_name;
    public $last_name;
    public $student = false;
    public $country = 'none';
}
Gunakan kode dengan hati-hati.
(Catatan: di kode lama sering ditulis dengan var, sedangkan di PHP modern lebih umum memakai visibility seperti public, protected, atau private.)
• Method adalah fungsi yang bekerja di dalam class atau object.

4. Inheritance (Pewarisan)

• Parent class adalah class utama (induk) yang sifatnya bisa diwariskan ke class turunan.
• Inheritance memanfaatkan kembali property atau method yang sudah ada di parent class.
• Manfaat inheritance:
	• Merapikan kode.
	• Mencegah pengulangan kode.
	• Menyederhanakan pemeliharaan (maintenance).
	• Menghindari ketidakkonsistenan.

5. Getter & Setter

• Getter adalah method untuk mengambil atau membaca nilai atribut private di dalam objek.
• Setter adalah method untuk mengisi atau mengubah nilai atribut tersebut secara terkontrol.

6. Constant, self::, dan static::

• Constant adalah nilai tetap di dalam class yang tidak bisa diubah setelah didefinisikan.
• self:: dipakai sebagai default saat kamu ingin nilai atau perilaku terkunci di class tempat kode itu ditulis.
• static:: dipakai hanya saat kamu sengaja merancang class induk agar nilai atau perilakunya bisa dikustomisasi oleh class turunan.

7. Magic Method
 yang paling sering dipakai di PHP (seperti __construct, __get, __set, __toString)Mengubah catatan ini menjadi file Markdown (.md) siap simpan
