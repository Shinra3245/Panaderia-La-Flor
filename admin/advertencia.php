<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Denegado</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="stylesheet" href="/panaderia//css/index.css">
    <style>
        

        .container {
            max-width: 600px;
            margin-top: 100px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #f5c6cb;
            border-radius: 10px;
            text-align: center;
        }

        h1 {
            font-size: 2rem;
            color: #8B0000;
            margin-top: 20px;
        }

        p {
            font-size: 1.2rem;
            color: #5a2d0c;
        }

        .btn-primary {
            background-color: #F78F42;
            border-color: #F78F42;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #e07b00;
            border-color: #e07b00;
        }
        
    </style>
</head>
<body>

<div class="container">
    <lord-icon
        src="https://cdn.lordicon.com/pilfbsjh.json"
        trigger="hover"
        stroke="bold"
        state="hover-enlarge"
        style="width:200px;height:200px">
    </lord-icon>
    <h1>Acceso Denegado</h1>
    <p>Lo sentimos, No tienes acceso a esta pagina</p>
    <a href="/panaderia/vistas/usuarios.php" class="btn btn-primary">Iniciar Sesión</a>
</div>

</body>
</html>
