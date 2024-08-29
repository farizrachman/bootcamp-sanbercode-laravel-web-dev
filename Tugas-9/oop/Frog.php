<?php
require_once ('Animal.php');

class Frog extends Animal {
    public $jump;

    // public function jump($jump){
    //     $this->jump = $jump;
    // }

    public function jump(){
        return "Hop Hop";
    }

}

