<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Saved Songs</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
  <style>
    body {
      margin: 0;
      padding: 0;
      /* background: linear-gradient(to right, #C6426E, #642B73); */
      background: rgba(17, 24, 39);
      font-family: spotify-circular, Helvetica Neue, Helvetica, Arial, sans-serif;
    }
    .wrapper {
      margin-top: 50px;
    }
    .wrapper h1 {
      color: #fff;
      text-align: center;
      font-weight: bold;
    }
    .cards {
      display: flex;
      flex-wrap: wrap;
      flex-direction: row;
      justify-content: center;
    }
    .card {
      width: 190px;
      height: 180px;
      margin: 15px;
      position: relative;
      min-width: 190px;
      background: #000;
      cursor: pointer;
    }
    .card:hover .overlayer {
      visibility: visible;
    }
    .card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .card .title  {
      width: 100%;
      height: 30px;
      text-align: center;
      margin-top: 180px;
    }
    .card .title a {
      top: -175px;
      color: #fff;
      position: relative;
      font-size: 13px;
      text-decoration: none;
    }
    .card .overlayer {
      top: 0;
      right: 0;
      width: 100%;
      height: 100%;
      position: absolute;
      background: rgba(0,0,0,0.6);
      text-align: center;
      visibility: hidden;
    }
    .overlayer .fa-play-circle {
      color: #fff;
      font-size: 73px;
      margin-top: 53px;
      transition: 100ms ease-in-out;
    }
    .fa-play-circle:hover {
      transform: scale(1.1);
    }
  </style>
</head>
<body class="text-white">
@include('musicpartials.sidebar')

<div x-data="savedSongs()" x-init="loadSongs()" class="wrapper p-6">
  <h1>❤️ Saved Songs</h1>

  <template x-if="songs.length > 0">
    <div class="cards">
      <template x-for="song in songs" :key="song.id">
        <div class="card">
          <div class="overlayer">
            <i class="far fa-play-circle"></i>
          </div>
          <img :src="song.thumbnail_url" :alt="song.title">
          <div class="title">
            <a href="#" x-text="song.title"></a>
          </div>
        </div>
      </template>
    </div>
  </template>

  <div x-show="songs.length === 0" class="text-gray-200 mt-10 text-center">
    You haven't saved any songs yet.
  </div>
</div>

<script>
function savedSongs() {
    return {
        songs: [],
        async loadSongs() {
            let res = await fetch("{{ route('user.music.saved.json') }}");
            this.songs = await res.json();
        }
    }
}
</script>

<script>
let btn = document.querySelector("#btn");
let sidebar = document.querySelector(".sidebar");
let searchBtn = document.querySelector(".bx-search");

btn.onclick = () => sidebar.classList.toggle('active');
searchBtn.onclick = () => sidebar.classList.toggle('active');
</script>
</body>
</html>
