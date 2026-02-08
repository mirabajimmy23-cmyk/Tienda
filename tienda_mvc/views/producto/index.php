<?php require __DIR__ . '/../layout/header.php'; ?>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Precio</th>
      <th>Stock</th>
      <th>Creado</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($productos)): ?>
      <tr><td colspan="7">No hay productos.</td></tr>
    <?php else: ?>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['id']) ?></td>
          <td><?= htmlspecialchars($p['nombre']) ?></td>
          <td><?= htmlspecialchars($p['descripcion']) ?></td>
          <td><?= number_format((float)$p['precio'], 2) ?></td>
          <td><?= htmlspecialchars($p['stock']) ?></td>
          <td><?= htmlspecialchars($p['created_at']) ?></td>
          <td class="actions">
            <a class="btn" href="index.php?controller=producto&action=edit&id=<?= $p['id'] ?>">Editar</a>
            <a class="btn" href="index.php?controller=producto&action=delete&id=<?= $p['id'] ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>