<?php
namespace App\Models;

/**
 * Modelo Ficha
 * ---------------------------------------
 * CRUD básico de fichas NFC
 */
class FichaModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->db
            ->query("SELECT * FROM fichas ORDER BY created_at DESC")
            ->fetchAll();
    }

    public function getByTutor(string $tutor): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM fichas WHERE tutor_username = :tutor"
        );
        $stmt->execute(['tutor' => $tutor]);
        return $stmt->fetchAll();
    }

    public function find(string $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM fichas WHERE id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO fichas
            (id, full_name, birthdate, emergency_phone, contact_name,
             relationship, allergies, notes, tutor_username)
            VALUES
            (:id, :full_name, :birthdate, :emergency_phone, :contact_name,
             :relationship, :allergies, :notes, :tutor_username)
        ";

        return $this->db->prepare($sql)->execute($data);
    }

    public function update(string $id, array $data): bool
    {
        $data['id'] = $id;

        $sql = "
            UPDATE fichas SET
              full_name = :full_name,
              birthdate = :birthdate,
              emergency_phone = :emergency_phone,
              contact_name = :contact_name,
              relationship = :relationship,
              allergies = :allergies,
              notes = :notes,
              tutor_username = :tutor_username
            WHERE id = :id
        ";

        return $this->db->prepare($sql)->execute($data);
    }

    public function delete(string $id): bool
    {
        return $this->db
            ->prepare("DELETE FROM fichas WHERE id = :id")
            ->execute(['id' => $id]);
    }
}
