<?php

class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        // Dashboard Statistics
        $stats = [

            // Customers
            'customers' => $pdo->query("
                SELECT COUNT(*)
                FROM customers
            ")->fetchColumn(),

            // Total Works
            'works' => $pdo->query("
                SELECT COUNT(*)
                FROM work_records
            ")->fetchColumn(),

            // Pending Works
            'pending' => $pdo->query("
                SELECT COUNT(*)
                FROM work_records
                WHERE status <> 'Completed'
            ")->fetchColumn(),

            // Completed Works
            'completed' => $pdo->query("
                SELECT COUNT(*)
                FROM work_records
                WHERE status='Completed'
            ")->fetchColumn(),

            // Today's Income
            'today_income' => $pdo->query("
                SELECT COALESCE(SUM(amount),0)
                FROM payments
                WHERE payment_date = CURDATE()
            ")->fetchColumn(),

            // Monthly Income
            'month_income' => $pdo->query("
                SELECT COALESCE(SUM(amount),0)
                FROM payments
                WHERE YEAR(payment_date)=YEAR(CURDATE())
                AND MONTH(payment_date)=MONTH(CURDATE())
            ")->fetchColumn(),

            // Total Income
            'total_income' => $pdo->query("
                SELECT COALESCE(SUM(amount),0)
                FROM payments
            ")->fetchColumn(),

            // Today's Payment Count
            'today_payment' => $pdo->query("
                SELECT COUNT(*)
                FROM payments
                WHERE payment_date = CURDATE()
            ")->fetchColumn(),

            // Total Payment Count
            'total_payment' => $pdo->query("
                SELECT COUNT(*)
                FROM payments
            ")->fetchColumn(),

            // Pending Payments
            'pending_payment' => $pdo->query("
                SELECT COUNT(*)
                FROM work_records
                WHERE payment_status <> 'Paid'
            ")->fetchColumn(),

            // Total Expenses
            'total_expense' => $pdo->query("
                SELECT COALESCE(SUM(amount),0)
                FROM expenses
            ")->fetchColumn(),
        ];

        // Net Profit
        $stats['net_profit'] = $stats['total_income'] - $stats['total_expense'];

        // Recent Works
        $recent = $pdo->query("
            SELECT
                w.*,
                c.name AS customer_name
            FROM work_records w
            JOIN customers c
                ON c.id = w.customer_id
            ORDER BY w.id DESC
            LIMIT 10
        ")->fetchAll();

        // Alerts
        $alerts = $pdo->query("
            SELECT
                w.work_code,
                w.status,
                w.payment_status,
                w.delivery_date,
                c.name
            FROM work_records w
            JOIN customers c
                ON c.id = w.customer_id
            WHERE
                w.status <> 'Completed'
                OR w.payment_status <> 'Paid'
            ORDER BY
                w.delivery_date ASC
            LIMIT 10
        ")->fetchAll();

        render('dashboard/index', [
            'stats'   => $stats,
            'recent'  => $recent,
            'alerts'  => $alerts
        ]);
    }
}