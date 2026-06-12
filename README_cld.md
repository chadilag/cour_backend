# Backend Laravel — محكمة النقض (Cour de Cassation)

API REST مبنية على **Laravel** + **Sanctum**، مطابقة للـ MCD وUML اللي صنعناهم.

---

## 📁 هيكل الملفات

```
laravel-backend/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Dossier.php
│   │   ├── Tribunal.php
│   │   ├── Partie.php
│   │   ├── Avocat.php
│   │   ├── Decision.php
│   │   ├── Audience.php
│   │   ├── Procedure.php
│   │   ├── Jurisprudence.php
│   │   ├── Recherche.php
│   │   └── Consultation.php
│   └── Http/Controllers/Api/
│       ├── AuthController.php
│       ├── DossierController.php
│       ├── TribunalController.php
│       ├── AvocatController.php
│       ├── PartieController.php
│       ├── ProcedureController.php
│       ├── AudienceController.php
│       ├── DecisionController.php
│       └── JurisprudenceController.php
├── database/
│   ├── migrations/    (11 migrations)
│   └── seeders/DatabaseSeeder.php
└── routes/api.php
```

---

## ⚙️ التثبيت

### 1. أنشئ مشروع Laravel جديد
```bash
composer create-project laravel/laravel cour-cassation-backend
cd cour-cassation-backend
```

### 2. ثبّت Sanctum (للمصادقة بالـ API)
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3. انسخ الملفات
انسخ محتوى هذا المشروع إلى مشروعك:
- `app/Models/*` → `app/Models/`
- `app/Http/Controllers/Api/*` → `app/Http/Controllers/Api/`
- `database/migrations/*` → `database/migrations/` (احذف migration الـ users القديم أولاً)
- `database/seeders/DatabaseSeeder.php` → استبدل
- `routes/api.php` → استبدل

### 4. اضبط ملف `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cour_cassation
DB_USERNAME=root
DB_PASSWORD=
```

### 5. تأكد أن `User` model يستعمل `HasApiTokens`
(موجود مسبقا في `app/Models/User.php` المرفق)

### 6. شغّل الميجريشن والـ seeder
```bash
php artisan migrate:fresh --seed
```

### 7. شغّل السيرفر
```bash
php artisan serve
```

API متاح على: `http://localhost:8000/api`

---

## 🔑 المصادقة (Authentication)

| Method | Endpoint        | الوصف             |
|--------|-----------------|---------------------|
| POST   | `/api/register` | تسجيل مستخدم جديد   |
| POST   | `/api/login`    | تسجيل الدخول        |
| GET    | `/api/user`     | بيانات المستخدم الحالي (محمي) |
| POST   | `/api/logout`   | تسجيل الخروج (محمي) |

استعمل الـ token في الهيدر:
```
Authorization: Bearer {token}
```

**حسابات تجريبية بعد الـ seed:**
- `admin@cassation.ma` / `password` (admin)
- `avocat@cassation.ma` / `password` (avocat)

---

## 🔍 البحث (Search Endpoints)

### البحث برقم محكمة النقض — SearchPage
```
POST /api/dossiers/recherche
```
```json
{
  "numero_dossier": "1234",
  "gharfa": "MDN",
  "code_heyat": 3,
  "annee": 2024
}
```

### البحث بمراجع الملف الأصلي — SearchRefPage
```
POST /api/dossiers/recherche-reference
```
```json
{
  "mahkama": "NQD",
  "ville": "Rabat",
  "dossier_appel": "5678/2022",
  "annee_enregistrement": 2024,
  "mois_taon": 5,
  "annee_taon": 2023,
  "type_dossier": "civil"
}
```

كلا الـ endpoint يرجعان الملف كامل مع: `tribunal`, `parties.avocat`, `decision`, `audiences`, `procedures`.

---

## 📂 Endpoints الكاملة

| Resource          | Routes                                                              |
|-------------------|----------------------------------------------------------------------|
| **Dossiers**      | `GET/POST /api/dossiers`, `GET/PUT/DELETE /api/dossiers/{id}`        |
| **Parties**       | `POST /api/parties`, `GET/PUT/DELETE /api/parties/{id}`              |
| **Procedures**    | `GET/POST /api/procedures`, `GET/PUT/DELETE /api/procedures/{id}`    |
| **Audiences**     | `GET/POST /api/audiences`, `GET/PUT/DELETE /api/audiences/{id}`      |
| **Decisions**     | `GET/POST /api/decisions`, `GET/PUT/DELETE /api/decisions/{id}`      |
| **Tribunaux**     | `GET/POST /api/tribunaux`, `GET/PUT/DELETE /api/tribunaux/{id}`      |
| **Avocats**       | `GET/POST /api/avocats`, `GET/PUT/DELETE /api/avocats/{id}`          |
| **Jurisprudences**| `GET/POST /api/jurisprudences`, `GET/PUT/DELETE /api/jurisprudences/{id}` |
| | `GET /api/jurisprudences/total` → مجموع القرارات (56991 — modal الصفحة) |

---

## 🔗 ربط الـ Frontend (React)

في `SearchPage.jsx` و `SearchRefPage.jsx`، استبدل التعليق `// زر البحث` بـ:

```js
const handleSearch = async () => {
  const res = await fetch("http://localhost:8000/api/dossiers/recherche", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      numero_dossier: form.fileNum,
      gharfa: form.gharfa,
      code_heyat: form.heyaCode,
      annee: form.year,
    }),
  });
  const data = await res.json();
  setResult(data);
};
```

لا تنسَ تفعيل **CORS** في Laravel (`config/cors.php`) للسماح بطلبات من `http://localhost:3000`.
