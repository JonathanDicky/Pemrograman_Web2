<?php

class Mahasiswa {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function sapa() {
        return "Halo, " . $this->nama . "!";
    }
}

$mhs = new Mahasiswa("Mahasiswa Teknik Informatika");
echo $mhs->sapa();
?>