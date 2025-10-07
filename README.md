# Employee Import System Guide

## Overview
Sistem import employee dengan Excel yang mendukung multiple sheets dalam satu file untuk import data karyawan beserta relasi family, address, dan education.

## Database Schema

### Employees Table
- `employee_code` (unique, required)
- `first_name` (required)
- `last_name` (required)
- `email` (unique, optional)
- `phone` (optional)
- `date_of_birth` (optional)
- `gender` (male/female/other)
- `department` (optional)
- `position` (optional)
- `hire_date` (optional)
- `salary` (optional)
- `status` (active/inactive/terminated)

### Families Table
- `employee_code` (reference to employee, required)
- `name` (required)
- `relationship` (spouse/child/parent/sibling/other, required)
- `date_of_birth` (optional)
- `phone` (optional)
- `gender` (male/female/other)
- `notes` (optional)

### Addresses Table
- `employee_code` (reference to employee, required)
- `type` (home/work/other)
- `street_address` (required)
- `city` (required)
- `state` (optional)
- `postal_code` (optional)
- `country` (default: Indonesia)
- `is_primary` (true/false)

### Educations Table
- `employee_code` (reference to employee, required)
- `level` (SD/SMP/SMA/D3/S1/S2/S3, required)
- `institution_name` (required)
- `field_of_study` (optional)
- `start_year` (optional)
- `end_year` (optional)
- `gpa` (0-4, optional)
- `notes` (optional)

## API Endpoints

### Authentication (required untuk semua employee endpoints)
```
POST /api/login
{
  "email": "user@example.com",
  "password": "password"
}
```

### Employee Endpoints

**1. Import Excel**
```
POST /api/employees/import
Headers:
  Authorization: Bearer {token}
  Content-Type: multipart/form-data

Body:
  file: employee_data.xlsx
```

**2. Get All Employees**
```
GET /api/employees
Headers:
  Authorization: Bearer {token}
```

**3. Get Single Employee**
```
GET /api/employees/{id}
Headers:
  Authorization: Bearer {token}
```

**4. Delete Employee**
```
DELETE /api/employees/{id}
Headers:
  Authorization: Bearer {token}
```

**5. Download Template**
```
GET /api/employees/template/download
Headers:
  Authorization: Bearer {token}
```

## Format File Excel

File Excel harus memiliki **4 sheets** dengan nama yang tepat:

### Sheet 1: "Employees"
| employee_code | first_name | last_name | email | phone | date_of_birth | gender | department | position | hire_date | salary | status |
|---------------|------------|-----------|-------|-------|---------------|--------|------------|----------|-----------|--------|--------|
| EMP001 | John | Doe | john@example.com | 081234567890 | 1990-01-15 | male | IT | Developer | 2020-01-01 | 10000000 | active |
| EMP002 | Jane | Smith | jane@example.com | 081234567891 | 1992-05-20 | female | HR | Manager | 2019-06-15 | 15000000 | active |

### Sheet 2: "Families"
| employee_code | name | relationship | date_of_birth | phone | gender | notes |
|---------------|------|--------------|---------------|-------|--------|-------|
| EMP001 | Sarah Doe | spouse | 1991-03-10 | 081234567892 | female | |
| EMP001 | Tom Doe | child | 2015-07-20 | | male | |
| EMP002 | Michael Smith | spouse | 1990-11-05 | 081234567893 | male | |

### Sheet 3: "Addresses"
| employee_code | type | street_address | city | state | postal_code | country | is_primary |
|---------------|------|----------------|------|-------|-------------|---------|------------|
| EMP001 | home | Jl. Sudirman No. 123 | Jakarta | DKI Jakarta | 12190 | Indonesia | true |
| EMP001 | work | Jl. Thamrin No. 45 | Jakarta | DKI Jakarta | 10230 | Indonesia | false |
| EMP002 | home | Jl. Gatot Subroto No. 67 | Bandung | Jawa Barat | 40123 | Indonesia | true |

### Sheet 4: "Educations"
| employee_code | level | institution_name | field_of_study | start_year | end_year | gpa | notes |
|---------------|-------|------------------|----------------|------------|----------|-----|-------|
| EMP001 | S1 | Universitas Indonesia | Computer Science | 2008 | 2012 | 3.75 | |
| EMP001 | S2 | Institut Teknologi Bandung | Software Engineering | 2013 | 2015 | 3.85 | |
| EMP002 | S1 | Universitas Gadjah Mada | Psychology | 2010 | 2014 | 3.60 | |

## Validation Rules

### Employees
- `employee_code`: harus unique
- `email`: harus unique dan valid email format
- `gender`: hanya male, female, atau other
- `status`: hanya active, inactive, atau terminated

### Families
- `employee_code`: harus exist di sheet Employees
- `relationship`: hanya spouse, child, parent, sibling, atau other
- `gender`: hanya male, female, atau other

### Addresses
- `employee_code`: harus exist di sheet Employees
- `type`: hanya home, work, atau other
- `street_address` dan `city`: required

### Educations
- `employee_code`: harus exist di sheet Employees
- `level`: hanya SD, SMP, SMA, D3, S1, S2, atau S3
- `gpa`: harus antara 0-4

## Response Format

