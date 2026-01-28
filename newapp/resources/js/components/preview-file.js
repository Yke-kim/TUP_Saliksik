document.addEventListener("DOMContentLoaded", function () {
    let input = document.getElementById('announcement_images');
    let previewContainer = document.getElementById('preview-container');

    if (input && previewContainer) {
        input.addEventListener('change', function (event) {
            let files = event.target.files;

            // Clear old previews
            previewContainer.innerHTML = "";

            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        let img = document.createElement("img");
                        img.src = e.target.result;
                        img.style.width = "80%";
                        img.style.height = "auto";
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    }
});
