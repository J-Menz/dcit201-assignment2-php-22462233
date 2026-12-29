<?php
declare(strict_types=1);
// Name: Joseph Adu Mensah | Student ID: 22462233 | Question 1

require 'StudentRecord.php';

function result(bool $ok): string { return $ok ? 'accepted' : 'rejected'; }

$s = new StudentRecord('11012345', '  Ama Mensah  ');
echo "Record: {$s->studentId} {$s->getName()}\n";
echo "Average with no scores: {$s->getAverage()}\n";

foreach ([['DCIT 201', 82], ['DCIT 203', 74.5], ['MATH 223', 44], ['DCIT 205', 105],
          ['DCIT 207', -1], ['DCIT 201', 60], ['dcit201', 70]] as [$code, $score]) {
    echo "Add $code ($score): " . result($s->addScore($code, $score)) . "\n";
}

echo "Courses: {$s->getCourseCount()}\n";
echo "Score for DCIT 201: {$s->getScore('DCIT 201')}\n";
echo "Average: {$s->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 110'] as $code) {
    echo "Grade $code: {$s->getGrade($code)}\n";
}

try { $s->setName('   '); }
catch (InvalidArgumentException $e) { echo "Caught: {$e->getMessage()}\n"; }

try { new StudentRecord('123', 'Kofi'); }
catch (InvalidArgumentException $e) { echo "Caught: {$e->getMessage()}\n"; }

try { print_r($s->scores); }
catch (Error $e) { echo "Caught: {$e->getMessage()}\n"; }

try { $s->studentId = '99999999'; }
catch (Error $e) { echo "Caught: {$e->getMessage()}\n"; }
