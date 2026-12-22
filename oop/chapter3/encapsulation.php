<?php

class User
{
    public $firstName;
    public $lastName;
    public $userName;

    protected $reqID = 1001;
    private $level = 'User';
    public function fullName(){
        return $this->firstName . ' ' . $this->lastName;
    }

    protected function sayProtect(){
        return "hello protect";
    }
    private function sayPrivate(){
        return "hello private";
    }
}
class Customer extends User
{
    public function sayParent()
    {
        return $this->sayProtect();
    }
}

$u = new User;
$u->firstName = 'User';
$u->lastName = 'class';

// Fatal error: cannot access protected/private members outside User
// echo $u->reqID . "<br/>";
// echo $u->level . "<br/>";

echo $u->fullName() . "<br/>";
// echo $u->sayProtect() . "<br/>";
// echo $u->sayPrivate() . "<br/>";

$c = new Customer;
$c->firstName = 'Customer';
$c->lastName = 'jojo';

echo $c->fullName() . "<br/>";
