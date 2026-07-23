<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Services\ActivityLogger;
use App\Services\LeadService;

final class LeadController extends Controller
{
    public function store(): void
    {
        $request = new Request();
        $wantsJson = $this->wantsJson($request);

        if (!Csrf::verify($request->post('_csrf_token'))) {
            $this->respondError($wantsJson, 'Oturum doğrulaması başarısız oldu, lütfen sayfayı yenileyip tekrar deneyin.');

            return;
        }

        if (LeadService::isRateLimited($request->ip())) {
            $this->respondError($wantsJson, 'Çok fazla talep gönderdiniz. Lütfen birkaç dakika sonra tekrar deneyin.', 429);

            return;
        }

        [$data, $errors] = LeadService::validate($request);

        if ($errors !== []) {
            // Honeypot tetiklendiyse botu bilgilendirmeden "basariliymis gibi" davran.
            if ($errors === ['spam_detected']) {
                $this->respondSuccess($wantsJson, [
                    'id' => 0,
                    'lead_number' => '',
                    'whatsapp_url' => base_url('/'),
                ]);

                return;
            }

            $this->respondError($wantsJson, implode(' ', $errors), 422);

            return;
        }

        $result = LeadService::submit($data, $request->ip(), $request->userAgent(), 'website');

        ActivityLogger::log(null, 'lead_created', 'lead', $result['id'], $result['lead_number']);

        $this->respondSuccess($wantsJson, $result);
    }

    private function wantsJson(Request $request): bool
    {
        return $request->header('X-Requested-With') === 'XMLHttpRequest';
    }

    private function respondSuccess(bool $wantsJson, array $result): void
    {
        if ($wantsJson) {
            $this->json([
                'success' => true,
                'lead_number' => $result['lead_number'],
                'redirect_url' => $result['whatsapp_url'],
            ]);

            return;
        }

        header('Location: ' . $result['whatsapp_url']);
    }

    private function respondError(bool $wantsJson, string $message, int $status = 422): void
    {
        if ($wantsJson) {
            $this->json(['success' => false, 'message' => $message], $status);

            return;
        }

        \App\Helpers\Flash::error($message);
        $this->redirect($this->safeRefererOrHome());
    }

    /**
     * Acik yonlendirme (open redirect) riskine karsi Referer basligi yalnizca
     * kendi sitemize aitse kullanilir; aksi halde ana sayfaya donulur.
     */
    private function safeRefererOrHome(): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        if ($referer !== '' && str_starts_with($referer, base_url('/'))) {
            return $referer;
        }

        return base_url('/');
    }
}
