const lightbox = document.getElementById("lightbox");
const lightboxImage = document.getElementById("lightbox-image");
const closeLightbox = document.getElementById("close-lightbox");
let activeImage;

document.querySelectorAll(".gallery img").forEach(image => {
    image.tabIndex = 0;
    function openImage() {
        activeImage = image;
        lightboxImage.src = image.src;
        lightboxImage.alt = image.alt;
        lightbox.showModal();
    }
    image.addEventListener("click", openImage);
    image.addEventListener("keydown", event => {
        if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            openImage();
        }
    });
});
closeLightbox.addEventListener("click", () => lightbox.close());
lightbox.addEventListener("click", event => {
    if (event.target === lightbox) lightbox.close();
});
lightbox.addEventListener("close", () => activeImage?.focus());

const photos = document.getElementById("photos");
const preview = document.getElementById("image-preview");
let previewUrls = [];
photos.addEventListener("change", () => {
    previewUrls.forEach(url => URL.revokeObjectURL(url));
    previewUrls = [];
    preview.replaceChildren();
    for (const file of photos.files) {
        if (!file.type.startsWith("image/")) continue;
        const image = document.createElement("img");
        const url = URL.createObjectURL(file);
        previewUrls.push(url);
        image.src = url;
        image.alt = file.name;
        preview.appendChild(image);
    }
});
