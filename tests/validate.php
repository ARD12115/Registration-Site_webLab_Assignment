<?php
require_once __DIR__ . '/../includes/functions.php';

$fail = 0;
function check($cond, $msg) {
    global $fail;
    if ($cond) { echo "ok: $msg\n"; }
    else { echo "FAIL: $msg\n"; $fail++; }
}

$base = [
    'full_name'   => 'Ada Lovelace',
    'email'       => 'ada@example.com',
    'phone'       => '0123456789',
    'dob'         => '2000-01-01',
    'gender'      => 'Female',
    'course'      => 'Computer Science',
    'skills'      => ['PHP'],
    'address'     => '123 Long Street, Test City',
    'declaration' => true,
];

check(validate_form($base) === [], 'valid input yields no errors');

$d = $base; $d['full_name'] = 'Al';
check(isset(validate_form($d)['full_name']), 'short name rejected');

$d = $base; $d['full_name'] = str_repeat('A', 51);
check(isset(validate_form($d)['full_name']), 'over-long name rejected');

$d = $base; $d['full_name'] = 'A12';
check(isset(validate_form($d)['full_name']), 'digits in name rejected');

$d = $base; $d['email'] = 'nope';
check(isset(validate_form($d)['email']), 'bad email rejected');

$d = $base; $d['phone'] = '01234';
check(isset(validate_form($d)['phone']), 'short phone rejected');

$d = $base; $d['dob'] = '2030-01-01';
check(isset(validate_form($d)['dob']), 'future dob rejected');

$d = $base; $d['dob'] = '2011-01-01';
check(isset(validate_form($d)['dob']), 'under-16 dob rejected');

$d = $base; $d['gender'] = 'Alien';
check(isset(validate_form($d)['gender']), 'invalid gender rejected');

$d = $base; $d['course'] = 'Nuclear Physics';
check(isset(validate_form($d)['course']), 'invalid course rejected');

$d = $base; $d['skills'] = ['Witchcraft'];
check(isset(validate_form($d)['skills']), 'invalid skill rejected');

$d = $base; $d['address'] = 'short';
check(isset(validate_form($d)['address']), 'short address rejected');

$d = $base; $d['declaration'] = false;
check(isset(validate_form($d)['declaration']), 'missing declaration rejected');

echo $fail ? "$fail test(s) failed\n" : "all tests passed\n";
exit($fail ? 1 : 0);
