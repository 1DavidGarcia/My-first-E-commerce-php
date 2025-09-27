<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Guardar el pedido en la base de datos aquí si aún no lo haces

// Limpiar carrito
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pago Exitoso</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }
    
    body {
      background-color: #065f46; /* bg-green-900 */
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }
    
    .container {
      text-align: center;
      padding: 2.5rem;
      background-color: rgba(255, 255, 255, 0.1); /* bg-white/10 */
      border-radius: 1rem;
      border: 1px solid rgba(255, 255, 255, 0.2); /* border-white/20 */
      backdrop-filter: blur(10px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      max-width: 500px;
      width: 100%;
    }
    
    .logo-container {
      margin-bottom: 1.5rem;
      display: flex;
      justify-content: center;
    }
    
    .logo {
  width: 100%;
  max-width: 300px;
  height: auto;
}

    
    h1 {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 1rem;
      color: #ffffff;
    }
    
    p {
      font-size: 1.125rem;
      color: rgba(255, 255, 255, 0.7); /* text-white/70 */
      margin-bottom: 2rem;
    }
    
    .success-icon {
      font-size: 3rem;
      margin-bottom: 1rem;
      display: block;
    }
    
    .btn {
      background-color: #10b981; /* bg-green-500 */
      color: #ffffff;
      padding: 0.75rem 1.5rem;
      border-radius: 0.75rem;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: background-color 0.3s ease;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      border: none;
      cursor: pointer;
    }
    
    .btn:hover {
      background-color: #059669; /* bg-green-600 */
    }
    
    .divider {
      height: 1px;
      background-color: rgba(255, 255, 255, 0.1);
      margin: 1.5rem 0;
    }
    
    @media (max-width: 640px) {
      .container {
        padding: 1.5rem;
      }
      
      h1 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Espacio para el logo -->
    <div class="logo-container">
      <img src="https://i.imgur.com/YJgrbSr.png" alt="Logo de la empresa" class="logo">
    </div>
    
    <span class="success-icon">✅</span>
    <h1>¡Pago realizado con éxito!</h1>
    <p>Gracias por tu compra. Tu pedido ha sido procesado correctamente.</p>
    
    <div class="divider"></div>
    
    <a href="orders.php" class="btn">
      📦 Ver mis pedidos
    </a>
  </div>
</body>
</html>
