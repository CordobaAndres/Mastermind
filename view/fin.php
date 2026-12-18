<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mastermind - Fin de partida</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-base-200 min-h-screen">

<main class="max-w-6xl mx-auto p-6">

    <h1 class="text-4xl font-bold text-center mb-8">Mastermind</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        <section class="card bg-base-100 shadow-sm border border-base-300">
            <div class="card-body items-center text-center gap-6">

                <?php if ($ganado): ?>
                    <h2 class="text-4xl font-bold text-success">¡Felicidades!</h2>
                    <p class="text-base-content/70">Has ganado</p>
                <?php else: ?>
                    <h2 class="text-4xl font-bold text-error">Fin de la partida</h2>
                    <p class="text-base-content/70">Has agotado los 14 intentos.</p>
                <?php endif; ?>

                <div class="divider">Clave secreta</div>
                <div class="flex justify-center gap-3 my-4">
                    <?= $html_clave ?>
                </div>

                <div class="stats bg-base-200 w-full">
                    <div class="stat">
                        <div class="stat-title">Intentos realizados</div>
                        <div class="stat-value"><?= $numero_jugadas ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-title">Aciertos</div>
                        <div class="stat-value"><?= $aciertos ?>/4</div>
                    </div>
                </div>

                <form action="index.php" method="post" class="w-full">
                    <button class="btn btn-primary btn-block" type="submit" name="submit" value="Nueva partida">
                        Volver a jugar
                    </button>
                </form>

            </div>
        </section>

        <section class="card bg-base-100 shadow-sm border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-2xl">Histórico de jugadas</h2>
                <p class="text-sm text-base-content/60">Todas las combinaciones realizadas durante la partida.</p>
                <div class="divider my-1"></div>
                <div class="overflow-x-auto">
                    <?= $html_historico ?>
                </div>
            </div>
        </section>

    </div>
</main>

</body>
</html>
