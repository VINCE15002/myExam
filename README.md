# Student & Section Management System

A midterm examination project built with Laravel 12 that provides a comprehensive web application for managing sections and students in an educational environment.

## Description / Overview

The **Student & Section Management System** is a web-based application designed to streamline the management of academic sections and student records. This system allows administrators to organize students into sections, track student information, and maintain relationships between students and their assigned sections. Built using the Laravel PHP framework, it provides a clean, intuitive interface with full CRUD (Create, Read, Update, Delete) functionality for both sections and students.

## Objectives

- Demonstrate proficiency in Laravel web development framework
- Implement CRUD operations for managing educational data
- Create and manage database relationships (one-to-many) between sections and students
- Build a user-friendly interface with search and filtering capabilities
- Apply MVC (Model-View-Controller) architecture principles
- Implement RESTful resource controllers and routing
- Utilize Laravel's Eloquent ORM for database operations
- Practice modern web development best practices

## Features / Functionality

### Sections Management
- Create new sections with custom names
- Assign teachers to sections
- Edit existing section information
- Delete sections (with cascade deletion of associated students)
- Search sections by name or teacher
- Filter sections by teacher/college
- View total number of sections with real-time metrics

### Students Management
- Add new students with full name and email
- Assign students to specific sections
- Edit student information
- Delete student records
- Search students by name or email
- Filter students by section
- View total number of students with metrics
- Display student's associated section and teacher/college information

### Technical Features
- One-to-many relationship between Sections and Students
- Responsive web design with modern UI
- Real-time search functionality
- Metrics dashboard showing counts
- RESTful API endpoints
- Form validation
- SQLite database for easy setup
- Blade templating for views

## Installation Instructions

### Prerequisites
- PHP 8.2 or higher
- Composer (PHP dependency manager)
- Git (for cloning the repository)
- Web server (Apache/Nginx) or PHP's built-in server

### Step-by-Step Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd myExam
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Create database file**
   ```bash
   touch database/database.sqlite
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Access the application**
   - Open your browser and navigate to `http://localhost:8000`

## Usage

### Managing Sections

1. Navigate to the **Sections** page using the main menu
2. Click **"Add Section"** to create a new section
3. Fill in the section name and teacher/college name
4. Click **"Save"** to create the section
5. Use the search bar to find specific sections
6. Filter sections by teacher/college using the dropdown
7. Edit or delete sections using the action buttons

### Managing Students

1. Navigate to the **Students** page using the main menu
2. Click **"Add Student"** to add a new student
3. Fill in the student's full name and email
4. Select a section from the dropdown menu
5. Click **"Save"** to create the student record
6. Use the search bar to find students by name or email
7. Filter students by section using the dropdown
8. Edit or delete students using the action buttons

### Code Examples

**Accessing sections:**
```bash
http://localhost:8000/sections
```

**Accessing students:**
```bash
http://localhost:8000/students
```

**Database structure:**
```php
// Section Model
class Section extends Model
{
    protected $fillable = ['name', 'teacher'];
    
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}

// Student Model
class Student extends Model
{
    protected $fillable = ['full_name', 'email', 'section_id'];
    
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
```

## Screenshots or Code Snippets

![Application Interface](public/pics/logo.png)

### Example Database Schema

```sql
-- Sections Table
CREATE TABLE sections (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    teacher VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Students Table
CREATE TABLE students (
    id BIGINT PRIMARY KEY,
    full_name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    section_id BIGINT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
);
```

### Key Routes

```php
Route::resource('sections', SectionController::class);
Route::resource('students', StudentController::class);
```

## Contributors

- **kobe** — Primary Developer
- **godwin** — Contributing Developer

## License

This project is licensed under the MIT License.

---

**Built with** ❤️ **using Laravel 12**
