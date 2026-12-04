# Department Management System - MVC Architecture Design

## Overview
This document outlines the complete MVC (Model-View-Controller) architecture for the Department Management System feature in the Laravel application.

---

## 🏗️ Architecture Components

### 1. **Model Layer** (Database & Data)
**File:** `app/Models/Department.php`

#### Attributes
- `id` (bigint, primary key)
- `department_code` (string, 30, unique)
- `department_name` (string, 150)
- `department_type` (enum: College, Department, Office)
- `code` (string, 30, unique)
- `parent_id` (bigint, nullable - for hierarchical relationships)
- `department_head` (string, 150, nullable)
- `email` (string, 150, nullable)
- `contact_number` (string, 30, nullable)
- `location` (string, 255, nullable)
- `created_at` & `updated_at` (timestamps)

#### Relationships
```php
// Parent Department (self-referential relationship)
belongsTo(Department::class, 'parent_id')

// Child Departments (sub-departments)
hasMany(Department::class, 'parent_id')
```

#### Database Table
```sql
CREATE TABLE department (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    department_code VARCHAR(30) UNIQUE,
    department_name VARCHAR(150),
    department_type ENUM('College', 'Department', 'Office'),
    code VARCHAR(30) UNIQUE,
    parent_id BIGINT NULL,
    department_head VARCHAR(150) NULL,
    email VARCHAR(150) NULL,
    contact_number VARCHAR(30) NULL,
    location VARCHAR(255) NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

### 2. **Controller Layer** (Business Logic)
**File:** `app/Http/Controllers/DepartmentController.php`

#### Methods (RESTful Actions)

| Method | Route | Purpose |
|--------|-------|---------|
| `index()` | GET `/departments` | List all departments with pagination |
| `create()` | GET `/departments/create` | Show form to create new department |
| `store()` | POST `/departments` | Save new department to database |
| `show()` | GET `/departments/{id}` | Display department details |
| `edit()` | GET `/departments/{id}/edit` | Show form to edit department |
| `update()` | PUT `/departments/{id}` | Update department in database |
| `destroy()` | DELETE `/departments/{id}` | Delete department |

#### Key Features
- Uses form request validation
- Eager loads relationships to prevent N+1 queries
- Returns appropriate views with data
- Redirects with success messages

---

### 3. **Request Validation Layer**
**File:** `app/Http/Requests/StoreDepartmentRequest.php`

#### Validation Rules
- `department_code`: Required, string, max 30, unique
- `code`: Required, string, max 30, unique
- `department_name`: Required, string, max 150
- `department_type`: Required, must be in (College, Department, Office)
- `parent_id`: Nullable, must exist in departments table
- `department_head`: Nullable, string, max 150
- `email`: Nullable, valid email format
- `contact_number`: Nullable, string, max 30
- `location`: Nullable, string, max 255

#### Custom Messages
Provides user-friendly error messages for validation failures.

---

### 4. **View Layer** (User Interface)
**Directory:** `resources/views/departments/`

#### Templates

##### 4.1 **index.blade.php** - Department List
- Displays paginated table of all departments
- Shows: Code, Name, Type, Head, Email, Parent Department
- Action buttons: View, Edit, Delete
- "Add Department" button in header
- Pagination links

##### 4.2 **create.blade.php** - Create Form
- Form fields for new department
- Parent department dropdown (optional)
- Form validation error display
- Tailwind CSS styling
- Submit and Cancel buttons

##### 4.3 **edit.blade.php** - Edit Form
- Pre-populated form with current values
- Same structure as create form
- Used for updating existing departments
- Prevents selecting self as parent department

##### 4.4 **show.blade.php** - Detail View
- Displays complete department information
- Shows department hierarchy (parent department link)
- Lists all sub-departments
- Timestamps (created/updated)
- Edit and Back buttons

#### Styling
- **Framework:** Tailwind CSS v4
- **Layout:** Responsive grid system
- **Components:** Buttons, Forms, Tables, Cards
- **Color Scheme:** Blue primary, Green success, Red error
- **Accessibility:** Proper form labels and error messages

---

## 🔄 Data Flow Diagram

```
User (Browser)
      ↓
   Routes (web.php)
      ↓
Controller (DepartmentController)
      ↓
   Request Validation (StoreDepartmentRequest)
      ↓
Model (Department)
      ↓
Database (departments table)
      ↓
View (Blade Templates)
      ↓
