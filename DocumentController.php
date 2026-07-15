<?php
class DocumentController
{
    public function index(): void
    {
        Auth::requireLogin();
        $docs = Database::pdo()->query('SELECT d.*, c.customer_code, c.name customer_name, w.work_code FROM documents d JOIN customers c ON c.id=d.customer_id LEFT JOIN work_records w ON w.id=d.work_id ORDER BY d.id DESC')->fetchAll();
        $customers = Database::pdo()->query('SELECT id, customer_code, name FROM customers ORDER BY name')->fetchAll();
        $works = Database::pdo()->query('SELECT id, work_code, work_type FROM work_records ORDER BY id DESC')->fetchAll();
        render('documents/index', compact('docs', 'customers', 'works'));
    }

    public function upload(): void
    {
        Auth::requireLogin();
        try {
            $path = upload_file('document', 'documents');
            $ext = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
            $stmt = Database::pdo()->prepare('INSERT INTO documents (customer_id,work_id,title,file_path,original_name,file_type,file_size,uploaded_by) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([(int)$_POST['customer_id'], $_POST['work_id'] ?: null, trim($_POST['title']), $path, $_FILES['document']['name'], $ext, (int)$_FILES['document']['size'], Auth::user()['id']]);
            flash('success', 'Document uploaded.');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('documents');
    }

    public function replace(): void
    {
        Auth::requireLogin();
        $pdo = Database::pdo();
        $id = (int)$_POST['id'];
        $old = $pdo->prepare('SELECT * FROM documents WHERE id=?');
        $old->execute([$id]);
        $doc = $old->fetch() ?: exit('Document not found.');
        try {
            $path = upload_file('document', 'documents');
            $ext = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
            $stmt = $pdo->prepare('INSERT INTO documents (customer_id,work_id,title,file_path,original_name,file_type,file_size,version_no,replaced_document_id,uploaded_by) VALUES (?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$doc['customer_id'], $doc['work_id'], $doc['title'], $path, $_FILES['document']['name'], $ext, (int)$_FILES['document']['size'], $doc['version_no'] + 1, $id, Auth::user()['id']]);
            flash('success', 'Document replaced and old version kept in history.');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('documents');
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        $stmt = Database::pdo()->prepare('DELETE FROM documents WHERE id=?');
        $stmt->execute([(int)$_POST['id']]);
        flash('success', 'Document record deleted.');
        redirect('documents');
    }
}
