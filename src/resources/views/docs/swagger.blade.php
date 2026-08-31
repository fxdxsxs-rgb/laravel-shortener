<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ $csrfToken }}">
    <title>URL Shortener — Swagger UI</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.32.11/swagger-ui.css">
</head>
<body>
<div id="swagger-ui"></div>
<script src="https://unpkg.com/swagger-ui-dist@5.32.11/swagger-ui-bundle.js" crossorigin></script>
<script>
    window.onload = () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        window.ui = SwaggerUIBundle({
            url: '{{ url('/openapi.json') }}',
            dom_id: '#swagger-ui',
            deepLinking: true,
            persistAuthorization: true,
            requestInterceptor: (request) => {
                if (!['GET', 'HEAD', 'OPTIONS'].includes(request.method?.toUpperCase())) {
                    request.headers['X-CSRF-TOKEN'] = csrfToken;
                }
                return request;
            },
        });
    };
</script>
</body>
</html>
