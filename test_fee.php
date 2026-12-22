<?php
require_once __DIR__ . '/src/Booking/FeeCalculator.php';
echo App\Booking\FeeCalculator::calculateBookingFee('C01', '16:00', 3);