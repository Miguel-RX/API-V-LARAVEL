<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <title> .: Pokemones :.</title>
</head>
<body>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Nombre del Pokémon</th>
            <th>Imagen</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pokemones as $p)
            <tr>
                <td class="fw-bold">{{ ucfirst($p['name']) }}</td>
                
                <td>
                    <img src="{{ $p['image'] }}" width="200" height="200" alt="{{ $p['name'] }}">
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>