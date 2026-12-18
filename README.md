# Mastermind

Juego del Mastermind hecho en PHP. El sistema genera una clave secreta de 4 colores distintos (entre 8 posibles) y el jugador tiene hasta 14 intentos para adivinarla.

## Características

- Clave aleatoria que se mantiene durante la partida (sesión PHP).
- Cada jugada indica colores acertados y posiciones correctas.
- Histórico de jugadas.
- Ver/ocultar la clave y resetearla.
- Porcentaje de uso de cada color.
- Pantalla final (ganado/perdido) con opción de volver a jugar.

## Requisitos

- PHP 8 o superior
- Composer (el autoload ya está incluido en `vendor/`)

## Ejecución

```bash
php -S localhost:8000
```

Después abre http://localhost:8000 en el navegador.

## Estructura

- `class/controllers/` – lógica del juego (`Clave`, `Jugada`, `Partida`)
- `class/templates/` – plantillas
- `view/` – vistas
- `css/` – estilos
- `route.php` – selección de la vista según la acción
- `requisitos.txt` – listado de requisitos funcionales
