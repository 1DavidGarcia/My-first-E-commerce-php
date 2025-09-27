# 🛒 YealTech E-Commerce Platform

Bienvenido a **YealTech**, una plataforma de comercio electrónico desarrollada con PHP puro, pensada para escalar, integrarse y vender con estilo. Este proyecto combina arquitectura limpia, modularidad estratégica y una experiencia conversacional impulsada por inteligencia artificial.


## 🚀 Características principales

- **🧠 Chatbot inteligente**  
  Integración con **Dialogflow**, diseñado con múltiples ramas de conversación para guiar al usuario en compras, soporte y navegación.  
  Además, se conecta con la **API de Gemini** para respuestas dinámicas vía **Pastebin**, permitiendo que la IA evolucione sin tocar el backend.

- **💳 Integración con PayPal**  
  Sistema de pagos funcional y seguro, listo para producción.  
  El controlador `PaypalController.php` gestiona transacciones y respuestas automáticas.

- **🧱 Arquitectura modular**  
  Separación clara entre `controllers`, `models`, `helpers`, y `views`, facilitando mantenimiento y escalabilidad.  
  Ideal para equipos que valoran el **clean code** y la colaboración profesional.

- **📦 Gestión de productos y pedidos**  
  CRUD completo para productos, carrito de compras, y administración de órdenes.  
  Panel de administrador con vistas dedicadas para cada acción.


## 🧭 Estructura del proyecto

ECOMMERCE-BACKUP/ 
├── config/ │ 
└── database.php 
├── public/ │ ├── index.php, login.php, register.php, cart.php... │ ├── admin/ │ │ └── dashboard.php, products.php, orders.php... │ └── uploads/ ├── src/ │ ├── controllers/ │ ├── models/ │ ├── helpers/ │ ├── middleware/ │ └── views/ └── readme.md

Código


## 🛠️ Requisitos

- PHP 7.4+
- Servidor local (recomendado: **Laragon**)
- MySQL / MariaDB
- Cuenta de PayPal para pruebas
- Acceso a Dialogflow y Gemini API


## 📚 Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/1DavidGarcia/My-first-E-commerce-php.git
Configura tu base de datos en config/database.php.

Asegúrate de tener Laragon corriendo y accede a http://localhost/ecommerce-backup/public.

(Opcional) Configura tus claves de API para Dialogflow, Gemini y PayPal.

🤝 Autor
David García Desarrollador enfocado en arquitectura limpia, interfaces intuitivas y soluciones que funcionan en el mundo real. Especializado en sistemas escalables, refactorización estratégica y diseño UX/UI para entornos empresariales.

📬 Contacto
¿Te interesa colaborar, escalar o integrar esta plataforma? Abre un issue o contáctame directamente vía GitHub.