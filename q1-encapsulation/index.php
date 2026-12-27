<?php
// Name: Charles Kofi Akuffo | Student ID: 22460763| Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(bool $result): string
{
    return $result ? "added" : "rejected";
}

$record = new StudentRecord("12345678", "  Ama Mensah  ");
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";
echo "DCIT 201, 85: " . show($record->addScore("DCIT 201", 85)) . "\n";
echo "MATH 101, 72.5: " . show($record->addScore("MATH 101", 72.5)) . "\n";
echo "UGRC 150, 64: " . show($record->addScore("UGRC 150", 64)) . "\n";
echo "STAT 111, 105: " . show($record->addScore("STAT 111", 105)) . "\n";
echo "DCIT 201 again: " . show($record->addScore("DCIT 201", 90)) . "\n";
echo "dcit201: " . show($record->addScore("dcit201", 50)) . "\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";
foreach (["DCIT 201", "MATH 101", "UGRC 150", "PHYS 100"] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
