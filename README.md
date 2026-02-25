<p align="center">
  <img src="https://img.shields.io/badge/FokusinAja-Productivity-blueviolet?style=for-the-badge&logo=target&logoColor=white" alt="FokusinAja">
</p>

<h1 align="center">🎯 FokusinAja</h1>
<p align="center"><b>AI-Powered Productivity App with Gamification</b></p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Vue.js-3.5-4FC08D?style=flat-square&logo=vue.js&logoColor=white" alt="Vue.js 3">
  <img src="https://img.shields.io/badge/TailwindCSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="TailwindCSS 4">
  <img src="https://img.shields.io/badge/Pinia-State%20Management-FFD859?style=flat-square&logo=pinia" alt="Pinia">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL">
</p>

---

## 📖 Tentang Aplikasi

**FokusinAja** adalah aplikasi produktivitas berbasis web yang membantu pelajar dan pekerja mengelola tugas, melacak mood, dan mempertahankan fokus melalui **gamifikasi** dan **AI assistant**. Dirancang agar belajar dan bekerja terasa seperti bermain game!

### ✨ Fitur Utama

| Fitur | Deskripsi |
|---|---|
| 🤖 **AI Task Breakdown** | AI otomatis memecah tugas besar menjadi subtask kecil yang actionable |
| 🗣️ **Smart Input (NLP)** | Buat tugas dengan bahasa alami, misal: _"Bikin laporan besok jam 2 siang"_ |
| 🎮 **Gamifikasi (XP & F-Coins)** | Dapatkan XP & koin saat menyelesaikan tugas, naik level, dan raih badge! |
| 🛒 **XP Shop** | Beli item spesial seperti _Double XP_ menggunakan F-Coins |
| ⏱️ **Focus Mode** | Sesi fokus ala Pomodoro dengan tracking Start/Pause/Resume/Stop |
| 😊 **Mood Tracking** | Catat mood harian dan lihat hubungannya dengan produktivitas |
| 💬 **AI Companion** | Chat bubble AI yang memberikan motivasi sesuai konteks tugas |
| 🔥 **Streak System** | Pertahankan streak harian untuk bonus dan motivasi ekstra |
| 📊 **Analytics Dashboard** | Lihat statistik produktivitas dalam grafik yang mudah dipahami |
| 🔐 **Google Login** | Login cepat menggunakan akun Google |

---

## 🏗️ Tech Stack

```
Backend:   Laravel 12 + Sanctum (API Auth)
Frontend:  Vue.js 3 + Vue Router + Pinia (State Management)
Styling:   TailwindCSS 4
Bundler:   Vite 7
Database:  MySQL 8.0
AI:        NVIDIA API / OpenRouter (Multi-provider with fallback)
Deploy:    Docker + Nginx + PHP-FPM
```

---

## 🚀 Instalasi & Setup

### Prerequisites

Pastikan kamu sudah menginstal:
- **PHP 8.2+** (dengan extension: `pdo_mysql`, `mbstring`, `gd`, `zip`, `intl`)
- **Composer** ≥ 2.x
- **Node.js 18+** & **NPM**
- **MySQL 8.0** (atau MariaDB)
- **Git**

### Langkah 1: Clone Repository

```bash
git clone https://github.com/Billy-dev12/FokusinAja.git
cd FokusinAja
```

### Langkah 2: Install Dependencies

```bash
# Install PHP packages
composer install

# Install Node packages
npm install
```

### Langkah 3: Konfigurasi Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fokusinaja_db
DB_USERNAME=root
DB_PASSWORD=password_kamu
```

### Langkah 4: Setup Database

```bash
# Buat database di MySQL dulu, lalu jalankan:
php artisan migrate --seed
```

### Langkah 5: Konfigurasi AI (Opsional)

Agar fitur AI aktif, kamu perlu API key dari salah satu provider:

| Provider | Cara Mendapatkan Key |
|---|---|
| **NVIDIA** | Daftar di [build.nvidia.com](https://build.nvidia.com/) |
| **OpenRouter** | Daftar di [openrouter.ai](https://openrouter.ai/) (ada model gratis!) |

Lalu tambahkan di `.env`:

```env
# Pilih SALAH SATU:

# Opsi 1: NVIDIA
AI_BASE_URL=https://integrate.api.nvidia.com/v1/chat/completions
AI_API_KEY=nvapi-xxxxxxxxxxxxx
AI_MODEL=deepseek-ai/deepseek-r1-distill-llama-70b

