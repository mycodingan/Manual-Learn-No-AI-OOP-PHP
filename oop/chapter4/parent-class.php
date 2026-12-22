<?php

class Programmer {
    public static function makeSystem() {
        echo "Start Coding";
    }
}

class AmateurProgrammer extends Programmer {
    public static function makeSystem() {
        echo "Read Documentation <br/>";
        parent::makeSystem();
        echo "<br/>";
        echo "Understand Code <br/>";
    }
}

echo "Programmer:<br/>";
Programmer::makeSystem();
echo "<br/><br/>";

echo "AmateurProgrammer:<br/>";
AmateurProgrammer::makeSystem();
