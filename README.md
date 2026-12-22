# Sorolata 🇧🇩
### Preserving Bangladesh's Living Heritage Through Digital Commerce

<p align="center">
  <strong>Discover. Preserve. Celebrate.</strong>
</p>

<p align="center">
  <a href="https://sorolata.com/">Live Website</a> •
  <a href="https://github.com/fatema-alt/Sorolata">GitHub Repository</a> •
  <a href="https://sorolata.com/docs/api">API Documentation</a>
</p>

---

## 🌿 About Sorolata

**Sorolata** is a heritage-focused e-commerce platform designed to showcase, preserve, and promote Bangladesh's traditional craftsmanship through digital technology.

Bangladesh has a rich cultural heritage of handloom textiles, Jamdani, Nakshi Kantha, pottery, brassware, and countless other traditional crafts. However, many local artisans and traditional craft communities face challenges in reaching modern customers and wider markets.

Sorolata aims to bridge this gap by connecting traditional craftsmanship with modern digital commerce.

The platform brings together authentic handmade products, artisan stories, regional craft traditions, and a modern online shopping experience.

**Our vision:** To build a digital gateway for Bangladesh's living heritage, empowering artisans while making traditional craftsmanship accessible to the world.

## ✨ Key Features

### 🛍️ E-commerce & Shopping
- Modern product catalog and product detail pages.
- Product categories and curated collections.
- Product variants, SKU management, and inventory tracking.
- Persistent shopping cart.
- Wishlist and save-for-later functionality.
- Coupon and discount management.
- Guest and registered customer checkout.
- Order management and order tracking.
- Customer reviews and ratings.

### 🧵 Heritage & Artisan Discovery
- Artisan profiles and craft histories.
- District-based heritage discovery.
- Regional craft and geographical provenance.
- Traditional product stories and cultural information.
- Editorial stories highlighting Bangladesh's craftsmanship.
- Curated heritage collections.

### 💳 Payment & Delivery Architecture
- Modular payment gateway architecture.
- Bangladesh-focused payment configuration for bKash, Nagad, Rocket, and SSLCommerz.
- International payment gateway architecture for Stripe and PayPal.
- Cash on Delivery (COD) support and verification controls.
- Shipping zones and location-based delivery rates.
- Courier integration-ready architecture for services such as Steadfast, Pathao, RedX, and DHL.

*Payment and courier services require their respective credentials and provider configurations.*

### 🎨 Visual Page Builder & CMS
- Customizable homepage sections.
- Visual page builder with reusable content blocks.
- Dynamic page layouts.
- Editorial content and storytelling management.
- Media library.
- SEO metadata management.
- Centralized design tokens and reusable components.

### ⚙️ Enterprise Administration
- Centralized admin dashboard.
- Product and inventory management.
- Order and payment verification.
- Customer management.
- Artisan and district management.
- Collection and category management.
- Review moderation.
- Discount and coupon management.
- Store settings and configuration.
- Activity logs and database backup management.

### 📱 API-First Architecture
- Versioned REST API (`/api/v1`).
- Laravel Sanctum authentication.
- Guest and authenticated shopping sessions.
- Product, category, artisan, and district APIs.
- Cart, checkout, and order APIs.
- Wishlist and customer profile APIs.
- CMS and visual page builder APIs.
- Search and autocomplete endpoints.
- Architecture designed for future mobile and headless applications.

---

## 🧰 Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+ |
| Framework | Laravel 12 |
| Frontend | Blade |
| Reactive Components | Livewire 4 |
| JavaScript | Alpine.js 3 |
| CSS Framework | Tailwind CSS 4 |
| Build Tool | Vite 7 |
| Authentication | Laravel Sanctum |
| Search | Laravel Scout |
| Database | MySQL / SQLite |
| Image Processing | Intervention Image |
| Testing | PHPUnit 11 |
| Dependency Management | Composer & npm |

---

## 🏗️ Project Architecture

Sorolata follows a modular Laravel application structure, separating application logic, commerce services, content management, and API functionality.

```text
Sorolata/
│
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Livewire/
│   ├── Mail/
│   ├── Models/
│   ├── Providers/
│   ├── Services/
│   └── Traits/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   ├── factories/
│   └── sorolata_database_backup.sql
│
├── public/
│   ├── build/
│   ├── docs/
│   ├── images/
│   └── index.php
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── api.php
│   ├── web.php
│   └── console.php
│
├── tests/
│
├── scripts/
├── storage/
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

---

## 🚀 Getting Started

Follow these instructions to run Sorolata in your local development environment.

### 1. Prerequisites

Make sure you have installed:

- PHP 8.2 or later
- Composer
- Node.js and npm
- MySQL or SQLite
- Git

### 2. Clone the Repository

```bash
git clone https://github.com/fatema-alt/Sorolata.git

