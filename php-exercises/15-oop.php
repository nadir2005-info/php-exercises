<?php
class Produit {
    private $nom;
    private $prix;
    private $tauxTVA;
    public function __construct($nom, $prix, $tauxTVA) {
        $this->nom = $nom;
        $this->prix = $prix;
        $this->tauxTVA = $tauxTVA;
    }
    public function getPrixTTC() {
        return $this->prix * (1 + $this->tauxTVA / 100);
    }
}
$p = new Produit("حاسوب", 1000, 19);
echo "السعر مع TVA: " . $p->getPrixTTC();
?>