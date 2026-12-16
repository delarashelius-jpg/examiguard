<?php
declare(strict_types=1);

$exams = [
    ['title' => 'Introduction to Information Assurance', 'class' => 'BSIT 2A · IT 204', 'date' => 'Today, 10:00 AM', 'duration' => '60 min', 'questions' => 40, 'participants' => '32 / 38', 'status' => 'Ongoing'],
    ['title' => 'Database Management Systems', 'class' => 'BSIT 3B · IT 305', 'date' => 'Today, 1:30 PM', 'duration' => '90 min', 'questions' => 50, 'participants' => '—', 'status' => 'Scheduled'],
    ['title' => 'Web Systems and Technologies', 'class' => 'BSCS 2A · CS 210', 'date' => 'Yesterday, 2:00 PM', 'duration' => '75 min', 'questions' => 35, 'participants' => '41 / 42', 'status' => 'Completed'],
    ['title' => 'Data Structures: Midterm', 'class' => 'BSIT 2B · IT 203', 'date' => 'Tomorrow, 9:00 AM', 'duration' => '60 min', 'questions' => 30, 'participants' => '—', 'status' => 'Draft'],
    ['title' => 'Network Fundamentals Quiz', 'class' => 'BSIT 1A · IT 101', 'date' => 'Last week', 'duration' => '45 min', 'questions' => 25, 'participants' => '36 / 36', 'status' => 'Completed'],
];

$students = [
    ['name' => 'Alyssa Reyes', 'id' => '23-10482', 'class' => 'BSIT 2A', 'email' => 'alyssa.reyes@plpasig.edu.ph', 'enrollment' => 'Approved', 'activity' => 'Active 2 min ago', 'accountStatus' => 'Active'],
    ['name' => 'Miguel Santos', 'id' => '23-10517', 'class' => 'BSIT 2A', 'email' => 'miguel.santos@plpasig.edu.ph', 'enrollment' => 'Approved', 'activity' => 'Active now', 'accountStatus' => 'Active'],
    ['name' => 'Sofia Dela Cruz', 'id' => '23-10396', 'class' => 'BSIT 2A', 'email' => 'sofia.delacruz@plpasig.edu.ph', 'enrollment' => 'Pending', 'activity' => 'Joined 8 min ago', 'accountStatus' => 'Active'],
    ['name' => 'Paolo Garcia', 'id' => '22-09831', 'class' => 'BSIT 3B', 'email' => 'paolo.garcia@plpasig.edu.ph', 'enrollment' => 'Approved', 'activity' => 'Active 1 hr ago', 'accountStatus' => 'Active'],
    ['name' => 'Isabella Lim', 'id' => '23-10208', 'class' => 'BSCS 2A', 'email' => 'isabella.lim@plpasig.edu.ph', 'enrollment' => 'Approved', 'activity' => 'Active yesterday', 'accountStatus' => 'Active'],
    ['name' => 'Nathan Flores', 'id' => '24-11062', 'class' => 'BSIT 1A', 'email' => 'nathan.flores@plpasig.edu.ph', 'enrollment' => 'Pending', 'activity' => 'Joined 12 min ago', 'accountStatus' => 'Active'],
];

$questions = [
    ['prompt' => 'Which principle ensures that information is accessible only to authorized users?', 'type' => 'Multiple choice', 'tags' => 'Information assurance', 'updated' => 'Today'],
    ['prompt' => 'Explain the difference between symmetric and asymmetric encryption.', 'type' => 'Typed response', 'tags' => 'Cryptography', 'updated' => 'Yesterday'],
    ['prompt' => 'A hash function can be reversed to retrieve the original input.', 'type' => 'True or false', 'tags' => 'Security basics', 'updated' => 'Nov 14'],
    ['prompt' => 'Which protocol is commonly used to secure web traffic?', 'type' => 'Multiple choice', 'tags' => 'Network security', 'updated' => 'Nov 12'],
];

$incidents = [
    ['student' => 'Miguel Santos', 'initials' => 'MS', 'exam' => 'Introduction to Information Assurance', 'event' => 'Repeated focus change', 'detail' => '3 browser focus changes · 10:42 AM', 'severity' => 'Review', 'status' => 'Needs review'],
    ['student' => 'Alyssa Reyes', 'initials' => 'AR', 'exam' => 'Introduction to Information Assurance', 'event' => 'Tab visibility change', 'detail' => 'Returned to exam · 10:38 AM', 'severity' => 'Low', 'status' => 'Reviewed'],
    ['student' => 'Ethan Cruz', 'initials' => 'EC', 'exam' => 'Introduction to Information Assurance', 'event' => 'Connection interrupted', 'detail' => 'Reconnected after 24 sec · 10:31 AM', 'severity' => 'Info', 'status' => 'Needs review'],
];

