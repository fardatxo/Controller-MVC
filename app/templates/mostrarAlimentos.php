<?php ob_start() ?>
<table class="tabla-calida">
    <tr>
        <th>alimento (por 100g)</th>
        <th>energia (Kcal)</th>
        <th>grasa (g)</th>
    </tr>
    <?php foreach ($params['alimentos'] as $alimento) :?>
        <tr>
            <td><a href="index.php?ctl=ver&id=<?php echo $alimento['id']?>"><?php echo $alimento['nombre'] ?></a></td>
            <td><?php echo $alimento['energia']?></td>
            <td><?php echo $alimento['grasatotal']?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php $content = ob_get_clean() ?>
<?php require __DIR__ . '/layout.php' ?>