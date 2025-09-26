<?php
// Arquivo: atualizar.php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido. Use o formulário de edição.");
}

$id       = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome     = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
$telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
$email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL); 
$cargo    = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);
$turno    = filter_input(INPUT_POST, 'turno', FILTER_SANITIZE_SPECIAL_CHARS);

$erros = [];

if (!$id) {
    $erros[] = "ID do funcionário é obrigatório.";
}
if (empty($nome) || empty($telefone) || empty($cargo) || empty($turno)) {
    $erros[] = "Todos os campos (Nome, Telefone, Cargo, Turno) são obrigatórios.";
}
if (!$email) {
    $erros[] = "E-mail inválido ou vazio.";
}
$turnos_validos = ['Manhã', 'Tarde', 'Noite'];
if (!in_array($turno, $turnos_validos)) {
    $erros[] = "Turno inválido. Escolha entre Manhã, Tarde ou Noite.";
}
$telefone_limpo = preg_replace('/[^\d\+\(\)-]/', '', $telefone);
if (empty($telefone_limpo)) {
    $erros[] = "Telefone inválido. Use apenas dígitos e caracteres como +, (, ), -.";
}

$url_retorno_erro = 'editar.php?id=' . ($id ?? ''); 

if (!empty($erros)) {
    // Exibe erros de validação com estilo básico
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Erro</title></head><body style="font-family: Arial, sans-serif; background: #f8f8f8; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh;">';
    echo '<div style="max-width: 600px; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"><h1>Erro na Atualização</h1>';
    echo "<ul>";
    foreach ($erros as $erro) {
        echo "<li>" . htmlspecialchars($erro) . "</li>";
    }
    echo "</ul>";
    echo "<p><a href=\"$url_retorno_erro\" style=\"background: #dc3545; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-weight: bold;\">Voltar ao Formulário de Edição</a></p>";
    echo '</div></body></html>';
    exit;
}


try {
    $sql = "UPDATE funcionarios SET nome = :nome, telefone = :telefone, email = :email, cargo = :cargo, turno = :turno WHERE id = :id";
    
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':telefone', $telefone_limpo);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':cargo', $cargo);
    $stmt->bindParam(':turno', $turno);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    $stmt->execute();
    
    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    $mensagem = "Erro ao atualizar funcionário. ";
    if ($e->getCode() == '23000') {
        $mensagem .= "O e-mail **" . htmlspecialchars($email) . "** já está cadastrado em outro funcionário. E-mail deve ser único.";
    } else {
        $mensagem .= "Detalhes: " . $e->getMessage();
    }
    
    // Exibe erro de banco com estilo básico
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Erro</title></head><body style="font-family: Arial, sans-serif; background: #f8f8f8; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh;">';
    echo '<div style="max-width: 600px; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"><h1>Erro na Atualização</h1>';
    echo "<p>$mensagem</p>";
    echo "<p><a href=\"$url_retorno_erro\" style=\"background: #dc3545; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-weight: bold;\">Voltar ao Formulário de Edição</a></p>";
    echo '</div></body></html>';
    exit;
}
?>