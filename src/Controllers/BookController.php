<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Services\BookService;
use App\Services\BorrowService;

/**
 * Class BookController
 *
 * Handles all book-related operations:
 * - Adding new books
 * - Listing books
 * - Borrowing a book
 * - Viewing borrow history of a book
 */
class BookController
{
    /**
     * @var BookService
     */
    private BookService $bookService;

    /**
     * @var BorrowService
     */
    private BorrowService $borrowService;

    /**
     * BookController constructor.
     *
     * @param BookService   $bookService   Service for managing book data
     * @param BorrowService $borrowService Service for managing borrow operations
     */
    public function __construct(BookService $bookService, BorrowService $borrowService)
    {
        $this->bookService = $bookService;
        $this->borrowService = $borrowService;
    }

    /**
     * Add a new book to the system.
     *
     * Route: POST /books
     *
     * Expected request body (JSON):
     * {
     *   "bookTitle": "Book Name",
     *   "bookAuthor": "Author Name",
     *   "bookPublishYear": 2024
     * }
     *
     * @param Request  $request  PSR-7 Request containing book details
     * @param Response $response PSR-7 Response
     * @return Response JSON response with created book details
     */
    public function addBook(Request $request, Response $response): Response
    {
        $data = (array)$request->getParsedBody();

        if (empty($data['bookTitle'])) {
            $response->getBody()->write(json_encode(['error' => 'bookTitle is required']));
            return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }

        $book = $this->bookService->createBook($data);

        $response->getBody()->write(json_encode($book));
        return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
    }

    /**
     * Get the list of all books.
     *
     * Route: GET /books
     *
     * @param Request  $request  PSR-7 Request
     * @param Response $response PSR-7 Response
     * @return Response JSON response with all books
     */
    public function listBooks(Request $request, Response $response): Response
    {
        $books = $this->bookService->getAllBooks();

        $response->getBody()->write(json_encode($books));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Borrow a book by its ID.
     *
     * Route: POST /books/{bookId}/borrow
     *
     * @param Request  $request  PSR-7 Request (expects authenticated userId in attributes)
     * @param Response $response PSR-7 Response
     * @param int      $bookId   ID of the book to borrow
     * @return Response JSON response with borrow log or error
     */
    public function borrowBook(Request $request, Response $response, int $bookId): Response
    {
        $userId = $request->getAttribute('userId');

        if (!$userId) {
            $response->getBody()->write(json_encode(['error' => 'Unauthorized']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        // Check if book exists
        if (!$this->bookService->bookExists($bookId)) {
            $response->getBody()->write(json_encode(['error' => 'Book not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        try {
            $borrowLog = $this->borrowService->borrowBook($userId, $bookId);
            $response->getBody()->write(json_encode($borrowLog));
            return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()]));
            return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }
    }

    /**
     * List all borrows for a given book.
     *
     * Route: GET /books/{bookId}/borrows
     *
     * @param Request  $request  PSR-7 Request
     * @param Response $response PSR-7 Response
     * @param int      $bookId   ID of the book
     * @return Response JSON response with borrow history of the book
     */
    public function listBorrows(Request $request, Response $response, int $bookId): Response
    {
        // Check if book exists
        if (!$this->bookService->bookExists($bookId)) {
            $response->getBody()->write(json_encode(['error' => 'Book not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        $borrows = $this->borrowService->getBorrowsByBook($bookId);

        $response->getBody()->write(json_encode($borrows));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