$classes = [
    ['code' => 'IT 204', 'name' => 'Information Assurance', 'section' => 'BSIT 2A', 'professor' => 'Prof. Andrea Mendoza', 'students' => '38 students', 'term' => '1st Semester · 2026–27', 'status' => 'Active'],
    ['code' => 'IT 305', 'name' => 'Database Management Systems', 'section' => 'BSIT 3B', 'professor' => 'Prof. Daniel Ramos', 'students' => '42 students', 'term' => '1st Semester · 2026–27', 'status' => 'Active'],
    ['code' => 'CS 210', 'name' => 'Web Systems and Technologies', 'section' => 'BSCS 2A', 'professor' => 'Prof. Andrea Mendoza', 'students' => '41 students', 'term' => '1st Semester · 2026–27', 'status' => 'Active'],
    ['code' => 'IT 101', 'name' => 'Network Fundamentals', 'section' => 'BSIT 1A', 'professor' => 'Unassigned', 'students' => '36 students', 'term' => '1st Semester · 2026–27', 'status' => 'Needs assignment'],
];

$accounts = [
    ['name' => 'Alex Reyes', 'email' => 'reyes_alex@plpasig.edu.ph', 'studentNumber' => '23-10482', 'password' => 'Demo123!', 'role' => 'student', 'status' => 'active', 'enrollment' => 'approved'],
    ['name' => 'Sofia Dela Cruz', 'email' => 'delacruz_sofia@plpasig.edu.ph', 'studentNumber' => '23-10396', 'password' => 'Demo123!', 'role' => 'student', 'status' => 'active', 'enrollment' => 'pending'],
    ['name' => 'Chloe Garcia', 'email' => 'garcia_chloe@plpasig.edu.ph', 'studentNumber' => '24-11308', 'password' => 'Demo123!', 'role' => 'student', 'status' => 'active', 'enrollment' => 'approved'],
    ['name' => 'Jordan Santos', 'email' => 'santos_jordan@plpasig.edu.ph', 'studentNumber' => '22-09831', 'password' => 'Demo123!', 'role' => 'student', 'status' => 'deactivated', 'enrollment' => 'approved'],
    ['name' => 'Andrea Mendoza', 'email' => 'mendoza_andrea@plpasig.edu.ph', 'password' => 'Demo123!', 'role' => 'professor', 'status' => 'active'],
    ['name' => 'Daniel Ramos', 'email' => 'ramos_daniel@plpasig.edu.ph', 'password' => 'Demo123!', 'role' => 'professor', 'status' => 'active'],
    ['name' => 'Nina Castillo', 'email' => 'castillo_nina@plpasig.edu.ph', 'password' => 'Demo123!', 'role' => 'professor', 'status' => 'active'],
    ['name' => 'Leslie Navarro', 'email' => 'navarro_leslie@plpasig.edu.ph', 'password' => 'Demo123!', 'role' => 'admin', 'status' => 'active'],
    ['name' => 'Rafael Villanueva', 'email' => 'villanueva_rafael@plpasig.edu.ph', 'password' => 'Demo123!', 'role' => 'admin', 'status' => 'active'],
    ['name' => 'Patricia Cruz', 'email' => 'cruz_patricia@plpasig.edu.ph', 'password' => 'Demo123!', 'role' => 'admin', 'status' => 'active'],
];

$staffAllowlist = [
    ['email' => 'mendoza_andrea@plpasig.edu.ph', 'role' => 'professor', 'status' => 'active'],
    ['email' => 'ramos_daniel@plpasig.edu.ph', 'role' => 'professor', 'status' => 'active'],
    ['email' => 'castillo_nina@plpasig.edu.ph', 'role' => 'professor', 'status' => 'active'],
    ['email' => 'navarro_leslie@plpasig.edu.ph', 'role' => 'admin', 'status' => 'active'],
    ['email' => 'villanueva_rafael@plpasig.edu.ph', 'role' => 'admin', 'status' => 'active'],
    ['email' => 'cruz_patricia@plpasig.edu.ph', 'role' => 'admin', 'status' => 'active'],
];

return compact('exams', 'students', 'questions', 'incidents', 'classes', 'accounts', 'staffAllowlist');
