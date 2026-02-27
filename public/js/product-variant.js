document.addEventListener("DOMContentLoaded", () => {

    const variantContainer = document.getElementById("variant-container");
    const addVariantBtn = document.getElementById("add-variant");

    const MAX_VARIANTS = 6;

    let index = document.querySelectorAll(".variant-item").length;

    // ---- FORMAT HARGA ----
    const formatCurrency = (value) => {
        return value.replace(/\D/g, "")          // Hilangkan selain angka
                    .replace(/\B(?=(\d{3})+(?!\d))/g, "."); // Tambah titik ribuan
    };

    const cleanCurrency = (value) => {
        return value.replace(/\./g, ""); // Untuk database (hapus titik)
    };

    // Format otomatis ketika mengetik
    document.addEventListener("input", (e) => {
        if (e.target.classList.contains("price-input")) {
            e.target.value = formatCurrency(e.target.value);
        }
    });

    // ---- ADD VARIANT ----
    addVariantBtn.addEventListener("click", () => {

        const currentVariants = document.querySelectorAll(".variant-item").length;
        if (currentVariants >= MAX_VARIANTS) {
            alert(`Maksimal ${MAX_VARIANTS} varian botol!`);
            return;
        }

        const html = `
            <div class="variant-item border rounded p-3 mb-3 bg-light">
                <div class="row align-items-end">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Ukuran Botol (ml)</label>
                        <input type="text" name="variants[${index}][size]" class="form-control size-input"
                            placeholder="cth: 30">
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="text" name="variants[${index}][price]" 
                               class="form-control price-input"
                               placeholder="cth: 65.000">
                    </div>

                    <div class="col-md-2 d-flex justify-content-end">
                        <button type="button"
                            class="btn btn-danger remove-variant d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; padding: 0;">
                            <i class="bi bi-trash-fill fs-5"></i>
                        </button>
                    </div>

                </div>
            </div>
        `;

        variantContainer.insertAdjacentHTML("beforeend", html);
        index++;
    });

    // ---- REMOVE VARIANT ----
    variantContainer.addEventListener("click", (e) => {
        if (e.target.closest(".remove-variant")) {
            e.target.closest(".variant-item").remove();
        }
    });

    // ---- VALIDASI FORM SAAT SUBMIT ----
    const form = document.querySelector("form");

    form.addEventListener("submit", () => {

        // Ambil semua input harga
        const prices = document.querySelectorAll(".price-input");

        prices.forEach((input) => {
            input.value = cleanCurrency(input.value); 
        });

    });

});
