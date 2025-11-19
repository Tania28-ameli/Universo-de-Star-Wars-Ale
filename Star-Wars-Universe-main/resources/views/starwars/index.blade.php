<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Star Wars Universe - Tarjetas</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(135deg, #000000 0%, #1a1a2e 50%, #000000 100%);
    }
  </style>
</head>

<body class="text-white">

  <!-- Menú Superior -->
  <nav class="bg-gray-900 fixed top-0 w-full z-50 shadow-lg border-b border-yellow-400">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-yellow-400">Star Wars Universe</h1>
      <ul class="flex gap-6">
        <li><a href="#" class="hover:text-yellow-400">Inicio</a></li>
        <li><a href="#" class="hover:text-yellow-400">Personajes</a></li>
        <li><a href="#" class="hover:text-yellow-400">Planetas</a></li>
        <li><a href="#" class="hover:text-yellow-400">Películas</a></li>
        <li><a href="#" class="hover:text-yellow-400">Naves</a></li>
      </ul>
    </div>
  </nav>

  <div class="container mx-auto px-6 py-24">

    <!-- Título -->
    <div class="text-center mb-12">
      <h2 class="text-5xl font-bold text-yellow-400 mb-2">Explorando Star Wars</h2>
      <p class="text-gray-300 text-xl">Información resumida de personajes y su planeta</p>
    </div>

    <!-- Tarjetas Planes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($enrichedPeople as $person)
      @php
      $personId = collect(explode('/', rtrim($person['url'], '/')))->last();
      $imgUrl = "https://starwars-visualguide.com/assets/img/characters/{$personId}.jpg";
      @endphp

      <div class="bg-gray-800 rounded-xl shadow-2xl p-6 hover:scale-105 transition-transform duration-300">

        <!-- Imagen y Nombre -->
        <div class="flex flex-col items-center mb-4">
          <img src="{{ $imgUrl }}" alt="{{ $person['name'] }}" class="w-32 h-32 rounded-full border-4 border-yellow-400 shadow-lg object-cover mb-3">
          <h3 class="text-2xl font-bold text-yellow-400">{{ $person['name'] }}</h3>
        </div>

        <!-- Datos Básicos -->
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div class="bg-gray-700 p-3 rounded text-center">
            <p class="text-gray-400 text-sm uppercase">Altura</p>
            <p class="text-lg font-bold">{{ $person['height'] }} cm</p>
          </div>
          <div class="bg-gray-700 p-3 rounded text-center">
            <p class="text-gray-400 text-sm uppercase">Peso</p>
            <p class="text-lg font-bold">{{ $person['mass'] }} kg</p>
          </div>
          <div class="bg-gray-700 p-3 rounded text-center">
            <p class="text-gray-400 text-sm uppercase">Cabello</p>
            <p class="text-lg font-bold">{{ $person['hair_color'] }}</p>
          </div>
          <div class="bg-gray-700 p-3 rounded text-center">
            <p class="text-gray-400 text-sm uppercase">Nacimiento</p>
            <p class="text-lg font-bold">{{ $person['birth_year'] }}</p>
          </div>
        </div>

        <!-- Información del Planeta -->
        @if(isset($person['homeworld_data']))
        <div class="bg-gray-900 rounded p-4 border-l-4 border-green-500">
          <h4 class="text-xl font-bold text-green-400 mb-3">🌍 {{ $person['homeworld_data']['name'] }}</h4>
          <p><span class="text-gray-400">Clima:</span> {{ $person['homeworld_data']['climate'] }}</p>
          <p><span class="text-gray-400">Población:</span> {{ number_format($person['homeworld_data']['population']) }}</p>
          <p><span class="text-gray-400">Terreno:</span> {{ $person['homeworld_data']['terrain'] }}</p>
          <p><span class="text-gray-400">Diámetro:</span> {{ number_format($person['homeworld_data']['diameter']) }} km</p>

          @if(isset($person['homeworld_data']['residents_data']))
          <div class="mt-2 bg-gray-800 rounded p-3">
            <h5 class="text-purple-400 font-bold mb-2">Otros Residentes:</h5>
            <div class="flex flex-wrap gap-2">
              @foreach($person['homeworld_data']['residents_data'] as $r)
              <span class="bg-purple-600 px-2 py-1 rounded text-sm">{{ $r['name'] }}</span>
              @endforeach
            </div>
          </div>
          @endif
        </div>
        @endif

      </div>
      @endforeach
    </div>

    <p class="text-center text-gray-400 mt-12">
      Datos de <a href="https://swapi.dev" target="_blank" class="text-yellow-400 hover:underline">SWAPI</a>
    </p>

  </div>

</body>

</html>