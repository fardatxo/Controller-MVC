<?php ob_start() ?>
<h2>Buscar alimentos por energía</h2>
<form method="POST" action="index.php?ctl=buscarE">
    <label for="energia">Energía (Kcal):</label>
    <input type="number" step="0.01" name="energia" id="energia" value="<?php echo htmlspecialchars($params['energia']); ?>" required>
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
    <p>No se encontraron alimentos con esa energía.</p>
<?php endif; ?>
<?php $content = ob_get_clean() ?>
<?php require __DIR__ . '/layout.php'; ?>