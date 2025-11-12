# KPPN Freeport Indonesia - Company Profile CMS

Laravel 12 Content Management System untuk company profile KPPN sebagai kontraktor Freeport Indonesia.

## Fitur Utama

### Frontend
- **Homepage**: Slider dinamis, layanan, proyek unggulan, testimonial, blog posts, dan client logos
- **About Page**: Informasi perusahaan, visi, misi, dan sejarah
- **Services**: Katalog layanan dengan detail lengkap
- **Projects**: Portfolio proyek dengan status (planning, ongoing, completed)
- **Team**: Profil tim dan manajemen
- **Blog**: Sistem blog dengan kategori dan tags
- **Contact**: Formulir kontak dan informasi perusahaan

### Admin Dashboard
- **Dashboard**: Statistik dan overview sistem
- **Company Info**: Manajemen informasi perusahaan
- **Sliders**: Manajemen banner slider homepage
- **Services**: CRUD layanan perusahaan
- **Projects**: Manajemen proyek dengan gallery
- **Team**: Manajemen anggota tim
- **Blog Posts**: Sistem manajemen konten blog
- **Testimonials**: Manajemen testimoni klien
- **Clients**: Manajemen logo klien
- **Certificates**: Manajemen sertifikat dan lisensi

## Database Structure

### Tables
1. **company_info**: Informasi perusahaan (single record)
2. **services**: Layanan perusahaan
3. **projects**: Portfolio proyek
4. **teams**: Anggota tim
5. **testimonials**: Testimonial klien
6. **posts**: Blog posts
7. **sliders**: Banner slider
8. **clients**: Client logos
9. **certificates**: Sertifikat dan lisensi
10. **users**: Admin users (dari Laravel Breeze)

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

### Setup Steps

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Configuration**
Edit `.env` file dan configure database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kppn_freeport
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Create Storage Link**
```bash
php artisan storage:link
```

6. **Build Assets**
```bash
npm run build
# Or for development
npm run dev
```

7. **Create Admin User**
```bash
php artisan tinker
```
Then run:
```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@kppn.com',
    'password' => bcrypt('password')
]);
```

8. **Run Development Server**
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`
Akses admin di: `http://localhost:8000/admin/dashboard`

## Default Admin Credentials
- Email: admin@kppn.com
- Password: password

**PENTING**: Segera ubah kredensial default setelah login pertama kali!

## Routes

### Frontend
- `/` - Homepage
- `/about` - About Us
- `/services` - Services List
- `/services/{slug}` - Service Detail
- `/projects` - Projects Portfolio
- `/projects/{slug}` - Project Detail
- `/team` - Our Team
- `/blog` - Blog Posts
- `/blog/{slug}` - Blog Post Detail
- `/contact` - Contact Page

### Admin
- `/admin/dashboard` - Dashboard
- `/admin/company-info` - Company Information
- `/admin/sliders` - Slider Management
- `/admin/services` - Services Management
- `/admin/projects` - Projects Management
- `/admin/team` - Team Management
- `/admin/posts` - Blog Posts Management
- `/admin/testimonials` - Testimonials Management
- `/admin/clients` - Clients Management
- `/admin/certificates` - Certificates Management

## Models & Relationships

### CompanyInfo
- Single record containing company information
- Fields: company name, about, vision, mission, contact info, social media

### Service
- Auto-generates slug from title
- Scope: active(), ordered()

### Project
- Auto-generates slug from title
- Status: planning, ongoing, completed
- Gallery stored as JSON
- Scope: active(), featured(), ordered(), byStatus()

### Team
- Team member profiles with social media links
- Scope: active(), ordered()

### Testimonial
- Client testimonials with ratings
- Scope: active(), ordered()

### Post
- Blog posts with author relationship
- Auto-generates slug from title
- Tags stored as JSON
- Scope: published(), featured()
- Relationship: belongsTo(User::class, 'author')

### Slider
- Homepage banner sliders
- Scope: active(), ordered()

### Client
- Client logos
- Scope: active(), ordered()

### Certificate
- Company certificates and licenses
- Expiry tracking
- Scope: active(), ordered()

## File Upload Handling

File uploads disimpan di `storage/app/public/`:
- Images: `/storage/images/`
- Documents: `/storage/documents/`

Akses file melalui: `Storage::url($path)`

## Customization

### Theme Colors
Edit Tailwind configuration di `tailwind.config.js` untuk mengubah warna tema.

### Logo & Branding
1. Update company info via admin panel
2. Upload logo dan favicon
3. Perubahan otomatis diterapkan di seluruh situs

## Security Features
- Authentication via Laravel Breeze
- CSRF Protection
- SQL Injection Protection via Eloquent ORM
- XSS Protection via Blade templating
- Password Hashing via bcrypt

## Performance Optimization
- Eager Loading untuk relationships
- Query Scopes untuk efficient queries
- Asset bundling via Vite
- Image optimization recommended

## Best Practices

### Adding New Content
1. Login ke admin panel
2. Navigate ke menu yang sesuai
3. Gunakan form CRUD yang tersedia
4. Upload gambar dengan resolusi optimal
5. Gunakan SEO-friendly descriptions

### Image Guidelines
- Sliders: 1920x800px
- Featured Images: 1200x600px
- Team Photos: 400x400px (square)
- Client Logos: Transparent PNG, max 300px width

## Support & Documentation
- Laravel Documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Laravel Breeze: https://laravel.com/docs/starter-kits

## License
Proprietary - KPPN Freeport Indonesia

## Credits
Built with Laravel 12, Tailwind CSS, and Laravel Breeze.
