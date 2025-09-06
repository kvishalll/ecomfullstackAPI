<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Playlist</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="{{ asset('css/playlist.css') }}">
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
  <style>
    /* Playlist popup styling */
    .playlistAdd {
      width: 300px;
      background: #1f1f1f;
      padding: 20px;
      border-radius: 15px;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 50;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }
    .playlistAdd .playlist-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #2d2d2d;
      padding: 8px;
      border-radius: 8px;
      margin-bottom: 6px;
    }
    .playlistAdd button {
      font-size: 0.8rem;
      padding: 3px 6px;
    }
  </style>
</head>
<body class="bg-gray-900 text-white" x-data="musicPlayer()" x-init="init()">

@include('musicpartials.sidebar')

<!-- Top right button -->
<div class="flex justify-end p-4">
  <button @click="showPlaylistPopup = true"
          class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-500">
    Show Playlists
  </button>
</div>

<!-- Music Player -->
<article class="screen">
  <input type="checkbox" value="None" id="magicButton" name="check" />
  <label class="main" for="magicButton"></label>

  <div class="coverImage bg-cover bg-center"
       :style="currentSong.thumbnail_url ? 'background-image: url(' + currentSong.thumbnail_url + ')' : ''">
  </div>

  <div class="bodyPlayer"></div>

  <table class="list">
    <template x-for="(song, index) in filteredSongs" :key="song.id">
      <tr class="song cursor-pointer" @click="playSong(song.id)">
        <td class="nr"><h5 x-text="index + 1"></h5></td>
        <td class="title">
          <h6 x-text="song.title"></h6>
        </td>
        <td class="length"><h5 x-text="song.duration || '3:00'"></h5></td>
        <td class="flex items-center gap-2">
          <i @click.stop="toggleLove(song.id)"
             :class="likedSongs.includes(song.id) ? 'bx bxs-heart text-red-500' : 'bx bx-heart text-gray-400'"
             class="cursor-pointer text-xl"></i>
          <i class="bx bx-trash text-xl text-red-500 cursor-pointer hover:text-red-400"
            title="Remove from Playlist"
            @click.stop="removeFromPlaylist(song.id)">
          </i>
        </td>
      </tr>
    </template>
  </table>

  <div class="info">
    <h4 x-text="currentSong.title || 'Select a song'"></h4>
    <h3 x-text="currentSong.description || ''"></h3>
  </div>

  <audio preload="auto" id="audio" controls>
    <source :src="currentSong.audio_url" type="audio/mp3">
  </audio>

  <table class="player mx-auto my-4">
    <tr class="flex justify-center gap-6 text-3xl">
      <td><button @click="prevSong()"><i class='bx bx-skip-previous'></i></button></td>
      <td>
        <button @click="togglePlayPause()">
          <i class='bx bx-play' x-show="!isPlaying" x-cloak></i>
          <i class='bx bx-pause' x-show="isPlaying" x-cloak></i>
        </button>
      </td>
      <td><button @click="nextSong()"><i class='bx bx-skip-next'></i></button></td>
    </tr>
  </table>
</article>

<!-- Playlist Popup -->
<div x-show="showPlaylistPopup" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50" x-transition>
  <div class="playlistAdd">
    <h2 class="text-lg mb-3">My Playlists</h2>
    <template x-for="pl in playlists" :key="pl.id">
      <div class="playlist-item">
        <span x-text="pl.playlist_name"></span>
        <div>
          <button class="bg-green-500 rounded" @click="selectPlaylist(pl.id)">View</button>
          <button class="bg-yellow-500 rounded" @click="renamePlaylist(pl.id)">Edit</button>
          <button class="bg-red-500 rounded" @click="deletePlaylist(pl.id)">Delete</button>
        </div>
      </div>
    </template>
    <button @click="showPlaylistPopup = false" class="mt-3 px-3 py-1 bg-gray-500 rounded">Close</button>
  </div>
</div>

