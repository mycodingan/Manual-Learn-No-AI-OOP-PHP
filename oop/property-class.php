<?php

class Student {
    var $name;
    var $country = 'none';
}

$student1 = new Student;
$student2 = new Student;

$student1->name = 'jojo';
$student2->name ='gokil';

echo $student1->name ."<br/>";
echo $student2->name ."<br/>";

$class_vars = get_class_vars('Student');
echo "property milik student : ";
echo "<pre>";
print_r($class_vars);
echo "</pre>";


if (property_exists('Student',  'name')){
    echo "property name tersedia  ";
}else{
    echo "property tidak tersedia";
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
