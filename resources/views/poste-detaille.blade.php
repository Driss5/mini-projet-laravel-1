<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poste Detaille</title>
</head>
<body>
    <div class="poste-detaille-container">
        <div class="poste-detaille-first">
            <a href="{{ url()->previous() }}">Back</a>
            <div class="poste-detaille-left">
                <div>
                    <h3>{{$post->title}}</h3>
                </div>
                <img src="{{ asset('images/' . $post->image) }}" alt="Voyage 1" class="voyage-image" />
                <div>
                    <p><strong>Posted At:</strong> {{ $post->created_at->format('d M Y') }}</p>
                </div>
            </div>
            <div class="poste-detaille-right">
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste quod sunt fuga minima. 
                    Similique rerum dicta necessitatibus voluptatum neque, aliquid ullam blanditiis 
                    nesciunt officia quia recusandae optio sint atque et, dolore numquam consequatur 
                    aliquam praesentium voluptates, ratione sit dolor est obcaecati. Alias id, iure illum 
                    minus velit temporibus quas dicta non perferendis quibusdam repellendus cupiditate in
                     suscipit corporis vero beatae voluptatem pariatur eligendi unde tenetur a sint 
                     laboriosam facere accusantium! Sequi quia sed nisi culpa non saepe magni esse et 
                     nemo ducimus vitae, quidem aspernatur consequuntur perferendis, suscipit, facere 
                     illum aut. Aliquid iure harum, molestias consequuntur sint ipsum magnam adipisci.
                </p>
            </div>
        </div>
        <div class="poste-detaille-conseilles">
            <p>
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam, odio a ab dolor quidem 
                earum minus atque architecto consequatur illo aliquid eaque quisquam corrupti error ea!
                 Dignissimos adipisci recusandae dolore architecto accusamus alias accusantium itaque
                  quia id corporis delectus placeat cum, debitis expedita tempora vitae. Facere cumque
                   iusto excepturi aliquid ut minus sed, deserunt similique quos delectus minima cum 
                   ipsam odit necessitatibus! Consequuntur dignissimos, consectetur culpa architecto 
                   dolorem iusto corporis.
            </p>
        </div>
    </div>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poste Detaille</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Color System */
            --color-background: #fafafa;
            --color-surface: #ffffff;
            --color-text-primary: #1a1a1a;
            --color-text-secondary: #666666;
            --color-accent: #2d5a4a;
            --color-accent-light: #e8f0ed;
            --color-border: #e0e0e0;
            --color-hover: #f5f5f5;

            /* Typography */
            --font-serif: 'Georgia', 'Garamond', serif;
            --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;

            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            --spacing-xl: 3rem;
            --spacing-2xl: 4rem;

            /* Border Radius */
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;

            /* Shadow */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--color-background);
            color: var(--color-text-primary);
            line-height: 1.6;
        }

        /* Back Button */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-xs);
            padding: var(--spacing-sm) var(--spacing-md);
            margin: var(--spacing-lg) 0 var(--spacing-2xl) 0;
            color: var(--color-accent);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: var(--radius-md);
        }

        .back-link:hover {
            background-color: var(--color-accent-light);
            transform: translateX(-2px);
        }

        .back-link::before {
            content: '←';
            font-size: 1.1rem;
        }

        /* Main Container */
        .poste-detaille-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-lg);
        }

        /* Hero Section */
        .poste-detaille-first {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-2xl);
            margin-bottom: var(--spacing-2xl);
            align-items: start;
        }

        .poste-detaille-left {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-lg);
        }

        .poste-detaille-left h3 {
            font-family: var(--font-serif);
            font-size: 2.8rem;
            line-height: 1.2;
            color: var(--color-text-primary);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .voyage-image {
            width: 100%;
            height: auto;
            border-radius: var(--radius-lg);
            object-fit: cover;
            box-shadow: var(--shadow-md);
            transition: transform 0.3s ease;
        }

        .voyage-image:hover {
            transform: scale(1.02);
        }

        .post-meta {
            display: flex;
            gap: var(--spacing-lg);
            padding: var(--spacing-md) 0;
            border-top: 1px solid var(--color-border);
            border-bottom: 1px solid var(--color-border);
            font-size: 0.95rem;
            color: var(--color-text-secondary);
        }

        .post-meta p {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .post-meta strong {
            color: var(--color-text-primary);
            font-weight: 600;
        }

        /* Right Section */
        .poste-detaille-right {
            padding: var(--spacing-lg);
            background-color: var(--color-surface);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-border);
        }

        .poste-detaille-right p {
            font-size: 1.05rem;
            line-height: 1.8;
            color: var(--color-text-secondary);
            text-align: justify;
        }

        /* Recommendations Section */
        .poste-detaille-conseilles {
            background: linear-gradient(135deg, var(--color-accent-light) 0%, rgba(255, 255, 255, 0.5) 100%);
            padding: var(--spacing-2xl);
            border-radius: var(--radius-lg);
            border-left: 4px solid var(--color-accent);
            margin-top: var(--spacing-2xl);
            margin-bottom: var(--spacing-2xl);
        }

        .poste-detaille-conseilles p {
            font-size: 1rem;
            line-height: 1.8;
            color: var(--color-text-primary);
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .poste-detaille-first {
                grid-template-columns: 1fr;
                gap: var(--spacing-lg);
            }

            .poste-detaille-left h3 {
                font-size: 2rem;
            }

            .poste-detaille-container {
                padding: 0 var(--spacing-md);
            }

            .poste-detaille-right {
                padding: var(--spacing-md);
            }

            .poste-detaille-conseilles {
                padding: var(--spacing-lg);
            }

            .post-meta {
                flex-direction: column;
                gap: var(--spacing-sm);
            }
        }

        /* Print Styles */
        @media print {
            body {
                background-color: white;
            }

            .back-link {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="poste-detaille-container">
        <a href="javascript:history.back()" class="back-link">Back</a>

        <div class="poste-detaille-first">
            <div class="poste-detaille-left">
                <h3>{{$post->title}}</h3>
                <img src="{{ asset('images/' . $post->image) }}" alt="Voyage 1" class="voyage-image" />
                <div class="post-meta">
                    <p><strong>Posted At:</strong> {{ $post->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="poste-detaille-right">
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste quod sunt fuga minima. 
                    Similique rerum dicta necessitatibus voluptatum neque, aliquid ullam blanditiis 
                    nesciunt officia quia recusandae optio sint atque et, dolore numquam consequatur 
                    aliquam praesentium voluptates, ratione sit dolor est obcaecati. Alias id, iure illum 
                    minus velit temporibus quas dicta non perferendis quibusdam repellendus cupiditate in
                     suscipit corporis vero beatae voluptatem pariatur eligendi unde tenetur a sint 
                     laboriosam facere accusantium! Sequi quia sed nisi culpa non saepe magni esse et 
                     nemo ducimus vitae, quidem aspernatur consequuntur perferendis, suscipit, facere 
                     illum aut. Aliquid iure harum, molestias consequuntur sint ipsum magnam adipisci.
                </p>
            </div>
        </div>

        <div class="poste-detaille-conseilles">
            <p>
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam, odio a ab dolor quidem 
                earum minus atque architecto consequatur illo aliquid eaque quisquam corrupti error ea!
                 Dignissimos adipisci recusandae dolore architecto accusamus alias accusantium itaque
                  quia id corporis delectus placeat cum, debitis expedita tempora vitae. Facere cumque
                   iusto excepturi aliquid ut minus sed, deserunt similique quos delectus minima cum 
                   ipsam odit necessitatibus! Consequuntur dignissimos, consectetur culpa architecto 
                   dolorem iusto corporis.
            </p>
        </div>
    </div>
</body>
</html>
