# 💻 INF.03 Practical Exam Solutions

`HTML5` · `CSS3` · `JavaScript` · `PHP` · `MySQL`

A structured collection of my solutions for the Polish vocational examination **INF.03** (*Tworzenie i administrowanie stronami i aplikacjami internetowymi oraz bazami danych* — Creating and administering websites, web applications, and databases).

This repository serves both as a personal study archive and a practical showcase of my web development and database management skills.

---

## 📂 Repository Structure

The tasks and solutions are categorized chronologically by exam year, session, and project topic:

```text
INF.03-Practical-Exam/
└── 2026/
    ├── January/
    │   └── Studio tatuazu/      # Exam sheet, frontend, PHP backend & database
    └── June/
        └── ...                  # Additional exam tasks & solutions
```

Each task folder includes:
* **Exam sheet & assets** (original PDF task description and provided starter files)
* **Source code** (`index.html` / `index.php`, `styl.css`, `skrypt.js`)
* **Database scripts & queries** (`kwerendy.txt`, `.sql` database dumps)

---

## 📋 Completed Exams

| Year & Session | Project / Topic | Stack | Status |
| :--- | :--- | :--- | :---: |
| **2026 – January** | [Studio tatuażu](./2026/January/Studio%20tatuazu) | `HTML` `CSS` `PHP` `SQL` | ✅ Completed |
| **2026 – June** | [June Session Tasks](./2026/June) | `HTML` `CSS` `JS` `SQL` | 🔄 In Progress |

---

## 🚀 How to Run Locally

To test the PHP and database-driven tasks on your local machine:

1. Clone this repository using GitHub CLI or download the selected task folder:
   ```bash
   gh repo clone Drzejnik/INF.03-Practical-Exam
   ```
2. Move the chosen project folder into your local server directory (e.g., `htdocs` in **XAMPP** or `www` in **Laragon**).
3. Start **Apache** and **MySQL** modules.
4. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a new database according to the task requirements, and import the provided `.sql` file.
5. Open your browser and navigate to `http://localhost/your-folder-name`.

---

## ℹ️ Source & Purpose

The exam sheets and starter assets included in this repository are publicly available educational materials from CKE (*Centralna Komisja Egzaminacyjna*), shared here alongside my own complete solutions for learning and portfolio purposes.
