<?php
/*
Full Name: FARIZ IRFAN BIN SAMSURI
Student Reg. Number: 18DIT25F1068
Class: DIT4C 
Track & Group: SW4_G2
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

endSession();
header('Location: login.php');
exit;