<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Services\AnalyticsService;

/**
 * Class AnalyticsController
 *
 * Handles analytics-related API endpoints such as:
 * - Latest borrow entry per book
 * - Borrow ranking per user
 * - Book summary reports
 *
 * Uses OAuth authentication to validate user access before returning data.
 */
class AnalyticsController
{
    /**
     * @var AnalyticsService
     */
    private AnalyticsService $analyticsService;

    /**
     * AnalyticsController constructor.
     *
     * @param AnalyticsService $analyticsService Service for fetching analytics data
     */
    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Fetch the latest borrow entry for each book.
     *
     * Route: GET /analytics/latest-borrow-per-book
     *
     * @param Request $request  PSR-7 Request object
     * @param Response $response PSR-7 Response object
     * @return Response JSON response containing latest borrow details per book
     */
    public function latestBorrowPerBook(Request $request, Response $response): Response
    {
        // Extract userId from OAuth token attributes (for security validation)
        $userId = $request->getAttribute('oauth_user_id');
        if (!$userId) {
            $response->getBody()->write(json_encode(['error' => 'Authentication required']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $data = $this->analyticsService->getLatestBorrowPerBook();

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Fetch borrow ranking of users (per book).
     *
     * Route: GET /analytics/borrow-rank-per-user
     *
     * @param Request $request  PSR-7 Request object
     * @param Response $response PSR-7 Response object
     * @return Response JSON response containing borrow ranks per user
     */
    public function borrowRankPerUser(Request $request, Response $response): Response
    {
        // Extract userId from OAuth token attributes (for security validation)
        $userId = $request->getAttribute('oauth_user_id');
        if (!$userId) {
            $response->getBody()->write(json_encode(['error' => 'Authentication required']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $data = $this->analyticsService->getBorrowRankPerUser();

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Fetch summary of books based on search query (if provided).
     *
     * Route: GET /analytics/book-summary
     *
     * @param Request $request  PSR-7 Request object
     * @param Response $response PSR-7 Response object
     * @return Response JSON response containing book summary results
     */
    public function bookSummary(Request $request, Response $response): Response
    {
        // Extract userId from OAuth token attributes (for security validation)
        $userId = $request->getAttribute('oauth_user_id');
        if (!$userId) {
            $response->getBody()->write(json_encode(['error' => 'Authentication required']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $queryParams = $request->getQueryParams();
        $query = $queryParams['query'] ?? null;

        $data = $this->analyticsService->getBookSummary($query);

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
