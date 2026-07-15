<?php

class PaymentController
{
    public function index(): void
    {
        Auth::requireLogin();

        $payments = Database::pdo()->query("
            SELECT
                p.*,
                c.name AS customer_name,
                w.work_code,
                w.amount_charged
            FROM payments p
            JOIN customers c ON c.id = p.customer_id
            JOIN work_records w ON w.id = p.work_id
            ORDER BY p.id DESC
        ")->fetchAll();

        $works = Database::pdo()->query("
            SELECT
                w.id,
                w.work_code,
                w.work_type,
                w.amount_charged,
                c.name AS customer_name
            FROM work_records w
            JOIN customers c ON c.id = w.customer_id
            ORDER BY w.id DESC
        ")->fetchAll();

        render('payments/index', compact('payments', 'works'));
    }

    public function create(): void
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $work = $pdo->prepare("SELECT * FROM work_records WHERE id=?");
        $work->execute([(int)$_POST['work_id']]);

        $w = $work->fetch();

        if (!$w) {
            exit("Work not found.");
        }

        $stmt = $pdo->prepare("
            INSERT INTO payments
            (
                work_id,
                customer_id,
                amount,
                payment_mode,
                transaction_id,
                payment_date,
                remarks,
                received_by
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([
            $w['id'],
            $w['customer_id'],
            (float)$_POST['amount'],
            trim($_POST['payment_mode']),
            trim($_POST['transaction_id'] ?? ''),
            $_POST['payment_date'],
            trim($_POST['remarks'] ?? ''),
            Auth::user()['id']
        ]);

        $paid = $pdo->prepare("
            SELECT COALESCE(SUM(amount),0)
            FROM payments
            WHERE work_id=?
        ");

        $paid->execute([$w['id']]);

        $status = ((float)$paid->fetchColumn() >= (float)$w['amount_charged'])
            ? "Paid"
            : "Partial";

        $upd = $pdo->prepare("
            UPDATE work_records
            SET payment_status=?
            WHERE id=?
        ");

        $upd->execute([$status, $w['id']]);

        flash("success", "Payment Saved Successfully.");

        redirect("payments");
    }

    public function receipt(): void
    {
        Auth::requireLogin();

        $stmt = Database::pdo()->prepare("
            SELECT
                p.*,
                c.customer_code,
                c.name,
                c.mobile,
                w.work_code,
                w.work_type
            FROM payments p
            JOIN customers c
                ON c.id = p.customer_id
            JOIN work_records w
                ON w.id = p.work_id
            WHERE p.id=?
        ");

        $stmt->execute([(int)$_GET['id']]);

        $payment = $stmt->fetch();

        if (!$payment) {
            exit("Receipt not found.");
        }

        render('payments/receipt', compact('payment'));
    }
}