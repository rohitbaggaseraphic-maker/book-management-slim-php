<?php

namespace App\Repositories;

use League\OAuth2\Server\Entities\RefreshTokenEntityInterface;
use League\OAuth2\Server\Repositories\RefreshTokenRepositoryInterface;
use App\Entities\RefreshTokenEntity;
use PDO;

/**
 * Class RefreshTokenRepository
 *
 * This repository handles persistence and validation of OAuth2 refresh tokens.
 * It implements the League OAuth2 Server's RefreshTokenRepositoryInterface.
 *
 * Responsibilities:
 * - Create new refresh token entities
 * - Store refresh tokens in the database
 * - Revoke (invalidate) refresh tokens
 * - Check if a refresh token is revoked
 */
class RefreshTokenRepository implements RefreshTokenRepositoryInterface
{
    /**
     * @var PDO Database connection
     */
    private PDO $pdo;

    /**
     * RefreshTokenRepository constructor.
     *
     * @param PDO $pdo PDO database connection
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Create a new refresh token entity instance.
     *
     * @return RefreshTokenEntityInterface
     */
    public function getNewRefreshToken(): RefreshTokenEntityInterface
    {
        return new RefreshTokenEntity();
    }

    /**
     * Persist a new refresh token into the database.
     *
     * @param RefreshTokenEntityInterface $refreshTokenEntity The refresh token entity
     */
    public function persistNewRefreshToken(RefreshTokenEntityInterface $refreshTokenEntity): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO oauth_refresh_tokens (id, access_token_id, revoked, expires_at, created_at, updated_at)
            VALUES (:id, :access_token_id, :revoked, :expires_at, :created_at, :updated_at)
        ');

        $stmt->execute([
            ':id' => $refreshTokenEntity->getIdentifier(),
            ':access_token_id' => $refreshTokenEntity->getAccessToken()->getIdentifier(),
            ':revoked' => 0,
            ':expires_at' => $refreshTokenEntity->getExpiryDateTime()->format('Y-m-d H:i:s'),
            ':created_at' => date('Y-m-d H:i:s'),
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Mark a refresh token as revoked.
     *
     * @param string $tokenId The refresh token ID
     */
    public function revokeRefreshToken($tokenId): void
    {
        $stmt = $this->pdo->prepare('UPDATE oauth_refresh_tokens SET revoked = 1 WHERE id = :id');
        $stmt->execute([':id' => $tokenId]);
    }

    /**
     * Check if a refresh token has been revoked.
     *
     * @param string $tokenId The refresh token ID
     * @return bool True if revoked (or not found), false if still valid
     */
    public function isRefreshTokenRevoked($tokenId): bool
    {
        $stmt = $this->pdo->prepare('SELECT revoked FROM oauth_refresh_tokens WHERE id = :id');
        $stmt->execute([':id' => $tokenId]);
        $result = $stmt->fetch();

        return $result ? (bool)$result['revoked'] : true;
    }
}
