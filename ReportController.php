<?php
class ReportController
{
    public function index(): void
    {
        Auth::requireLogin();
        $pdo = Database::pdo();
        $from = $_GET['from'] ?? date('Y-m-01');
        $to = $_GET['to'] ?? date('Y-m-d');
        $status = $_GET['status'] ?? '';
        $params = [$from, $to];
        $where = 'WHERE w.work_date BETWEEN ? AND ?';
        if ($status !== '') {
            $where .= ' AND w.status=?';
            $params[] = $status;
        }
        $stmt = $pdo->prepare("SELECT w.*, c.name customer_name, c.mobile FROM work_records w JOIN customers c ON c.id=w.customer_id $where ORDER BY w.work_date DESC");
        $stmt->execute($params);
        $works = $stmt->fetchAll();
        $income = $pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_date BETWEEN ? AND ?');
        $income->execute([$from, $to]);
        $expense = $pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM expenses WHERE expense_date BETWEEN ? AND ?');
        $expense->execute([$from, $to]);
        $serviceWise = $pdo->prepare('SELECT work_type, COUNT(*) total, SUM(amount_charged) billed FROM work_records WHERE work_date BETWEEN ? AND ? GROUP BY work_type ORDER BY total DESC');
        $serviceWise->execute([$from, $to]);
        render('reports/index', ['works' => $works, 'from' => $from, 'to' => $to, 'status' => $status, 'income' => $income->fetchColumn(), 'expense' => $expense->fetchColumn(), 'serviceWise' => $serviceWise->fetchAll()]);
    }

    public function exportCsv(): void
    {
        Auth::requireLogin();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="work-report.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Work ID', 'Customer', 'Mobile', 'Service', 'Date', 'Status', 'Amount', 'Payment']);
        $rows = Database::pdo()->query('SELECT w.*, c.name customer_name, c.mobile FROM work_records w JOIN customers c ON c.id=w.customer_id ORDER BY w.id DESC')->fetchAll();
        foreach ($rows as $r) {
            fputcsv($out, [$r['work_code'], $r['customer_name'], $r['mobile'], $r['work_type'], $r['work_date'], $r['status'], $r['amount_charged'], $r['payment_status']]);
        }
        exit;
    }
}
