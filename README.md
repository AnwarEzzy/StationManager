# ⛽ StationManager

<div align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Vite-B73BFE?style=for-the-badge&logo=vite&logoColor=FFD62E" alt="Vite">
</div>

<br>

**StationManager** is a robust, production-ready RESTful web application engineered to digitize and automate the core operations of gas station facilities. Developed utilizing the **Laravel ecosystem**, it provides an elegant and scalable architecture for managing entity relationships across fuel allocations, personnel shifts, and inventory control.

## 🎯 Architecture & Design

The application follows the standard **MVC (Model-View-Controller)** pattern, leveraging Laravel's Eloquent ORM to handle complex entity relationships and database transactions.

Key architectural highlights include:
- **RESTful Routing:** Clean and predictable URI structures tailored for both web interfaces and potential REST APIs.
- **Eloquent Relationships:** Implementing `HasMany`, `BelongsTo`, and potentially polymorphic associations across critical models (`Voiture`, `Chargement`, `Pompiste`, `Reservoir`).
- **Data Integrity:** Strict validation and schema constraints enforced at the database level via migration blueprints, ensuring accurate transaction payloads.
- **Frontend Tooling:** Vite integration for optimized asset compilation (HMR supported during development).

## 🧩 Core Domain Entities

The database schema is structured around the following primary domains:

- **`Voiture` (Vehicles):** Client registry relying on unique index keys (License Plates/Immatriculation) for precise fleet and individual tracking.
- **`Chargement` (Fuel Transactions):** The core transactional pivot mapping fuel dispensed against vehicles and responsible personnel.
- **`Pompiste` (Personnel):** Staff entity mapping for shift accountability and action auditing.
- **`Reservoir` (Inventory):** Capacity metrics and real-time fuel tracking logic.
- **`User` (Auth Core):** Built upon Laravel's out-of-the-box authentication scaffold, restricting routes and controller logic to authorized facility administrators.

## 🛠️ Tech Stack & Requirements

- **Runtime:** PHP ^8.2
- **Framework:** Laravel 11.x
- **Dependency Manager:** Composer 2.x
- **Node Environment:** Node.js >= 18.x & NPM
- **Database:** Support for MySQL, PostgreSQL, or SQLite

## 🚀 Development Setup

To bootstrap the application locally, follow these standard procedures:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/StationManager.git
   cd StationManager
   ```

2. **Install PHP and Node dependencies:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Environment Configuration:**
   Copy the example environment file and generate your application key.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Edit `.env` to configure your specific database connection credentials (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).*

4. **Initialize Database Schema:**
   Run the migration logic to build the application tables.
   ```bash
   php artisan migrate
   ```

5. **Spin up the local server:**
   ```bash
   php artisan serve
   ```
   The application will be exposed on `http://localhost:8000`.

## 📜 Legal & License

This repository is distributed under the terms of the [MIT License](https://opensource.org/licenses/MIT).
