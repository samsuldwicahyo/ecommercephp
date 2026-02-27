document.addEventListener('DOMContentLoaded', function () {

    const mainImage = document.getElementById('mainImage');
    const thumbs = document.querySelectorAll('.thumb-img');
    const prevBtn = document.getElementById('prevImage');
    const nextBtn = document.getElementById('nextImage');

    let images = [];
    let currentIndex = 0;

    // Ambil semua URL gambar dari thumbnail
    thumbs.forEach((t, index) => {
        images.push(t.dataset.image);

        // Klik thumbnail → ganti gambar utama
        t.addEventListener('click', function () {
            mainImage.src = this.dataset.image;
            currentIndex = index;

            // Highlight thumbnail aktif
            document.querySelectorAll('.thumb-wrapper')
                .forEach(el => el.classList.remove('bg-warning'));
            this.closest('.thumb-wrapper').classList.add('bg-warning');
        });
    });

    // Tombol kiri (prev)
    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (images.length === 0) return;

            currentIndex = (currentIndex - 1 + images.length) % images.length;
            mainImage.src = images[currentIndex];
        });
    }

    // Tombol kanan (next)
    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            if (images.length === 0) return;

            currentIndex = (currentIndex + 1) % images.length;
            mainImage.src = images[currentIndex];
        });
    }

});
