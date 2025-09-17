# News Scraper

A Laravel-based news aggregation system that fetches articles from multiple news providers and provides REST APIs for accessing the data.

## Features

- **Multi-Source Aggregation**: Fetches news from The Guardian, New York Times, BBC News, and NewsAPI.org
- **Automated Scheduling**: Runs every 15 minutes to fetch latest articles
- **RESTful APIs**: Provides endpoints for articles, authors, categories, and sources
- **Search & Pagination**: All list endpoints support search and pagination
- **PSR-12 Compliant**: Code follows PHP standards

## Requirements

- PHP 8.1 or higher
- Composer
- SQLite (default) or MySQL/PostgreSQL
- Redis (for queues and caching)
- API keys for news providers (see Environment Setup)

## Installation

1. **Clone the repository:**
   ```bash
   git clone git@github.com:Debabrata-Ghosh/new-scrapper.git
   cd news-scraper
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Environment Variables:**
   Edit `.env` file and add your API keys:
   ```env
   GUARDIAN_API_KEY=your_guardian_key
   NYT_API_KEY=your_nyt_key
   BBC_API_KEY=your_bbc_key
   NEWSAPI_ORG_KEY=your_newsapi_org_key
   ```

5. **Database Setup:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Start the Application:**
   ```bash
   php artisan serve
   ```

## Scheduler Setup

The application automatically fetches news every 15 minutes. To enable the scheduler:

### For Production (Linux/Mac):
Add this to your crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### For Testing:
```bash
php artisan schedule:run
```

### Manual Article Fetch:
```bash
php artisan fetch:articles
```

## Laravel Horizon Setup

Laravel Horizon provides a beautiful dashboard for monitoring queues and jobs. To set it up:

1. **Install Laravel Horizon:**
   ```bash
   composer require laravel/horizon
   ```

2. **Publish Horizon Assets:**
   ```bash
   php artisan horizon:install
   php artisan horizon:publish
   ```

3. **Run Migrations (if needed):**
   ```bash
   php artisan migrate
   ```

4. **Configure Horizon:**
   Edit `config/horizon.php` to customize settings if needed.

5. **Start Horizon:**
   ```bash
   php artisan horizon
   ```

6. **Access Dashboard:**
   Visit `http://localhost:8000/horizon` in your browser.

### Running Horizon in Production:

**Using Supervisor (.conf file):**
```bash
sudo nano /etc/supervisord.d/horizon.conf
```

Add this configuration:
```ini
[program:horizon]
process_name=horizon
command=php /path-to-your-app/artisan horizon
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/path-to-your-app/storage/logs/horizon.log
```

Then reload and start:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start horizon
```
## API Documentation

Base URL: `http://localhost:8000/api`

### Authentication
Currently, no authentication required for the APIs.

### Endpoints

#### 1. Get Articles
```http
GET /api/articles
```

**Query Parameters:**
- `search` (string): Search across title, description, author, category, and source name
- `source` (string): Filter by source name
- `author` (string): Filter by author name
- `date` (string): Filter by date (YYYY-MM-DD)
- `category` (string): Filter by category
- `per_page` (int): Items per page (default: 20)

**Response:**
```json
{
  "status": true,
  "message": "Articles retrieved successfully",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "source_id": 1,
        "author": "John Doe",
        "category": "Technology",
        "title": "Article Title",
        "description": "Article description",
        "url": "https://example.com/article",
        "published_at": "2025-09-15T10:00:00Z",
        "created_at": "2025-09-15T10:00:00Z",
        "updated_at": "2025-09-15T10:00:00Z",
        "source": {
          "id": 1,
          "name": "BBC News",
          "base_url": "https://bbc.co.uk",
          "created_at": "2025-09-15T10:00:00Z",
          "updated_at": "2025-09-15T10:00:00Z"
        }
      }
    ],
    "first_page_url": "http://localhost:8000/api/articles?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/articles?page=1",
    "next_page_url": null,
    "path": "http://localhost:8000/api/articles",
    "per_page": 10,
    "prev_page_url": null,
    "to": 1,
    "total": 1
  }
}
```

#### 2. Get Authors
```http
GET /api/authors
```

**Query Parameters:**
- `search` (string): Search authors by name
- `per_page` (int): Items per page (default: 10)

**Response:**
```json
{
  "status": true,
  "message": "Authors retrieved successfully",
  "data": {
    "current_page": 1,
    "data": [
      "John Doe",
      "Jane Smith",
      "Bob Johnson"
    ],
    "first_page_url": "http://localhost:8000/api/authors?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/authors?page=1",
    "next_page_url": null,
    "path": "http://localhost:8000/api/authors",
    "per_page": 20,
    "prev_page_url": null,
    "to": 3,
    "total": 3
  }
}
```

#### 3. Get Categories
```http
GET /api/categories
```

**Query Parameters:**
- `search` (string): Search categories by name
- `per_page` (int): Items per page (default: 10)

**Response:**
```json
{
  "status": true,
  "message": "Categories retrieved successfully",
  "data": {
    "current_page": 1,
    "data": [
      "Technology",
      "Sports",
      "Politics"
    ],
    "first_page_url": "http://localhost:8000/api/categories?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/categories?page=1",
    "next_page_url": null,
    "path": "http://localhost:8000/api/categories",
    "per_page": 10,
    "prev_page_url": null,
    "to": 3,
    "total": 3
  }
}
```

#### 4. Get Sources
```http
GET /api/sources
```

**Query Parameters:**
- `search` (string): Search sources by name
- `per_page` (int): Items per page (default: 10)

**Response:**
```json
{
  "status": true,
  "message": "Sources retrieved successfully",
  "data": {
    "current_page": 1,
    "data": [
      "BBC News",
      "CNN",
      "The Guardian"
    ],
    "first_page_url": "http://localhost:8000/api/sources?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/sources?page=1",
    "next_page_url": null,
    "path": "http://localhost:8000/api/sources",
    "per_page": 10,
    "prev_page_url": null,
    "to": 3,
    "total": 3
  }
}
```

## Testing

Run the test suite:
```bash
php artisan test
```

Run specific tests:
```bash
php artisan test tests/Unit/ArticleControllerTest.php
php artisan test tests/Unit/AuthorControllerTest.php
php artisan test tests/Unit/CategoryControllerTest.php
php artisan test tests/Unit/SourceControllerTest.php
```

## Project Structure

```
app/
├── Console/
│   ├── Commands/
│   │   └── FetchArticlesCommand.php
├── Http/
│   └── Controllers/
│       ├── AuthorController.php
│       ├── CategoryController.php
│       ├── SourceController.php
│       └── ArticleController.php
├── Jobs/
│   └── FetchArticlesJob.php
├── Models/
│   ├── Article.php
│   └── Source.php
├── Services/
│   ├── NewsProvider.php (interface)
│   ├── ArticleAggregatorService.php
│   ├── GuardianApiService.php
│   ├── NytApiService.php
│   ├── BbcApiService.php
│   └── NewsApiOrgService.php
└── Repositories/
    └── ArticleRepository.php

database/
├── migrations/
│   ├── create_sources_table.php
│   └── create_articles_table.php
└── seeders/
    └── SourceSeeder.php

tests/
└── Unit/
    ├── ArticleControllerTest.php
    ├── AuthorControllerTest.php
    ├── CategoryControllerTest.php
    └── SourceControllerTest.php
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## License

This project is licensed under the MIT License.
