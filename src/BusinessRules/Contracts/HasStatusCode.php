<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\BusinessRules\Contracts;

/**
 * Optionally implemented by a business rule to choose the HTTP status of its
 * JSON error response (e.g. 403 for permission rules). Rules that do not
 * implement it use the "usecase.business_rule_status_code" config value.
 */
interface HasStatusCode
{
    public function statusCode(): int;
}
