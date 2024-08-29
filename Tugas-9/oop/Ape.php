<?php
require_once ('Animal.php');

class Ape extends Animal {
    public $yell;
    public $legs = 2;

    public function yell() {
        // $this->yell;
        return "Auooo";
    }
}
