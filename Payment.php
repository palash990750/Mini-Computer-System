<?php
class Payment extends BaseModel
{
    public function incomeBetween(string $from, string $to): float
    {
        $stmt = $this->pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_date BETWEEN ? AND ?');
        $stmt->execute([$from, $to]);
        return (float)$stmt->fetchColumn();
    }
}
