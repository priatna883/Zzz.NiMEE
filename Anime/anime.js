// Fungsi untuk sidebar
function showSidebar(){
    const sidebar = document.querySelector('.sidebar');
    sidebar.style.display = 'flex';
}

function hideSidebar(){
    const sidebar = document.querySelector('.sidebar');
    sidebar.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    const animeCards = document.querySelectorAll('.anime-card');
    const searchInput = document.getElementById('text');

    // Event listener untuk pencarian
    searchInput.addEventListener('keyup', function(event) {
        const searchTerm = event.target.value.toLowerCase();
        animeCards.forEach(card => {
            const title = card.querySelector('.title').textContent.toLowerCase();
            card.style.display = title.includes(searchTerm) ? 'block' : 'none';
        });
    });
});

function interact(animeId, action) {
    fetch('handle_interaction.php', {
        method: 'POST',

        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id_anime=${animeId}&action=${action}` // Kirim data sebagai form data
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            const card = document.querySelector(`.actions[data-anime="${animeId}"]`);
            card.querySelector('.like-count').textContent = d.likes;

            // Reset tombol Like/Dislike
            card.querySelectorAll('.like-btn, .dislike-btn').forEach(b => b.classList.remove('active'));

            // Aktifkan tombol yang dipilih
            if (d.userVote) { // 'userVote' harus dikembalikan dari PHP
                card.querySelector('.' + d.userVote + '-btn').classList.add('active');
            }
            
            // PERBAIKAN LOGIKA BOOKMARK:
            if (d.bookmarked !== null) {
                // 'toggle' akan menambah/menghapus kelas 'active' berdasarkan nilai boolean
                card.querySelector('.bookmark-btn').classList.toggle('active', d.bookmarked);
            }
        }
    })
    .catch(err => {
        console.error('Error in interact():', err);
        alert('Terjadi kesalahan. Mungkin Anda belum login?');
    });
}