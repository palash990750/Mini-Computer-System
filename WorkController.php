<?php

class WorkController
{
    /**
     * Load dropdown lists
     */
    private function lists(): array
    {
        $pdo = Database::pdo();

        return [
            'customers' => $pdo->query("
                SELECT id, customer_code, name, mobile
                FROM customers
                ORDER BY name
            ")->fetchAll(),

            'services' => $pdo->query("
                SELECT *
                FROM services
                WHERE active = 1
                ORDER BY name
            ")->fetchAll(),
        ];
    }

    /**
     * Work List
     */
    public function index(): void
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $q = trim($_GET['q'] ?? '');

        $sql = "
            SELECT
                w.*,
                c.customer_code,
                c.name AS customer_name,
                c.mobile
            FROM work_records w
            INNER JOIN customers c
                ON c.id = w.customer_id
        ";

        $params = [];

        if ($q !== '') {

            $sql .= "
                WHERE
                    c.name LIKE ?
                    OR c.mobile LIKE ?
                    OR c.customer_code LIKE ?
                    OR w.work_code LIKE ?
                    OR w.work_type LIKE ?
                    OR w.work_date = ?
            ";

            $params = [
                "%{$q}%",
                "%{$q}%",
                "%{$q}%",
                "%{$q}%",
                "%{$q}%",
                $q
            ];
        }

        $sql .= " ORDER BY w.id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render('works/index', [
            'works' => $stmt->fetchAll(),
            'q'     => $q
        ]);
    }

    /**
     * Add Work
     */
    public function create(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->save();

            flash('success', 'Work record added successfully.');

            redirect('works');
        }

        render('works/form', array_merge(
            $this->lists(),
            ['work' => null]
        ));
    }

    /**
     * Edit Work
     */
    public function edit(): void
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

        $stmt = $pdo->prepare("
            SELECT *
            FROM work_records
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $work = $stmt->fetch();

        if (!$work) {

            flash('error', 'Work record not found.');

            redirect('works');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->save($id);

            flash('success', 'Work updated successfully.');

            redirect('works');
        }

        render('works/form', array_merge(
            $this->lists(),
            ['work' => $work]
        ));
    }

    /**
     * Insert / Update
     */
    private function save(?int $id = null): void
    {
        $pdo = Database::pdo();

        $customerId = (int)($_POST['customer_id'] ?? 0);

        if ($customerId <= 0) {
            flash('error', 'Please select a customer.');
            redirect('works/create');
        }

        $serviceId = (int)($_POST['service_id'] ?? 0);

        $workType = trim($_POST['work_type'] ?? '');

        if ($serviceId > 0 && $workType === '') {

            $stmt = $pdo->prepare("
                SELECT name
                FROM services
                WHERE id = ?
            ");

            $stmt->execute([$serviceId]);

            $workType = (string)$stmt->fetchColumn();
        }

        $description = trim($_POST['description'] ?? '');

        $workDate = $_POST['work_date'] ?? date('Y-m-d');

        $status = $_POST['status'] ?? 'Pending';

        $amount = (float)($_POST['amount_charged'] ?? 0);

        $paymentStatus = $_POST['payment_status'] ?? 'Pending';

        $deliveryDate = !empty($_POST['delivery_date'])
            ? $_POST['delivery_date']
            : null;

        $remarks = trim($_POST['remarks'] ?? '');

        $data = [
            $customerId,
            $serviceId ?: null,
            $workType,
            $description,
            $workDate,
            $status,
            $amount,
            $paymentStatus,
            $deliveryDate,
            $remarks
        ];

        if ($id) {

            $stmt = $pdo->prepare("
                UPDATE work_records
                SET
                    customer_id=?,
                    service_id=?,
                    work_type=?,
                    description=?,
                    work_date=?,
                    status=?,
                    amount_charged=?,
                    payment_status=?,
                    delivery_date=?,
                    remarks=?
                WHERE id=?
            ");

            $stmt->execute([
                ...$data,
                $id
            ]);

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO work_records
                (
                    work_code,
                    customer_id,
                    service_id,
                    work_type,
                    description,
                    work_date,
                    status,
                    amount_charged,
                    payment_status,
                    delivery_date,
                    remarks,
                    created_by
                )
                VALUES
                (
                    ?,?,?,?,?,?,?,?,?,?,?,?
                )
            ");

            $stmt->execute([
                next_code('WORK', 'work_records', 'work_code'),
                ...$data,
                Auth::user()['id']
            ]);
        }
    }

    /**
     * Delete
     */
    public function delete(): void
    {
        Auth::requireAdmin();

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {

            flash('error', 'Invalid work record.');

            redirect('works');
        }

        $stmt = Database::pdo()->prepare("
            DELETE FROM work_records
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        flash('success', 'Work record deleted successfully.');

        redirect('works');
    }
}