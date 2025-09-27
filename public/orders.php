<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$db = new Database();
$conn = $db->connect();
$user_id = $_SESSION['user']['id'];

// Obtener pedidos del usuario
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Pedidos</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, #1f1f2e, #121219);
      color: #ffffff;
      min-height: 100vh;
      padding: 1.5rem;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .logo-container {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .logo {
      max-width: 150px;
      max-height: 80px;
    }
    
    h1 {
      font-size: 2.5rem;
      font-weight: 800;
      margin-bottom: 2rem;
      text-align: center;
      background: linear-gradient(135deg, #ffffff, #e5e7eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .glass {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.6);
      border-radius: 1rem;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .glass:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.8);
    }
    
    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      flex-wrap: wrap;
      gap: 1rem;
    }
    
    .order-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #ffffff;
    }
    
    .order-status {
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      font-weight: 600;
      font-size: 0.875rem;
      text-transform: uppercase;
    }
    
    .status-completed {
      background-color: rgba(16, 185, 129, 0.2);
      color: #10b981;
      border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-pending {
      background-color: rgba(245, 158, 11, 0.2);
      color: #f59e0b;
      border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .order-info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .info-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: rgba(255, 255, 255, 0.8);
    }
    
    .info-icon {
      font-size: 1.125rem;
    }
    
    .total-amount {
      color: #10b981;
      font-weight: 700;
      font-size: 1.125rem;
    }
    
    .products-section {
      margin-top: 1.5rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .products-title {
      font-size: 1.125rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: #ffffff;
    }
    
    .product-list {
      list-style: none;
      padding: 0;
    }
    
    .product-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem;
      margin-bottom: 0.5rem;
      background: rgba(255, 255, 255, 0.03);
      border-radius: 0.5rem;
      border: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .product-info {
      color: rgba(255, 255, 255, 0.9);
    }
    
    .product-price {
      color: #10b981;
      font-weight: 600;
    }
    
    .empty-state {
      text-align: center;
      padding: 3rem;
      color: rgba(255, 255, 255, 0.6);
      font-size: 1.125rem;
    }
    
    .empty-icon {
      font-size: 4rem;
      margin-bottom: 1rem;
      display: block;
    }
    
    .btn {
      display: inline-block;
      background: rgba(255, 255, 255, 0.1);
      color: #ffffff;
      padding: 0.75rem 1.5rem;
      border-radius: 0.75rem;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .btn:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    
    .back-section {
      text-align: center;
      margin-top: 2.5rem;
    }
    
    @media (max-width: 768px) {
      body {
        padding: 1rem;
      }
      
      h1 {
        font-size: 2rem;
      }
      
      .order-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .order-info {
        grid-template-columns: 1fr;
      }
      
      .product-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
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
    
    <h1>📦 Mis Pedidos</h1>

    <?php if (empty($orders)): ?>
      <div class="glass">
        <div class="empty-state">
          <span class="empty-icon">🛒</span>
          <p>No has realizado ningún pedido aún.</p>
          <p style="margin-top: 0.5rem; font-size: 1rem;">¡Explora nuestro catálogo y haz tu primera compra!</p>
        </div>
      </div>
    <?php else: ?>
      <?php foreach ($orders as $order): ?>
        <div class="glass">
          <div class="order-header">
            <h2 class="order-title">Pedido #<?= $order['id'] ?></h2>
            <span class="order-status <?= $order['status'] === 'completed' ? 'status-completed' : 'status-pending' ?>">
              <?= ucfirst($order['status']) ?>
            </span>
          </div>
          
          <div class="order-info">
            <div class="info-item">
              <span class="info-icon">🕒</span>
              <span><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
            </div>
            
            <div class="info-item">
              <span class="info-icon">💳</span>
              <span><?= $order['paypal_transaction_id'] ?: 'N/A' ?></span>
            </div>
            
            <div class="info-item">
              <span class="info-icon">💰</span>
              <span class="total-amount">$<?= number_format($order['total'], 2) ?></span>
            </div>
          </div>

          <!-- Productos del pedido -->
          <div class="products-section">
            <h3 class="products-title">🧾 Productos del pedido</h3>
            <ul class="product-list">
              <?php
                $stmtItems = $conn->prepare("
                  SELECT oi.quantity, oi.price, p.name 
                  FROM order_items oi 
                  JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = ?
                ");
                $stmtItems->execute([$order['id']]);
                $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
                foreach ($items as $item):
              ?>
                <li class="product-item">
                  <span class="product-info">
                    <?= $item['quantity'] ?> × <?= htmlspecialchars($item['name']) ?>
                  </span>
                  <span class="product-price">$<?= number_format($item['price'], 2) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="back-section">
      <a href="index.php" class="btn">
        ⬅️ Volver al catálogo
      </a>
    </div>
  </div>
</body>
</html>
