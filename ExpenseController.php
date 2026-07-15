<?php
class ExpenseController
{
    public function index(): void
    {
        Auth::requireLogin();
        $expenses = Database::pdo()->query('SELECT * FROM expenses ORDER BY expense_date DESC, id DESC')->fetchAll();
        render('expenses/index', compact('expenses'));
    }

    public function create(): void
    {
        Auth::requireLogin();
        $stmt = Database::pdo()->prepare('INSERT INTO expenses (title,amount,expense_date,category,remarks) VALUES (?,?,?,?,?)');
        $stmt->execute([trim($_POST['title']), (float)$_POST['amount'], $_POST['expense_date'], trim($_POST['category'] ?? ''), trim($_POST['remarks'] ?? '')]);
        flash('success', 'Expense saved.');
        redirect('expenses');
    }
}
