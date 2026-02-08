<?php
// controllers/ProductoController.php
require_once __DIR__ . '/../models/Producto.php';

class ProductoController
{
    private function validate($input)
    {
        $errors = [];

        $nombre = trim($input['nombre'] ?? '');
        $precio = $input['precio'] ?? '';
        $stock  = $input['stock'] ?? '';

        if ($nombre === '' || mb_strlen($nombre) < 3) {
            $errors['nombre'] = "El nombre es obligatorio y debe tener al menos 3 caracteres.";
        }

        if ($precio === '' || !is_numeric($precio) || floatval($precio) <= 0) {
            $errors['precio'] = "El precio es obligatorio y debe ser mayor que 0.";
        }

        // validar entero no negativo
        if ($stock === '' || filter_var($stock, FILTER_VALIDATE_INT) === false || intval($stock) < 0) {
            $errors['stock'] = "El stock debe ser un número entero y no negativo.";
        }

        return $errors;
    }

    public function index()
    {
        $productos = Producto::all();
        require __DIR__ . '/../views/producto/index.php';
    }

    public function create()
    {
        $errors = [];
        $old = ['nombre'=>'', 'descripcion'=>'', 'precio'=>'', 'stock'=>''];
        require __DIR__ . '/../views/producto/create.php';
    }

    public function store()
    {
        $old = [
            'nombre' => $_POST['nombre'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? '',
            'precio' => $_POST['precio'] ?? '',
            'stock' => $_POST['stock'] ?? ''
        ];

        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            require __DIR__ . '/../views/producto/create.php';
            return;
        }

        Producto::create([
            'nombre' => trim($_POST['nombre']),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => number_format((float)$_POST['precio'], 2, '.', ''),
            'stock' => (int)$_POST['stock']
        ]);

        header("Location: index.php?controller=producto&action=index");
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) { die("ID requerido"); }

        $producto = Producto::find($id);
        if (!$producto) { die("Producto no encontrado"); }

        $errors = [];
        $old = $producto;

        require __DIR__ . '/../views/producto/edit.php';
    }

    public function update()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) { die("ID requerido"); }

        $producto = Producto::find($id);
        if (!$producto) { die("Producto no encontrado"); }

        $old = [
            'nombre' => $_POST['nombre'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? '',
            'precio' => $_POST['precio'] ?? '',
            'stock' => $_POST['stock'] ?? ''
        ];

        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            require __DIR__ . '/../views/producto/edit.php';
            return;
        }

        Producto::update($id, [
            'nombre' => trim($_POST['nombre']),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => number_format((float)$_POST['precio'], 2, '.', ''),
            'stock' => (int)$_POST['stock']
        ]);

        header("Location: index.php?controller=producto&action=index");
        exit;
    }

    // Vista de confirmación
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) { die("ID requerido"); }

        $producto = Producto::find($id);
        if (!$producto) { die("Producto no encontrado"); }

        require __DIR__ . '/../views/producto/confirm_delete.php';
    }

    // Acción final de borrado
    public function destroy()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) { die("ID requerido"); }

        Producto::delete($id);

        header("Location: index.php?controller=producto&action=index");
        exit;
    }
}