<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use League\OAuth2\Server\AuthorizationServer;


/**
 * Class AuthController
 *
 * Handles authentication-related actions such as issuing OAuth2 access tokens.
 * Uses the League OAuth2 Server library to manage token generation and validation.
 */
class AuthController
{
    /**
     * @var AuthorizationServer
     */
    private AuthorizationServer $authServer;

    /**
     * AuthController constructor.
     *
     * @param AuthorizationServer $authServer OAuth2 Authorization server instance
     */

    public function __construct(AuthorizationServer $authServer)
    {
        $this->authServer = $authServer;
    }

    /**
     * Generate an OAuth2 access token.
     *
     * Route: POST /api/token
     *
     * Expected request body (x-www-form-urlencoded):
     * - grant_type: string (e.g., "password", "client_credentials")
     * - client_id: string
     * - client_secret: string
     * - username: string 
     * - password: string 
     *
     * @param Request $request  PSR-7 Request object containing OAuth2 credentials
     * @param Response $response PSR-7 Response object
     * @return Response JSON response with access token or error details
     */
    public function token(Request $request, Response $response): Response
    {
        try {
            return $this->authServer->respondToAccessTokenRequest($request, $response);
        } catch (\League\OAuth2\Server\Exception\OAuthServerException $exception) {
            $payload = [
                'error' => $exception->getErrorType(),
                'message' => $exception->getMessage()
            ];
            $response->getBody()->write(json_encode($payload));
            return $response->withStatus($exception->getHttpStatusCode())
                ->withHeader('Content-Type', 'application/json');
        } catch (\Exception $exception) {
            $payload = [
                'error' => 'server_error',
                'message' => $exception->getMessage()
            ];
            $response->getBody()->write(json_encode($payload));
            return $response->withStatus(500)
                ->withHeader('Content-Type', 'application/json');
        }
    }
}
