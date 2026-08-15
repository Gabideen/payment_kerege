<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class GolomtBankService
{
    protected string $baseUrl;
    protected string $merchantId;
    protected string $terminalId;
    protected string $posTerminalId;
    protected string $secretKey;
    protected string $token;
    protected string $callbackUrl;
    protected string $returnUrl;
    protected int $timeout;
    protected bool $verifySsl;
    protected bool $debug;
    protected string $checksumMethod;
    protected string $defaultLang;
    protected string $defaultMethod;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('golomt.base_url'), '/');
        $this->merchantId = (string) config('golomt.merchant_id');
        $this->terminalId = (string) config('golomt.terminal_id');
        $this->posTerminalId = (string) config('golomt.pos_terminal_id');
        $this->secretKey = (string) config('golomt.secret_key');
        $this->token = (string) config('golomt.token');
        $this->callbackUrl = (string) config('golomt.callback_url');
        $this->returnUrl = (string) config('golomt.return_url');
        $this->timeout = (int) config('golomt.timeout', 30);
        $this->verifySsl = (bool) config('golomt.verify_ssl', true);
        $this->debug = (bool) config('golomt.debug', false);
        $this->checksumMethod = (string) config('golomt.checksum_method', 'hmac_sha256');
        $this->defaultLang = (string) config('golomt.default_lang', 'en');
        $this->defaultMethod = (string) config('golomt.default_method', 'payment');
    }

    /**
     * Config-д заасан method-оор checksum бодох.
     * Supported methods:
     *  - plain_sha256: hash('sha256', data)
     *  - suffix_sha256: hash('sha256', data . secretKey)
     *  - hmac_sha256: hash_hmac('sha256', data, secretKey)
     */
    protected function makeChecksum(string $data): string
    {
        return match ($this->checksumMethod) {
            'suffix_sha256' => hash('sha256', $data . $this->secretKey),
            'plain_sha256' => hash('sha256', $data),
            'hmac_sha256' => hash_hmac('sha256', $data, $this->secretKey),
            default => hash_hmac('sha256', $data, $this->secretKey),
        };
    }

    /**
     * Create-invoice request-д зориулсан checksum.
     * docs: checksum = sha256(transactionId + amount + returnType + callback)
     */
    public function createInvoiceChecksum(
        string $transactionId,
        string $amount,
        string $returnType,
        string $callback
    ): string {
        return $this->makeChecksum($transactionId . $amount . $returnType . $callback);
    }

    /**
     * Inquiry (check) request-д зориулсан checksum.
     * docs: checksum = sha256(transactionId + transactionId)
     */
    public function inquiryChecksum(string $transactionId): string
    {
        return $this->makeChecksum($transactionId . $transactionId);
    }

    /**
     * Push notification / inquiry response-д ирсэн checksum-ыг шалгах.
     * docs: checksum = sha256(transactionId + errorCode + amount + token)
     * token үүсээгүй үед token талбарыг оролцуулахгүй.
     */
    public function buildPaymentChecksum(
        string $transactionId,
        string $errorCode,
        string $amount,
        string $token = ''
    ): string {
        $data = $transactionId . $errorCode . $amount;
        if ($token !== '') {
            $data .= $token;
        }
        return $this->makeChecksum($data);
    }

    /**
     * Invoice response-д ирсэн checksum-ыг шалгах.
     * docs: checksum = sha256(invoice + transactionId)
     */
    public function buildInvoiceResponseChecksum(string $invoice, string $transactionId): string
    {
        return $this->makeChecksum($invoice . $transactionId);
    }

    /**
     * Нэхэмжлэл үүсгэх.
     * docs: POST https://ecommerce.golomtbank.com/api/invoice
     */
    public function createInvoice(array $params): array
    {
        $amount = (string) $params['amount'];
        $transactionId = (string) $params['transaction_id'];
        $returnType = (string) ($params['return_type'] ?? 'GET');
        $genToken = (string) ($params['gen_token'] ?? 'Y');
        $socialDeeplink = (string) ($params['social_deeplink'] ?? 'N');
        $email = $params['email'] ?? null;

        $callback = $this->callbackUrl;

        $checksum = $this->createInvoiceChecksum($transactionId, $amount, $returnType, $callback);

        $requestBody = [
            'amount' => $amount,
            'callback' => $callback,
            'checksum' => $checksum,
            'genToken' => $genToken,
            'returnType' => $returnType,
            'transactionId' => $transactionId,
            'socialDeeplink' => $socialDeeplink,
        ];

        if (!empty($email)) {
            $requestBody['email'] = $email;
        }

        Log::info('Golomt Bank: Creating invoice', [
            'transactionId' => $transactionId,
            'amount' => $amount,
        ]);

        if ($this->debug) {
            Log::debug('Golomt Bank: Invoice request', [
                'url' => $this->baseUrl . '/api/invoice',
                'headers' => [
                    'Authorization' => $this->token ? 'Bearer ' . substr($this->token, 0, 20) . '...' : null,
                    'Merchant-Id' => $this->merchantId,
                    'Terminal-Id' => $this->terminalId,
                    'Pos-Terminal-Id' => $this->posTerminalId,
                ],
                'body' => $requestBody,
                'verify_ssl' => $this->verifySsl,
            ]);
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->asJson()
                ->when($this->token !== '', fn ($http) => $http->withToken($this->token))
                ->withHeaders(array_filter([
                    'Merchant-Id' => $this->merchantId,
                    'Terminal-Id' => $this->terminalId,
                    'Pos-Terminal-Id' => $this->posTerminalId,
                ], fn ($v) => $v !== '' && $v !== null))
                ->withOptions(['verify' => $this->verifySsl])
                ->post($this->baseUrl . '/api/invoice', $requestBody);

            $rawBody = $response->body();
            $responseData = $response->json();
            if (!is_array($responseData)) {
                $responseData = $this->tryDecodeJson($rawBody);
            }
            if (!is_array($responseData)) {
                $responseData = [];
            }

            Log::info('Golomt Bank: Invoice response', [
                'transactionId' => $transactionId,
                'status' => $response->status(),
                'content_type' => $response->header('Content-Type'),
                'response' => $responseData,
            ]);

            if ($this->debug) {
                Log::debug('Golomt Bank: Invoice raw response', [
                    'transactionId' => $transactionId,
                    'raw_body' => $rawBody,
                ]);
            }

            $invoice = $responseData['invoice'] ?? null;

            $responseChecksumValid = true;
            if ($invoice && isset($responseData['checksum'], $responseData['transactionId'])) {
                $expected = $this->buildInvoiceResponseChecksum(
                    (string) $invoice,
                    (string) $responseData['transactionId']
                );
                $responseChecksumValid = hash_equals($expected, (string) $responseData['checksum']);

                if (!$responseChecksumValid) {
                    Log::warning('Golomt Bank: Invoice response checksum mismatch', [
                        'transactionId' => $transactionId,
                        'expected' => $expected,
                        'received' => $responseData['checksum'],
                    ]);
                }
            }

            return [
                'success' => $response->successful() && !empty($invoice) && $responseChecksumValid,
                'status_code' => $response->status(),
                'request_body' => $requestBody,
                'response_body' => $responseData,
                'invoice' => $invoice,
                'transaction_id' => $responseData['transactionId'] ?? $transactionId,
                'social_deeplink' => $responseData['socialDeeplink'] ?? null,
                'checksum_valid' => $responseChecksumValid,
                'error' => $responseData['error'] ?? ($responseData['message'] ?? null),
            ];
        } catch (ConnectionException $e) {
            Log::error('Golomt Bank: Invoice connection timeout', [
                'transactionId' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'request_body' => $requestBody,
                'response_body' => null,
                'error' => 'Connection to Golomt Bank timed out. Please try again later.',
            ];
        } catch (Exception $e) {
            Log::error('Golomt Bank: Invoice exception', [
                'transactionId' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'request_body' => $requestBody,
                'response_body' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Гүйлгээ шалгах (inquiry).
     * docs: POST https://ecommerce.golomtbank.com/api/inquiry
     * request body: { checksum, transactionId }
     */
    public function checkPayment(string $transactionId): array
    {
        $transactionId = (string) $transactionId;
        $checksum = $this->inquiryChecksum($transactionId);

        $requestBody = [
            'checksum' => $checksum,
            'transactionId' => $transactionId,
        ];

        Log::info('Golomt Bank: Checking payment', [
            'transactionId' => $transactionId,
        ]);

        if ($this->debug) {
            Log::debug('Golomt Bank: Inquiry request', [
                'url' => $this->baseUrl . '/api/inquiry',
                'headers' => [
                    'Authorization' => $this->token ? 'Bearer ' . substr($this->token, 0, 20) . '...' : null,
                    'Merchant-Id' => $this->merchantId,
                    'Terminal-Id' => $this->terminalId,
                    'Pos-Terminal-Id' => $this->posTerminalId,
                ],
                'body' => $requestBody,
                'verify_ssl' => $this->verifySsl,
            ]);
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->asJson()
                ->when($this->token !== '', fn ($http) => $http->withToken($this->token))
                ->withHeaders(array_filter([
                    'Merchant-Id' => $this->merchantId,
                    'Terminal-Id' => $this->terminalId,
                    'Pos-Terminal-Id' => $this->posTerminalId,
                ], fn ($v) => $v !== '' && $v !== null))
                ->withOptions(['verify' => $this->verifySsl])
                ->post($this->baseUrl . '/api/inquiry', $requestBody);

            $rawBody = $response->body();
            $responseData = $response->json();
            if (!is_array($responseData)) {
                $responseData = $this->tryDecodeJson($rawBody);
            }
            if (!is_array($responseData)) {
                $responseData = [];
            }

            Log::info('Golomt Bank: Check response', [
                'transactionId' => $transactionId,
                'status' => $response->status(),
                'content_type' => $response->header('Content-Type'),
                'response' => $responseData,
            ]);

            if ($this->debug) {
                Log::debug('Golomt Bank: Inquiry raw response', [
                    'transactionId' => $transactionId,
                    'raw_body' => $rawBody,
                ]);
            }

            $errorCode = (string) ($responseData['errorCode'] ?? '');
            $bankStatus = (string) ($responseData['status'] ?? '');
            $amount = (string) ($responseData['amount'] ?? '');
            $token = (string) ($responseData['token'] ?? '');
            $responseChecksum = (string) ($responseData['checksum'] ?? '');

            $checksumValid = true;
            if ($responseChecksum !== '' && $transactionId !== '') {
                $expected = $this->buildPaymentChecksum(
                    $transactionId,
                    $errorCode,
                    $amount,
                    $token
                );
                $checksumValid = hash_equals($expected, $responseChecksum);

                if (!$checksumValid) {
                    Log::warning('Golomt Bank: Inquiry response checksum mismatch', [
                        'transactionId' => $transactionId,
                        'expected' => $expected,
                        'received' => $responseChecksum,
                    ]);
                }
            }

            $isPaid = $errorCode === '000';
            $isFailed = $errorCode !== '' && $errorCode !== '000';

            return [
                'success' => $response->successful(),
                'status_code' => $response->status(),
                'request_body' => $requestBody,
                'response_body' => $responseData,
                'is_paid' => $isPaid,
                'is_failed' => $isFailed,
                'bank_status' => $bankStatus,
                'bank_error_code' => $errorCode,
                'bank_error_desc' => $responseData['errorDesc'] ?? null,
                'bank_name' => $responseData['bank'] ?? null,
                'card_holder' => $responseData['cardHolder'] ?? null,
                'card_number' => $responseData['cardNumber'] ?? null,
                'token' => $token !== '' ? $token : null,
                'amount' => $amount !== '' ? $amount : null,
                'checksum_valid' => $checksumValid,
                'error' => $responseData['error'] ?? ($responseData['message'] ?? null),
            ];
        } catch (ConnectionException $e) {
            Log::error('Golomt Bank: Check connection timeout', [
                'transactionId' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'request_body' => $requestBody,
                'response_body' => null,
                'is_paid' => false,
                'is_failed' => false,
                'error' => 'Connection to Golomt Bank timed out. Please try again later.',
            ];
        } catch (Exception $e) {
            Log::error('Golomt Bank: Check exception', [
                'transactionId' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'request_body' => $requestBody,
                'response_body' => null,
                'is_paid' => false,
                'is_failed' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Push notification-ыг verify хийх.
     * docs: checksum = sha256(transactionId + errorCode + amount + token)
     * token үүсээгүй үед token талбарыг оруулахгүй.
     */
    public function verifyCallbackChecksum(
        string $checksum,
        string $transactionId,
        string $errorCode,
        string $amount,
        string $token = ''
    ): bool {
        $expected = $this->buildPaymentChecksum(
            $transactionId,
            $errorCode,
            $amount,
            $token
        );

        Log::info('Golomt Bank: Verifying callback checksum', [
            'transactionId' => $transactionId,
            'received' => $checksum,
            'expected' => $expected,
        ]);

        return hash_equals($expected, $checksum);
    }

    /**
     * Банкны карт бөглөх хуудас руу шилжүүлэх URL.
     * docs: https://ecommerce.golomtbank.com/payment/{lang}/{invoice}
     *       https://ecommerce.golomtbank.com/socialpay/{lang}/{invoice}
     *
     * @param  string  $method  "payment" (карт) эсвэл "socialpay"
     * @param  string  $lang    "mn" эсвэл "en"
     */
    public function getPaymentUrl(string $invoiceNo, string $method = 'payment', string $lang = 'mn'): string
    {
        $method = in_array($method, ['payment', 'socialpay'], true) ? $method : 'payment';
        $lang = in_array($lang, ['mn', 'en'], true) ? $lang : 'mn';

        return $this->baseUrl . '/' . $method . '/' . $lang . '/' . rawurlencode($invoiceNo);
    }

    /**
     * docs-д зааснаар amount нь string төрлийн утга.
     * Илгэхдээ string рүү хөрвүүлж, хоосон биш эсэхийг шалгана.
     */
    private function formatAmount($amount): string
    {
        return (string) $amount;
    }

    /**
     * Raw body-г JSON decode хийж оролдоно. Амжилтгүй бол null.
     */
    private function tryDecodeJson(string $rawBody): ?array
    {
        $trimmed = trim($rawBody);
        if ($trimmed === '') {
            return null;
        }
        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : null;
    }
}
