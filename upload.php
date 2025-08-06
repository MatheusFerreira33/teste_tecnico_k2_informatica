<?php
$dir = "uploads/";
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$permitidos = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm', 'video/ogg'];

if (isset($_FILES['arquivo']) && in_array($_FILES['arquivo']['type'], $permitidos)) {
    $arquivo = $_FILES['arquivo'];
    $descricao = htmlspecialchars($_POST['descricao']);
    
    $ext = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nome_final = uniqid() . '.' . $ext;

    if (move_uploaded_file($arquivo['tmp_name'], $dir . $nome_final)) {
        $dados = file_exists('data.json') ? json_decode(file_get_contents('data.json'), true) : [];
        $dados[] = [
            'arquivo' => $nome_final,
            'tipo' => $arquivo['type'],
            'descricao' => $descricao
        ];
        file_put_contents('data.json', json_encode($dados, JSON_PRETTY_PRINT));
    }
}

header("Location: index.php");
exit;