<?php require __DIR__ . '/../layout/header.php'; ?>

<h3>Editar producto #<?= htmlspecialchars($producto['id']) ?></h3>

<form method="POST" action="index.php?controller=producto&action=update&id=<?= $producto['id'] ?>">
  <div class="field">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($old['nombre'] ?? '') ?>">
    <?php if (!empty($errors['nombre'])): ?><div class="error"><?= $errors['nombre'] ?></div><?php endif; ?>
  </div>

  <div class="field">
    <label>Descripción</label>
    <textarea name="descripcion" rows="4"><?= htmlspecialchars($old['descripcion'] ?? '') ?></textarea>
  </div>

  <div class="field">
    <label>Precio</label>
    <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($old['precio'] ?? '') ?>">
    <?php if (!empty($errors['precio'])): ?><div class="error"><?= $errors['precio'] ?></div><?php endif; ?>
  </div>

  <div class="field">
    <label>Stock</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($old['stock'] ?? '') ?>">
    <?php if (!empty($errors['stock'])): ?><div class="error"><?= $errors['stock'] ?></div><?php endif; ?>
  </div>

  <button class="btn" type="submit">Actualizar</button>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>