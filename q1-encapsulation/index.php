<?php
declare(strict_types=1);

// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 1: Encapsulation // CHANGED: added file header comment

require_once 'StudentRecord.php';
$stud1 = new StudentRecord("22493150","Ricky Bruce Amissah");

echo "Add DCIT 201 (87): " . ($stud1->addScore("DCIT 201", 87) ? "Added" : "Rejected") . "\n";
echo "Add DCIT 211 (85): " . ($stud1->addScore("DCIT 211", 85) ? "Added" : "Rejected") . "\n";
echo "Add DCIT 203 (89): " . ($stud1->addScore("DCIT 203", 89) ? "Added" : "Rejected") . "\n";
echo "Add MATH 223 (98): " . ($stud1->addScore("MATH 223", 98) ? "Added" : "Rejected") . "\n";

echo "Add CBAS 201 (201): " . ($stud1->addScore("CBAS 201", 201) ? "Added" : "Rejected") . "\n";
echo "Add DCIT 201 (79): " . ($stud1->addScore("DCIT 201", 79) ? "Added" : "Rejected") . "\n";
echo "Add 124 programing (87): " . ($stud1->addScore("124 programing", 87) ? "Added" : "Rejected") . "\n";

echo "Course count: " . $stud1->getCourseCount() . "\n";
echo "The average score for " . $stud1->getName() . ": " . $stud1->getAverage() . "\n";
echo "DCIT 201 grade: " . $stud1->getGrade("DCIT 201") . "\n";
echo "MATH 223 grade: " . $stud1->getGrade("MATH 223") . "\n";
echo "STAT 111 grade (missing): " . $stud1->getGrade("STAT 111") . "\n";

try {
    $stud2 = new StudentRecord("22678712", " ");
} catch (InvalidArgumentException $e) {
    echo "Empty name error: " . $e->getMessage() . "\n";
}

try {
    echo $stud1->scores;
} catch (Error $e) {
    echo "Private scores error: " . $e->getMessage() . "\n";
}
try {
    $stud1->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly ID error: " . $e->getMessage() . "\n";

}

