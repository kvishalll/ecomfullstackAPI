<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Music Sphere</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-black text-white min-h-screen" x-data="musicPlayer()" x-init="init()">

    <script>
        window.musicData = @json($uploads);
    </script>

    <div class="flex">

    @include('musicpartials.sidebar')


    <div class="ml-64 p-8 w-full">
            <h2 class="text-3xl font-bold mb-6">🎵 Music Sphere</h2>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
<template x-for="song in filteredPlaylist" :key="song.id">
    <div class="bg-gray-800 rounded-lg p-4 hover:bg-gray-700 transition duration-300">
        <img :src="'/storage/' + song.thumbnail" alt="Thumbnail"
             class="w-full aspect-square object-cover rounded-lg mb-4">

        <h3 class="text-lg font-semibold mb-1 truncate" x-text="song.title"></h3>
        <p class="text-sm text-gray-400 mb-3 truncate" x-text="song.description"></p>

        <button 
        @click="play(song.id, song.title, song.description, song.thumbnail, song.audioSrc)"
        class="flex items-center justify-center w-8 h-8 rounded-full 
               bg-gradient-to-r from-green-500 to-emerald-500 
               shadow-lg hover:shadow-green-500/50 transition transform hover:scale-110"
        title="Play / Pause">
        <i class='bx bx-play text-3xl text-white'></i>
        </button>
    </div>
</template>
            </div>
        </div>
    </div>

    <div class="fixed bottom-0 left-0 right-0 bg-gray-900 p-4" x-show="currentSong.id !== null" x-cloak>
        <div class="flex items-center justify-between max-w-screen-xl mx-auto">
            <div class="flex items-center">
                <img :src="'{{ asset('storage/') }}/' + currentSong.thumbnail" alt="Now Playing" class="w-16 h-16 object-cover rounded mr-4">
                <div>
                    <h4 x-text="currentSong.title" class="font-semibold"></h4>
                    <p x-text="currentSong.description" class="text-sm text-gray-400"></p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
    <button 
        @click="previousTrack()" 
        class="flex items-center justify-center w-8 h-8 rounded-full 
               bg-gradient-to-r from-green-500 to-emerald-500 
               shadow-lg hover:shadow-blue-500/50 transition transform hover:scale-110"
        title="Previous Track">
        <i class="bx bx-skip-previous text-2xl text-white"></i>
    </button>

    <button 
        @click="togglePlay()" 
        class="flex items-center justify-center w-8 h-8 rounded-full 
               bg-gradient-to-r from-green-500 to-emerald-500 
               shadow-lg hover:shadow-green-500/50 transition transform hover:scale-110"
        title="Play / Pause">
        <i class='bx bx-play text-3xl text-white' x-show="!isPlaying" x-cloak></i>
        <i class='bx bx-pause text-3xl text-white' x-show="isPlaying" x-cloak></i>
    </button>

    <button 
        @click="nextTrack()" 
        class="flex items-center justify-center w-8 h-8 rounded-full 
               bg-gradient-to-r from-green-500 to-emerald-500  
               shadow-lg hover:shadow-pink-500/50 transition transform hover:scale-110"
        title="Next Track">
        <i class="bx bx-skip-next text-2xl text-white"></i>
    </button>
<div x-data="playlistManager()" x-init="fetchPlaylists()" class="relative">

    <button 
    @click="show = true"
    class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 shadow-lg hover:shadow-purple-500/50 transition transform hover:scale-110"
    title="Add to Playlist">
    <i class="bx bx-plus text-2xl text-white"></i>
</button>

<div class="playlistAdd" 
     x-show="show" 
     @click.away="show = false"
     x-transition>
    
    <h3 class="text-lg font-semibold mb-3 text-white">🎶 Add to Playlist</h3>

    <template x-for="pl in playlists" :key="pl.id">
        <button 
            @click="addSong(pl.id)" 
            class="w-full text-left bg-gray-700 text-white px-3 py-2 rounded-lg hover:bg-purple-500 transition"
            x-text="pl.playlist_name">
        </button>
    </template>

    <hr class="my-3 border-gray-600">

    <input type="text" 
           x-model="newPlaylist" 
           placeholder="New Playlist Name"
           class="w-full px-3 py-2 rounded-lg text-black focus:ring-2 focus:ring-purple-500">

    <div class="flex justify-between gap-2 mt-3">
        <button @click="createPlaylist()" 
                class="flex-1 bg-purple-500 text-white py-2 rounded-lg hover:bg-purple-400 transition">
            Save
        </button>
        <button @click="show = false" 
                class="flex-1 bg-gray-600 text-white py-2 rounded-lg hover:bg-red-500 transition">
            Cancel
        </button>
       </div>
    </div>
</div>
</div>
            <div class="w-1/3 flex items-center">
                <span x-text="formatTime(currentTime)" class="mr-2"></span>
                <input type="range" class="w-full" min="0" :max="duration" x-model="currentTime" @input="seek()">
                <span x-text="formatTime(duration)" class="ml-2"></span>
            </div>
        </div>
    </div>

<script src="https://cdn.tailwindcss.com">
  tailwind.config = {
    corePlugins: {
      preflight: false,
    }
  }
</script>


<style>
body {
  background-color: #121212;
}


