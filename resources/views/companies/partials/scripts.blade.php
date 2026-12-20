<script>
    document.addEventListener('DOMContentLoaded', function () {
        var productsContainer = document.getElementById('products-container');
        var template = document.getElementById('product-row-template');
        var addButton = document.getElementById('add-product');

        function bindRemove(row) {
            row.querySelector('.remove-product').addEventListener('click', function () {
                row.remove();
            });
        }

        productsContainer.querySelectorAll('.product-row').forEach(bindRemove);

        addButton.addEventListener('click', function () {
            var wrapper = document.createElement('div');
            wrapper.innerHTML = template.innerHTML.trim();
            var row = wrapper.firstElementChild;
            productsContainer.appendChild(row);
            bindRemove(row);
            row.querySelector('input').focus();
        });

        var bannerInput = document.getElementById('banner');
        var bannerPreview = document.getElementById('banner-preview');
        bannerInput.addEventListener('change', function () {
            var file = bannerInput.files && bannerInput.files[0];
            if (! file) {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                bannerPreview.src = e.target.result;
                bannerPreview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);

            var removeBanner = document.getElementById('remove_banner');
            if (removeBanner) {
                removeBanner.checked = false;
            }
        });
    });
</script>