HTML/CSS Response → User Browser
```

---

## 📋 Routes Configuration

**File:** `routes/web.php`

```php
Route::middleware('auth')->group(function () {
    // Department management (RESTful resource)
    Route::resource('departments', DepartmentController::class);
});
```

### Generated Routes
```
GET    /departments              → DepartmentController@index
GET    /departments/create       → DepartmentController@create
POST   /departments              → DepartmentController@store
GET    /departments/{id}         → DepartmentController@show
GET    /departments/{id}/edit    → DepartmentController@edit
PUT    /departments/{id}         → DepartmentController@update
DELETE /departments/{id}         → DepartmentController@destroy
```

---

## 🎯 Key Design Patterns

### 1. **RESTful Convention**
- Follows Laravel's resource controller pattern
- Standard CRUD operations mapped to HTTP verbs
- Conventional naming for routes and methods

### 2. **Form Request Validation**
- Separates validation logic from controller
- Reusable validation rules
- Centralized error messages

### 3. **Eloquent Relationships**
- Self-referential relationship for hierarchy
- Eager loading to prevent N+1 queries
- Type-safe relationship methods

### 4. **View Components**
- Blade templating for dynamic content
- Reusable form elements
- Consistent styling with Tailwind

### 5. **Authentication & Authorization**
- Protected by `auth` middleware
- All routes require logged-in user

---

## 🔐 Security Features

1. **CSRF Protection:** All forms include `@csrf` token
2. **SQL Injection Prevention:** Uses Eloquent ORM
3. **Input Validation:** Server-side validation for all inputs
4. **Email Validation:** Proper email format checking
5. **Authorization:** Middleware-based access control

---

## 📊 Database Relationships

```
Department (self-referential)
├── parent_id (nullable)
│   └── belongsTo(Department)
│       └── Parent Department
└── hasMany(Department)
    └── Child Departments (Sub-departments)
```

### Example Hierarchy
```
University (College)
├── Computer Science (Department)
│   ├── Software Engineering (Department)
│   └── Database Systems (Department)
├── Engineering (Department)
│   ├── Mechanical (Department)
│   └── Electrical (Department)
└── Administration (Office)
```

---

## 🚀 Usage Examples

### Create a Department
```
1. Navigate to /departments/create
2. Fill in the form with:
   - Department Code: "CS"
   - Code: "001"
   - Department Name: "Computer Science"
   - Department Type: "College"
   - Leave Parent Department empty
3. Click "Create Department"
```

### Create Sub-department
```
1. Navigate to /departments/create
2. Fill in similar details
3. Select parent department (e.g., "Computer Science")
4. Click "Create Department"
```

### View Department
```
1. Click "View" button on any department in the list
2. See all details and sub-departments
3. Click on sub-department to view it
4. Click "Edit" to modify or "Back" to return
```

---

## 📁 File Structure

```
Project-1/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── DepartmentController.php
│   │   └── Requests/
│   │       └── StoreDepartmentRequest.php
│   └── Models/
│       └── Department.php
├── database/
│   └── migrations/
│       └── 2026_08_26_082518_create_department_table.php
├── resources/
│   └── views/
│       └── departments/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
└── routes/
    └── web.php
```

---

## ✅ Testing Checklist

- [ ] Create a new top-level department
- [ ] Create a sub-department under the top-level
- [ ] Edit a department's information
- [ ] View department details
- [ ] View sub-departments from parent
- [ ] Delete a department
- [ ] Verify validation errors show correctly
- [ ] Verify pagination works with many departments
- [ ] Verify unique constraints (department_code, code)
- [ ] Test parent department dropdown excludes self

---

## 🔧 Customization Guide

### Add New Fields
1. Create migration with new column
2. Add to `$fillable` in Model
3. Add validation rule in StoreDepartmentRequest
4. Add form field in create/edit views
5. Add display in show/index views

### Change Validation Rules
Edit `StoreDepartmentRequest.php` rules() method

### Modify Display Format
Edit corresponding Blade templates in `resources/views/departments/`

### Add Filtering/Sorting
Modify `index()` method in DepartmentController

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Blade Templates](https://laravel.com/docs/12.x/blade)
- [Eloquent ORM](https://laravel.com/docs/12.x/eloquent)
- [Form Requests](https://laravel.com/docs/12.x/validation#form-request-validation)
- [Tailwind CSS](https://tailwindcss.com)

---

**Last Updated:** December 4, 2026
**Status:** Complete ✓
