<!DOCTYPE html>
<html>
<head>
    <title>Éxito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Mi Sitio</a>
        <div class="navbar-nav">
            <a class="nav-link" href="/">Inicio</a>
            <a class="nav-link" href="/sobre-mi">Sobre mí</a>
            <a class="nav-link" href="/contacto">Contacto</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h2>¡Mensaje enviado!</h2>
            <p class="lead">
                Hola <strong>{{ $nombre }}</strong>, qué bueno recibir tu mensaje. 
                Un miembro del equipo se pondrá en contacto con vos al correo: 
                <strong>{{ $email }}</strong> ¡Muchas gracias!
            </p>
            <a href="/contacto" class="btn btn-primary">Volver al formulario</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>