<?php


class Student
{
    public static $grades = ['SD' , 'SMP', 'SMK'];
    private static $totalStudent = 0;

    public static function moto(){
        return 'learn OOP';
    }
    public static function count(){
        return self::$totalStudent;
    }
    public static function addStudent(){
        return self::$totalStudent++;
    }
}

echo Student::$grades[2] . "<br/>";
echo Student::moto() . "<br/>";

echo Student::count() . "<br/>";
Student::addStudent();
echo Student::count() . "<br/>";
