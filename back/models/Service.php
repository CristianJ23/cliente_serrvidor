<?php
/**
 * Modelo de Servicio
 * 
 * Este modelo representa la capa de acceso a datos para los servicios.
 * Se ejecuta en el SERVIDOR y se comunica con la base de datos.
 */

require_once __DIR__ . '/../config/database.php';

class Service {
    private $db;

    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los servicios desde la base de datos
     * 
     * @return array Lista de servicios
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM services ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un servicio por ID
     * 
     * @param int $id ID del servicio
     * @return array|false Datos del servicio o false si no existe
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo servicio en la base de datos
     * 
     * @param array $data Datos del servicio
     * @return int ID del servicio creado
     */
    public function create($data) {
        $sql = "INSERT INTO services (name, unit_price, description) 
                VALUES (:name, :unit_price, :description)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'unit_price' => $data['unit_price'],
            'description' => $data['description'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un servicio existente
     * 
     * @param int $id ID del servicio
     * @param array $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update($id, $data) {
        $sql = "UPDATE services 
                SET name = :name, unit_price = :unit_price, description = :description
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'unit_price' => $data['unit_price'],
            'description' => $data['description'] ?? null
        ]);
    }

    /**
     * Elimina un servicio de la base de datos
     * 
     * @param int $id ID del servicio
     * @return bool True si se eliminó correctamente
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
