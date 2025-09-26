<?php
// Arquivo: excluir.php
require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    $sql = "DELETE FROM funcionarios WHERE id = :id";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    // Em caso de erro
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Erro</title></head><body style="font-family: Arial, sans-serif; background: #f8f8f8; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh;">';
    echo '<div style="max-width: 600px; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"><h1>Erro na Exclusão</h1>';
    echo "<p>Não foi possível excluir o funcionário.</p>";
    echo '<p>Detalhes: ' . $e->getMessage() . '</p>';
    echo '<p><a href="index.php" style="background: #dc3545; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-weight: bold;">Voltar para a Listagem</a></p>';
    echo '</div></body></html>';
    exit;
}
?>