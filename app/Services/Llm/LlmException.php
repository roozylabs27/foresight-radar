<?php

namespace App\Services\Llm;

use RuntimeException;
use Throwable;

/**
 * Why a structured call produced no usable answer. Callers fall back to
 * their non-AI path and show userMessage(); technical detail stays in logs.
 */
class LlmException extends RuntimeException
{
    public const REASONS = [
        'unavailable', 'rate_limited', 'overloaded', 'api_error',
        'timeout', 'refusal', 'max_tokens', 'invalid_json', 'quota_exceeded',
    ];

    /**
     * @param  int|null  $status  HTTP status the provider answered with, when there was one
     * @param  string|null  $providerMessage  the provider's own error text (shown in the connection test)
     */
    public function __construct(
        public readonly string $reason,
        string $message = '',
        ?Throwable $previous = null,
        public readonly ?int $status = null,
        public readonly ?string $providerMessage = null,
    ) {
        parent::__construct($message !== '' ? $message : $reason, 0, $previous);
    }

    /**
     * Whether the same call may succeed a little later: the provider was busy, slow or unreachable.
     * A missing or rejected key, a refusal, an exhausted quota or an unusable answer stays as it is.
     */
    public function isTransient(): bool
    {
        if (in_array($this->reason, ['timeout', 'overloaded', 'rate_limited'], true)) {
            return true;
        }
        if ($this->reason !== 'api_error') {
            return false;
        }
        if ($this->status !== null) {
            return $this->status >= 500;
        }

        // No HTTP answer at all: only a lost connection is worth another try (not, e.g., a refused address).
        return str_contains(class_basename($this->getPrevious() ?? ''), 'Connection');
    }

    public function userMessage(): string
    {
        return match ($this->reason) {
            'unavailable' => 'Layanan AI belum dikonfigurasi.',
            'rate_limited' => 'Kuota layanan AI sedang penuh. Coba lagi sebentar lagi.',
            'overloaded' => 'Layanan AI sedang sibuk. Coba lagi sebentar lagi.',
            'timeout' => 'Layanan AI tidak menjawab tepat waktu.',
            'refusal' => 'Layanan AI menolak memproses dokumen ini.',
            'max_tokens' => 'Jawaban AI terpotong karena terlalu panjang.',
            'invalid_json' => 'Jawaban AI tidak dapat dibaca.',
            'quota_exceeded' => 'Kuota token AI organisasi untuk bulan ini sudah habis. Hubungi admin organisasi.',
            default => 'Layanan AI sedang bermasalah.',
        };
    }
}
