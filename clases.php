<?php
declare(strict_types=1);

class SuperHero {
    public function __construct(
        private string $name, 
        readonly public string $powers, 
        readonly public string $planet)
    {}

    public function attack() {
        return "$this->name ataca con sus poderes";
    }

    public function description() {
        return "$this->name es un superheroe de viene de $this->planet y tiene los siguientes poderes: $this->powers";
    }
}

$hero = new SuperHero("Batman", "Tecnologia", "Gotham");

?>