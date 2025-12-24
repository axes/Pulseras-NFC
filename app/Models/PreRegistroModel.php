<?php
namespace App\Models;

/**
 * Modelo PreRegistro
 * ---------------------------------------
 * Guarda interesados (simulación)
 */
class PreRegistroModel extends BaseModel
{
    public function create(array $data): bool
    {
        return $this->db->prepare(
            "INSERT INTO pre_registros
             (name, email, phone, comuna)
             VALUES (:name, :email, :phone, :comuna)"
        )->execute($data);
    }
}
