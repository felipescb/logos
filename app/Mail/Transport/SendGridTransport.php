<?php

namespace App\Mail\Transport;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use SendGrid;
use SendGrid\Mail\Mail as SendGridMessage;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;

class SendGridTransport extends AbstractTransport
{
    public function __construct(
        private readonly SendGrid $client,
        ?EventDispatcherInterface $dispatcher = null,
        ?LoggerInterface $logger = null
    ) {
        parent::__construct($dispatcher, $logger);
    }

    protected function doSend(SentMessage $message): void
    {
        $email = $message->getOriginalMessage();

        if (! $email instanceof Email) {
            throw new \LogicException('SendGridTransport requires an instance of '.Email::class);
        }

        $sendGridMessage = new SendGridMessage;

        $from = $email->getFrom();
        if (empty($from)) {
            throw new TransportException('Cannot send email via SendGrid without a "from" address.');
        }

        $primaryFrom = $from[0];
        $sendGridMessage->setFrom($primaryFrom->getAddress(), $primaryFrom->getName() ?: null);

        foreach ($email->getTo() as $address) {
            $sendGridMessage->addTo($address->getAddress(), $address->getName() ?: null);
        }

        foreach ($email->getCc() as $address) {
            $sendGridMessage->addCc($address->getAddress(), $address->getName() ?: null);
        }

        foreach ($email->getBcc() as $address) {
            $sendGridMessage->addBcc($address->getAddress(), $address->getName() ?: null);
        }

        $replyTo = $email->getReplyTo();
        if (! empty($replyTo)) {
            $firstReplyTo = $replyTo[0];
            $sendGridMessage->setReplyTo($firstReplyTo->getAddress(), $firstReplyTo->getName() ?: null);
        }

        $sendGridMessage->setSubject((string) $email->getSubject());

        $textBody = $email->getTextBody();
        $htmlBody = $email->getHtmlBody();

        if ($textBody) {
            $sendGridMessage->addContent('text/plain', $textBody);
        }

        if ($htmlBody) {
            $sendGridMessage->addContent('text/html', $htmlBody);
        }

        if (! $textBody && ! $htmlBody) {
            $sendGridMessage->addContent('text/plain', '');
        }

        foreach ($email->getAttachments() as $attachment) {
            if (! $attachment instanceof DataPart) {
                continue;
            }

            $encodedContent = base64_encode($attachment->getBody());
            $filename = $attachment->getFilename() ?? $attachment->getName() ?? 'attachment';
            $disposition = $attachment->getDisposition() ?? 'attachment';
            $contentId = $attachment->hasContentId() ? $attachment->getContentId() : null;

            if ($contentId) {
                $sendGridMessage->addAttachment(
                    $encodedContent,
                    $attachment->getContentType(),
                    $filename,
                    $disposition,
                    $contentId
                );
            } else {
                $sendGridMessage->addAttachment(
                    $encodedContent,
                    $attachment->getContentType(),
                    $filename,
                    $disposition
                );
            }
        }

        foreach ($email->getHeaders()->all() as $header) {
            $name = $header->getName();
            $lower = strtolower($name);

            if (in_array($lower, [
                'from',
                'to',
                'cc',
                'bcc',
                'subject',
                'reply-to',
                'content-type',
                'content-transfer-encoding',
                'mime-version',
            ], true)) {
                continue;
            }

            $sendGridMessage->addHeader($name, $header->getBodyAsString());
        }

        try {
            $response = $this->client->send($sendGridMessage);
        } catch (\Throwable $exception) {
            throw new TransportException('SendGrid API request failed: '.$exception->getMessage(), 0, $exception);
        }

        if ($response->statusCode() >= 300) {
            throw new TransportException(
                'SendGrid API responded with an error: '.$response->statusCode().' '.$response->body(),
                $response->statusCode()
            );
        }

        foreach ($response->headers() as $headerLine) {
            if (str_starts_with(strtolower($headerLine), 'x-message-id:')) {
                $messageId = trim(substr($headerLine, strlen('x-message-id:')));
                if ($messageId !== '') {
                    $message->setMessageId($messageId);
                }

                break;
            }
        }
    }

    public function __toString(): string
    {
        return 'sendgrid';
    }
}
