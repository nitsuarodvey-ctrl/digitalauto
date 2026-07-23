<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Request;
use App\Models\Lead;
use App\Models\LeadStatusHistory;
use App\Models\Vehicle;
use DateTime;

/**
 * Talep formu is kurallari: sunucu tarafi dogrulama, spam korumasi (honeypot +
 * IP bazli rate limit), talep numarasi uretimi ve WhatsApp mesaji hazirlama.
 */
final class LeadService
{
    private const RATE_LIMIT_MAX = 5;
    private const RATE_LIMIT_MINUTES = 15;

    /**
     * @return array{0: array<string, mixed>, 1: array<int, string>}
     */
    public static function validate(Request $request): array
    {
        $errors = [];

        // Honeypot: gercek kullanicilarin gormeyip doldurmayacagi gizli alan.
        if (trim((string) $request->post('website', '')) !== '') {
            $errors[] = 'spam_detected';

            return [[], $errors];
        }

        $vehicleId = (int) $request->post('vehicle_id', 0);
        $vehicle = $vehicleId > 0 ? Vehicle::findById($vehicleId) : null;
        if ($vehicle === null || $vehicle['publish_status'] !== 'published') {
            $errors[] = 'Lütfen listeden geçerli bir araç seçin.';
        }

        $pickupDate = (string) $request->post('pickup_date', '');
        $pickupTime = (string) $request->post('pickup_time', '');
        $returnDate = (string) $request->post('return_date', '');
        $returnTime = (string) $request->post('return_time', '');

        $pickupDateTime = self::parseDateTime($pickupDate, $pickupTime);
        $returnDateTime = self::parseDateTime($returnDate, $returnTime);

        if ($pickupDateTime === null || $returnDateTime === null) {
            $errors[] = 'Alış ve iade tarih/saat bilgilerini eksiksiz girin.';
        } else {
            $today = new DateTime('today');
            if ($pickupDateTime < $today) {
                $errors[] = 'Geçmiş bir tarih seçemezsiniz.';
            }
            if ($returnDateTime <= $pickupDateTime) {
                $errors[] = 'İade tarihi/saati, alış tarihinden sonra olmalıdır.';
            }
        }

        $pickupLocation = trim((string) $request->post('pickup_location', ''));
        $returnLocation = trim((string) $request->post('return_location', ''));
        if ($pickupLocation === '' || $returnLocation === '') {
            $errors[] = 'Teslim alma ve teslim etme noktalarını belirtin.';
        }

        $fullName = trim((string) $request->post('full_name', ''));
        if (mb_strlen($fullName) < 3) {
            $errors[] = 'Ad soyad alanı zorunludur.';
        }

        $phone = trim((string) $request->post('phone', ''));
        if (!preg_match('/^[0-9+()\s-]{10,20}$/', $phone)) {
            $errors[] = 'Geçerli bir telefon numarası girin.';
        }

        $email = trim((string) $request->post('email', ''));
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Geçerli bir e-posta adresi girin.';
        }

        if ($request->post('kvkk_consent') === null) {
            $errors[] = 'KVKK aydınlatma metnini onaylamanız gerekmektedir.';
        }

        if ($errors !== []) {
            return [[], $errors];
        }

        return [[
            'vehicle_id' => $vehicleId,
            'vehicle_title' => $vehicle['title'],
            'pickup_date' => $pickupDate,
            'pickup_time' => $pickupTime,
            'return_date' => $returnDate,
            'return_time' => $returnTime,
            'pickup_location' => $pickupLocation,
            'return_location' => $returnLocation,
            'full_name' => $fullName,
            'phone' => $phone,
            'email' => $email !== '' ? $email : null,
            'note' => self::nullableTrim($request->post('note')),
            'kvkk_consent' => true,
        ], []];
    }

    public static function isRateLimited(string $ipAddress): bool
    {
        return Lead::countRecentByIp($ipAddress, self::RATE_LIMIT_MINUTES) >= self::RATE_LIMIT_MAX;
    }

    /**
     * @param array<string, mixed> $data
     * @return array{id: int, lead_number: string, whatsapp_url: string}
     */
    public static function submit(array $data, string $ipAddress, string $userAgent, string $source): array
    {
        $vehicleTitle = $data['vehicle_title'];
        unset($data['vehicle_title']);

        $id = Lead::create($data + [
            'source' => $source,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        $prefix = (string) setting('lead_number_prefix', 'UR-');
        $leadNumber = Lead::assignLeadNumber($id, $prefix);

        LeadStatusHistory::record($id, 'new', 'Talep web sitesinden oluşturuldu.', null);

        $message = self::buildWhatsAppMessage($leadNumber, $vehicleTitle, $data);
        $whatsappUrl = self::buildWhatsAppUrl($message);

        return ['id' => $id, 'lead_number' => $leadNumber, 'whatsapp_url' => $whatsappUrl];
    }

    /** @param array<string, mixed> $data */
    private static function buildWhatsAppMessage(string $leadNumber, string $vehicleTitle, array $data): string
    {
        $pickup = self::formatTurkishDateTime($data['pickup_date'], $data['pickup_time']);
        $return = self::formatTurkishDateTime($data['return_date'], $data['return_time']);

        $lines = [
            'Merhaba, araç kiralama hakkında bilgi almak istiyorum.',
            '',
            "Talep No: {$leadNumber}",
            "Araç: {$vehicleTitle}",
            "Alış: {$pickup}",
            "İade: {$return}",
            "Teslim Alma: {$data['pickup_location']}",
            "Teslim Etme: {$data['return_location']}",
            "Ad Soyad: {$data['full_name']}",
            '',
            'Güncel fiyat ve müsaitlik bilgisi alabilir miyim?',
        ];

        return implode("\n", $lines);
    }

    private static function buildWhatsAppUrl(string $message): string
    {
        $number = (string) setting('whatsapp_number', '');

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }

    private static function formatTurkishDateTime(string $date, string $time): string
    {
        $dt = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $time);

        return $dt !== false ? $dt->format('d.m.Y - H:i') : $date . ' ' . $time;
    }

    private static function parseDateTime(string $date, string $time): ?DateTime
    {
        if ($date === '' || $time === '') {
            return null;
        }

        $dt = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $time);

        return $dt !== false ? $dt : null;
    }

    private static function nullableTrim(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : mb_substr($value, 0, 500);
    }
}
