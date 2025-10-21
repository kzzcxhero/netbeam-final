<?php
session_start();
// Asegúrate de que esta línea esté limpia:
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) { 
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// --- 1. Obtener generos disponibles de la tabla 'generos' ---
$generos_disponibles = [];
// Consulta a la tabla 'generos' (asumiendo que existe y tiene 'nombre')
$generos_result = $conn->query("SELECT nombre FROM generos ORDER BY nombre ASC");
if ($generos_result) {
    while ($row = $generos_result->fetch_assoc()) {
        $generos_disponibles[] = trim($row['nombre']);
    }
}


// --- 2. Obtener preferencias actuales del usuario ---
$preferencias_actuales = [];
$pref_result = $conn->query("SELECT genero FROM preferencias WHERE usuario_id = $usuario_id");
if ($pref_result) {
    while ($row = $pref_result->fetch_assoc()) {
        $preferencias_actuales[] = trim($row['genero']);
    }
}


// --- 3. Guardar preferencias en la BD ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $generos = $_POST['generos'] ?? [];

    // Limitar la selección a los primeros 3 géneros si se enviaron más
    $generos_a_guardar = array_slice($generos, 0, 3);

    // Borramos las anteriores
    $conn->query("DELETE FROM preferencias WHERE usuario_id = $usuario_id");

    // Preparamos la insercion
    $sql = "INSERT INTO preferencias (usuario_id, genero) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    foreach ($generos_a_guardar as $genero) {
        $genero_trim = trim($genero);
        $stmt->bind_param("is", $usuario_id, $genero_trim);
        $stmt->execute();
    }

    $stmt->close();
    $conn->close();

    header("Location: home.php");
    exit();
}

