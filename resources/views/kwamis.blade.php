<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwamis de Miraculous Ladybug</title>
    <style>
        body {
            background: linear-gradient(45deg, #ff0000, #000000, #ff0000);
            background-size: 400% 400%;
            animation: gradientShift 10s ease infinite;
            color: white;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .intro {
            text-align: center;
            margin-bottom: 40px;
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
        }
        .kwamis {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .kwami-card {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid #ff0000;
            border-radius: 10px;
            margin: 10px;
            padding: 15px;
            width: 250px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        .kwami-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .kwami-card h3 {
            margin: 10px 0;
            color: #ffcc00;
        }
        .kwami-card p {
            font-size: 14px;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <h2>{{ $grupo }}</h2>
<p><strong>Tema:</strong> {{ $tema }}</p>

<h3>Integrantes:</h3>
<ul>
    @foreach ($integrantes as $i)
        <li>{{ $i }}</li>
    @endforeach
</ul>
    <div class="intro">
        <h1>¿Qué son los Kwamis?</h1>
        <p>Los Kwamis son seres mágicos y antiguos que otorgan poderes extraordinarios a los portadores de los Miraculous. Fueron creados por el Gran Guardián hace miles de años para mantener el equilibrio en el universo y protegerlo de amenazas.</p>
        <p>Cada Kwami está ligado a un Miraculous específico y despierta los poderes únicos de su portador cuando este se transforma. Sin su Kwami, un Miraculous no tiene poder.</p>
    </div>

    <h2 style="text-align: center;">Los 19 Kwamis de la Primera Caja</h2>
    <div class="kwamis">
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/c/c7/Tikki_%28S6%29_Square.png/revision/latest?cb=20250212232157" alt="Tikki">
            <h3>Tikki</h3>
            <p><strong>Descripción:</strong> Kwami de la Creación, ligada al Miraculous de la Mariquita.</p>
            <p><strong>Poderes:</strong> Lucky Charm (crea un objeto aleatorio para resolver problemas), Miraculous Ladybug (repara daños y purifica akumas).</p>
        </div>
        <div class="kwami-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQgQm9R8jd1EIcZkhF-0mx9Efj4_SuvhKDKZw&s" alt="Plagg">
            <h3>Plagg</h3>
            <p><strong>Descripción:</strong> Kwami de la Destrucción, ligada al Miraculous del Gato.</p>
            <p><strong>Poderes:</strong> Cataclysm (destruye cualquier cosa que toque).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/5/57/Nooroo_Square.png/revision/latest/scale-to-width/360?cb=20190105001734" alt="Nooroo">
            <h3>Nooroo</h3>
            <p><strong>Descripción:</strong> Kwami de la Transmisión, ligada al Miraculous de la Mariposa.</p>
            <p><strong>Poderes:</strong> Akumatización (convierte emociones negativas en supervillanos).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/p__/images/e/e8/Wayzz_Render.png/revision/latest?cb=20180719181434&path-prefix=protagonist" alt="Wayzz">
            <h3>Wayzz</h3>
            <p><strong>Descripción:</strong> Kwami de la Protección, ligada al Miraculous de la Tortuga.</p>
            <p><strong>Poderes:</strong> Shell-ter (crea una barrera protectora).</p>
        </div>
        <div class="kwami-card">
            <img src="https://i.pinimg.com/736x/dd/6c/c0/dd6cc053f5dfdc06c8e19b59899f34c5.jpg" alt="Trixx">
            <h3>Trixx</h3>
            <p><strong>Descripción:</strong> Kwami de la Ilusión, ligada al Miraculous del Zorro.</p>
            <p><strong>Poderes:</strong> Mirage (crea ilusiones realistas).</p>
        </div>
        <div class="kwami-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQcbZOK3u_MuliTLjDXHtQxjZiJxgVQOwvaNw&s" alt="Pollen">
            <h3>Pollen</h3>
            <p><strong>Descripción:</strong> Kwami de la Subyugación, ligada al Miraculous de la Abeja.</p>
            <p><strong>Poderes:</strong> Venom (controla a otros con aguijones paralizantes).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/7/7f/Duusu_%28S6%29_Square.png/revision/latest?cb=20251022102428" alt="Duusu">
            <h3>Duusu</h3>
            <p><strong>Descripción:</strong> Kwami de la Emoción, ligada al Miraculous del Pavo Real.</p>
            <p><strong>Poderes:</strong> Amokización (crea senti-monstruos de emociones).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/6/69/Sass_Square.png/revision/latest?cb=20210914093458" alt="Sass">
            <h3>Sass</h3>
            <p><strong>Descripción:</strong> Kwami de la Intuición, ligada al Miraculous de la Serpiente.</p>
            <p><strong>Poderes:</strong> Second Chance (permite revivir eventos para corregir errores).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/d/d4/Kaalki_%28S6%29_Square.png/revision/latest?cb=20260321132352" alt="Kaalki">
            <h3>Kaalki</h3>
            <p><strong>Descripción:</strong> Kwami de la Migración, ligada al Miraculous del Caballo.</p>
            <p><strong>Poderes:</strong> Voyage (teletransporta a cualquier lugar).</p>
        </div>
        <div class="kwami-card">
            <img src="https://i.redd.it/ahzf21yyejhb1.png" alt="Barkk">
            <h3>Barkk</h3>
            <p><strong>Descripción:</strong> Kwami de la Adoración, ligada al Miraculous del Perro.</p>
            <p><strong>Poderes:</strong> Fetch (lanza objetos con precisión y los recupera).</p>
        </div>
        <div class="kwami-card">
            <img src="https://i.pinimg.com/736x/51/29/e4/5129e4d0c14af33c0d5864e1b7bd5348.jpg" alt="Orikko">
            <h3>Orikko</h3>
            <p><strong>Descripción:</strong> Kwami de la Premonición, ligada al Miraculous del Gallo.</p>
            <p><strong>Poderes:</strong> Sublimation (convierte ideas en realidad).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/a/a3/Ziggy_Square.png/revision/latest?cb=20260514171833" alt="Ziggy">
            <h3>Ziggy</h3>
            <p><strong>Descripción:</strong> Kwami de la Pasión, ligada al Miraculous de la Cabra.</p>
            <p><strong>Poderes:</strong> Genesis (crea clones de sí mismo).</p>
        </div>
        <div class="kwami-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDNcEbhk7ucAov5eWuAoWBlK5KXVuDlrJECg&s" alt="Stompp">
            <h3>Stompp</h3>
            <p><strong>Descripción:</strong> Kwami de la Determinación, ligada al Miraculous del Buey.</p>
            <p><strong>Poderes:</strong> Resistance (aumenta la fuerza y resistencia).</p>
        </div>
        <div class="kwami-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbtDx4yNZyLIlCfgq-VBmb82BkDPyonW49rw&s" alt="Roaar">
            <h3>Roaar</h3>
            <p><strong>Descripción:</strong> Kwami de la Exaltación, ligada al Miraculous del Tigre.</p>
            <p><strong>Poderes:</strong> Clout (aumenta la influencia y carisma).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/b/b2/Longg_%28S6%29_Square.png/revision/latest?cb=20260325181010" alt="Longg">
            <h3>Longg</h3>
            <p><strong>Descripción:</strong> Kwami de la Perfección, ligada al Miraculous del Dragón.</p>
            <p><strong>Poderes:</strong> Water Dragon (controla el agua), Wind Dragon (controla el viento).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/8/8d/Mullo_Square.png/revision/latest?cb=20210914090327" alt="Mullo">
            <h3>Mullo</h3>
            <p><strong>Descripción:</strong> Kwami de la Multiplicación, ligada al Miraculous del Ratón.</p>
            <p><strong>Poderes:</strong> Multitude (crea múltiples versiones de sí mismo).</p>
        </div>
        <div class="kwami-card">
            <img src="https://static.wikia.nocookie.net/lady-bug/images/d/d6/Xuppu_Square.png/revision/latest?cb=20230226074937" alt="Xuppu">
            <h3>Xuppu</h3>
            <p><strong>Descripción:</strong> Kwami de la Derisión, ligada al Miraculous del Mono.</p>
            <p><strong>Poderes:</strong> Uproar (causa caos y confusión).</p>
        </div>
        <div class="kwami-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTabvd5OGim7wj1NaLP_UWh16-9sKMpU1fwYw&s" alt="Daizzi">
            <h3>Daizzi</h3>
            <p><strong>Descripción:</strong> Kwami de la Jubilación, ligada al Miraculous del Cerdo.</p>
            <p><strong>Poderes:</strong> Gift (otorga regalos o poderes temporales).</p>
        </div>
        <div class="kwami-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSPjgk-VQqChV8kd7qFoCgVHtDX7uIw8vu_ew&s" alt="Fluff">
            <h3>Fluff</h3>
            <p><strong>Descripción:</strong> Kwami de la Evolución, ligada al Miraculous del Conejo.</p>
            <p><strong>Poderes:</strong> Burrow (excava túneles), Time Skip (avanza en el tiempo).</p>
        </div>
    </div>
</body>
</html>