<script>
function musicPlayer() {
  return {
    songs: @json($songData),
    playlists: @json($playlists),
    currentSongIndex: 0,
    currentSong: {},
    audio: null,
    isPlaying: false,
    isShuffle: false,
    isRepeat: false,
    likedSongs: @json($likedSongIds),
    searchQuery: '',
    showPlaylistPopup: false,

    get filteredSongs() {
      if (!this.searchQuery) return this.songs;
      return this.songs.filter(song =>
        song.title.toLowerCase().includes(this.searchQuery.toLowerCase())
      );
    },

    init() {
      this.audio = document.getElementById('audio');
      if (this.songs.length > 0) {
        this.setSong(0);
      }
      this.audio.addEventListener('ended', () => {
        if (this.isRepeat) {
          this.audio.play();
        } else {
          this.nextSong();
        }
      });
    },

    setSong(index) {
      this.currentSongIndex = index;
      this.currentSong = this.songs[index];
      this.audio.src = this.currentSong.audio_url;
    },

    playSong(id) {
      const index = this.songs.findIndex(song => song.id === id);
      if (index !== -1) {
        this.setSong(index);
        this.audio.play();
        this.isPlaying = true;
      }
    },

    togglePlayPause() {
      if (!this.audio.src) return;
      if (this.audio.paused) {
        this.audio.play();
        this.isPlaying = true;
      } else {
        this.audio.pause();
        this.isPlaying = false;
      }
    },

    nextSong() {
      let nextIndex = this.isShuffle
        ? Math.floor(Math.random() * this.songs.length)
        : (this.currentSongIndex + 1) % this.songs.length;
      this.setSong(nextIndex);
      if (this.isPlaying) this.audio.play();
    },

    prevSong() {
      let prevIndex = (this.currentSongIndex - 1 + this.songs.length) % this.songs.length;
      this.setSong(prevIndex);
      if (this.isPlaying) this.audio.play();
    },

    toggleLove(id) {
    if (!id) return;

    fetch('{{ route("music.toggleLike") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ upload_id: id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'liked') {
            if (!this.likedSongs.includes(id)) {
                this.likedSongs.push(id);
            }
        } else {
            this.likedSongs = this.likedSongs.filter(songId => songId !== id);
        }
    });
},

    selectPlaylist(id) {
  const selected = this.playlists.find(p => p.id === id);
  this.songs = selected ? selected.songs : [];
  this.showPlaylistPopup = false;

  if (this.songs.length > 0) {
    this.setSong(0);
    this.audio.play();
    this.isPlaying = true;
  } else {
    this.currentSong = {};
    this.audio.pause();
    this.isPlaying = false;
  }
},

    async renamePlaylist(id) {
    const { value: newName } = await Swal.fire({
        input: "textarea",
        inputLabel: "Rename Playlist",
        inputPlaceholder: "Type your new playlist name here...",
        inputAttributes: {
            "aria-label": "Type your new playlist name here"
        },
        showCancelButton: true
    });

    if (!newName) return;

    fetch(`/user/playlists/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ playlist_name: newName })
    }).then(() => {
        const pl = this.playlists.find(p => p.id === id);
        if (pl) pl.playlist_name = newName;

        Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: 'Playlist name has been updated.'
        });
    });
},

    deletePlaylist(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This playlist will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/user/playlists/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(() => {
                this.playlists = this.playlists.filter(p => p.id !== id);

                Swal.fire({
                    title: "Deleted!",
                    text: "Your playlist has been deleted.",
                    icon: "success"
                });
            });
        }
    });
},

    removeFromPlaylist(songId) {
    const activePlaylist = this.playlists.find(pl => pl.songs.some(s => s.id === songId));
    if (!activePlaylist) return;

    Swal.fire({
        title: "Are you sure?",
        text: "This song will be removed from your playlist!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/user/playlists/remove-song', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    playlist_id: activePlaylist.id,
                    upload_id: songId
                })
            })
            .then(res => res.json())
            .then(() => {
                this.songs = this.songs.filter(song => song.id !== songId);
                Swal.fire({
                    title: "Deleted!",
                    text: "The song has been removed from your playlist.",
                    icon: "success"
                });
            });
        }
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