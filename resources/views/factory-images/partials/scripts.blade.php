<script>
    document.addEventListener('DOMContentLoaded', function () {
        var imageInput = document.getElementById('image');
        var imagePreview = document.getElementById('image-preview');

        imageInput.addEventListener('change', function () {
            var file = imageInput.files && imageInput.files[0];
            if (! file) {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
</script>
