<?php
/*
 * Student ID:   2340115
 * Student Name: Ibrahim Alssaggaff
 * CPIT-405 Lab 10 - Task 2: Translate the class diagram to code
 *
 *   Person                    Professor  (extends Person)
 *   - name: String            - salary: Float
 *   + speak()                 + Teach()
 *   + getName(): String
 */

class Person
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function speak(): void
    {
        echo "<p>Hello, my name is {$this->name}.</p>";
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class Professor extends Person
{
    private float $salary;

    public function __construct(string $name, float $salary)
    {
        parent::__construct($name);   // set the inherited private name
        $this->salary = $salary;
    }

    public function Teach(): void
    {
        // name is private in Person, so we use the public getter
        echo "<p>Professor {$this->getName()} is teaching CPIT-405.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 2 - Classes</title>
</head>
<body>
    <h1>Task 2: Person and Professor</h1>

    <h2>Person</h2>
    <?php
    $person = new Person("Ahmed");
    $person->speak();
    echo "<p>getName(): " . $person->getName() . "</p>";
    ?>

    <h2>Professor (inherits from Person)</h2>
    <?php
    $professor = new Professor("Khalid", 15000.50);
    $professor->speak();      // inherited from Person
    $professor->Teach();      // defined in Professor
    echo "<p>getName(): " . $professor->getName() . "</p>";
    echo "<p>Is a Person? " . ($professor instanceof Person ? "Yes" : "No") . "</p>";
    ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
