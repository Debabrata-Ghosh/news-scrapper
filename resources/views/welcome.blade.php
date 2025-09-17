<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'News Scraper') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .hero {
            text-align: center;
            padding: 4rem 0;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #4f46e5;
        }

        .feature-card p {
            color: #6b7280;
            line-height: 1.6;
        }

        .api-section {
            background: white;
            border-radius: 12px;
            padding: 3rem;
            margin: 4rem 0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .api-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: #1f2937;
            text-align: center;
        }

        .api-endpoints {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .endpoint {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            font-family: 'Monaco', 'Menlo', monospace;
        }

        .endpoint .method {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .method.GET { background: #10b981; color: white; }
        .method.POST { background: #f59e0b; color: white; }
        .method.PUT { background: #3b82f6; color: white; }
        .method.DELETE { background: #ef4444; color: white; }

        .endpoint .url {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .endpoint .description {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .cta-buttons {
            text-align: center;
            margin-top: 3rem;
        }

        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin: 0 1rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: white;
            color: #4f46e5;
            border: 2px solid #4f46e5;
        }

        .btn-secondary:hover {
            background: #4f46e5;
            color: white;
        }

        .footer {
            text-align: center;
            padding: 2rem 0;
            color: white;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .api-endpoints {
                grid-template-columns: 1fr;
            }

            .btn {
                display: block;
                margin: 1rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Hero Section -->
        <section class="hero">
            <h1>📰 News Scraper</h1>
            <p>A powerful Laravel-based news aggregation system that fetches articles from multiple news providers and provides clean REST APIs for accessing the data.</p>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="feature-card">
                <h3>🔄 Automated Aggregation</h3>
                <p>Fetches news articles every 15 minutes from multiple sources including NewsAPI, The Guardian, New York Times, BBC News, and more.</p>
            </div>

            <div class="feature-card">
                <h3>🚀 RESTful APIs</h3>
                <p>Clean, well-documented APIs for articles, authors, categories, and sources with search and pagination support.</p>
            </div>

            <div class="feature-card">
                <h3>🔍 Advanced Search</h3>
                <p>Search across article titles, descriptions, authors, categories, and source names with flexible filtering options.</p>
            </div>

            <div class="feature-card">
                <h3>⚡ High Performance</h3>
                <p>Optimized database queries with proper indexing and background job processing for efficient data handling.</p>
            </div>

            <div class="feature-card">
                <h3>🧪 Well Tested</h3>
                <p>Comprehensive unit tests for all API endpoints ensuring reliability and maintainability.</p>
            </div>

            <div class="feature-card">
                <h3>📱 PSR-12 Compliant</h3>
                <p>Follows PHP standards for clean, maintainable, and professional code structure.</p>
            </div>
        </section>

        <!-- API Documentation Section -->
        <section class="api-section">
            <h2>📚 API Endpoints</h2>

            <div class="api-endpoints">
                <div class="endpoint">
                    <span class="method GET">GET</span>
                    <div class="url">/api/articles</div>
                    <div class="description">Get paginated articles with search and filtering</div>
                </div>

                <div class="endpoint">
                    <span class="method GET">GET</span>
                    <div class="url">/api/authors</div>
                    <div class="description">Get list of all authors with search</div>
                </div>

                <div class="endpoint">
                    <span class="method GET">GET</span>
                    <div class="url">/api/categories</div>
                    <div class="description">Get list of all categories with search</div>
                </div>

                <div class="endpoint">
                    <span class="method GET">GET</span>
                    <div class="url">/api/sources</div>
                    <div class="description">Get list of all news sources with search</div>
                </div>
            </div>

            <div class="cta-buttons">
                <a href="/api-docs" class="btn btn-primary">📖 View API Documentation</a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; 2025 News Scraper. Built with Laravel & PHP.</p>
        </footer>
    </div>
</body>
</html>
