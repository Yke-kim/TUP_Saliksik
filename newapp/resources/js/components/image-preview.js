document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById('announcementImage');
    const output = document.getElementById('preview');

    if (input && output) {
        input.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function () {
                output.src = reader.result;
                output.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }
});
