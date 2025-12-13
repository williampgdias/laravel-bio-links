# 🔗 BioLinks (Laravel LinkTree Clone)

A modern, responsive link management platform built with **Laravel 10**, **Docker**, and **Tailwind CSS**. This project serves as a centralized hub for social media profiles, portfolios, and contact information, featuring a complete Admin CRUD system protected by authentication.

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel) ![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php) ![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css) ![Docker](https://img.shields.io/badge/Docker-Sail-2496ED?style=for-the-badge&logo=docker)

---

## 📱 Public Profile (The "BioLink")

The main landing page is designed to be mobile-first and visually appealing. It fetches links dynamically from the database and displays them in a clean, dark-mode layout. This view is accessible to anyone (public route).

![Public Profile View](prints/print01.png)

---

## 🔐 Authentication & Security

Security is handled via **Laravel Breeze**. To manage the links, the owner must authenticate. The system includes protection against Brute Force attacks and CSRF (Cross-Site Request Forgery).

-   **Feature:** Secure Login/Register System.
-   **Tech:** Laravel Auth Middleware.

![Login Screen](prints/print03.png)

---

## 🛠️ Admin Dashboard

Once logged in, the application interface adapts using **Blade Directives (`@auth`)**. The user gains access to the "Admin Mode" panel, which allows for content management directly from the home screen, without needing a separate complex backend dashboard.

![Admin Dashboard](prints/print04.png)

---

## ➕ Creating Content (CRUD)

The "Create" functionality uses a dedicated form with server-side validation.

-   **Validation:** Ensures URLs are valid and titles are not empty.
-   **Protection:** Uses `$fillable` property in the Model to prevent Mass Assignment vulnerabilities.

![Create Link Form](prints/print05.png)

---

## ✏️ Managing Links (Edit & Delete)

I implemented a sleek UI where action buttons (Edit/Delete) only appear when the admin hovers over a specific link.

-   **Edit:** Pre-fills the form with existing data using the `old()` helper.
-   **Delete:** Requires user confirmation before removal to prevent accidents.

**Interactive Hover Actions:**
![Hover Actions](prints/print07.png)

**Edit Form with Error Handling:**
![Edit Form](prints/print08.png)

---

## ⚙️ How to Run (Local Installation)

This project uses **Laravel Sail** (Docker), ensuring consistency across all environments.

1.  **Clone the repository:**

    ```bash
    git clone [https://github.com/YOUR-USERNAME/laravel-bio-links.git](https://github.com/YOUR-USERNAME/laravel-bio-links.git)
    cd laravel-bio-links
    ```

2.  **Start the Application:**

    ```bash
    ./vendor/bin/sail up -d
    ```

3.  **Setup Database:**

    ```bash
    ./vendor/bin/sail artisan migrate --seed
    ```

4.  **Install Frontend:**

    ```bash
    ./vendor/bin/sail npm install && ./vendor/bin/sail npm run dev
    ```

5.  **Access:** Open [http://localhost](http://localhost).

---

## 📝 Author

Developed by **William Dias**.
Backend Developer focusing on PHP, Laravel, and Clean Architecture.
