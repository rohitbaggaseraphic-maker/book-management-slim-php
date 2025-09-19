<?php

namespace App\Repositories;

use PDO;

/**
 * Class BookRepository
 *
 * Handles database interactions for the `books` table, including:
 * - Creating new books
 * - Retrieving all books
 * - Finding a book by ID
 * - Getting summary analytics (borrow count and last borrower)
 */
class BookRepository
{
    /**
     * @var PDO
     */
    private PDO $pdo;

    /**
     * BookRepository constructor.
     *
     * @param PDO $pdo PDO instance for database connection
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Insert a new book record.
     *
     * @param array $data Associative array with keys:
     *                    - bookTitle (string, required)
     *                    - bookAuthor (string|null, optional)
     *                    - bookPublishYear (int|null, optional)
     * @return array The newly inserted book record
     */
    public function insert(array $data): array
    {
        $stmt = $this->pdo->prepare('INSERT INTO books (bookTitle, bookAuthor, bookPublishYear) VALUES (:title, :author, :year)');
        $stmt->execute([
            ':title' => $data['bookTitle'],
            ':author' => $data['bookAuthor'] ?? null,
            ':year' => $data['bookPublishYear'] ?? null,
        ]);
        $id = (int)$this->pdo->lastInsertId();

        return $this->findById($id);
    }

    /**
     * Retrieve all books.
     *
     * @return array List of all books in the database
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM books');
        return $stmt->fetchAll();
    }

    /**
     * Find a book by its ID.
     *
     * @param int $bookId Book ID
     * @return array|null Book record as associative array, or null if not found
     */
    public function findById(int $bookId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM books WHERE bookId = :id');
        $stmt->execute([':id' => $bookId]);
        $book = $stmt->fetch();
        return $book ?: null;
    }

    /**
     * Get a summary of books including borrow counts and last borrower.
     *
     * - If a query is provided, performs a full-text search on book title & author.
     * - Returns borrow count and latest borrower for each book.
     *
     * @param string|null $query Optional search term for book title/author
     * @return array Summary of books with borrow statistics
     */
    public function getBookSummary(?string $query): array
    {
        if ($query) {
            $stmt = $this->pdo->prepare("
                SELECT b.bookId, b.bookTitle, b.bookAuthor, b.bookPublishYear,
                       COUNT(bl.borrowLogId) AS borrowCount,
                       latest_borrow.username AS lastBorrowedBy
                FROM books b
                LEFT JOIN borrowlog bl ON b.bookId = bl.bookId
                LEFT JOIN (
                    SELECT bl2.bookId, u.username, bl2.borrowLogDateTime,
                           ROW_NUMBER() OVER (PARTITION BY bl2.bookId ORDER BY bl2.borrowLogDateTime DESC) as rn
                    FROM borrowlog bl2
                    JOIN users u ON bl2.userId = u.userId
                ) latest_borrow ON b.bookId = latest_borrow.bookId AND latest_borrow.rn = 1
                WHERE MATCH(b.bookTitle, b.bookAuthor) AGAINST (:query IN BOOLEAN MODE)
                GROUP BY b.bookId, b.bookTitle, b.bookAuthor, b.bookPublishYear, latest_borrow.username
            ");
            $stmt->execute([':query' => $query]);
        } else {
            $stmt = $this->pdo->query("
                SELECT b.bookId, b.bookTitle, b.bookAuthor, b.bookPublishYear,
                       COUNT(bl.borrowLogId) AS borrowCount,
                       latest_borrow.username AS lastBorrowedBy
                FROM books b
                LEFT JOIN borrowlog bl ON b.bookId = bl.bookId
                LEFT JOIN (
                    SELECT bl2.bookId, u.username, bl2.borrowLogDateTime,
                           ROW_NUMBER() OVER (PARTITION BY bl2.bookId ORDER BY bl2.borrowLogDateTime DESC) as rn
                    FROM borrowlog bl2
                    JOIN users u ON bl2.userId = u.userId
                ) latest_borrow ON b.bookId = latest_borrow.bookId AND latest_borrow.rn = 1
                GROUP BY b.bookId, b.bookTitle, b.bookAuthor, b.bookPublishYear, latest_borrow.username
            ");
        }

        return $stmt->fetchAll();
    }
}
