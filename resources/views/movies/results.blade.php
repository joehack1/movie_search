<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f7fafc; color: #1a202c; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .movie-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; }
        .movie-card { background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
        .movie-poster { width: 100%; height: 400px; object-fit: cover; }
        .movie-info { padding: 1rem; }
        .movie-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; }
        .movie-year { color: #718096; margin-bottom: 0.5rem; }
        .movie-plot { color: #4a5568; font-size: 0.875rem; line-height: 1.5; }
        .back-link { display: inline-block; margin-bottom: 2rem; color: #3182ce; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .no-results { text-align: center; padding: 4rem; color: #718096; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('movies.search') }}" class="back-link">&larr; Back to Search</a>
        <h1>Search Results for "{{ $query }}"</h1>

        @if($movies && count($movies) > 0)
            <div class="movie-grid">
                @foreach($movies as $movie)
                    <div class="movie-card">
                        @if($movie['Poster'] && $movie['Poster'] !== 'N/A')
                            <img src="{{ $movie['Poster'] }}" alt="{{ $movie['Title'] }}" class="movie-poster">
                        @else
                            <div style="height: 400px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #718096;">No Image Available</div>
                        @endif
                        <div class="movie-info">
                            <h3 class="movie-title">{{ $movie['Title'] }}</h3>
                            <p class="movie-year">{{ $movie['Year'] }}</p>
                            <p class="movie-plot">{{ $movie['Plot'] ?? 'No description available.' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-results">
                <h2>No movies found</h2>
                <p>Try searching for a different movie title.</p>
            </div>
        @endif
    </div>
</body>
</html>
