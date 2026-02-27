<div class="wa-widget-container" data-aos="fade-up" data-aos-delay="500">
    
    <div class="wa-chat-window shadow" id="waChatWindow">
        <div class="wa-chat-header">
            <div class="wa-admin-avatar">
                <img src="img/kucing.jpg" alt="Admin">
                <span class="online-badge"></span>
            </div>
            <div class="wa-admin-info">
                <p class="wa-name">IU PARFUM</p>
                <p class="wa-status">Online</p>
            </div>
            <button class="wa-close-btn" onclick="toggleWaChat()">&times;</button>
        </div>
        
        <div class="wa-chat-body">
            <p class="wa-message">Halo! Ada yang bisa kami bantu mengenai koleksi parfum terbaru kami? 😊</p>
        </div>

        <div class="wa-chat-footer">
            <a href="https://wa.me/6285641833834?text=Halo%20Admin,%20saya%20ingin%20tanya%20tentang%20parfum" 
               target="_blank" class="wa-send-btn">
                Mulai Chat di WhatsApp <i class="bi bi-send-fill ms-2"></i>
            </a>
        </div>
    </div>

    <button class="wa-floating-btn" onclick="toggleWaChat()" id="waBtn">
        <i class="bi bi-whatsapp" id="waIcon"></i>
    </button>
</div>

<style>
    /* Container Utama */
    .wa-widget-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 10000;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Tombol Melayang */
    .wa-floating-btn {
        width: 60px;
        height: 60px;
        background-color: #25d366;
        border-radius: 50%;
        border: none;
        color: white;
        font-size: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    .wa-floating-btn:hover {
        transform: scale(1.1);
        background-color: #128c7e;
    }

    /* Jendela Chat */
    .wa-chat-window {
        width: 320px;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        position: absolute;
        bottom: 80px;
        right: 0;
        display: none; /* Default sembunyi */
        flex-direction: column;
        animation: slideUp 0.4s ease;
    }

    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Header Chat */
    .wa-chat-header {
        background-color: #432356; /* Tema Ungu Anda */
        padding: 15px;
        color: white;
        display: flex;
        align-items: center;
        position: relative;
    }

    .wa-admin-avatar {
        position: relative;
        margin-right: 12px;
    }

    .wa-admin-avatar img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }

    .online-badge {
        width: 12px;
        height: 12px;
        background-color: #4ade80;
        border: 2px solid #432356;
        border-radius: 50%;
        position: absolute;
        bottom: 2px;
        right: 2px;
    }

    .wa-admin-info .wa-name { font-weight: bold; margin: 0; font-size: 15px; }
    .wa-admin-info .wa-status { margin: 0; font-size: 12px; opacity: 0.8; }

    .wa-close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }

    /* Body Chat */
    .wa-chat-body {
        padding: 20px;
        background-color: #e5ddd5; /* Warna background WA */
        background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png');
    }

    .wa-message {
        background: white;
        padding: 10px 15px;
        border-radius: 0 15px 15px 15px;
        font-size: 14px;
        margin: 0;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    /* Footer Chat */
    .wa-chat-footer {
        padding: 15px;
        background: white;
        text-align: center;
    }

    .wa-send-btn {
        display: block;
        background-color: #25d366;
        color: white;
        text-decoration: none;
        padding: 10px;
        border-radius: 25px;
        font-weight: bold;
        font-size: 14px;
        transition: 0.3s;
    }

    .wa-send-btn:hover {
        background-color: #128c7e;
        color: white;
    }
</style>

<script>
    function toggleWaChat() {
        const chatWindow = document.getElementById('waChatWindow');
        const icon = document.getElementById('waIcon');
        
        if (chatWindow.style.display === 'none' || chatWindow.style.display === '') {
            chatWindow.style.display = 'flex';
            icon.classList.remove('bi-whatsapp');
            icon.classList.add('bi-x-lg'); // Berubah jadi icon X
        } else {
            chatWindow.style.display = 'none';
            icon.classList.remove('bi-x-lg');
            icon.classList.add('bi-whatsapp');
        }
    }
</script>