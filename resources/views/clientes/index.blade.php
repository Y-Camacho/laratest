<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Styles / Scripts -->
    @vite('resources/css/clients.css')

    <title>Document</title>
</head>
<body>
    <main>
        <h1>Laratest</h1>
        <form action="{{ route('clientes.buscar') }}" method="GET" class="buscador">
            <h2>Buscar cliente por email:</h2>
            <input type="text" name="email" id="email">
            <button type="submit">Buscar</button>
        </form>
        <section>
            <h2>Lista clientes</h2>
            @foreach($clientes as $cliente)
            <article>
                <div class="img"><img src="{{ asset('images/img-defecto.jpg') }}" alt=""></div>
                <div class="client-info">
                    <p class='nombre'>{{ $cliente->nombre }}</p>
                    <p class='email'>{{ $cliente->email }}</p>
                    <p class='telefono'>{{ $cliente->telefono }}</p>
                    <p class='documento'>{{ $cliente->num_documento }}</p>
                </div>
            </article>
            @endforeach
        </section>


    </main>
</body>
</html>