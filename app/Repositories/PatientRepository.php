<?php
namespace App\Repositories;

use PDO;
use App\Core\Database;

class PatientRepository
{
    private PDO $db;

    public function __construct() 
    {
        $this->db = Database::getConnection();
    }


    public function getAll(): array
    {
        $sql = "SELECT * FROM patients ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM patients WHERE full_name LIKE :kw OR email LIKE :kw ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['kw' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $dir): array
    {
        $allowedSorts = ['id', 'full_name', 'email', 'created_at'];
        $allowedDirs = ['asc', 'desc'];

        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $dir = in_array(strtolower($dir), $allowedDirs, true) ? $dir : 'desc';

        $sql = "SELECT * FROM patients WHERE full_name LIKE :kw1 OR email LIKE :kw2 ORDER BY {$sort} {$dir} LIMIT :lim OFFSET :off";

        $stmt = $this->db->prepare($sql);
        
        $stmt->bindValue(':kw1', "%$keyword%", PDO::PARAM_STR);
        $stmt->bindValue(':kw2', "%$keyword%", PDO::PARAM_STR);
        
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO patients (full_name, email, phone) VALUES (:name, :email, :phone)";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'name'  => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone']
            ]);
        } catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                throw new \Exception('DUPLICATE_EMAIL');
            }
            throw $e;
        }
    }
}