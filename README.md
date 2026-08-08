# Automated News Manager & Dynamic CMS

> **Privacy & Portfolio Notice:** This repository is presented exclusively as a case study and architectural demonstration for professional portfolio purposes. The complete source code and production database schemas are proprietary and omitted/restricted due to confidentiality requirements.

---

## 📋 Project Overview

**Automated News Manager** is a high-performance content management solution engineered to streamline news publishing, SEO indexing, and dynamic user interfaces. The system automates backend slug generation for clean URLs while delivering a smooth, interactive frontend capable of handling multiple concurrent image/content sliders without state collision.

---

## 🛠️ Tech Stack

* **Backend:** PHP (Modular Procedural Architecture)
* **Database:** MySQL / MariaDB (`mysqli` driver)
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla ES6+)
* **UI Components:** Native JS State Management & Custom Slider Logic
* **Environment & Config:** Environment variables integration (`.env`)

---

## 🔒 Applied Best Practices & Key Features

* **Automated Slug & SEO Engine:** Server-side sanitization and conversion of news titles into URL-safe slugs with duplicate detection and handling.
* **Isolated Multi-Slider Architecture:** Encapsulated JavaScript instances allowing multiple concurrent carousel modules (e.g., *Breaking News*, *Featured Stories*) to run on a single page without scope leakage.
* **SQL Injection Prevention:** Prepared Statements implemented across all news queries and category filters.
* **Dynamic Content Categorization:** Flexible module layout for featured, late-breaking, and archived news.
* **Secure File & Media Uploads:** Multi-layer validation for image types, file size boundaries, and upload sanitization.

---

## 📐 Directory Structure & Architecture

```text
/
├── assets/                  # Public static assets
│   ├── css/
│   │   └── style.css        # Responsive layouts, grid systems, and slider styles
│   └── js/
│       └── slider.js        # Isolated multi-slider controller instance module
├── config/                  # Environment configuration
│   └── database.example.php # Public database setup template
├── samples/                 # [Demo] Core architecture snippets
│   └── slugifier.example.php# Automated slug generator helper
├── .env.example             # Environment variables template
├── .gitignore               # Security exclusion rules
└── README.md                # Technical project overview

```

⚙️ Core Modules
Automated Slug Generator: Converts accent marks, special characters, and whitespace into clean, SEO-friendly permalinks automatically upon publishing.

Concurrent Multi-Slider UI: Custom ES6 class-based slider handling independent DOM state, touch gestures, and auto-play controls for front-page modules.

News Publishing Dashboard: Admin CRUD interface designed for rapid article editing, status toggling (Draft/Published), and category assignment.

Media Manager Pipeline: Automated image processing for front-page thumbnails and high-resolution article headers.

✒️ Author & License
Developed as a custom technology solution.

Development & Architecture: Systems Engineer / Senior Consultant

License: All Rights Reserved. Reproduction, duplication, distribution, or total/partial use of the structure or resources in this repository without explicit authorization is strictly prohibited.