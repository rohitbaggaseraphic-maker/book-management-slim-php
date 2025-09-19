<?php

namespace App\Services;

use App\Repositories\BorrowLogRepository;

/**
 * Class BorrowService
 *
 * Handles the business logic around borrowing books.
 * Provides an abstraction over BorrowLogRepository.
 */
class BorrowService
{
    private BorrowLogRepository $borrowLogRepository;

    /**
     * Constructor injection of BorrowLogRepository.
     *
     * @param BorrowLogRepository $borrowLogRepository
     */
    public function __construct(BorrowLogRepository $borrowLogRepository)
    {
        $this->borrowLogRepository = $borrowLogRepository;
    }

    /**
     * Borrow a book for a specific user.
     *
     * @param int $userId ID of the user borrowing the book
     * @param int $bookId ID of the book being borrowed
     * @return array The created borrow log record
     */
    public function borrowBook(int $userId, int $bookId): array
    {
        return $this->borrowLogRepository->insert([
            'userId' => $userId,
            'bookId' => $bookId,
            'borrowLogDateTime' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get all borrow logs for a specific book.
     *
     * @param int $bookId ID of the book
     * @return array List of borrow logs including user info
     */
    public function getBorrowsByBook(int $bookId): array
    {
        return $this->borrowLogRepository->getByBookId($bookId);
    }
}
