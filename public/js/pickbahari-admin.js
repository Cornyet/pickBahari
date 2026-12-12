const upload = document.querySelector('[data-menu-image]');
const preview = document.querySelector('[data-menu-preview]');
if (upload && preview) {
    let objectUrl;
    upload.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        const file = upload.files[0];
        objectUrl = file ? URL.createObjectURL(file) : undefined;
        preview.hidden = !objectUrl;
        if (objectUrl) preview.src = objectUrl;
        else preview.removeAttribute('src');
    });
}
