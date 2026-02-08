<?php require __DIR__ . '/../layout/header.php'; ?>

<h3>Confirmar eliminación</h3>

<p>¿Estás seguro que deseas eliminar el producto:</p>
<ul>
  <li><strong>ID:</strong> <?= htmlspecialchars($producto['id']) ?></li>
  <li><strong>Nombre:</strong> <?= htmlspecialchars($producto['nombre']) ?></li>
  <li><strong>Precio:</strong> <?= number_format((float)$producto['precio'], 2) ?></li>
</ul>

<div class="actions">
  <a class="btn" href="index.php?controller=producto&action=destroy&id=<?= $producto['id'] ?>">Sí, eliminar</a>
  <a class="btn" href="index.php?controller=producto&action=index">Cancelar</a>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>