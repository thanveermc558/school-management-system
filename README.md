# School Management System

A Laravel-based school management system with quiz module for students.

## Features

- Admin Panel
  - Create and manage quizzes
  - Add questions to quizzes
  - Assign quizzes to classes
  
-  Student Panel
  - Take quizzes
  - View quiz results
  - Timer-based quiz system





* Clone the repository
```bash
git clone https://github.com/YOUR-USERNAME/school-management-system.git
cd school-management-system

* Install dependencies
```bash
composer install
npm install
```

* Copy environment file
```bash
cp .env.example .env
```



* Configure database in `.env` file

```

* Run migrations
```bash
php artisan migrate
```

*Start development server
```bash
php artisan serve
```

## Usage

- Admin URL: `http://localhost:8000/admin` 
 admin user admin@student.com / admin123
- Student URL: `http://localhost:8000/student`
Student user john@student.com / student123