### Success Response (First Import)
```json
{
  "success": true,
  "message": "Employee data import completed",
  "summary": {
    "total_imported": 8,
    "total_updated": 0,
    "total_skipped": 0
  },
  "details": {
    "employees": {
      "imported": 2,
      "updated": 0
    },
    "families": {
      "imported": 3,
      "skipped": 0
    },
    "addresses": {
      "imported": 2,
      "skipped": 0
    },
    "educations": {
      "imported": 1,
      "skipped": 0
    }
  },
  "current_totals": {
    "employees": 2,
    "families": 3,
    "addresses": 2,
    "educations": 1
  }
}
```

### Success Response (Duplicate/Update Import)
```json
{
  "success": true,
  "message": "Employee data import completed",
  "summary": {
    "total_imported": 5,
    "total_updated": 2,
    "total_skipped": 0
  },
  "details": {
    "employees": {
      "imported": 0,
      "updated": 2
    },
    "families": {
      "imported": 3,
      "skipped": 0
    },
    "addresses": {
      "imported": 2,
      "skipped": 0
    },
    "educations": {
      "imported": 0,
      "skipped": 0
    }
  },
  "current_totals": {
    "employees": 2,
    "families": 6,
    "addresses": 4,
    "educations": 1
  }
}
```

### Success Response with Orphan Data
```json
{
  "success": true,
  "message": "Employee data import completed",
  "summary": {
    "total_imported": 5,
    "total_updated": 0,
    "total_skipped": 2
  },
  "details": {
    "employees": {
      "imported": 2,
      "updated": 0
    },
    "families": {
      "imported": 3,
      "skipped": 2,
      "skipped_details": [
        {
          "employee_code": "EMP999",
          "name": "John Orphan",
          "reason": "Employee code not found"
        },
        {
          "employee_code": "EMP888",
          "name": "Jane Missing",
          "reason": "Employee code not found"
        }
      ]
    },
    "addresses": {
      "imported": 2,
      "skipped": 0
    },
    "educations": {
      "imported": 0,
      "skipped": 0
    }
  },
  "current_totals": {
    "employees": 2,
    "families": 3,
    "addresses": 2,
    "educations": 0
  },
  "warning": "Some data were skipped due to missing employee codes. Check 'details' for more information."
}
```

### Validation Error Response
```json
{
  "success": false,
  "message": "Validation errors in Excel file",
  "errors": [
    {
      "row": 2,
      "attribute": "email",
      "errors": ["The email has already been taken."],
      "values": {
        "employee_code": "EMP001",
        "email": "duplicate@example.com"
      }
    }
  ]
}
```

## Important Notes

### 1. Import Behavior (UPSERT)
**✅ Import dapat dilakukan berkali-kali tanpa error!**

- **Employee**: Menggunakan UPSERT berdasarkan `employee_code`
  - Jika `employee_code` sudah ada → **UPDATE** data employee
  - Jika `employee_code` baru → **INSERT** employee baru

- **Relasi (Families, Addresses, Educations)**:
  - Data relasi akan **selalu di-INSERT** (tidak ada update)
  - Jika import file yang sama 2x, data relasi akan **duplikat**
  - **Recommendation**: Hapus data lama jika ingin replace complete

### 2. Orphan Data Handling
**✅ Data orphan (tanpa parent) akan di-skip otomatis!**

- Jika `employee_code` tidak ditemukan di tabel employees:
  - Data families/addresses/educations akan **di-skip**
  - Sistem akan **melaporkan** data yang di-skip dalam response
  - Import akan **tetap sukses** untuk data valid lainnya

### 3. Order of Import
Data akan di-import dalam urutan:
- **Employees** (harus pertama karena menjadi parent)
- Families, Addresses, Educations (diproses setelah employees)

### 4. Sheet Names
Nama sheet harus **exact match** (case-sensitive):
- "Employees"
- "Families"
- "Addresses"
- "Educations"

### 5. Employee Code Linking
Gunakan `employee_code` yang sama untuk menghubungkan data antar sheets

### 6. Date Format
Tanggal bisa dalam format:
- Excel date number
- String format: YYYY-MM-DD, DD/MM/YYYY, dll.

### 7. Boolean Values
Untuk `is_primary` gunakan:
- true, TRUE, 1, yes, YES
- false, FALSE, 0, no, NO

### 8. Transaction Safety
Import menggunakan database transaction:
- Jika ada validation error → **rollback semua**
- Jika orphan data → **skip data orphan, sukses untuk data valid**

### 9. File Size
Maximum 10MB

### 10. Cascade Delete
Menghapus employee akan otomatis menghapus semua data families, addresses, dan educations terkait

### 11. Batch Processing
Import menggunakan batch insert (100 rows per batch) untuk performa optimal

## Testing dengan Postman

1. **Login dulu untuk mendapatkan token**
2. **Import Excel**:
   - Method: POST
   - URL: http://localhost:8000/api/employees/import
   - Headers: Authorization: Bearer {token}
   - Body: form-data, key: file, type: File
3. **Lihat hasil import**:
   - Method: GET
   - URL: http://localhost:8000/api/employees

## Error Handling

Sistem akan menangani berbagai error:
- Validation errors (ditampilkan per row)
- Duplicate employee_code atau email
- Invalid employee_code di sheets relasi
- Invalid enum values
- File format errors

Semua error akan dikembalikan dengan detail yang jelas untuk memudahkan debugging.


* File template dan postman collection ada di folder public