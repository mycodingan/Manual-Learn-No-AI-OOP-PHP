<?php

class User
{
    var $firstName;
    var $lastName;
    var $userName;

    function fullName(){
        return $this->firstName . '' . $this->lastName;
    }
}
class Customer extends User
{
    var $city;
    var $country;

    function location(){
        return $this->city . ' ,' .$this->country;
    }
}

$c = new Customer;
$c->firstName = 'Customer';
$c->lastName = 'jojo';
$c->city = 'semarang';
$c->country = 'indonesia';

echo $c->fullName() . "<br/>";
echo $c->location() . "<br/>";
