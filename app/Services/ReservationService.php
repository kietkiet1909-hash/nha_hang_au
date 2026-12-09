<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\ReservationModel;
use DateTimeImmutable;
use InvalidArgumentException;

final class ReservationService
{
    public function __construct(private readonly ReservationModel $reservations) {}

    public function book(array $input, ?array $user): int
    {
        $name = trim((string) ($input['guest_name'] ?? $user['name'] ?? ''));
        $email = trim((string) ($input['guest_email'] ?? $user['email'] ?? ''));
        $phone = trim((string) ($input['guest_phone'] ?? ''));
        $date = trim((string) ($input['reservation_date'] ?? ''));
        $time = trim((string) ($input['reservation_time'] ?? ''));
        $party = filter_var($input['party_size'] ?? null, FILTER_VALIDATE_INT);
        $occasion = trim((string) ($input['occasion'] ?? ''));
        $notes = trim((string) ($input['notes'] ?? ''));

        if ($name === '' || mb_strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            throw new InvalidArgumentException(__('reservation.invalid_contact'));
        }
        if (!preg_match('/^[0-9+().\-\s]{7,30}$/', $phone)) {
            throw new InvalidArgumentException(__('reservation.invalid_phone'));
        }
        $dateValue = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $timeValue = DateTimeImmutable::createFromFormat('!H:i', $time);
        if (!$dateValue || $dateValue->format('Y-m-d') !== $date || $dateValue < new DateTimeImmutable('today')
            || !$timeValue || $timeValue->format('H:i') !== $time
            || $time < '11:00' || $time > '22:00') {
            throw new InvalidArgumentException(__('reservation.invalid_datetime'));
        }
        if ($party === false || $party < 1 || $party > 12 || mb_strlen($occasion) > 120 || mb_strlen($notes) > 1000) {
            throw new InvalidArgumentException(__('reservation.invalid_details'));
        }

        return $this->reservations->create([
            'user_id' => $user['id'] ?? null,
            'guest_name' => $name,
            'guest_email' => $email,
            'guest_phone' => $phone,
            'reservation_date' => $date,
            'reservation_time' => $time . ':00',
            'party_size' => $party,
            'occasion' => $occasion ?: null,
            'notes' => $notes ?: null,
        ]);
    }
}
