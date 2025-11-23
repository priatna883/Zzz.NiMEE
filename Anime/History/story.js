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
            // Coba path absolut atau relatif berdasarkan struktur
            fetch('/Login/Anime/History/fetch_history.php') // Path absolut dari root server
                .then(response => {
                    if (!response.ok) throw new Error('Gagal mengambil riwayat: ' + response.statusText);
                    return response.json();
                })
                .then(data => {
                    console.log('Data dari server:', data); // Debugging
                    const historyGrid = document.getElementById('historyGrid');
                    if (data.error || data.length === 0) {
                        historyGrid.innerHTML = '<p class="empty-history">Tidak ada riwayat tontonan</p>';
                        return;
                    }
                    
                    historyGrid.innerHTML = ''; // Kosongkan grid
                    
                    data.forEach(item => {
                        const card = document.createElement('div');
                        card.className = 'history-card';
                        
                        // === PERBAIKAN: Tampilkan Judul dan Episode ===
                        card.innerHTML = `
                            <div class="card-thumbnail">
                                <img src="${item.thumbnail || '../cover/placeholder.jpg'}" alt="${item.anime_title}">
                                <div class="play-overlay">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                                <div class="card-duration">${item.progres_time || '0:00'}</div>
                            </div>
                            <div class="info">
                                <div class="title" title="${item.anime_title}">${item.anime_title}</div>
                                <div class="episode" title="${item.episode || ''}">${item.episode || ''}</div>
                                <div class="relative-time">${item.relative_time}</div>
                            </div>
                        `;
                        // === AKHIR PERBAIKAN ===
                        
                        historyGrid.appendChild(card);
                    });
                })
                .catch(error => {
                    console.error('Error fetching history:', error);
                    document.getElementById('historyGrid').innerHTML = '<p class="empty-history">Gagal memuat riwayat: ' + error.message + '</p>';
                });

            // Fungsi sidebar (duplikat dari atas, tidak masalah)
            function showSidebar() {
                const sidebar = document.querySelector('.sidebar');
                if (sidebar) sidebar.style.display = 'flex';
            }

            function hideSidebar() {
                const sidebar = document.querySelector('.sidebar');
                if (sidebar) sidebar.style.display = 'none';
            }
        });

// Fungsi show/hide sidebar (duplikat, tidak masalah, browser akan menanganinya)
function showSidebar(){
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) sidebar.style.display = 'flex';
}

function hideSidebar(){
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) sidebar.style.display = 'none';
}