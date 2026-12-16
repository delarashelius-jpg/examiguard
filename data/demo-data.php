<?php
declare(strict_types=1);

$quizzes = [
    [
        'id' => 'quiz-assurance-midterm',
        'title' => 'Introduction to Information Assurance',
        'duration' => '60 min',
        'questions' => 40,
        'questionItems' => [
            ['prompt' => 'Which principle ensures information is accessible only to authorized users?', 'type' => 'Multiple choice', 'options' => ['Confidentiality', 'Availability', 'Integrity'], 'answer' => 'Confidentiality'],
            ['prompt' => 'A hash function can be reversed to retrieve the original input.', 'type' => 'True or false', 'options' => ['True', 'False'], 'answer' => 'False'],
        ],
    ],
    [
        'id' => 'quiz-database-systems',
        'title' => 'Database Management Systems',
        'duration' => '90 min',
        'questions' => 50,
        'questionItems' => [
            ['prompt' => 'Which database object stores related records in rows and columns?', 'type' => 'Multiple choice', 'options' => ['Table', 'Index', 'Transaction'], 'answer' => 'Table'],
            ['prompt' => 'What does SQL stand for?', 'type' => 'Typed response', 'options' => [], 'answer' => 'Structured Query Language'],
        ],
    ],
    [
        'id' => 'quiz-web-systems',
        'title' => 'Web Systems and Technologies',
        'duration' => '75 min',
        'questions' => 35,
        'questionItems' => [
            ['prompt' => 'Which HTTP method is commonly used to retrieve a resource?', 'type' => 'Multiple choice', 'options' => ['GET', 'POST', 'DELETE'], 'answer' => 'GET'],
            ['prompt' => 'Which status code indicates a successful HTTP request?', 'type' => 'Typed response', 'options' => [], 'answer' => '200'],
        ],
    ],
    [
        'id' => 'quiz-data-structures',
        'title' => 'Data Structures: Midterm',
        'duration' => '60 min',
        'questions' => 30,
        'questionItems' => [
            ['prompt' => 'Which data structure follows the first-in, first-out principle?', 'type' => 'Multiple choice', 'options' => ['Queue', 'Stack', 'Tree'], 'answer' => 'Queue'],
            ['prompt' => 'What is the worst-case time complexity of a linear search?', 'type' => 'Multiple choice', 'options' => ['O(1)', 'O(log n)', 'O(n)'], 'answer' => 'O(n)'],
        ],
    ],
    [
        'id' => 'quiz-network-fundamentals',
        'title' => 'Network Fundamentals Quiz',
        'duration' => '45 min',
        'questions' => 25,
        'questionItems' => [
            ['prompt' => 'Which protocol is commonly used to secure web traffic?', 'type' => 'Multiple choice', 'options' => ['HTTPS', 'FTP', 'Telnet'], 'answer' => 'HTTPS'],
            ['prompt' => 'Which network layer is responsible for routing packets between networks?', 'type' => 'Typed response', 'options' => [], 'answer' => 'Network layer'],
        ],
    ],
];

$examAssignments = [
    ['id' => 'assignment-assurance-it204', 'quizId' => 'quiz-assurance-midterm', 'sectionCode' => 'IT 204', 'sectionLabel' => 'BSIT 2A · IT 204', 'status' => 'Ongoing', 'opensOn' => '2026-12-16', 'opensAt' => '10:00', 'closesOn' => '2026-12-16', 'closesAt' => '11:00', 'attempts' => 1],
    ['id' => 'assignment-database-it305', 'quizId' => 'quiz-database-systems', 'sectionCode' => 'IT 305', 'sectionLabel' => 'BSIT 3B · IT 305', 'status' => 'Scheduled', 'opensOn' => '2026-12-16', 'opensAt' => '13:30', 'closesOn' => '2026-12-16', 'closesAt' => '15:00', 'attempts' => 2],
    ['id' => 'assignment-web-cs210', 'quizId' => 'quiz-web-systems', 'sectionCode' => 'CS 210', 'sectionLabel' => 'BSCS 2A · CS 210', 'status' => 'Completed', 'opensOn' => '2026-12-15', 'opensAt' => '14:00', 'closesOn' => '2026-12-15', 'closesAt' => '15:15', 'attempts' => 1],
    ['id' => 'assignment-data-it203', 'quizId' => 'quiz-data-structures', 'sectionCode' => 'IT 203', 'sectionLabel' => 'BSIT 2B · IT 203', 'status' => 'Draft', 'opensOn' => '2026-12-17', 'opensAt' => '09:00', 'closesOn' => '2026-12-17', 'closesAt' => '10:00', 'attempts' => 1],
    ['id' => 'assignment-network-it101', 'quizId' => 'quiz-network-fundamentals', 'sectionCode' => 'IT 101', 'sectionLabel' => 'BSIT 1A · IT 101', 'status' => 'Completed', 'opensOn' => '2026-12-09', 'opensAt' => '10:00', 'closesOn' => '2026-12-09', 'closesAt' => '10:45', 'attempts' => 1],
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
    ['quiz' => 'Quiz 1', 'prompt' => 'Which principle ensures that information is accessible only to authorized users?', 'type' => 'Multiple choice', 'tags' => 'Information assurance', 'updated' => 'Today'],
    ['quiz' => 'Quiz 2', 'prompt' => 'Explain the difference between symmetric and asymmetric encryption.', 'type' => 'Typed response', 'tags' => 'Cryptography', 'updated' => 'Yesterday'],
    ['quiz' => 'Quiz 1', 'prompt' => 'A hash function can be reversed to retrieve the original input.', 'type' => 'True or false', 'tags' => 'Security basics', 'updated' => 'Nov 14'],
    ['quiz' => 'Quiz 3', 'prompt' => 'Which protocol is commonly used to secure web traffic?', 'type' => 'Multiple choice', 'tags' => 'Network security', 'updated' => 'Nov 12'],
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
    ['code' => 'IT 203', 'name' => 'Data Structures', 'section' => 'BSIT 2B', 'professor' => 'Prof. Andrea Mendoza', 'students' => '40 students', 'term' => '1st Semester · 2026–27', 'status' => 'Active'],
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

return compact('quizzes', 'examAssignments', 'students', 'questions', 'incidents', 'classes', 'accounts', 'staffAllowlist');
