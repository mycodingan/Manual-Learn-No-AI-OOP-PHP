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

class PartTimeStudent extends Student{

}
echo PartTimeStudent::$grades[1] . "<br/>";
echo PartTimeStudent::moto() . "<br/>";

PartTimeStudent::$grades[] = 'alumi';
echo implode(',', Student::$grades);

echo Student::count() . "<br/>";
echo PartTimeStudent::count() . "<br/>";
