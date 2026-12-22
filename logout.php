<?php
/*
Full Name: [Nama Penuh]
Student Reg. Number: [No. Pendaftaran]
Class: [Kelas]
Track & Group: [Track & Group]
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

endSession();
header('Location: login.php');
exit;