cd Sorolata
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment Variables

Create your environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database settings inside `.env`.

For MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sorolata
DB_USERNAME=root
DB_PASSWORD=
```

For SQLite, configure:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

Create the SQLite database file if it does not already exist.

### 6. Run Database Migrations

```bash
php artisan migrate
```

If you intend to use the supplied database backup instead, import `database/sorolata_database_backup.sql` into your configured MySQL database rather than importing it on top of a freshly migrated database.

### 7. Build Frontend Assets

For production:

```bash
npm run build
```

For frontend development:

```bash
npm run dev
```

### 8. Start the Laravel Server

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

---

## 🔌 API Documentation

Sorolata provides a versioned REST API designed to support the storefront and future mobile or headless applications.

**API Base URL:**

```text
https://sorolata.com/api/v1
```

**Interactive API documentation:**

https://sorolata.com/docs/api

### Main API Modules

| Module | Endpoint |
|---|---|
| Authentication | `/auth` |
| Products | `/products` |
| Categories | `/categories` |
| Collections | `/collections` |
| Divisions | `/divisions` |
| Districts | `/districts` |
| Artisans | `/artisans` |
| Shopping Cart | `/cart` |
| Checkout | `/checkout` |
| Orders | `/orders` |
| Customer | `/customer` |
| CMS | `/homepage/sections` |
| Visual Builder | `/builder` |
| Search | `/search` |
| System Configuration | `/system/config` |

Authenticated API requests use Laravel Sanctum bearer tokens.

---

## 🌐 Deployment

Sorolata includes a deployment guide for Hostinger Cloud Web Hosting.

See:

**[HOSTINGER_DEPLOYMENT_GUIDE.md](HOSTINGER_DEPLOYMENT_GUIDE.md)**

The guide covers:

- Connecting the GitHub repository to Hostinger.
- Configuring the Laravel document root.
- Creating and importing the MySQL database.
- Configuring production environment variables.
- Running Laravel optimization commands.
- Linking public storage.

### Production Environment

Before deployment:

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Configure the production database.
- Add valid payment gateway credentials.
- Configure mail services.
- Use HTTPS.
- Keep `.env` and private credentials out of version control.

---

## 🧪 Testing

Run the automated test suite using:

```bash
php artisan test
```

Or:

```bash
composer test
```

---

## 📚 Additional Technical Documentation

Detailed architecture and implementation specifications are available in the repository:

| Document | Description |
|---|---|
| [API Architecture](SOROLATA_API_ARCHITECTURE_SPECIFICATION.md) | API design, authentication, endpoints, and scalability |
| [Commerce Engine](SOROLATA_COMMERCE_ENGINE_SPECIFICATION.md) | Products, inventory, checkout, payments, and shipping |
| [Database Architecture](SOROLATA_DATABASE_ARCHITECTURE_SPECIFICATION.md) | Database structure and relationships |
| [Design System](SOROLATA_DESIGN_SYSTEM_SPECIFICATION.md) | UI/UX principles, typography, colors, and layout |
| [Enterprise CMS & Admin](SOROLATA_ENTERPRISE_CMS_ADMIN_SPECIFICATION.md) | Administration and content management |
| [Visual Page Builder](SOROLATA_VISUAL_PAGE_BUILDER_SPECIFICATION.md) | Page builder architecture and reusable blocks |
| [Hostinger Deployment](HOSTINGER_DEPLOYMENT_GUIDE.md) | Production deployment instructions |

---

## 🛣️ Future Vision

Sorolata is designed with long-term extensibility in mind.

Potential future directions include:

- Dedicated Android and iOS applications.
- International marketplace expansion.
- Multi-vendor artisan marketplace.
- B2B wholesale commerce.
- Advanced artisan verification and provenance.
- Enhanced heritage storytelling and digital archives.
- Headless storefront integrations.

---

## 🤝 Contributing

Contributions, suggestions, and feedback are welcome.

If you would like to contribute:

1. Fork the repository.
2. Create a feature branch.
3. Implement your changes.
4. Test your implementation.
5. Submit a pull request with a clear description.

---

## 🔐 Security

If you discover a security vulnerability, please avoid publishing sensitive exploit details in public issues.

Contact the repository maintainer privately to report the issue.

Never commit API keys, passwords, payment credentials, or production environment files.

---

## 📄 License

No project-specific open-source license has been declared in this repository. Please contact the project owner before redistributing or reusing the code.

---

## 💚 Acknowledgment

Sorolata is built with the vision of celebrating Bangladesh's traditional craftsmanship, supporting local artisans, and connecting the country's cultural heritage with the digital world.

**Made with ❤️ for Bangladesh and its living heritage.**

<p align="center">
  <strong>SOROLATA — Where Heritage Meets the Future.</strong>
</p>
