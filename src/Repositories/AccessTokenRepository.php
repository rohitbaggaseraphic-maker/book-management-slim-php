<?php

namespace App\Repositories;

use League\OAuth2\Server\Entities\AccessTokenEntityInterface;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Repositories\AccessTokenRepositoryInterface;
use App\Entities\AccessTokenEntity;
use PDO;

/**
 * Class AccessTokenRepository
 *
 * Implements the League OAuth2 Server's AccessTokenRepositoryInterface.
 * Responsible for creating, persisting, revoking, and validating OAuth2 access tokens.
 */
class AccessTokenRepository implements AccessTokenRepositoryInterface
{
    /**
     * @var PDO
     */
    private PDO $pdo;

    /**
     * AccessTokenRepository constructor.
     *
     * @param PDO $pdo PDO connection instance for database interaction
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Return a new AccessTokenEntity.
     *
     * Called by the OAuth2 server when issuing a new access token.
     *
     * @param ClientEntityInterface $clientEntity   The client requesting the token
     * @param array                 $scopes         The scopes assigned to the token
     * @param string|null           $userIdentifier The user identifier (if applicable)
     * @return AccessTokenEntityInterface
     */
    public function getNewToken(ClientEntityInterface $clientEntity, array $scopes, $userIdentifier = null): AccessTokenEntityInterface
    {
        $accessToken = new AccessTokenEntity();
        $accessToken->setClient($clientEntity);
        foreach ($scopes as $scope) {
            $accessToken->addScope($scope);
        }
        $accessToken->setUserIdentifier($userIdentifier);

        return $accessToken;
    }

    /**
     * Persist a new access token in the database.
     *
     * @param AccessTokenEntityInterface $accessTokenEntity The access token entity to persist
     */
    public function persistNewAccessToken(AccessTokenEntityInterface $accessTokenEntity): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO oauth_access_tokens (id, user_id, client_id, scopes, revoked, created_at, updated_at, expires_at)
            VALUES (:id, :user_id, :client_id, :scopes, :revoked, :created_at, :updated_at, :expires_at)
        ');

        $stmt->execute([
            ':id' => $accessTokenEntity->getIdentifier(),
            ':user_id' => $accessTokenEntity->getUserIdentifier(),
            ':client_id' => $accessTokenEntity->getClient()->getIdentifier(),
            ':scopes' => json_encode($accessTokenEntity->getScopes()),
            ':revoked' => 0,
            ':created_at' => date('Y-m-d H:i:s'),
            ':updated_at' => date('Y-m-d H:i:s'),
            ':expires_at' => $accessTokenEntity->getExpiryDateTime()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Mark an access token as revoked.
     *
     * @param string $tokenId The access token identifier
     */
    public function revokeAccessToken($tokenId): void
    {
        $stmt = $this->pdo->prepare('UPDATE oauth_access_tokens SET revoked = 1 WHERE id = :id');
        $stmt->execute([':id' => $tokenId]);
    }

    /**
     * Check if an access token has been revoked.
     *
     * @param string $tokenId The access token identifier
     * @return bool True if revoked or not found, false if valid
     */
    public function isAccessTokenRevoked($tokenId): bool
    {
        $stmt = $this->pdo->prepare('SELECT revoked FROM oauth_access_tokens WHERE id = :id');
        $stmt->execute([':id' => $tokenId]);
        $result = $stmt->fetch();

        return $result ? (bool)$result['revoked'] : true;
    }
}
