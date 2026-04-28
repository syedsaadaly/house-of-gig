<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageData['Banner Section']['Page Title'] ?? 'Home Page' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                {{ $pageData['Header Section']['Site Name'] ?? 'My Website' }}
            </a>
        </div>
    </nav>

    @if(isset($pageData['Banner Section']))
    <section class="hero-banner" style="background-image: url('{{ $pageData['Banner Section']['Banner Image'] ?? '/default.jpg' }}')">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center text-white">
                    <h1 class="display-4 fw-bold mb-4">
                        {{ $pageData['Banner Section']['Banner Heading'] ?? 'Welcome' }}
                    </h1>

                    @if(is_array($pageData['Banner Section']['Banner Description'] ?? null))
                        @foreach($pageData['Banner Section']['Banner Description'] as $description)
                            <p class="lead mb-4">{!! $description !!}</p>
                        @endforeach
                    @else
                        <p class="lead mb-4">{!! $pageData['Banner Section']['Banner Description'] ?? '' !!}</p>
                    @endif

                    @if(isset($pageData['Banner Section']['Button Text']))
                    <a href="{{ $pageData['Banner Section']['Button Link'] ?? '#' }}"
                       class="btn btn-primary btn-lg">
                        {{ $pageData['Banner Section']['Button Text'] }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    @if(isset($pageData['Blogs Section']['_items']))
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold">
                        {{ $pageData['Blogs Section']['Section Title'] ?? 'Latest Blogs' }}
                    </h2>
                    <p class="lead">
                        {{ $pageData['Blogs Section']['Section Description'] ?? '' }}
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($pageData['Blogs Section']['_items'] as $blog)
                <div class="col-lg-4 col-md-6">
                    <div class="card blog-card">
                        @if(isset($blog['Blog Image']))
                        <img src="{{ $blog['Blog Image'] }}" class="card-img-top blog-image" alt="{{ $blog['Blog Title'] ?? '' }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $blog['Blog Title'] ?? '' }}</h5>
                            <p class="card-text">{{ $blog['Blog Excerpt'] ?? '' }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $blog['Publish Date'] ?? '' }}</small>
                                <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if(isset($pageData['Services Section']['_items']))
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold">
                        {{ $pageData['Services Section']['Section Title'] ?? 'Our Services' }}
                    </h2>
                    <p class="lead">
                        {{ $pageData['Services Section']['Section Description'] ?? '' }}
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($pageData['Services Section']['_items'] as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="card service-card">
                        @if(isset($service['Service Image safsa']))
                        <img src="{{ $service['Service Image safsa'] }}" class="card-img-top service-image" alt="{{ $service['Services Heading'] ?? '' }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $service['Services Heading'] ?? '' }}</h5>
                            <p class="card-text">{{ $service['Services Description'] ?? '' }}</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 {{ $pageData['Footer Section']['Copyright Text'] ?? 'Your Company' }}</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>{{ $pageData['Footer Section']['Footer Text'] ?? 'Made with ❤️' }}</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
