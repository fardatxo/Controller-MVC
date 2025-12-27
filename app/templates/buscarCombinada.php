<?php ob_start() ?>
<h2>Búsqueda combinada</h2>
<form method="POST" action="index.php?ctl=buscarCombinada">
    <label for="nombre">Nombre del alimento:</label>
    <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($params['nombre']); ?>">
    <br><br>
    
    <label for="energia_min">Energía mínima (Kcal):</label>
    <input type="number" step="0.01" name="energia_min" id="energia_min" value="<?php echo htmlspecialchars($params['energia_min']); ?>">
    <br><br>
    
    <label for="energia_max">Energía máxima (Kcal):</label>
    <input type="number" step="0.01" name="energia_max" id="energia_max" value="<?php echo htmlspecialchars($params['energia_max']); ?>">
    <br><br>
    
    <button type="submit">Buscar</button>
</form>

<?php if (!empty($params['resultado'])): ?>
    <h3>Resultados de la búsqueda:</h3>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Energía (Kcal)</th>
            <th>Proteína (g)</th>
            <th>Hidratos de Carbono (g)</th>
            <th>Fibra (g)</th>
            <th>Grasa (g)</th>
        </tr>
        <?php foreach ($params['resultado'] as $alimento): ?>
        <tr>
            <td><a href="index.php?ctl=ver&id=<?php echo $alimento['id']; ?>"><?php echo htmlspecialchars($alimento['nombre']); ?></a></td>
            <td><?php echo htmlspecialchars($alimento['energia']); ?></td>
            <td><?php echo htmlspecialchars($alimento['proteina']); ?></td>
            <td><?php echo htmlspecialchars($alimento['hidratocarbono']); ?></td>
            <td><?php echo htmlspecialchars($alimento['fibra']); ?></td>
            <td><?php echo htmlspecialchars($alimento['grasatotal']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
    <p>No se encontraron alimentos con esos criterios.</p>
<?php endif; ?>
<?php $content = ob_get_clean() ?>
<?php require __DIR__ . '/layout.php'; ?>