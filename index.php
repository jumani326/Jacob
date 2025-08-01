<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AL houda shop</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

    <!-- Styles -->
    <style>
        html,
        body {
            background-color: #f0f4f8; /* Un bleu très clair pour un look moderne et ouvert */
            color: #2c3e50; /* Gris foncé pour un bon contraste et une lecture facile */
            font-family: 'Nunito', sans-serif;
            font-weight: 200;
            height: 100vh;
            margin: 0;
        }

        .full-height {
            height: 100vh;
        }

        .flex-center {
            align-items: center;
            display: flex;
            justify-content: center;
        }

        .position-ref {
            position: relative;
        }

        .top-right {
            position: absolute;
            right: 10px;
            top: 18px;
        }

        .content {
            text-align: center;
        }

        .title {
            font-size: 84px;
            color: #2980b9; /* Bleu vif pour donner un peu de dynamisme à la page */
        }

        .links>a {
            color: #2980b9; /* Couleur assortie à la nouvelle palette */
            padding: 0 25px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1rem;
            text-decoration: none;
            text-transform: uppercase;
        }

        .links>a:hover {
            color: #3498db; /* Un léger changement au survol pour plus d'interactivité */
        }

        .m-b-md {
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="flex-center position-ref full-height">
        <div class="content">
            <div class="title m-b-md">
                Voulez-vous se connecter en tant que :
            </div>

            <div class="links">
                <a href="admin">Administrateur</a>
                <a href="caissier">Caissier</a>
            </div>
        </div>
    </div>
</body>

</html>
