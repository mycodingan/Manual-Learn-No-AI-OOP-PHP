<?php

class Student {
    var $firstName;
    var $lastName;
    var $name;
    var $country = 'none';

    function sayHello(){
        return "hello world";
    }
    function fullName(){
        return $this->firstName . ' ' . $this->lastName;
    }
}

$student1 = new Student;

$student1->firstName = 'jojo';
$student1->lastName ='ganteng';

echo $student1->firstName ."<br/>";
echo $student1->lastName ."<br/>";

echo $student1->sayHello() ."<br/>";
echo $student1->fullName() ."<br/>";

$class_metods = get_class_methods('Student');
echo "method milik student : ";
echo "<pre>";
print_r($class_metods);
echo "</pre>";


if (method_exists('Student',  'sayHello')){
    echo "method sayHello tersedia  ";
}else{
    echo "method tidak tersedia";
}
