<?php
/**
 * Modelo para manejar autores
 */
class Author {
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        require_once __DIR__ . '/../core/Database.php';
        $this->db = new Database();
    }
    
    // Obtener todos los autores
    public function getAll() {
        $sql = "SELECT * FROM AUTHORS ORDER BY last_name, first_name";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener autor por ID
    public function getById($id) {
        $sql = "SELECT * FROM AUTHORS WHERE id_author = :id";
        $stmt = $this->db->executeQuery($sql, ['id' => $id]);
        return $stmt->fetch();
    }
    
    // Crear nuevo autor
    public function create($authorData) {
        $sql = "INSERT INTO AUTHORS (first_name, last_name, nationality) 
                VALUES (:first_name, :last_name, :nationality)";
        
        $params = [
            'first_name' => $authorData['first_name'],
            'last_name' => $authorData['last_name'],
            'nationality' => $authorData['nationality']
        ];
        
        $result = $this->db->executeQuery($sql, $params);
        return $result->rowCount() > 0;
    }
    
    // Actualizar autor
    public function update($id, $authorData) {
        $sql = "UPDATE AUTHORS SET first_name = :first_name, last_name = :last_name, 
                nationality = :nationality WHERE id_author = :id";
        
        $params = [
            'first_name' => $authorData['first_name'],
            'last_name' => $authorData['last_name'],
            'nationality' => $authorData['nationality'],
            'id' => $id
        ];
        
        $result = $this->db->executeQuery($sql, $params);
        return $result->rowCount() > 0;
    }
    
    // Eliminar autor (con verificación de libros)
    public function delete($id) {
        // Verificar si el autor tiene libros
        $sqlCheck = "SELECT COUNT(*) as book_count FROM BOOKS WHERE id_author = :id";
        $stmtCheck = $this->db->executeQuery($sqlCheck, ['id' => $id]);
        $result = $stmtCheck->fetch();
        
        if ($result['book_count'] > 0) {
            throw new Exception("No se puede eliminar el autor porque tiene libros asociados");
        }
        
        $sql = "DELETE FROM AUTHORS WHERE id_author = :id";
        $result = $this->db->executeQuery($sql, ['id' => $id]);
        return $result->rowCount() > 0;
    }
    
    // Buscar autores por nombre
    public function search($searchTerm) {
        $sql = "SELECT * FROM AUTHORS 
                WHERE first_name LIKE :search OR last_name LIKE :search 
                ORDER BY last_name, first_name";
        $stmt = $this->db->executeQuery($sql, ['search' => "%$searchTerm%"]);
        return $stmt->fetchAll();
    }
}