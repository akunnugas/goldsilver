@props(['title'])
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title . ' - ' . Quantum::title() }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">
        <!-- style effect -->
        @quantum('stylesheets/css/main.css')

        @stack('head')
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <style>
            .loader-page {
                display: none;
                width: 100%;
                position: fixed;
                height: 100%;
                z-index: 10000;
                justify-content: center;
                align-items: center;
                left: 0;
                top: 0;
                background: #ffffff85;
            }

            .select2-search.select2-search--inline .select2-search__field {
                box-shadow: none !important;
                min-height: 20px !important;
                border-radius: 0px;
                border: none !important;
            }

            .select2-selection.select2-selection--multiple {
                min-height: 20px !important;
                border: 0.063rem solid #E0E3E7 !important;
                padding-bottom: 11px !important;
                border-radius: 0.5rem !important;
                width: 100% !important;
            }

            .select2-selection.select2-selection--single {
                min-height: 55px !important;
                border: 0.063rem solid #E0E3E7 !important;
                padding-bottom: 11px !important;
                border-radius: 0.5rem !important;
                padding: 0.75rem 1rem !important;
            }

            .select2-selection__arrow {
                margin-top: 12px;
            }

            .select2.select2-container.select2-container--default {
                width: 100% !important;
            }

            .select2-search.select2-search--inline {
                display: inline-block !important;
            }

            .select2-selection__choice {
                border: 0.063rem solid #c1c3c5 !important;
                background: #ffffff !important;
            }
        </style>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    </head>

    <body>
        {{ $slot }}
        <div class="loader-page">
            <span class="loader loader_lg"></span>
        </div>
        @stack('scripts')
        <script>
            function showLoader() {
                $(".loader-page").css({
                    display: "flex"
                });
            }

            function hideLoader() {
                $(".loader-page").hide();
            }
        </script>
    </body>

</html>
