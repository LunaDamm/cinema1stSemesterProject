<?php
declare(strict_types=1);

final class ContactFormService
{
    private string $recipient;
    private string $sender;

    public function __construct(array $config)
    {
        $this->recipient = is_string($config['recipient'] ?? null)
            ? trim($config['recipient'])
            : '';
        $this->sender = is_string($config['sender'] ?? null)
            ? trim($config['sender'])
            : '';

        if ($this->sender === '') {
            $this->sender = $this->recipient;
        }
    }

    public function isConfigured(): bool
    {
        return filter_var($this->recipient, FILTER_VALIDATE_EMAIL) !== false
            && filter_var($this->sender, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function createChallenge(array &$session): array
    {
        $tokens = is_array($session['contact_tokens'] ?? null)
            ? $session['contact_tokens']
            : [];
        $now = time();

        foreach ($tokens as $key => $tokenData) {
            if (!is_array($tokenData) || $now - (int) ($tokenData['issued_at'] ?? 0) > 1800) {
                unset($tokens[$key]);
            }
        }

        while (count($tokens) >= 5) {
            array_shift($tokens);
        }

        $firstNumber = random_int(1, 9);
        $secondNumber = random_int(1, 9);
        $token = bin2hex(random_bytes(32));
        $tokens[$token] = [
            'answer' => $firstNumber + $secondNumber,
            'issued_at' => $now,
        ];
        $session['contact_tokens'] = $tokens;

        return [
            'token' => $token,
            'first_number' => $firstNumber,
            'second_number' => $secondNumber,
        ];
    }

    public function submit(array $post, array &$session): array
    {
        $result = [
            'name' => $this->postString($post, 'name'),
            'email' => $this->postString($post, 'email'),
            'message' => $this->postString($post, 'message'),
            'error' => null,
            'success' => false,
        ];

        $tokens = is_array($session['contact_tokens'] ?? null)
            ? $session['contact_tokens']
            : [];
        $token = $this->postString($post, 'form_token');
        $tokenData = $tokens[$token] ?? null;
        unset($tokens[$token]);
        $session['contact_tokens'] = $tokens;

        if (!is_array($tokenData) || time() - (int) ($tokenData['issued_at'] ?? 0) > 1800) {
            $result['error'] = 'This form has expired. Please try again.';
        } elseif (!empty($post['website'])) {
            $result['error'] = 'Unable to send your message. Please try again.';
        } elseif (
            !is_string($post['captcha'] ?? null)
            || $post['captcha'] !== (string) ($tokenData['answer'] ?? '')
        ) {
            $result['error'] = 'The answer to the security question was incorrect. Please try again.';
        } elseif (!$this->isConfigured()) {
            $result['error'] = 'Email sending is not configured. Please contact the site administrator.';
        } elseif (time() - (int) ($session['contact_last_sent'] ?? 0) < 30) {
            $result['error'] = 'Please wait a little before sending another message.';
        } elseif (
            $result['name'] === ''
            || strlen($result['name']) > 200
            || filter_var($result['email'], FILTER_VALIDATE_EMAIL) === false
            || strlen($result['email']) > 254
            || $result['message'] === ''
            || strlen($result['message']) > 5000
        ) {
            $result['error'] = 'Enter a name, a valid email address, and a message of up to 5,000 characters.';
        } else {
            $message = str_replace(["\r\n", "\r"], "\n", $result['message']);
            $body = "Name: {$result['name']}\nEmail: {$result['email']}\n\nMessage:\n{$message}";
            $headers = [
                'From' => "The Marquee <{$this->sender}>",
                'Reply-To' => $result['email'],
                'Content-Type' => 'text/plain; charset=UTF-8',
            ];

            if (mail($this->recipient, 'Contact form message', $body, $headers)) {
                $session['contact_last_sent'] = time();
                $result['success'] = true;
                $result['name'] = '';
                $result['email'] = '';
                $result['message'] = '';
            } else {
                $result['error'] = 'Your message could not be sent right now. Please try again later.';
            }
        }

        return $result;
    }

    private function postString(array $post, string $key): string
    {
        return is_string($post[$key] ?? null) ? trim($post[$key]) : '';
    }
}
