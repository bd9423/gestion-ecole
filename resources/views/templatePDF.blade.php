
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $titre }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11pt;
        }

        h1 {
            text-align: center;
            color: #333333;
        }

        p {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>{{ $titre }}</h1>

    <p>Date : {{ $date }}</p>

    @yield('informations')

    @yield('contenu')

</body>
</html>
