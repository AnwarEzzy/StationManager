# StationManager ⛽

> **A comprehensive web application for managing gas station daily operations, fuel tracking, and staff assignments.**

## 📖 Global Description

**StationManager** is a specialized management system designed to streamline the operations of a modern gas station. Built with Laravel, this application digitizes the tracking of vehicle fueling (chargements), manages the station personnel (pompistes), and monitors fuel reservoirs. It provides a centralized dashboard to track all related activities, ensuring better accountability, accurate record-keeping, and operational efficiency.

## ✨ Key Functionalities

- **Vehicle Management (Voitures):** Register and track client vehicles by their license plate (immatriculation), allowing for loyalty tracking or fleet management.
- **Fueling Operations (Chargements):** Record every fuel transaction, linking it to specific vehicles and the staff member responsible.
- **Staff Management (Pompistes):** Manage station employees, track their shifts, and assign them to specific fueling operations.
- **Reservoir Tracking (Réservoirs):** Monitor fuel tank levels and capacities to ensure the station is always stocked.
- **User Authentication & Authorization (Users):** Secure access to the system for administrators and managers to protect sensitive data.

## 💻 Technologies Used

- **Framework:** Laravel (PHP)
- **Database:** Relational Database (MySQL/PostgreSQL/SQLite) via Eloquent ORM
- **Frontend Assets:** Managed via Vite (CSS/JS)
- **Routing & Controllers:** Laravel RESTful architecture

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- A supported database (MySQL, SQLite, etc.)

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/StationManager.git
   cd StationManager
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install NPM dependencies:**
   ```bash
   npm install
   npm run build
   ```

4. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your database credentials in the `.env` file.*

5. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

6. **Start the development server:**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` in your browser.

## 🛡️ License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
