<?php

namespace App\Services;

use App\Repositories\BookRepository;

/**
 * Class BookService
 *
 * Provides business logic for managing books.
 * Acts as a layer between controllers and repositories,
 * ensuring controllers don’t directly depend on database logic.
 */
class BookService
{
    private BookRepository $bookRepository;

    /**
     * Constructor injection of BookRepository.
     *
     * @param BookRepository $bookRepository
     */
    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    /**
     * Create a new book.
     *
     * @param array $data Book data (e.g., ['title' => string, 'author' => string, ...])
     * @return array The inserted book record
     */
    public function createBook(array $data): array
    {
        return $this->bookRepository->insert($data);
    }

    /**
     * Get all books.
     *
     * @return array List of all books
     */
    public function getAllBooks(): array
    {
        return $this->bookRepository->getAll();
    }

    /**
     * Get a book by its ID.
     *
     * @param int $bookId
     * @return array|null Book data or null if not found
     */
    public function getBookById(int $bookId): ?array
    {
        return $this->bookRepository->findById($bookId);
    }

    /**
     * Check if a book exists by its ID.
     *
     * @param int $bookId
     * @return bool True if the book exists, false otherwise
     */
    public function bookExists(int $bookId): bool
    {
        return $this->bookRepository->findById($bookId) !== null;
    }
}
