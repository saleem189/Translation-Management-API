# Translation Management System — Laravel 12

A production-ready, high-performance Translation Management API built with Laravel 12. Designed to handle 100,000+ records with microsecond response times and memory-efficient streaming exports.

---

## 🚀 Key Features

- **Standardized API**: Consistent JSON response structure (`status`, `code`, `message`, `data`).
- **Scalable Architecture**: UUID-based primary keys and compound database indexing.
- **Contextual Tagging**: Many-to-Many tagging system (mobile, web, desktop, etc.).
- **Interactive Documentation**: Full OpenAPI/Swagger UI at `/api/documentation`.
- **High-Performance Export**: Streaming JSON export capable of handling millions of records without RAM spikes.
- **Secure by Default**: Laravel Sanctum token-based authentication.
- **Isolated Testing**: Dedicated SQLite in-memory test environment.

---

## 🛠 Tech Stack

- **Framework**: Laravel 12.x
- **Environment**: Docker (Laravel Sail)
- **Database**:
  - **Dev/Prod**: MySQL 8.0
  - **Testing**: SQLite (:memory:)
- **PHP**: 8.3/8.5 (Strict Types & PSR-12)

---

## 📦 Installation & Setup

### 1. Requirements
Ensure you have **Docker** and **WSL2** (if on Windows) installed.

### 2. Setup Steps
```bash
# Clone the repository
git clone https://github.com/saleem189/Translation-Management-API.git
cd Translation-Management-API

# Install dependencies
composer install

# Prepare environment
cp .env.example .env

# Start the environment
./vendor/bin/sail up -d

# Initialize database
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed --class=TranslationSeeder
```

*Note: The seeder generates **100,000 initial translations** and **10,000 tag relationships**.*

---

## 📖 API Documentation

The API is fully documented via Swagger.
- **URL**: [http://localhost/api/documentation](http://localhost/api/documentation)

**Usage Flow**:
1. Register/Login via the `Authentication` endpoints.
2. Copy the `token` from the response.
3. Click **Authorize** at the top top of the Swagger page and paste your token.
4. Test any restricted endpoint directly from the UI.

---

## 🚀 Postman Collection

For a more specialized testing experience, a **Postman Collection** is included in the project.

- **Collection File**: `postman/translation_management_api.postman_collection.json`
- **Raw Link for Import**: [translation_management_api.postman_collection.json](https://raw.githubusercontent.com/saleem189/Translation-Management-API/main/postman/translation_management_api.postman_collection.json)

### How to Import:
1. Open Postman and click **Import**.
2. Paste the **Raw Link** above or upload the file from the `postman/` directory.
3. The collection is pre-configured with:
   - **Environment Variables**: `baseUrl` and automated `token` saving.
   - **Test Scripts**: Automatically captures the login token for all subsequent requests.
   - **Streaming Test**: Specific request for the 100k record export.

---

## 🏗 Design Choices & Rationale

### 1. **Service Layer Pattern**
I implemented a `TranslationService` to keep controllers thin.
- **Rationale**: This centralizes business logic, ensures **DRY** (Don't Repeat Yourself) code, and makes the system easily adaptable for non-HTTP triggers (like CLI commands).

### 2. **Streaming & Chunking**
For the 100k record export, I used `StreamedResponse` + `chunk(500)`.
- **Rationale**: Conventional JSON responses load all records into an array first, which crashes the server on large datasets. Streaming writes to the output buffer bit-by-bit, keeping memory usage constant (< 32MB).

### 3. **The "Single Source of Truth" Trait**
All controllers use the `ApiResponse` trait.
- **Rationale**: Frontend teams deserve predictability. Every response (Success or Error) follows the exact same JSON contract.

### 4. **UUID Primary Keys**
- **Rationale**: Enhances security by preventing ID enumeration and makes the database merger-ready for future distributed scaling.

---

## 🧪 Testing & Audit

### Running Tests
The test suite is isolated and runs in **SQLite memory** for maximum speed and zero interference with your dev database.

#### 1. Run All Tests
```bash
./vendor/bin/sail test
```

#### 2. Run a Separate Test File (Feature or Unit)
To test only the Authentication or Translation logic:
```bash
# Test Authentication only
./vendor/bin/sail artisan test --filter AuthenticationTest

# Test Translation API only
./vendor/bin/sail artisan test --filter TranslationApiTest
```

#### 3. Run a Specific Test Method
If you want to test one specific behavior (e.g., just the export performance):
```bash
./vendor/bin/sail artisan test --filter it_can_create_a_translation
```

#### 4. Run with Coverage Report
To see exactly which lines are covered:
```bash
./vendor/bin/sail artisan test --coverage
```
