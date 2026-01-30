# 📢 SambatYuk API (Public Complaints System)

A backend RESTful API designed for public complaint handling. This system allows citizens to report issues (with photo evidence) and enables officers (Admins) to filter and manage the resolution status.

Built with **Laravel 12**, implementing **Service Repository Pattern** and **Clean Architecture**.

## 🌟 Key Features

### 👨‍👩‍👧‍👦 Public (Citizens)
* **Secure Auth**: Token-based authentication (Sanctum).
* **File Handling**: Image upload for evidence with auto-storage management.
* **Data Injection**: Automatic User ID injection (users cannot spoof their identity).
* **Smart Response**: Clean JSON output using API Resources (hidden user data for privacy).

### 👮‍♂️ Admin (Officers)
* **Dynamic Filtering**: Filter reports by status (`pending`, `on_progress`, `done`) using Eloquent `when()`.
* **RBAC**: Middleware protection to prevent unauthorized access.
* **Status Management**: Strict validation workflow for updating report status.
* **Eager Loading**: Optimized queries with `with()` and `whenLoaded()` to prevent N+1 problems.

## 🛠️ Tech Stack & Concepts
* **Framework**: Laravel 12
* **Database**: MySQL
* **Architecture**: Service Layer Pattern (Separation of concerns).
* **Validation**: FormRequests with strict rules.
* **Formatting**: API Resources with Conditional Attributes (`whenLoaded`).

## 🧪 API Endpoints

### Auth
* `POST /api/register`
* `POST /api/login`
* `POST /api/logout`

### Reports (Public)
* `GET /api/reports` (List own reports)
* `POST /api/reports` (Create report + Upload Image)

### Reports (Admin)
* `GET /api/reports?status={status}` (Filter all reports)
* `PATCH /api/reports/{id}` (Update status)

---
**Created by [Naufal Fadhil Rizqi]**