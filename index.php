<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Upload de Imagens e Vídeos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: auto; padding: 20px; }
        .upload-box { margin-bottom: 30px; }
        .media { margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        img, video { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <h1>Upload de Arquivos</h1>

    <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-box">
        <label>Arquivo (imagem ou vídeo):</label><br>
        <input type="file" name="arquivo" accept="image/*,video/*" required><br><br>

        <label>Descrição:</label><br>
        <input type="text" name="descricao" required><br><br>

        <button type="submit">Enviar</button>
    </form>

    <h2>Uploads anteriores:</h2>
    <div id="lista-uploads">
        <?php include('listar.php'); ?>
    </div>
</body>
</html>