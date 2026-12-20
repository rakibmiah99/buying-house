<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('.summernote').summernote({ height: 250 });

        var imagesInput = document.getElementById('images');
        var previewContainer = document.getElementById('new-images-preview');
        var selectedFiles = [];

        function fileKey(file) {
            return file.name + '|' + file.size + '|' + file.lastModified;
        }

        function isMarkedForRemoval(radio) {
            var col = radio.closest('.col-auto');
            if (! col) {
                return false;
            }

            var removeCheckbox = col.querySelector('input[name="remove_images[]"]');
            return !! (removeCheckbox && removeCheckbox.checked);
        }

        function pickNextThumbnail() {
            var radios = Array.from(document.querySelectorAll('.thumbnail-radio'));
            var available = radios.filter(function (r) { return ! isMarkedForRemoval(r); });

            if (available.length === 0) {
                return;
            }

            var anyChecked = available.some(function (r) { return r.checked; });
            if (! anyChecked) {
                available[0].checked = true;
            }
        }

        function syncInputFiles() {
            var dataTransfer = new DataTransfer();
            selectedFiles.forEach(function (file) {
                dataTransfer.items.add(file);
            });
            imagesInput.files = dataTransfer.files;
        }

        function renderNewImagePreviews() {
            previewContainer.innerHTML = '';

            selectedFiles.forEach(function (file, index) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var col = document.createElement('div');
                    col.className = 'col-auto text-center';
                    col.innerHTML =
                        '<img src="' + e.target.result + '" class="rounded mb-1" style="width: 100px; height: 100px; object-fit: cover;" alt="">' +
                        '<div class="form-check d-flex align-items-center justify-content-center gap-1">' +
                            '<button type="button" class="btn btn-sm btn-link text-danger p-0 remove-new-image" data-index="' + index + '">Remove</button>' +
                        '</div>' +
                        '<div class="form-check d-flex align-items-center justify-content-center gap-1">' +
                            '<input class="form-check-input thumbnail-radio" type="radio" name="thumbnail" value="new_' + index + '" id="thumbnail_new_' + index + '">' +
                            '<label class="form-check-label small" for="thumbnail_new_' + index + '">Thumbnail</label>' +
                        '</div>';
                    previewContainer.appendChild(col);
                    pickNextThumbnail();
                };
                reader.readAsDataURL(file);
            });

            syncInputFiles();
        }

        previewContainer.addEventListener('click', function (event) {
            var button = event.target.closest('.remove-new-image');
            if (! button) {
                return;
            }

            var wasChecked = false;
            var checkedRadio = previewContainer.querySelector('.thumbnail-radio:checked');
            if (checkedRadio && checkedRadio.value === 'new_' + button.dataset.index) {
                wasChecked = true;
            }

            selectedFiles.splice(Number(button.dataset.index), 1);
            renderNewImagePreviews();

            if (wasChecked) {
                pickNextThumbnail();
            }
        });

        imagesInput.addEventListener('change', function () {
            var existingKeys = selectedFiles.map(fileKey);

            Array.from(imagesInput.files || []).forEach(function (file) {
                if (existingKeys.indexOf(fileKey(file)) === -1) {
                    selectedFiles.push(file);
                }
            });

            renderNewImagePreviews();
        });

        var existingImagesContainer = document.getElementById('existing-images');
        if (existingImagesContainer) {
            existingImagesContainer.querySelectorAll('input[name="remove_images[]"]').forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    if (! checkbox.checked) {
                        return;
                    }

                    var col = checkbox.closest('.col-auto');
                    var radio = col ? col.querySelector('.thumbnail-radio') : null;

                    if (radio && radio.checked) {
                        radio.checked = false;
                        pickNextThumbnail();
                    }
                });
            });
        }

        pickNextThumbnail();
    });
</script>
