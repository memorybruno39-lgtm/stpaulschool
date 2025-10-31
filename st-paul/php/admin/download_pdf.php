<?php
require_once __DIR__ . '/../db.php';
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT results_pdf, first_name, last_name FROM applications WHERE id=?");
    $stmt->execute([$id]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
    if($app && !empty($app['results_pdf'])){
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="Results_'.$app['first_name'].'_'.$app['last_name'].'.pdf"');
        echo $app['results_pdf'];
        exit;
    } else {
        echo "No PDF found for this applicant.";
    }
}
?>
