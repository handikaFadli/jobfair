// main.js
// Pastikan choices.min.js dimuat sebelum file ini.

window.ReferralUI = (() => {
    const DEFAULT_OPTS = {
        placeholder: true,
        placeholderValue: "Pilih",
        allowHTML: false,
        searchEnabled: true,
        searchPlaceholderValue: "Cari...",
        shouldSort: false,
        itemSelectText: "",
    };

    // Cache instance agar tidak double-init
    const CHOICES_STORE = new WeakMap();

    function ensureChoices(select, options = {}) {
        if (!select) return null;
        if (CHOICES_STORE.has(select)) return CHOICES_STORE.get(select);

        const merged = { ...DEFAULT_OPTS, ...options };
        // override via data-attributes
        if (select.dataset.choicesSearch === "false")
            merged.searchEnabled = false;
        if (select.dataset.choicesPlaceholder)
            merged.placeholderValue = select.dataset.choicesPlaceholder;

        const inst = new Choices(select, merged);
        CHOICES_STORE.set(select, inst);
        return inst;
    }

    // Init semua <select data-choices> kecuali yang di-skip
    function initChoicesAll({
        selector = "select[data-choices]",
        skipIds = [],
    } = {}) {
        const map = new Map();
        document.querySelectorAll(selector).forEach((sel) => {
            if (skipIds.includes(sel.id)) return;
            const inst = ensureChoices(sel);
            if (inst) map.set(sel.id || sel.name || sel, inst);
        });
        return map;
    }

    // Helper: set disabled + 1 placeholder message
    function setDisabledPlaceholder(choicesInst, label) {
        choicesInst.clearChoices();
        choicesInst.setChoices(
            [{ value: "", label, disabled: true, selected: true }],
            "value",
            "label",
            true
        );
        choicesInst.disable();
    }

    // Dependent dropdown: Kota tergantung Provinsi
    function initProvKota({
        provSelector = "#provinsi_id",
        kotaSelector = "#kota_id",
        buildUrl = (provId) => `/api/kota/${provId}`,
        oldKotaId = "",
    } = {}) {
        const prov = document.querySelector(provSelector);
        const kota = document.querySelector(kotaSelector);
        if (!prov || !kota) return;

        const provChoices = ensureChoices(prov);
        const kotaChoices = ensureChoices(kota);

        if (!prov.value)
            setDisabledPlaceholder(
                kotaChoices,
                "Pilih Provinsi Terlebih Dahulu"
            );

        prov.addEventListener("change", async function () {
            const provId = this.value;

            if (!provId) {
                setDisabledPlaceholder(
                    kotaChoices,
                    "Pilih Provinsi Terlebih Dahulu"
                );
                return;
            }

            // Tampilkan status memuat
            kotaChoices.enable();
            kotaChoices.clearChoices();
            kotaChoices.setChoices(
                [
                    {
                        value: "",
                        label: "Memuat...",
                        disabled: true,
                        selected: true,
                    },
                ],
                "value",
                "label",
                true
            );
            kota.setCustomValidity("");

            try {
                const res = await fetch(buildUrl(provId), {
                    headers: { Accept: "application/json" },
                });
                if (!res.ok) throw new Error("Gagal memuat data kota");
                const data = await res.json(); // ekspektasi: [{ id, nama }, ...]

                if (!Array.isArray(data) || data.length === 0) {
                    setDisabledPlaceholder(
                        kotaChoices,
                        "Tidak ada kota tersedia"
                    );
                    return;
                }

                // Render HANYA data kota (tanpa item "Pilih" lagi)
                kotaChoices.clearChoices();
                kotaChoices.setChoices(
                    data.map((k) => ({ value: String(k.id), label: k.nama })),
                    "value",
                    "label",
                    true
                );

                if (oldKotaId) {
                    kotaChoices.setChoiceByValue(String(oldKotaId));
                } else {
                    // kosongkan pilihan aktif agar placeholder input yang tampil
                    kotaChoices.removeActiveItems();
                    kota.value = "";
                }

                kotaChoices.enable();
            } catch (err) {
                console.error(err);
                setDisabledPlaceholder(kotaChoices, "Error memuat data");
            }
        });

        // Auto-trigger jika provinsi sudah punya nilai (old value)
        if (prov.value) prov.dispatchEvent(new Event("change"));

        return { provChoices, kotaChoices };
    }

    return { initChoicesAll, initProvKota };
})();
