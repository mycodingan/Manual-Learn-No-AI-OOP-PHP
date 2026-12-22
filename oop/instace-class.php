<?php

class Student {

}

$student = new Student;
$student2 = new Student;

$classes = get_declared_classes();
echo "Classes : " . implode(', ', $classes) . "<br/>";

$classnames = ['product', 'Student', 'student'];

foreach ($classnames as $clasname) {
    if (class_exists($clasname)) {
        echo "{$clasname} class ada. <br/>";
    } else {
        echo "{$clasname} class tidak ada. <br/>";
    }
}
