<?php

namespace App\Core\Gateways;

use App\Core\Gateways\Contracts\WebhookParserInterface;
use App\Core\Gateways\Parsers\SubadqAWebhookParser;
use App\Core\Gateways\Parsers\SubadqBWebhookParser;
use Exception;

class WebhookParserFactory {
    /**
     * @throws Exception
     */
    public static function make(string $provider): WebhookParserInterface {
        return match ($provider) {
            'subadqa' => new SubadqAWebhookParser(),
            'subadqb' => new SubadqBWebhookParser(),
            default => throw new Exception("Parser not found: $provider"),
        };
    }
}
