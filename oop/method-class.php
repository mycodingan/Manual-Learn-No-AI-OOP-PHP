<?php

class Student {
    var $name;
    var $country = 'none';

    function sayHello(){
        return "hello world";
    }
}

$student1 = new Student;
$student2 = new Student;

$student1->name = 'jojo';
$student2->name ='gokil';

echo $student1->name ."<br/>";
echo $student2->name ."<br/>";

echo $student1->sayHello() ."<br/>";
echo $student2->sayHello() ."<br/>";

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


// jojo
// gokil
// property milik student :
// Array
// (
//     [name] =>
//     [country] => none
// )
// property name tersedia
