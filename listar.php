<?php
$dados = file_exists('data.json') ? json_decode(file_get_contents('data.json'), true) : [];

foreach (array_reverse($dados) as $item):
    $tipo = $item['tipo'];
    $caminho = 'uploads/' . $item['arquivo'];
    $descricao = htmlspecialchars($item['descricao']);
?>
    <div class="media">
        <?php if (strpos($tipo, 'image') === 0): ?>
            <img src="<?= $caminho ?>" alt="Imagem">
        <?php elseif (strpos($tipo, 'video') === 0): ?>
            <video controls>
                <source src="<?= $caminho ?>" type="<?= $tipo ?>">
                Seu navegador não suporta vídeo.
            </video>
        <?php endif; ?>
        <p><?= $descricao ?></p>
    </div>
<?php endforeach; ?>