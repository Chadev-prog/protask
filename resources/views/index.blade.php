<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur ProTask</title>
    <link rel="stylesheet" href="{{asset('publicSite/style.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <main class="container">
        <div class="welcome-content">
            <h1>BIENVENUE SUR <span>PROTASK</span></h1>
            <p>Votre solution pour une gestion de tâches efficace et collaborative.</p>
            <a href="{{ route('login') }}" style="text-decoration:none;" class="login-button">SE CONNECTER </a>
        </div>
        <div class="welcome-image">
            <img src="{{asset('publicSite/welcome-image.png')}}" alt="Illustration de gestion de projet">
        </div>
    </main>
    <script src="{{asset('publicSite/script.js')}}"></script>
</body>
</html>