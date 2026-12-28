<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

var_dump($record->addScore('DCIT 201', 84.5));
var_dump($record->addScore('MATH 223', 72.0));
var_dump($record->addScore('DCIT 201', 90.0)); // duplicate -> false
var_dump($record->addScore('DCIT 201', 105.0)); // > 100 -> false
var_dump($record->addScore('dcit201', 80.0)); // bad format -> false

echo 'Courses: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . $record->getAverage() . "\n";
echo 'DCIT 201 Grade: ' . $record->getGrade('DCIT 201') . "\n";
echo 'MATH 223 Grade: ' . $record->getGrade('MATH 223') . "\n";
echo 'STAT 221 Grade: ' . $record->getGrade('STAT 221') . "\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . "\n";
}

try {
    $scores = $record->scores;
} catch (Throwable $e) {
    echo '$scores access blocked: ' . $e->getMessage() . "\n";
}

try {
    $record->studentId = '87654321';
} catch (Throwable $e) {
    echo '$studentId mutation blocked: ' . $e->getMessage() . "\n";
}
