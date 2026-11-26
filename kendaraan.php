<?php
class Kendaraan {
    protected $platNomor;
    private $pemilik;

    public function __construct($platNomor, $pemilik) {
        $this->platNomor = $platNomor;
        $this->pemilik = $pemilik;
    }

    public function getPemilik() {
        return $this->pemilik;
    }

    public function setPemilik($pemilikBaru) {
        $this->pemilik = $pemilikBaru;
    }

    public function getPlatNomor() {
        return $this->platNomor;
    }

    public function displayInfo() {
        return "Plat Nomor: " . $this->platNomor . " | Pemilik: " . $this->pemilik;
    }
}

class Mobil extends Kendaraan {
    private $jumlahPintu;

    public function __construct($platNomor, $pemilik, $jumlahPintu) {
        parent::__construct($platNomor, $pemilik);
        $this->jumlahPintu = $jumlahPintu;
    }

    public function displayInfo() {
        return "[MOBIL] " . parent::displayInfo() . " | Jumlah Pintu: " . $this->jumlahPintu;
    }
}

class Motor extends Kendaraan {
    private $tipeMotor;

    public function __construct($platNomor, $pemilik, $tipeMotor) {
        parent::__construct($platNomor, $pemilik);
        $this->tipeMotor = $tipeMotor;
    }

    public function displayInfo() {
        return "[MOTOR] " . parent::displayInfo() . " | Tipe Motor: " . $this->tipeMotor;
    }
}
?>
