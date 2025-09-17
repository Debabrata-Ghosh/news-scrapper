<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Documentation - {{ config('app.name', 'News Scraper') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: #1f2937;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .header p {
            color: #6b7280;
            font-size: 1.125rem;
        }

        .nav {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .nav-link {
            padding: 0.5rem 1rem;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: #e2e8f0;
            color: #334155;
        }

        .endpoint-section {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .endpoint-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .method {
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            color: white;
        }

        .method.GET { background: #10b981; }
        .method.POST { background: #f59e0b; }
        .method.PUT { background: #3b82f6; }
        .method.DELETE { background: #ef4444; }

        .endpoint-url {
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
        }

        .endpoint-description {
            color: #6b7280;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .params-section, .response-section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #374151;
        }

        .params-table, .response-example {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        .params-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .params-table th, .params-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .params-table th {
            background: #f1f5f9;
            font-weight: 600;
            color: #374151;
        }

        .param-required {
            color: #ef4444;
            font-weight: 600;
        }

        .response-example {
            padding: 1rem;
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 0.875rem;
            color: #374151;
            overflow-x: auto;
        }

        .code-block {
            background: #1f2937;
            color: #e5e7eb;
            padding: 1rem;
            border-radius: 6px;
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 0.875rem;
            overflow-x: auto;
            margin: 1rem 0;
            line-height: 1.6;
        }

        .code-block .comment {
            color: #6b7280;
            font-style: italic;
        }

        .code-block .url {
            color: #60a5fa;
        }

        .code-block .method {
            color: #10b981;
            font-weight: bold;
        }

        /* JSON Syntax Highlighting */
        .json-key { color: #fbbf24; }
        .json-string { color: #34d399; }
        .json-number { color: #60a5fa; }
        .json-boolean { color: #f87171; }
        .json-null { color: #f87171; }
        .json-brace { color: #e5e7eb; }
        .json-bracket { color: #e5e7eb; }
        .json-colon { color: #e5e7eb; }
        .json-comma { color: #e5e7eb; }

        /* Indentation classes */
        .indent-0 { margin-left: 0; }
        .indent-1 { margin-left: 1rem; }
        .indent-2 { margin-left: 2rem; }
        .indent-3 { margin-left: 3rem; }
        .indent-4 { margin-left: 4rem; }
        .indent-5 { margin-left: 5rem; }

        .back-link {
            display: inline-block;
            margin-bottom: 2rem;
            padding: 0.75rem 1.5rem;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .back-link:hover {
            background: #4338ca;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .endpoint-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .nav-links {
                flex-direction: column;
            }

            .nav-link {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Back to Home</a>

        <div class="header">
            <h1>📚 API Documentation</h1>
            <p>Complete guide to News Scraper REST APIs</p>
        </div>

        <div class="nav">
            <div class="nav-links">
                <a href="#articles" class="nav-link">Articles</a>
                <a href="#authors" class="nav-link">Authors</a>
                <a href="#categories" class="nav-link">Categories</a>
                <a href="#sources" class="nav-link">Sources</a>
            </div>
        </div>

        <!-- Articles API -->
        <section id="articles" class="endpoint-section">
            <div class="endpoint-header">
                <span class="method GET">GET</span>
                <div class="endpoint-url">/api/articles</div>
            </div>
            <div class="endpoint-description">
                Retrieve paginated list of news articles with advanced search and filtering capabilities.
            </div>

            <div class="params-section">
                <div class="section-title">Query Parameters</div>
                <div class="params-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Example</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>search</td>
                                <td>string</td>
                                <td>Search across title, description, author, category, and source name</td>
                                <td>technology</td>
                            </tr>
                            <tr>
                                <td>source</td>
                                <td>string</td>
                                <td>Filter by news source name</td>
                                <td>BBC News</td>
                            </tr>
                            <tr>
                                <td>author</td>
                                <td>string</td>
                                <td>Filter by article author</td>
                                <td>John Doe</td>
                            </tr>
                            <tr>
                                <td>category</td>
                                <td>string</td>
                                <td>Filter by article category</td>
                                <td>Technology</td>
                            </tr>
                            <tr>
                                <td>date</td>
                                <td>string</td>
                                <td>Filter by publication date (YYYY-MM-DD)</td>
                                <td>2025-09-15</td>
                            </tr>
                            <tr>
                                <td>per_page</td>
                                <td>integer</td>
                                <td>Items per page (default: 20)</td>
                                <td>10</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="response-section">
                <div class="section-title">Response Format</div>
                <div class="response-example">
                    <div class="code-block">
<span class="json-brace indent-0">{</span><br>
<span class="json-key indent-1">"status"</span><span class="json-colon">:</span> <span class="json-boolean">true</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"message"</span><span class="json-colon">:</span> <span class="json-string">"Articles retrieved successfully"</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"data"</span><span class="json-colon">:</span> <span class="json-brace">{</span><br>
<span class="json-key indent-2">"current_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"data"</span><span class="json-colon">:</span> <span class="json-bracket">[</span><br>
<span class="json-brace indent-3">{</span><br>
<span class="json-key indent-4">"id"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"source_id"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"author"</span><span class="json-colon">:</span> <span class="json-string">"John Doe"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"category"</span><span class="json-colon">:</span> <span class="json-string">"Technology"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"title"</span><span class="json-colon">:</span> <span class="json-string">"Latest Tech News"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"description"</span><span class="json-colon">:</span> <span class="json-string">"Breaking news in technology..."</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"url"</span><span class="json-colon">:</span> <span class="json-string">"https://example.com/article"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"published_at"</span><span class="json-colon">:</span> <span class="json-string">"2025-09-15T10:00:00Z"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"created_at"</span><span class="json-colon">:</span> <span class="json-string">"2025-09-15T10:00:00Z"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"updated_at"</span><span class="json-colon">:</span> <span class="json-string">"2025-09-15T10:00:00Z"</span><span class="json-comma">,</span><br>
<span class="json-key indent-4">"source"</span><span class="json-colon">:</span> <span class="json-brace">{</span><br>
<span class="json-key indent-5">"id"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-5">"name"</span><span class="json-colon">:</span> <span class="json-string">"BBC News"</span><span class="json-comma">,</span><br>
<span class="json-key indent-5">"base_url"</span><span class="json-colon">:</span> <span class="json-string">"https://bbc.co.uk"</span><span class="json-comma">,</span><br>
<span class="json-key indent-5">"created_at"</span><span class="json-colon">:</span> <span class="json-string">"2025-09-15T10:00:00Z"</span><span class="json-comma">,</span><br>
<span class="json-key indent-5">"updated_at"</span><span class="json-colon">:</span> <span class="json-string">"2025-09-15T10:00:00Z"</span><br>
<span class="json-brace indent-4">}</span><br>
<span class="json-brace indent-3">}</span><br>
<span class="json-bracket indent-2">]</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"first_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/articles?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"from"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page"</span><span class="json-colon">:</span> <span class="json-number">5</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/articles?page=5"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"next_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/articles?page=2"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"path"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/articles"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"per_page"</span><span class="json-colon">:</span> <span class="json-number">20</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"prev_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"to"</span><span class="json-colon">:</span> <span class="json-number">20</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"total"</span><span class="json-colon">:</span> <span class="json-number">100</span><br>
<span class="json-brace indent-1">}</span><br>
<span class="json-brace indent-0">}</span>
                    </div>
                </div>
            </div>

            <div class="section-title">Example Requests</div>
            <div class="code-block">
<span class="comment">// Get all articles</span><br>
<span class="method">GET</span> <span class="url">/api/articles</span>

<br><span class="comment">// Search for technology articles</span><br>
<span class="method">GET</span> <span class="url">/api/articles?search=technology</span>

<br><span class="comment">// Filter by source and category</span><br>
<span class="method">GET</span> <span class="url">/api/articles?source=BBC%20News&category=Technology</span>

<br><span class="comment">// Custom pagination</span><br>
<span class="method">GET</span> <span class="url">/api/articles?per_page=5&page=2</span>

<br><span class="comment">// Combined search and filters</span><br>
<span class="method">GET</span> <span class="url">/api/articles?search=ai&source=BBC%20News&per_page=10</span>
            </div>
        </section>

        <!-- Authors API -->
        <section id="authors" class="endpoint-section">
            <div class="endpoint-header">
                <span class="method GET">GET</span>
                <div class="endpoint-url">/api/authors</div>
            </div>
            <div class="endpoint-description">
                Retrieve paginated list of all article authors with search functionality.
            </div>

            <div class="params-section">
                <div class="section-title">Query Parameters</div>
                <div class="params-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Example</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>search</td>
                                <td>string</td>
                                <td>Search authors by name</td>
                                <td>John</td>
                            </tr>
                            <tr>
                                <td>per_page</td>
                                <td>integer</td>
                                <td>Items per page (default: 10)</td>
                                <td>20</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="response-section">
                <div class="section-title">Response Format</div>
                <div class="response-example">
                    <div class="code-block">
<span class="json-brace indent-0">{</span><br>
<span class="json-key indent-1">"status"</span><span class="json-colon">:</span> <span class="json-boolean">true</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"message"</span><span class="json-colon">:</span> <span class="json-string">"Authors retrieved successfully"</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"data"</span><span class="json-colon">:</span> <span class="json-brace">{</span><br>
<span class="json-key indent-2">"current_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"data"</span><span class="json-colon">:</span> <span class="json-bracket">[</span><br>
<span class="json-string indent-3">"John Doe"</span><span class="json-comma">,</span><br>
<span class="json-string indent-3">"Jane Smith"</span><span class="json-comma">,</span><br>
<span class="json-string indent-3">"Bob Johnson"</span><br>
<span class="json-bracket indent-2">]</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"first_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/authors?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"from"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/authors?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"next_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"path"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/authors"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"per_page"</span><span class="json-colon">:</span> <span class="json-number">10</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"prev_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"to"</span><span class="json-colon">:</span> <span class="json-number">3</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"total"</span><span class="json-colon">:</span> <span class="json-number">3</span><br>
<span class="json-brace indent-1">}</span><br>
<span class="json-brace indent-0">}</span>
                    </div>
                </div>
            </div>

            <div class="section-title">Example Requests</div>
            <div class="code-block">
<span class="comment">// Get all authors</span><br>
<span class="method">GET</span> <span class="url">/api/authors</span>

<br><span class="comment">// Search for authors by name</span><br>
<span class="method">GET</span> <span class="url">/api/authors?search=john</span>

<br><span class="comment">// Custom pagination</span><br>
<span class="method">GET</span> <span class="url">/api/authors?per_page=5</span>

<br><span class="comment">// Search with pagination</span><br>
<span class="method">GET</span> <span class="url">/api/authors?search=smith&per_page=10</span>
            </div>
        </section>

        <!-- Categories API -->
        <section id="categories" class="endpoint-section">
            <div class="endpoint-header">
                <span class="method GET">GET</span>
                <div class="endpoint-url">/api/categories</div>
            </div>
            <div class="endpoint-description">
                Retrieve paginated list of all article categories with search functionality.
            </div>

            <div class="params-section">
                <div class="section-title">Query Parameters</div>
                <div class="params-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Example</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>search</td>
                                <td>string</td>
                                <td>Search categories by name</td>
                                <td>tech</td>
                            </tr>
                            <tr>
                                <td>per_page</td>
                                <td>integer</td>
                                <td>Items per page (default: 10)</td>
                                <td>15</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="response-section">
                <div class="section-title">Response Format</div>
                <div class="response-example">
                    <div class="code-block">
<span class="json-brace indent-0">{</span><br>
<span class="json-key indent-1">"status"</span><span class="json-colon">:</span> <span class="json-boolean">true</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"message"</span><span class="json-colon">:</span> <span class="json-string">"Categories retrieved successfully"</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"data"</span><span class="json-colon">:</span> <span class="json-brace">{</span><br>
<span class="json-key indent-2">"current_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"data"</span><span class="json-colon">:</span> <span class="json-bracket">[</span><br>
<span class="json-string indent-3">"Technology"</span><span class="json-comma">,</span><br>
<span class="json-string indent-3">"Sports"</span><span class="json-comma">,</span><br>
<span class="json-string indent-3">"Politics"</span><br>
<span class="json-bracket indent-2">]</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"first_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/categories?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"from"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/categories?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"next_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"path"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/categories"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"per_page"</span><span class="json-colon">:</span> <span class="json-number">10</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"prev_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"to"</span><span class="json-colon">:</span> <span class="json-number">3</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"total"</span><span class="json-colon">:</span> <span class="json-number">3</span><br>
<span class="json-brace indent-1">}</span><br>
<span class="json-brace indent-0">}</span>
                    </div>
                </div>
            </div>

            <div class="section-title">Example Requests</div>
            <div class="code-block">
<span class="comment">// Get all categories</span><br>
<span class="method">GET</span> <span class="url">/api/categories</span>

<br><span class="comment">// Search for categories by name</span><br>
<span class="method">GET</span> <span class="url">/api/categories?search=tech</span>

<br><span class="comment">// Custom pagination</span><br>
<span class="method">GET</span> <span class="url">/api/categories?per_page=5</span>

<br><span class="comment">// Search with pagination</span><br>
<span class="method">GET</span> <span class="url">/api/categories?search=sports&per_page=10</span>
            </div>
        </section>

        <!-- Sources API -->
        <section id="sources" class="endpoint-section">
            <div class="endpoint-header">
                <span class="method GET">GET</span>
                <div class="endpoint-url">/api/sources</div>
            </div>
            <div class="endpoint-description">
                Retrieve paginated list of all news sources with search functionality.
            </div>

            <div class="params-section">
                <div class="section-title">Query Parameters</div>
                <div class="params-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Example</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>search</td>
                                <td>string</td>
                                <td>Search sources by name</td>
                                <td>BBC</td>
                            </tr>
                            <tr>
                                <td>per_page</td>
                                <td>integer</td>
                                <td>Items per page (default: 10)</td>
                                <td>25</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="response-section">
                <div class="section-title">Response Format</div>
                <div class="response-example">
                    <div class="code-block">
<span class="json-brace indent-0">{</span><br>
<span class="json-key indent-1">"status"</span><span class="json-colon">:</span> <span class="json-boolean">true</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"message"</span><span class="json-colon">:</span> <span class="json-string">"Sources retrieved successfully"</span><span class="json-comma">,</span><br>
<span class="json-key indent-1">"data"</span><span class="json-colon">:</span> <span class="json-brace">{</span><br>
<span class="json-key indent-2">"current_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"data"</span><span class="json-colon">:</span> <span class="json-bracket">[</span><br>
<span class="json-string indent-3">"BBC News"</span><span class="json-comma">,</span><br>
<span class="json-string indent-3">"CNN"</span><span class="json-comma">,</span><br>
<span class="json-string indent-3">"The Guardian"</span><br>
<span class="json-bracket indent-2">]</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"first_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/sources?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"from"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page"</span><span class="json-colon">:</span> <span class="json-number">1</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"last_page_url"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/sources?page=1"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"next_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"path"</span><span class="json-colon">:</span> <span class="json-string">"http://localhost:8000/api/sources"</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"per_page"</span><span class="json-colon">:</span> <span class="json-number">10</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"prev_page_url"</span><span class="json-colon">:</span> <span class="json-null">null</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"to"</span><span class="json-colon">:</span> <span class="json-number">3</span><span class="json-comma">,</span><br>
<span class="json-key indent-2">"total"</span><span class="json-colon">:</span> <span class="json-number">3</span><br>
<span class="json-brace indent-1">}</span><br>
<span class="json-brace indent-0">}</span>
                    </div>
                </div>
            </div>

            <div class="section-title">Example Requests</div>
            <div class="code-block">
<span class="comment">// Get all sources</span><br>
<span class="method">GET</span> <span class="url">/api/sources</span>

<br><span class="comment">// Search for sources by name</span><br>
<span class="method">GET</span> <span class="url">/api/sources?search=BBC</span>

<br><span class="comment">// Custom pagination</span><br>
<span class="method">GET</span> <span class="url">/api/sources?per_page=5</span>

<br><span class="comment">// Search with pagination</span><br>
<span class="method">GET</span> <span class="url">/api/sources?search=news&per_page=10</span>
            </div>
        </section>
    </div>
</body>
</html>