.playlistAdd {
    position: absolute;
    bottom: 60px; /* Slightly above the player */
    right: 0;
    background: rgba(30, 30, 30, 0.95);
    backdrop-filter: blur(12px);
    padding: 16px;
    border-radius: 12px;
    width: 220px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    z-index: 999;
}
  .playlistAdd:hover {
    transform: scale(1.05);
    transition: transform 0.45s ease-in-out;
  }

  .bellIcon {
    width: 50px;
    margin: 20px 0px;
  }

  .bellIcon path {
    fill: rgb(168, 131, 255);
  }
  

 .playlistAdd .cardTitle {
    color: rgba(41, 41, 41, 0.25);
    font-weight: 300;
    font-size: 1.2em;
    letter-spacing: 1.35px;
    
    margin-bottom: 20px;
  }

  .playlistAdd .createNewLink {
    color: rgb(255, 255, 255);
    font-size: 0.8em;
    font-weight: 600;
    text-align: center;
  transform: translateY(125px);
  }

  .buttonContainer {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .playlistAdd .save {
    width: 120px;
    height: 25px;
    background-color: rgb(168, 131, 255);
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 0.7em;
    font-weight: 600;
    cursor: pointer;
  }

  .playlistAdd .cancel {
    width: 120px;
    height: 25px;
    color: rgb(168, 131, 255);
    border: none;
    background-color: transparent;
    font-weight: 600;
    font-size: 0.7em;
    cursor: pointer;
    border-radius: 7px;
  }

  .save:hover {
    background-color: rgb(239, 227, 255);
  }

  .cancel:hover {
    background-color: crimson;
    color: white;
    transition: background-color 0.65s ease-in-out, color 0.01s ease;
  }  

  @keyframes glowPulse {
  0% { box-shadow: 0 0 5px rgba(168,131,255,0.7); }
  50% { box-shadow: 0 0 20px rgba(168,131,255,1); }
  100% { box-shadow: 0 0 5px rgba(168,131,255,0.7); }
}

.playlist-button {
    animation: glowPulse 1.5s infinite;
}



</style>
<script>
    function musicPlayer() {
        return {
            currentSong: {
                id: null,
                title: '',
                description: '',
                thumbnail: '',
                audioSrc: '',
            },
            audio: null,
            isPlaying: false,
            currentTime: 0,
            duration: 0,
            playlist: [],
            searchQuery: '',

            get filteredPlaylist() {
                if (!this.searchQuery) return this.playlist;
                return this.playlist.filter(song =>
                    song.title.toLowerCase().includes(this.searchQuery.toLowerCase())
                );
            },

            init() {
                this.playlist = window.musicData.map(song => ({
                    id: song.id,
                    title: song.title,
                    description: song.description,
                    thumbnail: song.music_thumbnail,
                    audioSrc: `/storage/${song.music_file}`
                }));
            },

            play(id, title, description, thumbnail, audioSrc) {
                if (this.audio) this.audio.pause();

                window.currentSongId = id;
                this.currentSong = { id, title, description, thumbnail, audioSrc };
                this.audio = new Audio(audioSrc);

                this.audio.addEventListener('loadedmetadata', () => {
                    this.duration = this.audio.duration;
                });

                this.audio.addEventListener('timeupdate', () => {
                    this.currentTime = this.audio.currentTime;
                });

                this.audio.addEventListener('ended', () => {
                    this.nextTrack();
                });

                this.audio.play().catch(e => console.error('Error playing audio:', e));
                this.isPlaying = true;
            },

            togglePlay() {
                if (this.audio) {
                    if (this.isPlaying) {
                        this.audio.pause();
                    } else {
                        this.audio.play().catch(e => console.error('Error playing audio:', e));
                    }
                    this.isPlaying = !this.isPlaying;
                }
            },

            seek() {
                if (this.audio) {
                    this.audio.currentTime = this.currentTime;
                }
            },

            formatTime(seconds) {
                const minutes = Math.floor(seconds / 60);
                const remainingSeconds = Math.floor(seconds % 60);
                return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
            },

            nextTrack() {
                const currentIndex = this.playlist.findIndex(song => song.id === this.currentSong.id);
                if (currentIndex < this.playlist.length - 1) {
                    const nextSong = this.playlist[currentIndex + 1];
                    this.play(nextSong.id, nextSong.title, nextSong.description, nextSong.thumbnail, nextSong.audioSrc);
                }
            },

            previousTrack() {
                const currentIndex = this.playlist.findIndex(song => song.id === this.currentSong.id);
                if (currentIndex > 0) {
                    const prev = this.playlist[currentIndex - 1];
                    this.play(prev.id, prev.title, prev.description, prev.thumbnail, prev.audioSrc);
                }
            }
        }
    }

    function playlistManager() {
    return {
        playlists: [],
        show: false,
        newPlaylist: '',
        fetchPlaylists() {
            fetch('/user/playlists')
                .then(res => res.json())
                .then(data => this.playlists = data);
        },
        createPlaylist() {
            if (!this.newPlaylist.trim()) {
                alert('Playlist name is required');
                return;
            }
            fetch('/user/playlists', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ playlist_name: this.newPlaylist })
            })
            .then(res => res.json())
            .then(data => {
                this.playlists.push(data);
                this.newPlaylist = '';
            });
        },
        addSong(playlistId) {
    fetch('/user/playlists/add-song', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            playlist_id: playlistId,
            upload_id: window.currentSongId // set in play() method
        })
    })
    .then(res => res.json())
    .then(data => {
        Swal.fire({
        title: "Check Your playlist!",
        text: "Song added!",
        icon: "success"
    });
        this.playlists = data.playlists;
        localStorage.setItem('user_playlists', JSON.stringify(data.playlists));
    });
}
    }
}


        let btn = document.querySelector("#btn");
        let sidebar = document.querySelector(".sidebar");
        let searchBtn = document.querySelector(".bx-search");

        btn.onclick = () => {
          sidebar.classList.toggle('active');
        };

        searchBtn.onclick = () => {
          sidebar.classList.toggle('active');
        };

</script>
</body>
</html>
