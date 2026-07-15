<?php
class Customer extends BaseModel
{
    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM customers ORDER BY id DESC')->fetchAll();
    }
}
