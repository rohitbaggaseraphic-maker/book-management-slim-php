<?php

namespace App\Services;

use App\Repositories\BookRepository;
use App\Repositories\BorrowLogRepository;
use App\Repositories\UserRepository;

/**
 * Class AnalyticsService
 *
 * Provides higher-level analytics features by orchestrating calls
 * to different repositories (Books, Borrow, Users).
 * 
 * This separates business logic from controllers and repositories,
 * following the Service Layer design pattern.
 */
class AnalyticsService
{
    private BookRepository $bookRepository;
    private BorrowLogRepository $borrowLogRepository;
    private UserRepository $userRepository;

    /**
     * Constructor injection of repositories
     *
     * @param BookRepository $bookRepository
     * @param BorrowLogRepository $borrowLogRepository
     * @param UserRepository $userRepository
     */
    public function __construct(
        BookRepository $bookRepository,
        BorrowLogRepository $borrowLogRepository,
        UserRepository $userRepository
    ) {
        $this->bookRepository = $bookRepository;
        $this->borrowLogRepository = $borrowLogRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get the most recent borrow log entry for each book.
     *
     * @return array List of latest borrow log entries per book
     */
    public function getLatestBorrowPerBook(): array
    {
        return $this->borrowLogRepository->getLatestBorrowPerBook();
    }

    /**
     * Get borrow ranking for users (e.g., first borrow, second borrow, etc.).
     *
     * @return array Ranking data per user across borrowed books
     */
    public function getBorrowRankPerUser(): array
    {
        return $this->borrowLogRepository->getBorrowRankPerUser();
    }

    /**
     * Get a summary of books, optionally filtered by search query.
     *
     * @param string|null $query Optional search string for filtering
     * @return array Book summary data
     */
    public function getBookSummary(?string $query): array
    {
        return $this->bookRepository->getBookSummary($query);
    }
}
