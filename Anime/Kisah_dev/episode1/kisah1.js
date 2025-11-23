// ==========================================================
// BAGIAN 1: FUNGSI RIWAYAT
// ==========================================================
function simpanHistorySilent() {
    if (!document.querySelector('video')) return;
    const video = document.querySelector('video');
    const titleElement = document.querySelector('.video-title');
    if (!titleElement) return;
    const title = titleElement.textContent.replace(/Episode \d+ Subtitle Indonesia/, '').trim();
    const episode = titleElement.textContent.match(/Episode \d+/)?.[0] || 'Episode 1';
    const thumbnail = document.querySelector('.rec-thumbnail')?.src || '../../cover/Kaoru Hana wa Rin to Saku.jpeg';
    const progres_time = `${Math.floor(video.currentTime / 60)}:${(Math.floor(video.currentTime % 60) + '').padStart(2, '0')}`;
    const data = new URLSearchParams({
        title: title,
        episode: episode,
        thumbnail: thumbnail,
        progres_time: progres_time
    });
    navigator.sendBeacon('/Login/Anime/History/save_history.php', data);
}
let last = 0;
const videoElement = document.querySelector('video');
videoElement?.addEventListener('timeupdate', () => {
    if (videoElement.currentTime > 0 && videoElement.currentTime > last + 10) {
        last = videoElement.currentTime;
        simpanHistorySilent();
    }
});
window.addEventListener('beforeunload', simpanHistorySilent);
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') simpanHistorySilent();
});