# Opsi 2: OpenRouter (Rekomendasi, ada model gratis)
OPENROUTER_API_KEY=sk-or-v1-xxxxxxxxxxxxx
```

> 💡 **Tanpa API key?** Aplikasi tetap berjalan! Fitur AI akan menggunakan mock/fallback data.

### Langkah 6: Konfigurasi Google Login (Opsional)

Untuk fitur Google Login, buat OAuth Client ID di [Google Cloud Console](https://console.cloud.google.com/):

```env
VITE_GOOGLE_CLIENT_ID=your_google_client_id.apps.googleusercontent.com
```

### Langkah 7: Jalankan Aplikasi

```bash
# CARA CEPAT (Jalankan semua sekaligus):
composer dev

# ATAU jalankan manual di 2 terminal terpisah:

# Terminal 1 - Backend
php artisan serve

# Terminal 2 - Frontend (Vite dev server)
npm run dev
```

🎉 Buka **http://localhost:8000** di browser kamu!

---

## 🐳 Docker Setup (Alternatif)

Jika kamu lebih suka menggunakan Docker:

```bash
# Build dan jalankan
docker-compose up -d --build

# Masuk ke container app
docker-compose exec app bash

# Di dalam container:
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
```

Aplikasi berjalan di **http://localhost:6767**

---

## 📂 Struktur Project

```
FokusinAja/
├── app/
│   ├── Http/Controllers/Api/   # API Controllers
│   ├── Models/                 # Eloquent Models
│   └── Services/               # Business Logic
│       ├── AIService.php       # AI Main Service
│       └── AI/                 # AI Sub-modules
│           ├── AIClient.php        # HTTP Client
│           ├── AIConfigService.php # Multi-provider Config
│           ├── AIParser.php        # Response Parser
│           ├── CacheLayer.php      # Caching
│           └── PromptBuilder.php   # Prompt Engineering
├── resources/js/
│   ├── components/             # Vue Components (22 files)
│   │   ├── Dashboard.vue       # Main Dashboard
│   │   ├── TasksPage.vue       # Task Management
│   │   ├── AIChatBubble.vue    # AI Companion
│   │   ├── ShopPage.vue        # XP Shop
│   │   └── ...
│   ├── router/                 # Vue Router
│   ├── stores/                 # Pinia Stores
│   └── composables/            # Vue Composables
├── database/
│   ├── migrations/             # Database Schema
│   └── seeders/                # Seed Data
├── docker/                     # Docker Config
├── docker-compose.yml
└── Dockerfile
```

---

## 🔌 API Endpoints

### Public (Tanpa Auth)
| Method | Endpoint | Deskripsi |
|---|---|---|
| `POST` | `/api/register` | Register akun baru |
| `POST` | `/api/login` | Login |
| `POST` | `/api/google-login` | Login via Google |
| `POST` | `/api/public/breakdown` | Test AI Breakdown (publik) |

### Protected (Butuh Token Sanctum)
| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/api/user` | Get profil user + mood + items |
| `GET/POST` | `/api/tasks` | CRUD Tasks |
| `POST` | `/api/tasks/smart` | Buat task via NLP |
| `POST` | `/api/tasks/{id}/breakdown` | AI breakdown ke subtask |
| `PATCH` | `/api/subtasks/{id}` | Update status subtask |
| `POST` | `/api/focus/start\|stop\|pause\|resume` | Kontrol Focus Session |
| `GET/POST` | `/api/moods` | Mood Tracking |
| `GET` | `/api/streaks` | Lihat Streak |
| `GET` | `/api/shop` | Lihat item Shop |
| `POST` | `/api/shop/buy` | Beli item |
| `POST` | `/api/ai/chat` | Chat dengan AI |
| `GET` | `/api/analytics/dashboard` | Statistik produktivitas |
| `GET` | `/api/badges` | Lihat badge |

---

## 🧪 Testing

```bash
# Jalankan test
php artisan test

# Atau via composer
composer test
```

---

## 📝 Catatan Penting

- **AI tanpa API key**: Semua fitur AI memiliki fallback/mock sehingga app tetap berfungsi
- **CORS**: Sudah dikonfigurasi untuk development lokal
- **Rate Limiting**: API dibatasi 40 request/menit untuk mencegah abuse
- **Gamifikasi**: XP dihitung otomatis berdasarkan prioritas tugas

---

## 🤝 Kontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b fitur/fitur-baru`)
3. Commit perubahan (`git commit -m 'Tambah fitur baru'`)
4. Push ke branch (`git push origin fitur/fitur-baru`)
5. Buat Pull Request

---

## 📄 Lisensi

Project ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).

---

<p align="center">
  Dibuat dengan ❤️ oleh <b>Billy</b> | FokusinAja © 2026
</p>
