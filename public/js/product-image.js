document.addEventListener('DOMContentLoaded', function () {

    let currentSlot = null;

    const slots = document.querySelectorAll('.image-slot');
    const fileInput = document.getElementById('imageInput');

    // Klik slot → pilih file
    slots.forEach(slot => {
        slot.addEventListener('click', () => {
            currentSlot = slot;
            fileInput.value = ""; // reset (penting)
            fileInput.click();
        });
    });

    // Ketika pilih file
    fileInput.addEventListener('change', function () {
        if (!this.files.length || !currentSlot) return;

        const file = this.files[0];
        const slot = currentSlot;

        const reader = new FileReader();
        reader.onload = function (e) {
            slot.innerHTML = `
                <img src="${e.target.result}" class="w-100 h-100" style="object-fit: cover;">
            `;
        };
        reader.readAsDataURL(file);

        currentSlot = null; // reset
    });

    // Hapus gambar lama (existing)
    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("delete-existing")) {

            e.stopPropagation();

            const slot = e.target.closest(".image-slot");
            const imgPath = e.target.dataset.path;

            // Input hidden untuk backend
            const form = slot.closest("form");
            if (form) {
                let removedInput = document.createElement("input");
                removedInput.type = "hidden";
                removedInput.name = "delete_images[]";
                removedInput.value = imgPath;
                form.appendChild(removedInput);
            }

            // Bersihkan slot
            slot.innerHTML = `
                <div class="upload-placeholder w-100 h-100 d-flex flex-column justify-content-center align-items-center">
                    <i class="bi bi-upload ${slot.dataset.type === 'main' ? 'fs-1' : 'fs-2'} text-secondary"></i>
                    <small class="text-muted">
                        ${slot.dataset.type === 'main' ? 'Unggah Gambar Utama' : 'Unggah'}
                    </small>
                </div>
            `;

            currentSlot = null; // reset juga untuk keamanan
        }
    });

});
