<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('22444378', '  Ama Mensah  ');
echo 'Record for ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('Add DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('Add MATH 101, 77.5', $record->addScore('MATH 101', 77.5));
show('Add UGBS 104, 62', $record->addScore('UGBS 104', 62));
show('Add STAT 111, 101', $record->addScore('STAT 111', 101));
show('Add STAT 111, -1', $record->addScore('STAT 111', -1));
show('Add DCIT 201 again', $record->addScore('DCIT 201', 90));
show('Add dcit201', $record->addScore('dcit201', 70));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'MATH 101', 'UGBS 104', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Cannot access $scores: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Cannot change $studentId: ' . $e->getMessage() . PHP_EOL;
}
