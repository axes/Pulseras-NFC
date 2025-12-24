<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Modelo base
 * ---------------------------------------
 * Todos los modelos heredan esta clase
 */
abstract class BaseModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }
}
