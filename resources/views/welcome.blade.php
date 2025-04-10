<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Formations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    

</head>
<body>
    <!-- logo-->
    <img src="{{ asset('vendor/adminlte/dist/img/anptlogo.png') }}" alt="Logo ANPT" class="logo">
    

    <div class="landing-container">
        <h1>Bienvenue Sur la Plateforme de Gestion des Formations</h1>
        <h4>ANPT - Agence Nationale de Promotion & de Développement des Parcs Technologiques</h4></br>
        <a href="{{ route('register') }}" class="btn btn-primary btn-custom">S'inscrire</a>
        <a href="{{ route('login') }}" class="btn btn-secondary btn-custom">Se connecter</a>
    </div>
    <style>
        body {
            background: url('{{ asset('build/assets/images/anpt.jpeg') }}') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white; 
        }

        .logo {
            position: absolute;
            top: 50px;
            left: 50px;
            width: 200px; 
        }

        .landing-container {
            background: none; 
            padding: 2rem;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7); 
        }

        h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }

        h4 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }

        .btn-custom {
            padding: 1rem 2rem;
            font-size: 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            margin: 0.5rem;
        }

        .btn-primary { 
    background-color: black; 
    color: white; 
    border: 2px solid white; 
    
}

.btn-secondary { 
    background-color: white; 
    color: black; 
    border: 2px solid black; 
}

.btn-custom:hover {
    opacity: 0.8;
}

    </style>
</body>
</html>