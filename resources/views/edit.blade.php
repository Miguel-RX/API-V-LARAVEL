<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <title>.: Actualizar :.</title>
</head>
<body>
    <h1>Actualizar</h1>

    <form action="/user/update" method="POST">
    {{--@method('POST')--}}
    @csrf

    <label for="exampleInputEmail1">Id:</label>
        <input class="form-control" type="text" name="id" value="{{ $_GET['id'] }}" readonly><br>
    <label for="exampleInputEmail1">Name:</label>
        <input class="form-control" type="text" name="name"><br>
    <label for="exampleInputEmail1">LastName:</label>
        <input class="form-control" type="text" name="lastname"><br>

    <input class="btn btn-outline-primary" type="submit" value="Editar">
    </form>

</body>
</html>