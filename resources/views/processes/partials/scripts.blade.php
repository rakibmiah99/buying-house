<script>
    document.addEventListener('DOMContentLoaded', function () {
        var $icon = $('#icon');
        var selected = $icon.data('selected');

        function formatIcon(item) {
            if (! item.id) {
                return item.text;
            }

            return $(
                '<span><i class="' + item.id + '"></i> ' + item.text + '</span>'
            );
        }

        fetch('{{ asset('assets/data/boxicons.json') }}')
            .then(function (response) { return response.json(); })
            .then(function (icons) {
                icons.forEach(function (icon) {
                    var option = new Option(icon.label, icon.value, false, icon.value === selected);
                    $icon.append(option);
                });

                $icon.select2({
                    templateResult: formatIcon,
                    templateSelection: formatIcon,
                    escapeMarkup: function (markup) { return markup; },
                    placeholder: 'Search icons…',
                    width: '100%',
                });
            });
    });
</script>
