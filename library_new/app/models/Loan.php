<?php
/**
 * Modelo para manejar préstamos
 */
class Loan {
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        require_once __DIR__ . '/../core/Database.php';
        $this->db = new Database();
    }
    
    // Obtener todos los préstamos activos con información de libro y usuario
    public function getActiveLoans() {
        $sql = "SELECT l.*, b.title, b.isbn, u.username, u.full_name as user_name,
                       a.first_name, a.last_name
                FROM LOANS l 
                JOIN BOOKS b ON l.id_book = b.id_book 
                JOIN USERS u ON l.id_user = u.id_user
                JOIN AUTHORS a ON b.id_author = a.id_author
                WHERE l.return_date IS NULL 
                ORDER BY l.loan_date DESC";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener historial completo de préstamos
    public function getAllLoans() {
        $sql = "SELECT l.*, b.title, b.isbn, u.username, u.full_name as user_name,
                       a.first_name, a.last_name
                FROM LOANS l 
                JOIN BOOKS b ON l.id_book = b.id_book 
                JOIN USERS u ON l.id_user = u.id_user
                JOIN AUTHORS a ON b.id_author = a.id_author
                ORDER BY l.loan_date DESC";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener préstamos de un usuario específico
    public function getUserLoans($userId) {
        $sql = "SELECT l.*, b.title, b.isbn, a.first_name, a.last_name
                FROM LOANS l 
                JOIN BOOKS b ON l.id_book = b.id_book 
                JOIN AUTHORS a ON b.id_author = a.id_author
                WHERE l.id_user = :user_id 
                ORDER BY l.loan_date DESC";
        $stmt = $this->db->executeQuery($sql, ['user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    // Verificar si un libro está prestado actualmente
    public function isBookLoaned($bookId) {
        $sql = "SELECT COUNT(*) as count FROM LOANS 
                WHERE id_book = :book_id AND return_date IS NULL";
        $stmt = $this->db->executeQuery($sql, ['book_id' => $bookId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    // Obtener libros disponibles para préstamo
    public function getAvailableBooks() {
        $sql = "SELECT b.*, a.first_name, a.last_name
                FROM BOOKS b 
                JOIN AUTHORS a ON b.id_author = a.id_author
                WHERE b.id_book NOT IN (
                    SELECT id_book FROM LOANS WHERE return_date IS NULL
                )
                ORDER BY b.title";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener todos los usuarios (para dropdown)
    public function getUsers() {
        $sql = "SELECT id_user, username, full_name FROM USERS ORDER BY full_name";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Crear nuevo préstamo
    public function create($loanData) {
        // Verificar si el libro ya está prestado
        if ($this->isBookLoaned($loanData['id_book'])) {
            throw new Exception("El libro ya está prestado actualmente");
        }
        
        $sql = "INSERT INTO LOANS (id_book, id_user, loan_date, status) 
                VALUES (:id_book, :id_user, :loan_date, 'active')";
        
        $params = [
            'id_book' => $loanData['id_book'],
            'id_user' => $loanData['id_user'],
            'loan_date' => $loanData['loan_date']
        ];
        
        $result = $this->db->executeQuery($sql, $params);
        return $result->rowCount() > 0;
    }
    
    // Registrar devolución de libro
    public function returnBook($loanId) {
        $sql = "UPDATE LOANS SET return_date = CURDATE(), status = 'returned' 
                WHERE id_loan = :id_loan AND return_date IS NULL";
        
        $result = $this->db->executeQuery($sql, ['id_loan' => $loanId]);
        return $result->rowCount() > 0;
    }
    
    // Obtener estadísticas básicas
    public function getStats() {
        $stats = [];
        
        // Total préstamos activos
        $sql = "SELECT COUNT(*) as count FROM LOANS WHERE return_date IS NULL";
        $stmt = $this->db->executeQuery($sql);
        $stats['active_loans'] = $stmt->fetch()['count'];
        
        // Total préstamos históricos
        $sql = "SELECT COUNT(*) as count FROM LOANS";
        $stmt = $this->db->executeQuery($sql);
        $stats['total_loans'] = $stmt->fetch()['count'];
        
        // Libro más prestado
        $sql = "SELECT b.title, COUNT(*) as loan_count 
                FROM LOANS l 
                JOIN BOOKS b ON l.id_book = b.id_book 
                GROUP BY l.id_book 
                ORDER BY loan_count DESC 
                LIMIT 1";
        $stmt = $this->db->executeQuery($sql);
        $stats['most_borrowed'] = $stmt->fetch();
        
        return $stats;
    }
}