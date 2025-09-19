<?php

namespace App\Repositories;

use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Entities\ScopeEntityInterface;
use League\OAuth2\Server\Repositories\ScopeRepositoryInterface;
use App\Entities\ScopeEntity;

/**
 * Class ScopeRepository
 *
 * Handles OAuth2 scopes used for access control.
 * Scopes define the level of access a client or user has.
 *
 * This is a simple, in-memory implementation that defines a
 * few hardcoded scopes. In a real application, scopes might be
 * fetched from a database or configuration.
 */
class ScopeRepository implements ScopeRepositoryInterface
{
    /**
     * Get a scope entity by its identifier.
     *
     * @param string $identifier The scope identifier (e.g., "basic", "books", "analytics")
     * @return ScopeEntityInterface|null Returns a ScopeEntity if found, otherwise null
     */
    public function getScopeEntityByIdentifier($identifier): ?ScopeEntityInterface
    {
        $scopes = [
            'basic' => [
                'description' => 'Basic access to the application',
            ],
            'books' => [
                'description' => 'Access to book management',
            ],
            'analytics' => [
                'description' => 'Access to analytics data',
            ],
        ];

        if (!array_key_exists($identifier, $scopes)) {
            return null;
        }

        $scope = new ScopeEntity();
        $scope->setIdentifier($identifier);

        return $scope;
    }

    /**
     * Finalize scopes before issuing an access token.
     *
     * This method allows customization of which scopes are actually granted
     * based on grant type, client, or user.
     *
     * @param ScopeEntityInterface[] $scopes       Requested scopes
     * @param string                 $grantType    OAuth2 grant type (e.g., "password", "client_credentials")
     * @param ClientEntityInterface  $clientEntity The client requesting the token
     * @param string|null            $userIdentifier The identifier of the user (if applicable)
     * @return ScopeEntityInterface[] The finalized (approved) scopes
     */
    public function finalizeScopes(
        array $scopes,
        $grantType,
        ClientEntityInterface $clientEntity,
        $userIdentifier = null
    ): array {
        // Return the scopes as-is for this simple implementation
        return $scopes;
    }
}
