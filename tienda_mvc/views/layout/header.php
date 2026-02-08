<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tienda MVC</title>
  <style>
    body{font-family: Arial, sans-serif; margin: 24px;}
    .topbar{display:flex; gap:12px; align-items:center; margin-bottom:16px;}
    .btn{padding:8px 12px; border:1px solid #333; text-decoration:none; color:#111; border-radius:6px;}
    .btn:hover{background:#f2f2f2;}
    table{width:100%; border-collapse:collapse;}
    th,td{border:1px solid #ddd; padding:10px; text-align:left;}
    th{background:#f7f7f7;}
    .error{color:#b00020; font-size: 0.95em;}
    .field{margin-bottom:12px;}
    input, textarea{width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;}
    .actions{display:flex; gap:8px;}
  </style>
</head>
<body>
  <div class="topbar">
    <h2 style="margin:0;">Catálogo de Productos</h2>
    <a class="btn" href="index.php?controller=producto&action=index">Listar</a>
    <a class="btn" href="index.php?controller=producto&action=create">Crear</a>
  </div>