// ==========================================================
// BAGIAN 2: FUNGSI INTERAKSI (Like, Bookmark, Komen)
// ==========================================================
document.addEventListener('DOMContentLoaded', () => {
    const actionButtonsContainer = document.querySelector('.action-buttons');
    if (!actionButtonsContainer) return; 

    const animeId = actionButtonsContainer.getAttribute('data-anime');
    const likeBtn = document.querySelector('.like-btn');
    const dislikeBtn = document.querySelector('.dislike-btn');
    const bookmarkBtn = document.querySelector('.bookmark-btn');
    const likeCountSpan = document.querySelector('.like-count');
    
    // Variabel untuk Komentar
    const mainCommentInput = document.querySelector('.comment-form .comment-input');
    const commentsList = document.querySelector('.comments-list');
    const commentCountSpan = document.querySelector('.comment-count-text');


    // --- Fungsi helper untuk kirim data (AJAX) ---
    async function sendAction(url, data) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(data)
            });

            const rawResponse = await response.text();

            if (!response.ok) {
                console.error('===== SERVER ERROR 500 =====');
                console.error('URL:', url);
                console.error('RESPONS MENTAH (INI ADALAH FATAL ERROR PHP ANDA):');
                console.error(rawResponse);
                alert('Server Error 500. Cek log F12 (Konsol) untuk melihat pesan error PHP.');
                return null;
            }

            try {
                return JSON.parse(rawResponse);
            } catch (e) {
                console.error('===== JSON PARSE ERROR =====');
                console.error('Server tidak mengirim JSON yang valid. Respon mentah:');
                console.error(rawResponse);
                alert('Server mengirim respons yang tidak valid. Cek log F12 (Konsol).');
                return null;
            }

        } catch (error) {
            console.error('Error sending action:', error);
            alert('Gagal mengirim data. Cek F12 (Konsol) untuk error.');
            return null;
        }
    }
    // --- Akhir fungsi helper ---

    // --- Fungsi Interaksi (Like/Bookmark) ---
    const handleReaction = async (action) => {
        const result = await sendAction('/Login/Anime/handle_interaction.php', { 
            id_anime: animeId, 
            action: action
        });
        
        if (result && result.success) {
            likeCountSpan.textContent = result.likes;
            likeBtn.classList.toggle('active', result.userVote === 'like');
            dislikeBtn.classList.toggle('active', result.userVote === 'dislike');
            if (result.bookmarked !== null) {
                bookmarkBtn.querySelector('i').className = result.bookmarked ? 'bx bxs-bookmark' : 'bx bx-bookmark';
            }
        }
    };

    const handleBookmark = async () => {
        const result = await sendAction('/Login/Anime/handle_interaction.php', { 
            id_anime: animeId, 
            action: 'bookmark'
        });
        
        if (result && result.success) {
            const icon = bookmarkBtn.querySelector('i');
            icon.className = result.bookmarked ? 'bx bxs-bookmark' : 'bx bx-bookmark';
            bookmarkBtn.classList.toggle('active', result.bookmarked);
        }
    };

    // --- FUNGSI BARU UNTUK KOMENTAR ---

    // Fungsi untuk membuat elemen HTML komentar (bisa untuk balasan/komentar utama)
    function createCommentElement(data, isReply = false) {
        const newComment = document.createElement('div');
        // DIUBAH: Menambahkan data-comment-id
        newComment.className = isReply ? 'comment-item is-reply' : 'comment-item';
        // Asumsi 'data.id_komentar' ada dari PHP
        newComment.setAttribute('data-comment-id', data.id_komentar); 
        
        const fotoPath = `../../uploads/${data.foto_profil}`; 

        newComment.innerHTML = `
            <div class="comment-avatar">
                <img src="${fotoPath}" alt="User Avatar">
            </div>
            <div class="comment-body">
                 <div class="comment-header">
                    <span class="username">@${data.username}</span>
                    <span class="timestamp">Baru saja</span>
                </div>
                <p class="comment-text">${data.teks_komentar}</p>
                ${!isReply ? `
                    <div class="comment-actions">
                        <button class="reply-btn">Balas</button>
                    </div>
                    <div class="reply-form-container" style="display: none;">
                        <img src="${document.querySelector('.comment-form-avatar').src}" alt="Avatar" class="comment-form-avatar is-reply">
                        <input type="text" class="comment-input is-reply" placeholder="Tambahkan balasan...">
                        <button class="submit-reply-btn">Kirim</button>
                    </div>
                    <div class="replies-toggle"></div>
                    <div class="replies-container" style="display: none;"></div>
                ` : ''}
            </div>
        `;
        return newComment;
    }

    // Fungsi generik untuk mengirim komentar
    async function submitComment(commentText, parentId = null) {
        const result = await sendAction('../../submit_komen.php', {
            id_anime: animeId,
            komentar: commentText,
            parent_id: parentId 
        });

        if (result && result.success && result.comment_data) {
            const data = result.comment_data;
            const isReply = data.parent_id !== null;
            
            const newCommentEl = createCommentElement(data, isReply);

            if (isReply) {
                const parentComment = commentsList.querySelector(`.comment-item[data-comment-id="${data.parent_id}"]`);
                if (parentComment) {
                    const repliesContainer = parentComment.querySelector('.replies-container');
                    repliesContainer.appendChild(newCommentEl);
                    repliesContainer.style.display = 'block'; 

                    // Update tombol "Lihat Balasan"
                    let toggleBtn = parentComment.querySelector('.view-replies-btn');
                    const toggleContainer = parentComment.querySelector('.replies-toggle');
                    
                    if (!toggleBtn) {
                        // Buat tombol jika ini balasan pertama
                        toggleContainer.innerHTML = `
                            <button class="view-replies-btn open">
                                <i class="fa-solid fa-caret-up"></i>
                                <span>1 balasan</span>
                            </button>
                        `;
                    } else {
                        // Update jumlah balasan
                        const count = repliesContainer.querySelectorAll('.comment-item.is-reply').length;
                        toggleBtn.querySelector('span').textContent = `${count} balasan`;
                        // Pastikan tetap terbuka jika sudah diklik
                        toggleBtn.classList.add('open');
                        toggleBtn.querySelector('i').className = 'fa-solid fa-caret-up';
                        toggleBtn.querySelector('span').textContent = 'Sembunyikan balasan';
                    }
                }
            } else {
                // Tambahkan komentar utama ke atas
                const noCommentMsg = commentsList.querySelector('p[style*="text-align:center"]');
                if (noCommentMsg) {
                    noCommentMsg.remove();
                }
                commentsList.prepend(newCommentEl);

                // Perbarui jumlah komentar utama
                if (commentCountSpan) {
                    const currentCount = parseInt(commentCountSpan.textContent.replace(/\(|\)/g, '')) || 0;
                    commentCountSpan.textContent = `(${currentCount + 1})`;
                }
            }
            return true; // Sukses
        } else if (result && result.message) {
            alert(result.message);
        } else {
            alert('Gagal memposting komentar.');
        }
        return false; // Gagal
    }

    // Event listener untuk input komentar UTAMA (pakai Enter)
    mainCommentInput?.addEventListener('keydown', async (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            const commentText = mainCommentInput.value.trim();
            if (commentText === '') return;

            mainCommentInput.disabled = true;
            const success = await submitComment(commentText, null); 
            mainCommentInput.disabled = false;
            
            if (success) {
                mainCommentInput.value = '';
            }
        }
    });

    // Event listener untuk SELURUH daftar komentar (delegasi)
    commentsList.addEventListener('click', async (e) => {
        // Cari target terdekat yang merupakan tombol
        const target = e.target.closest('button');
        if (!target) return; // Jika yang diklik bukan tombol, abaikan

        // 1. Jika menekan tombol 'Balas'
        if (target.classList.contains('reply-btn')) {
            const commentItem = target.closest('.comment-item');
            const replyForm = commentItem.querySelector('.reply-form-container');
            if (replyForm) {
                replyForm.style.display = replyForm.style.display === 'none' ? 'flex' : 'none';
                if(replyForm.style.display === 'flex') {
                    replyForm.querySelector('.comment-input').focus();
                }
            }
        }

        // 2. Jika menekan tombol 'Kirim' (untuk balasan)
        if (target.classList.contains('submit-reply-btn')) {
            const replyForm = target.closest('.reply-form-container');
            const commentItem = target.closest('.comment-item');
            const replyInput = replyForm.querySelector('.comment-input.is-reply');
            const parentId = commentItem.getAttribute('data-comment-id');
            
            const commentText = replyInput.value.trim();
            if (commentText === '') return;

            replyInput.disabled = true;
            target.disabled = true;

            const success = await submitComment(commentText, parentId);

            replyInput.disabled = false;
            target.disabled = false;

            if (success) {
                replyInput.value = '';
                replyForm.style.display = 'none'; // Sembunyikan form setelah sukses
            }
        }

        // 3. TAMBAHAN: Jika menekan tombol "Lihat Balasan"
        if (target.classList.contains('view-replies-btn')) {
            const commentBody = target.closest('.comment-body');
            const repliesContainer = commentBody.querySelector('.replies-container');
            const icon = target.querySelector('i');
            const span = target.querySelector('span');
            const count = repliesContainer.querySelectorAll('.comment-item.is-reply').length;

            const isOpen = repliesContainer.style.display === 'block';

            if (isOpen) {
                repliesContainer.style.display = 'none';
                target.classList.remove('open');
                icon.className = 'fa-solid fa-caret-down';
                span.textContent = `${count} balasan`;
            } else {
                repliesContainer.style.display = 'block';
                target.classList.add('open');
                icon.className = 'fa-solid fa-caret-up';
                span.textContent = 'Sembunyikan balasan';
            }
        }
    });


    // --- Event Listeners Like/Bookmark (Tidak berubah) ---
    likeBtn?.addEventListener('click', () => handleReaction('like'));
    dislikeBtn?.addEventListener('click', () => handleReaction('dislike'));
    bookmarkBtn?.addEventListener('click', handleBookmark);

});