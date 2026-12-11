<!-- own code -->

<?php
class Animal {
    public function eat() {
        echo "Animal is eating<br>";
    }
}

class Dog extends Animal {
    public function bark() {
        echo "Dog is barking<br>";
    }
}

class Puppy extends Dog {
    public function weep() {
        echo "Puppy is weeping<br>";
    }
}

$obj = new Puppy();

$obj->eat();
$obj->bark();
$obj->weep();
?>