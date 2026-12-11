<!-- own code -->

<?php
class Student
{
    public $name;
    public $age;

    function __construct($name = "unknown", $age = 0)
    {
        $this->name = $name;
        $this->age = $age;

        echo "Student Object Created<br>";
        echo "Name: $this->name<br>";
        echo "Age: $this->age<br><br>";
    }

    function __destruct()
    {
        echo "$this->name Object Deleted<br>";
    }
}

$stu1 = new Student();
$stu3 = new Student("Bindu",19);
$stu2 = new Student("Rahul", 20);

?>
