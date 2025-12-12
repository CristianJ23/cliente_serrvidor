<?php
/**
 * Modelo: Service
 * * Este modelo actúa como un cliente HTTP, comunicándose con un API RESTful
 * externo (el Backend) para gestionar la tabla 'services'.
 */

class Service {
    // URL base de tu API RESTful del Backend
    private const API_BASE_URL = 'http://tu-servidor-backend.com/api/services'; 

    /**
     * Función genérica para hacer peticiones cURL a la API
     * @param string $url URL completa de la API
     * @param string $method Método HTTP (GET, POST, PUT, DELETE)
     * @param array $data Datos a enviar (para POST/PUT)
     * @return array|bool Datos decodificados de la respuesta JSON o false en error
     */
    private function callApi($url, $method = 'GET', $data = []) {
        $ch = curl_init($url);
        
        // Configuración básica
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        // Configuración por método
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return json_decode($response, true);
        }
        
        // Manejo básico de errores de API
        // error_log("Error API ({$method} {$url}): HTTP {$httpCode} - Respuesta: {$response}");
        return false;
    }

    // OPERACIONES CRUD:
    
    public function getAll() {
        return $this->callApi(self::API_BASE_URL);
    }

    public function getById($id) {
        return $this->callApi(self::API_BASE_URL . '/' . $id);
    }

    public function create($data) {
        return $this->callApi(self::API_BASE_URL, 'POST', $data);
    }

    public function update($id, $data) {
        return $this->callApi(self::API_BASE_URL . '/' . $id, 'PUT', $data);
    }

    public function delete($id) {
        return $this->callApi(self::API_BASE_URL . '/' . $id, 'DELETE');
    }

    // Aquí ya no se necesita emailExists, si el API lo maneja, devolverá un error.
    // El controlador manejará la validación de errores del API.
}   