// FUNCION PARA IMAGENES: AQUI DEBES DEFINIR TUS RUTAS
function get_genre_image_url($genero) {
    // --------------------------------------------------------------------------------
    // 💥 AQUI PONES TUS IMAGENES 💥
    // La clave del array debe coincidir exactamente con el nombre del género en tu DB.
    // Si tienes una imagen llamada 'accion.jpg' en la carpeta 'img/generos/', úsala.
    // --------------------------------------------------------------------------------
$images = [
        // CLAVE (Nombre exacto en la DB) => VALOR (Ruta local o URL de tu imagen)
        'Acción' => 'https://www.hobbyconsolas.com/sites/navi.axelspringer.es/public/media/image/2017/11/black-panther-posters-individuales_0.jpg',
        'Animación' => 'https://www.animeclick.it/immagini/anime/Kimetsu_no_Yaiba/cover/Kimetsu_no_Yaiba-cover.jpg',
        'Aventura' => 'https://upload.wikimedia.org/wikipedia/en/1/12/Jumanji_-The_Next_Level_film_poster.jpg',
        'Ciencia Ficción' => 'https://es.web.img3.acsta.net/c_310_420/pictures/18/03/16/15/33/3988420.jpg',
        'Comedia' => 'https://m.media-amazon.com/images/S/pv-target-images/7b86f2a7e80941d97c265348873a82c73450c0286ed1d1eeb7d86440ec707de5.jpg',
        'Crimen' => 'https://es.web.img3.acsta.net/c_310_420/pictures/18/06/12/12/12/0117051.jpg?coixp=49&coiyp=27',
        'Deportes' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTR2RI4vT1JVjFruo7u-18F7LgUM8P7vfzbvwjI14ls0REwm5uTxel-7WNmdpGM7eCTT0A&usqp=CAU',
        'Documental' => 'https://es.web.img3.acsta.net/c_310_420/img/25/7d/257d9ce341d03ccc8ebb9729bf0139a9.jpg',
        'Drama' => 'https://www.lavanguardia.com/peliculas-series/images/movie/poster/2025/2/w1280/q0HxfkF9eoa6wSVnzwMhuDSK7ba.jpg',
        'Fantasía' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_uLHfu4vtue-OvFm9FklsBBlv8kAgrdkMuA&s',
        'Guerra' => 'https://es.web.img3.acsta.net/c_310_420/pictures/22/10/04/15/28/0809302.jpg',
        'Histórica' => 'https://es.web.img3.acsta.net/c_310_420/medias/nmedia/18/70/92/02/20149073.jpg',
        'Infantil' => 'https://cherish365.com/wp-content/uploads/2024/06/Inside-Out-2-Parent-review-Poster-675x1000.jpg',
        'Misterio' => 'https://hips.hearstapps.com/hmg-prod/images/nunca-te-sueltes-poster-670d346fb5d63.jpg?crop=1xw:1xh;center,top',
        'Musical' => 'img/generos/musical.jpg',
        'Romance' => 'img/generos/romance.jpg',
        'Superhéroes' => 'img/generos/superheroes.jpg',
        'Suspenso' => 'img/generos/suspenso.jpg',
        'Terror' => 'img/generos/terror.jpg',
        'Western' => 'img/generos/western.jpg',
    ];
    
    // Normaliza el nombre para buscar la imagen (se usa el género exacto de la DB)
    $genre_key = trim($genero);
    
    // Retorna la ruta mapeada o un placeholder si no existe
    // Si no encuentras una imagen, puedes usar una URL externa de placeholder:
    return $images[$genre_key] ?? 'https://via.placeholder.com/500x250?text=' . urlencode($genero);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Elige tus preferencias 🎬</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="shortcut icon" type="image/jpg" href="img/image.png" />
    <style>

        body {
            background: #141414;
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 40px;
        }
        h2 {
            font-size: 28px;
            margin-bottom: 20px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: auto;
        }
        .card {
            position: relative;
            cursor: pointer;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            filter: brightness(70%);
        }
        .card span {
            position: absolute;
            bottom: 15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(255,255,255,0.3);
        }
        input[type="checkbox"] {
            display: none;
        }
        input[type="checkbox"]:checked + label .card {
            border: 3px solid red;
            box-shadow: 0 0 25px red;
        }
        button {
            margin-top: 30px;
            padding: 12px 30px;
            background: red;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #b20710;
        }
    </style>
</head>
<body>
    <h2 class="animate__animated animate__fadeInDown">Elige tus 3 géneros favoritos 🍿</h2>
    <form method="POST" action="" id="preferenciasForm">
        <div class="grid animate__animated animate__fadeInUp">
        
            <?php foreach ($generos_disponibles as $genero): 
                // Crea un ID seguro 
                $genero_id = strtolower(str_replace([' ', ',', '-', 'ñ', 'á', 'é', 'í', 'ó', 'ú'], ['_', '', '', 'n', 'a', 'e', 'i', 'o', 'u'], $genero));
                
                // Comprueba si este genero ya fue seleccionado
                $checked = in_array($genero, $preferencias_actuales) ? 'checked' : '';
            ?>

            <input type="checkbox" id="<?= htmlspecialchars($genero_id) ?>" name="generos[]" value="<?= htmlspecialchars($genero) ?>" <?= $checked ?>>
            <label for="<?= htmlspecialchars($genero_id) ?>">
                <div class="card">
                    <img src="<?= get_genre_image_url($genero) ?>" alt="<?= htmlspecialchars($genero) ?>">
                    <span><?= htmlspecialchars($genero) ?></span>
                </div>
            </label>

            <?php endforeach; ?>
            </div>
        <button type="submit">Continuar ➡</button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('input[name="generos[]"]');
            const maxSelections = 3;

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const checkedCount = document.querySelectorAll('input[name="generos[]"]:checked').length;
                    
                    if (checkedCount > maxSelections) {
                        this.checked = false;
                        alert('Solo puedes seleccionar un máximo de ' + maxSelections + ' géneros.');
                    }
                });
            });
        });
    </script>
</body>
</html>