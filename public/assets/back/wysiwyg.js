document.querySelectorAll("[data-edit]").forEach(el => {
    el.addEventListener("click", () => {
        el.contentEditable = "true";
        el.focus();
        el.classList.add("editing");
    });

    el.addEventListener("blur", () => {
        el.contentEditable = "false";
        el.classList.remove("editing");
    });
});

let currentImage = null;

document.querySelectorAll(".editable-img").forEach(img => {
    img.style.cursor = "pointer";
    img.addEventListener("click", () => {
        currentImage = img;
        document.getElementById("imageUploadModal").style.display = "flex";
    });
});

const modal = document.getElementById("imageUploadModal");
const closeModalBtn = document.getElementById("closeModal");
const uploadBtn = document.getElementById("uploadBtn");
const fileInput = document.getElementById("imageFile");

closeModalBtn.addEventListener("click", () => {
    modal.style.display = "none";
    fileInput.value = "";
});

modal.addEventListener("click", e => {
    if (e.target === modal) {
        modal.style.display = "none";
        fileInput.value = "";
    }
});

uploadBtn.addEventListener("click", async () => {
    if (!fileInput.files.length) return alert("Выберите файл");

    let formData = new FormData();
    formData.append("image", fileInput.files[0]);

    uploadBtn.disabled = true;
    uploadBtn.innerText = "Загрузка...";

    try {
        let response = await fetch("/admin/upload-image", {
            method: "POST",
            body: formData
        });

        let data = await response.json();

        if (data.success) {
            currentImage.src = data.url;
        } else {
            alert("Ошибка загрузки");
        }

    } catch {
        alert("Ошибка соединения");
    }

    uploadBtn.disabled = false;
    uploadBtn.innerText = "Загрузить";

    modal.style.display = "none";
    fileInput.value = "";
});

document.getElementById("wysiwyg-form")?.addEventListener("submit", () => {
    const result = {
        title: document.querySelector("[data-field='title']").innerText.trim(),
        description: document.querySelector("[data-field='description']").innerText.trim(),
        intro: document.querySelector("[data-field='intro']").innerText.trim(),
        philosophy: [],
        quote: document.querySelector("[data-field='quote']").innerText.trim()
    };

    document.querySelectorAll(".philosophy-item").forEach(item => {
        result.philosophy.push({
            icon: item.querySelector(".editable-img").src,
            title: item.querySelector("[data-field='ph-title']").innerText.trim(),
            text: item.querySelector("[data-field='ph-text']").innerText.trim()
        });
    });

    document.getElementById("json-output").value =
        JSON.stringify(result, null, 4);
});