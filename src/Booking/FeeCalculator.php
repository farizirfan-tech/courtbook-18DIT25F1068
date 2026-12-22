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

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    public static function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        $court = self::findCourt($courtId);

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException("Bilangan jam tidak sah: $hours");
        }
        if (!preg_match('/^(\d{2}):00$/', $startTime, $matches)) {
            throw new InvalidArgumentException("Masa mula tidak sah: $startTime");
        }

        $startHour = (int) $matches[1];
        if ($startHour < 8 || $startHour + $hours > 22) {
            throw new InvalidArgumentException("Tempahan di luar waktu 08:00 hingga 22:00");
        }

        $totalFee = 0.0;
        for ($hour = $startHour; $hour < $startHour + $hours; $hour++) {
            $totalFee += ($hour >= 17) ? $court['peakRate'] : $court['normalRate'];
        }

        if ($hours >= 3) {
            $totalFee *= 0.90; // diskaun 10%
        }

        return round($totalFee, 2);
    }

    private static function findCourt(string $courtId): array
    {
        $courts = require __DIR__ . '/../../data/courts.php';
        if (!isset($courts[$courtId])) {
            throw new InvalidArgumentException("ID gelanggang tidak sah: $courtId");
        }
        return $courts[$courtId];
    }
}