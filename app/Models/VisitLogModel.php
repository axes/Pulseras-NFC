<?php
namespace App\Models;

/**
 * Modelo VisitLog
 * ---------------------------------------
 * Registra accesos públicos a fichas
 */
class VisitLogModel extends BaseModel
{
    public function log(array $data): bool
    {
        $sql = "
            INSERT INTO visitas
            (ficha_id, ip, user_agent, referer, is_mobile)
            VALUES
            (:ficha_id, :ip, :user_agent, :referer, :is_mobile)
        ";

        return $this->db->prepare($sql)->execute($data);
    }

    public function latest(int $limit = 20): array
    {
        return $this->db
            ->query("
                SELECT v.*, f.full_name
                FROM visitas v
                JOIN fichas f ON f.id = v.ficha_id
                ORDER BY v.visited_at DESC
                LIMIT {$limit}
            ")
            ->fetchAll();
    }
}
