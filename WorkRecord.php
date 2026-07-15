<?php
class WorkRecord extends BaseModel
{
    public function recent(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM work_records ORDER BY id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
