<?php

class Student
{
    public static $instanceCount = 0 ;

    public $total;
    public $target;

    public function __construct($total ,$target)
    {
        self::$instanceCount++;
        $this->total = $total;
        $this->target = $target;
    }
    public function __destruct()
    {
        // echo "good bye";
        self::$instanceCount--;
    }
}
class Elementary extends Student
{
    public $total = 3;
    public $target = 4;
}

class Junior extends Student
{
    public $total = 2;
    public $target = 1;
}
class Senior extends Student
{
    public $total = 4;
    public $target = 3;
}

$elementary =  new Elementary(2 ,1);
echo "elementary : {$elementary->total} <br/>";
echo "elementary : {$elementary->target} <br/>";

$junior = new Junior(4 ,2);
echo  "junior : {$junior->total} <br/>";
echo  "junior : {$junior->target} <br/> ";

unset($elementary);

$senior = new Senior(5 ,3);
echo "senior : {$senior->total} <br/>";
echo "senior : {$senior->target} <br/>";

echo "instance count : " . Student::$instanceCount;
