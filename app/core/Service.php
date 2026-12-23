<?php
abstract class Service {
    protected function validateRequired(array $input, array $requiredFields): void {
        $missing = [];
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $input)) {
                $missing[] = $field;
                continue;
            }
            $val = $input[$field];
            if (is_string($val) && trim($val) === '') {
                $missing[] = $field;
            } elseif ($val === null) {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            throw new Exception('Field wajib diisi: ' . implode(', ', $missing));
        }
    }

    protected function sanitizeText(?string $value): ?string {
        if ($value === null) {
            return null;
        }
        return trim(strip_tags($value));
    }

    protected function notifyRealTime(string $event, array $data = []): void {
        $payload = json_encode([
            'event' => $event,
            'data' => $data
        ]);

        $options = [
            'http' => [
                'method'        => 'POST',
                'header'        => "Content-Type: application/json\r\n" .
                                   "Content-Length: " . strlen($payload) . "\r\n",
                'content'       => $payload,
                'timeout'       => 2.0,
                'ignore_errors' => true
            ]
        ];

        $context = stream_context_create($options);
        @file_get_contents(Config::$WS_NOTIFY_URL, false, $context);
    }
}
