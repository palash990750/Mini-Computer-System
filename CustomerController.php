<?php

class CustomerController
{
    public function index(): void
    {
        Auth::requireLogin();

        $q = trim($_GET['q'] ?? '');

        $sql = "SELECT * FROM customers";
        $params = [];

        if ($q !== '') {
            $sql .= " WHERE
                name LIKE ?
                OR mobile LIKE ?
                OR customer_code LIKE ?";

            $params = [
                "%$q%",
                "%$q%",
                "%$q%"
            ];
        }

        $sql .= " ORDER BY id DESC";

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);

        render('customers/index', [
            'customers' => $stmt->fetchAll(),
            'q' => $q
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $pdo = Database::pdo();

                $stmt = $pdo->prepare("
                    INSERT INTO customers
                    (
                        customer_code,
                        name,
                        father_name,
                        mobile,
                        email,
                        address,
                        photo_path,
                        id_proof_path
                    )
                    VALUES
                    (
                        ?,?,?,?,?,?,?,?
                    )
                ");

                $stmt->execute([

                    next_code('CUST','customers','customer_code'),

                    trim($_POST['name']),
                    trim($_POST['father_name'] ?? ''),
                    trim($_POST['mobile']),
                    trim($_POST['email'] ?? ''),
                    trim($_POST['address'] ?? ''),

                    upload_file('photo','customers'),
                    upload_file('id_proof','ids')

                ]);

                flash('success','Customer Added Successfully.');

                redirect('customers');

            } catch(Throwable $e){

                flash('error',$e->getMessage());

            }

        }

        render('customers/form',[
            'customer'=>null
        ]);
    }

    public function edit(): void
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

        $stmt = $pdo->prepare("
            SELECT *
            FROM customers
            WHERE id=?
        ");

        $stmt->execute([$id]);

        $customer = $stmt->fetch();

        if(!$customer){

            flash('error','Customer Not Found.');

            redirect('customers');

        }

        if($_SERVER['REQUEST_METHOD']=='POST'){

            try{

                $photo = upload_file('photo','customers') ?: $customer['photo_path'];

                $idProof = upload_file('id_proof','ids') ?: $customer['id_proof_path'];

                $stmt = $pdo->prepare("
                    UPDATE customers
                    SET
                        name=?,
                        father_name=?,
                        mobile=?,
                        email=?,
                        address=?,
                        photo_path=?,
                        id_proof_path=?
                    WHERE id=?
                ");

                $stmt->execute([

                    trim($_POST['name']),
                    trim($_POST['father_name'] ?? ''),
                    trim($_POST['mobile']),
                    trim($_POST['email'] ?? ''),
                    trim($_POST['address'] ?? ''),
                    $photo,
                    $idProof,
                    $id

                ]);

                flash('success','Customer Updated.');

                redirect('customers');

            }catch(Throwable $e){

                flash('error',$e->getMessage());

            }

        }

        render('customers/form',compact('customer'));
    }

    public function view(): void
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $id = (int)($_GET['id'] ?? 0);

        if($id<=0){

            flash('error','Invalid Customer');

            redirect('customers');

        }

        $stmt = $pdo->prepare("
            SELECT *
            FROM customers
            WHERE id=?
        ");

        $stmt->execute([$id]);

        $customer = $stmt->fetch();

        if(!$customer){

            flash('error','Customer Not Found');

            redirect('customers');

        }

        $stmt = $pdo->prepare("
            SELECT *
            FROM work_records
            WHERE customer_id=?
            ORDER BY id DESC
        ");

        $stmt->execute([$id]);

        $works = $stmt->fetchAll();

        $stmt = $pdo->prepare("
            SELECT *
            FROM payments
            WHERE customer_id=?
            ORDER BY id DESC
        ");

        $stmt->execute([$id]);

        $payments = $stmt->fetchAll();

        $documents = [];

        try{

            $stmt = $pdo->prepare("
                SELECT *
                FROM customer_documents
                WHERE customer_id=?
                ORDER BY id DESC
            ");

            $stmt->execute([$id]);

            $documents = $stmt->fetchAll();

        }catch(Throwable $e){

            $documents=[];

        }

        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(amount_charged),0)
            FROM work_records
            WHERE customer_id=?
        ");

        $stmt->execute([$id]);

        $totalBill = (float)$stmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(amount),0)
            FROM payments
            WHERE customer_id=?
        ");

        $stmt->execute([$id]);

        $totalPaid = (float)$stmt->fetchColumn();

        $due = $totalBill - $totalPaid;

        render('customers/view',[
            'customer'=>$customer,
            'works'=>$works,
            'payments'=>$payments,
            'documents'=>$documents,
            'totalBill'=>$totalBill,
            'totalPaid'=>$totalPaid,
            'due'=>$due
        ]);
    }

    public function delete(): void
    {
        Auth::requireAdmin();

        $stmt = Database::pdo()->prepare("
            DELETE FROM customers
            WHERE id=?
        ");

        $stmt->execute([
            (int)$_POST['id']
        ]);

        flash('success','Customer Deleted.');

        redirect('customers');
    }
}