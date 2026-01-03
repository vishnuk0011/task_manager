# Task Manager – Laravel Application

A simple task management web application built with **Laravel**, **PHP**, and **MySQL**.  
The application allows users to create, update, and manage tasks with priorities and statuses using a clean, inline user interface.

---

## 🛠 Tech Stack

- **PHP** 8.2+
- **Laravel** 11 / 12
- **MySQL** (via XAMPP / phpMyAdmin)
- **Blade** templating
- **Eloquent ORM**
- **HTML & CSS** (no frontend frameworks)

---

## ✨ Features

- Create new tasks
- Update task **priority** (Low / Medium / High)
- Update task **status** (Pending / Completed)
- Delete tasks
- Inline editing using dropdowns
- Color-coded priority and status
- Clean, compact table-based UI
- Server-side validation

---

## 📂 Project Structure (Key Parts)

```

app/
└── Http/Controllers/TaskController.php
app/
└── Models/Task.php
database/
└── migrations/
resources/
└── views/tasks/index.blade.php
public/
└── css/app.css
routes/
└── web.php

````

---

## ⚙️ Setup Instructions

### 1️⃣ Clone the Repository

```bash
git clone <repository-url>
cd task-manager
````

---

### 2️⃣ Install Dependencies

```bash
composer install
```

---

### 3️⃣ Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

### 4️⃣ Database Setup (MySQL)

1. Start **MySQL** from XAMPP
2. Open phpMyAdmin:

   ```
   http://localhost/phpmyadmin
   ```
3. Create a database named:

   ```
   task_manager
   ```

Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Clear config cache:

```bash
php artisan config:clear
```

---

### 5️⃣ Run Migrations

```bash
php artisan migrate
```

---

### 6️⃣ Start the Development Server

```bash
php artisan serve
```

Open in browser:

```
http://127.0.0.1:8000
```

---

## 🖥 Usage

* Add a task using the form at the top
* Change **priority** or **status** using dropdowns
* Changes are saved automatically
* Delete tasks using the delete icon

---

## 🧠 Design Decisions

* **Inline updates** reduce navigation and improve usability
* **Dropdowns** prevent invalid input
* **Color-coding** improves visual clarity
* **No JavaScript frameworks** to keep the project simple and focused
* **RESTful routes** with proper HTTP verbs

---

## 🚀 Possible Improvements

* User authentication
* Task filtering and sorting
* Pagination
* API endpoints
* Dark mode

---