<?php
/**
 * Modelo para manejar libros
 */
class Book {
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        require_once __DIR__ . '/../core/Database.php';
        $this->db = new Database();
    }
    
    // Obtener todos los libros con información del autor
    public function getAll() {
        $sql = "SELECT b.*, a.first_name, a.last_name 
                FROM BOOKS b 
                JOIN AUTHORS a ON b.id_author = a.id_author 
                ORDER BY b.title";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener libro por ID
    public function getById($id) {
        $sql = "SELECT b.*, a.first_name, a.last_name 
                FROM BOOKS b 
                JOIN AUTHORS a ON b.id_author = a.id_author 
                WHERE b.id_book = :id";
        $stmt = $this->db->executeQuery($sql, ['id' => $id]);
        return $stmt->fetch();
    }
    
    // Verificar si ISBN ya existe
    public function isbnExists($isbn, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM BOOKS WHERE isbn = :isbn";
        $params = ['isbn' => $isbn];
        
        if ($excludeId) {
            $sql .= " AND id_book != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->executeQuery($sql, $params);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    // Crear nuevo libro
    public function create($bookData) {
        // Verificar si ISBN ya existe
        if ($this->isbnExists($bookData['isbn'])) {
            throw new Exception("El ISBN ya está registrado en el sistema");
        }
        
        $sql = "INSERT INTO BOOKS (isbn, title, publication_year, id_author) 
                VALUES (:isbn, :title, :publication_year, :id_author)";
        
        $params = [
            'isbn' => $bookData['isbn'],
            'title' => $bookData['title'],
            'publication_year' => $bookData['publication_year'] ?: null,
            'id_author' => $bookData['id_author']
        ];
        
        $result = $this->db->executeQuery($sql, $params);
        return $result->rowCount() > 0;
    }
    
    // Actualizar libro
    public function update($id, $bookData) {
        // Verificar si ISBN ya existe (excluyendo el libro actual)
        if ($this->isbnExists($bookData['isbn'], $id)) {
            throw new Exception("El ISBN ya está registrado en el sistema");
        }
        
        $sql = "UPDATE BOOKS SET isbn = :isbn, title = :title, 
                publication_year = :publication_year, id_author = :id_author 
                WHERE id_book = :id";
        
        $params = [
            'isbn' => $bookData['isbn'],
            'title' => $bookData['title'],
            'publication_year' => $bookData['publication_year'] ?: null,
            'id_author' => $bookData['id_author'],
            'id' => $id
        ];
        
        $result = $this->db->executeQuery($sql, $params);
        return $result->rowCount() > 0;
    }
    
    // Eliminar libro (con verificación de préstamos)
    public function delete($id) {
        // Verificar si el libro tiene préstamos activos
        $sqlCheck = "SELECT COUNT(*) as loan_count FROM LOANS WHERE id_book = :id AND return_date IS NULL";
        $stmtCheck = $this->db->executeQuery($sqlCheck, ['id' => $id]);
        $result = $stmtCheck->fetch();
        
        if ($result['loan_count'] > 0) {
            throw new Exception("No se puede eliminar el libro porque tiene préstamos activos");
        }
        
        $sql = "DELETE FROM BOOKS WHERE id_book = :id";
        $result = $this->db->executeQuery($sql, ['id' => $id]);
        return $result->rowCount() > 0;
    }
    
    // Obtener todos los autores (para dropdown)
    public function getAuthors() {
        $sql = "SELECT id_author, first_name, last_name FROM AUTHORS ORDER BY last_name, first_name";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Buscar libros
    public function search($searchTerm) {
        $sql = "SELECT b.*, a.first_name, a.last_name 
                FROM BOOKS b 
                JOIN AUTHORS a ON b.id_author = a.id_author 
                WHERE b.title LIKE :search OR b.isbn LIKE :search 
                OR a.first_name LIKE :search OR a.last_name LIKE :search 
                ORDER BY b.title";
        $stmt = $this->db->executeQuery($sql, ['search' => "%$searchTerm%"]);
        return $stmt->fetchAll();
    }
}