# 🌍 Country — State — City CRUD (Laravel 11 + AJAX)

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red)](https://laravel.com/docs/11.x)  
[![PHP](https://img.shields.io/badge/PHP-8.2-blue)](https://www.php.net/)  
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

**Project type:** Laravel 11 application — Country, State, City management (CRUD) with **AJAX** (no page reload), jQuery and Bootstrap modals.  
**Purpose:** Pre-interview test submission — demonstrates Eloquent relationships, validation rules, AJAX endpoints, and smooth UX.

---

## 🔎 Quick summary
- Full CRUD for **Country**, **State**, **City** using AJAX (create / read / update / delete).  
- Proper SQL relationships: `countries` → `states` → `cities`.  
- AJAX responses are JSON; frontend updates without page reload.  
- Server-side validation applied (unique per relation where needed).  
- SweetAlert2 for delete confirmations; inline validation feedback in modals.

---

## ✅ Features
- Create / Update / Delete countries, states, and cities using modal forms.  
- Country → State → City hierarchical relationships.  
- Unique constraints:
  - State name is unique within a country.
  - City name is unique within a state.
- Cascading deletes supported (configure with migrations `onDelete('cascade')`).  
- `escapeHtml()` used in JS to prevent XSS in table output.

---

## 📁 Project structure (relevant files)

app/
└─ Http/
└─ Controllers/DeveloperTest/
├─ CountryController.php
├─ StateController.php
└─ CityController.php

app/
└─ Models/
├─ Country.php
├─ State.php
└─ City.php

resources/views/
└─ countries/states/cities
├─ index.blade.php


routes/
└─ web.php

---

## 🔧 Installation (copy-paste)
```bash
# clone repo
git clone https://github.com/YourUsername/your-repo-name.git
cd your-repo-name

# install PHP deps
composer install

# install frontend deps & build (if package.json present)
npm install
npm run dev

# environment
cp .env.example .env
php artisan key:generate
# update .env DB_* to your local DB

# migrate
php artisan migrate

# serve
php artisan serve
# browse http://127.0.0.1:8000
