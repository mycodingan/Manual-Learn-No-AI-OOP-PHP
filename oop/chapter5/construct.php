<?php

class Student
{
    public static $instanceCount = 0 ;
    public function __construct()
    {
        self::$instanceCount++;
    }
}
class Elementary extends Student
{
    public $total = 3;
}

class Junior extends Student
{
    public $total = 2;
}
class Senior extends Student
{
    public $total = 4;
}

$elementary =  new Elementary;
echo "elementary : {$elementary->total} <br/>";

$junior = new Junior;
echo  "junior : {$junior->total} <br/>";

$senior = new Senior;
echo "senior : {$senior->total} <br/>";

echo "instance count : " . Student::$instanceCount;
