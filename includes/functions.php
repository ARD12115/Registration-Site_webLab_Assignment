<?php
require_once __DIR__ . '/config.php';

function str_len(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s) : strlen(utf8_decode($s)); }

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function sanitize_all(array $p): array {
    $skills = isset($p['skills']) && is_array($p['skills']) ? array_map('trim', $p['skills']) : [];
    return [
        'full_name'   => trim($p['full_name'] ?? ''),
        'email'       => trim($p['email'] ?? ''),
        'phone'       => preg_replace('/\D/', '', $p['phone'] ?? ''),
        'dob'         => trim($p['dob'] ?? ''),
        'gender'      => trim($p['gender'] ?? ''),
        'course'      => trim($p['course'] ?? ''),
        'skills'      => $skills,
        'address'     => trim($p['address'] ?? ''),
        'declaration' => !empty($p['declaration']),
    ];
}

function validate_form(array $d): array {
    $err = [];
    $len = str_len($d['full_name']);
    if ($len < 3 || $len > 50 || !preg_match('/^[\p{L} .\'-]+$/u', $d['full_name'])) $err['full_name'] = 'Enter your name (3-50 letters).';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Enter a valid email address.';
    if (!preg_match('/^\d{10}$/', $d['phone'])) $err['phone'] = 'Enter a 10-digit phone number.';
    $dob = DateTime::createFromFormat('Y-m-d', $d['dob']);
    if (!$dob || $dob->format('Y-m-d') !== $d['dob'] || $dob > new DateTime()) $err['dob'] = 'Enter a valid date of birth.';
    elseif ($dob->diff(new DateTime())->y < 16) $err['dob'] = 'You must be at least 16 years old.';
    if (!in_array($d['gender'], GENDERS, true)) $err['gender'] = 'Select a gender.';
    if (!in_array($d['course'], COURSES, true)) $err['course'] = 'Select a course.';
    if (array_diff($d['skills'], SKILLS)) $err['skills'] = 'Invalid skill selected.';
    $a = str_len($d['address']);
    if ($a < 10 || $a > 200) $err['address'] = 'Address must be 10-200 characters.';
    if (!$d['declaration']) $err['declaration'] = 'Please accept the declaration.';
    return $err;
}

function render_result(array $d): string {
    $ref  = 'APP-' . date('Y') . '-' . strtoupper(substr(md5($d['email'] . microtime()), 0, 6));
    $rows = [
        'Full name' => $d['full_name'], 'Email' => $d['email'], 'Phone' => $d['phone'],
        'Date of birth' => date('d M Y', strtotime($d['dob'])), 'Gender' => $d['gender'],
        'Course applied for' => $d['course'], 'Skills' => $d['skills'] ? implode(', ', $d['skills']) : 'None selected',
        'Address' => $d['address'],
    ];
    $h = '<div class="receipt card"><h2>Application received</h2><p class="muted">Reference <strong>' . e($ref)
       . '</strong> &middot; ' . e(date('d M Y, h:i A')) . '</p><table>';
    foreach ($rows as $k => $v) $h .= '<tr><th scope="row">' . e($k) . '</th><td>' . nl2br(e($v)) . '</td></tr>';
    return $h . '</table><div class="actions"><button type="button" class="btn" id="print-btn">Print</button>'
         . '<a class="btn ghost" href="index.php">New application</a></div></div>';
}
