<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * User resource for the Glassnode API.
 *
 * Provides access to user-level endpoints such as API credit usage.
 *
 * Documentation: https://docs.glassnode.com/basic-api/api-credits
 */
final class UserResource extends AbstractResource
{
    /**
     * Get the current month's API credit usage.
     *
     * @return array<string, mixed>
     */
    public function apiUsage(): array
    {
        return $this->request('/v1/user/api_usage');
    }
}
