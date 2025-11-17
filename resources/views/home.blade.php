<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <title>Home</title>
</head>
<body>
    <div class="navbar-container">
        <div class="navbar-content">
            <div class="logo">
                <p>VoyageExp</p>
            </div>
            <div>
                @if (Route::has('login'))
                    <nav class="">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="link-register">Dashboard</a>
                         @else
                            <a href="{{ route('login') }}" class="link-login">Log in</a>

                             @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="link-register">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </div>
    </div>
    <div class="space-1"></div>
    <div class="filter-section">
        <div class="filter-header">
            <p>Filter</p>
        </div>
        <div class="filter-content">
            <form action="{{route('filterParDate')}}" method="post">
                @csrf
                <div class="filter-category">
                    <input type="checkbox" value="last" name="date_filter" style="border:2px dotted #00f;display:block;background:#ff0000;" /> 
                    <p>Last Date</p>
                </div>
                <div class="filter-category">
                    <input type="checkbox" value="new" name="date_filter" style="border:2px dotted #00f;display:block;background:#ff0000;" /> 
                    <p>New Date</p>
                </div>
                <button type="submit">Search By Categorie</button>
            </form>
        </div>
    </div>
    <div class="content-section">
        <div class="search-bar-section">
            <form action="{{route('searchByName')}}" method="post">
                @csrf
                <input type="text" name="search" placeholder="Search..." class="search-bar"/>
                <button type="submit">Search</button>
            </form>
        </div>
        <div class="voyages-section">
            <div class="voyage-header">
                <p>Voyages</p>
            </div>
            <div class="voyage-cards">
                @foreach($posts as $post)
                    <div class="voyage-card">
                        <div class="voyage-image">
                            <img src="{{ asset('images/' . $post->image) }}" alt="Voyage 1" class="voyage-image" />
                        </div>
                        <div class="voyage-info">
                            <h3>Explore {{$post->title}}</h3>
                            <p>{{$post->content}}</p>
                        </div>
                        <div class="voyage-action">
                            <form action="{{route('poste-detaille', $post->id )}}" method="get">
                                @csrf
                                <button>See More</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoyageExp - Explore the World</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e5a5f;
            --primary-light: #2a7a7f;
            --primary-dark: #0f3a3f;
            --accent: #e8a537;
            --accent-light: #f0b855;
            --neutral-light: #f8fafb;
            --neutral-medium: #e8eaed;
            --neutral-dark: #3a3f47;
            --text-primary: #1a1d23;
            --text-secondary: #6b7280;
            --bg-white: #ffffff;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            background-color: var(--neutral-light);
            color: var(--text-primary);
            line-height: 1.6;
        }

        /* ========== NAVBAR ========== */
        .navbar-container {
            background: var(--bg-white);
            border-bottom: 1px solid var(--neutral-medium);
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        .navbar-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .logo p {
            margin: 0;
        }

        nav {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .link-login,
        .link-register {
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .link-login {
            color: var(--text-primary);
        }

        .link-login:hover {
            color: var(--primary);
            background-color: rgba(30, 90, 95, 0.05);
        }

        .link-register {
            color: var(--bg-white);
            background-color: var(--primary);
        }

        .link-register:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* ========== FILTER SECTION ========== */
        .space-1 {
            height: 2rem;
        }

        .filter-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            margin-bottom: 3rem;
        }

        .filter-header {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
        }

        .filter-content {
            background: var(--bg-white);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
        }

        .filter-content form {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            align-items: flex-end;
        }

        .filter-category {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .filter-category input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            cursor: pointer;
            accent-color: var(--accent) !important;
            border: 2px solid var(--neutral-medium) !important;
            border-radius: 0.375rem !important;
            background-color: var(--bg-white) !important;
            transition: var(--transition);
        }

        .filter-category input[type="checkbox"]:hover {
            border-color: var(--accent) !important;
        }

        .filter-category p {
            font-weight: 500;
            color: var(--text-primary);
            margin: 0;
        }

        .filter-content button {
            background-color: var(--primary);
            color: var(--bg-white);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .filter-content button:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .filter-content button:active {
            transform: translateY(0);
        }

        /* ========== SEARCH BAR SECTION ========== */
        .content-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .search-bar-section {
            margin-bottom: 3rem;
        }

        .search-bar-section form {
            display: flex;
            gap: 0.75rem;
        }

        .search-bar {
            flex: 1;
            padding: 1rem 1.25rem;
            border: 2px solid var(--neutral-medium);
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--bg-white);
        }

        .search-bar:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 90, 95, 0.1);
        }

        .search-bar::placeholder {
            color: var(--text-secondary);
        }

        .search-bar-section button {
            padding: 1rem 2rem;
            background-color: var(--accent);
            color: var(--bg-white);
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .search-bar-section button:hover {
            background-color: var(--accent-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .search-bar-section button:active {
            transform: translateY(0);
        }

        /* ========== VOYAGE SECTION ========== */
        .voyages-section {
            margin-bottom: 4rem;
        }

        .voyage-header {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .voyage-header::before {
            content: '';
            width: 4px;
            height: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .voyage-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .voyage-cards {
                grid-template-columns: 1fr;
            }
        }

        .voyage-card {
            background: var(--bg-white);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .voyage-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .voyage-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--neutral-medium), var(--neutral-light));
        }

        .voyage-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .voyage-card:hover .voyage-image img {
            transform: scale(1.1);
        }

        .voyage-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .voyage-info h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .voyage-info p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.5;
            flex-grow: 1;
            margin: 0;
        }

        .voyage-action {
            padding: 0 1.5rem 1.5rem;
        }

        .voyage-action form {
            width: 100%;
        }

        .voyage-action button {
            width: 100%;
            padding: 0.875rem 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: var(--bg-white);
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .voyage-action button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
        }

        .voyage-action button:active {
            transform: translateY(0);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 640px) {
            .navbar-content {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }

            .logo {
                font-size: 1.5rem;
            }

            nav {
                width: 100%;
                gap: 0.75rem;
            }

            .link-login,
            .link-register {
                flex: 1;
                text-align: center;
                padding: 0.75rem;
            }

            .filter-content form {
                flex-direction: column;
                gap: 1rem;
            }

            .filter-category {
                width: 100%;
            }

            .filter-content button {
                width: 100%;
            }

            .search-bar-section form {
                flex-direction: column;
            }

            .search-bar-section button {
                width: 100%;
            }

            .content-section {
                padding: 0 1rem;
            }

            .filter-section {
                padding: 0 1rem;
            }

            .navbar-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar-container">
        <div class="navbar-content">
            <div class="logo">
                <p>VoyageExp</p>
            </div>
            <div>
                @if (Route::has('login'))
                    <nav class="">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="link-register">Dashboard</a>
                         @else
                            <a href="{{ route('login') }}" class="link-login">Log in</a>

                             @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="link-register">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </div>
    </div>
    <div class="space-1"></div>
    <div class="filter-section">
        <div class="filter-header">
            <p>Filter Voyages</p>
        </div>
        <div class="filter-content">
            <form action="{{route('filterParDate')}}" method="post">
                @csrf
                <div class="filter-category">
                    <input type="checkbox" value="last" name="date_filter" /> 
                    <p>Most Recent</p>
                </div>
                <div class="filter-category">
                    <input type="checkbox" value="new" name="date_filter" /> 
                    <p>Newly Added</p>
                </div>
                <button type="submit">Search by Category</button>
            </form>
        </div>
    </div>
    <div class="content-section">
        <div class="search-bar-section">
            <form action="{{route('searchByName')}}" method="post">
                @csrf
                <input type="text" name="search" placeholder="Search destinations, experiences..." class="search-bar"/>
                <button type="submit">Search</button>
            </form>
        </div>
        <div class="voyages-section">
            <div class="voyage-header">
                <p>Discover Voyages</p>
            </div>
            <div class="voyage-cards">
                @foreach($posts as $post)
                    <div class="voyage-card">
                        <div class="voyage-image">
                            <img src="{{ asset('images/' . $post->image) }}" alt="Explore {{$post->title}}" />
                        </div>
                        <div class="voyage-info">
                            <h3>Explore {{$post->title}}</h3>
                            <p>{{$post->content}}</p>
                        </div>
                        <div class="voyage-action">
                            <form action="{{route('poste-detaille', $post->id )}}" method="get">
                                @csrf
                                <button>See More</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>