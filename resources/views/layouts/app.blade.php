<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FIT Exp')</title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" href="{{ asset('images/logo2.png') }}" />

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/vertical-layout-light/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/icofont/icofont.min.css') }}">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css"> --}}
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/@mdi/font@6.5.95/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/v/bs4-4.6.0/jszip-2.5.0/dt-1.11.4/af-2.3.7/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/cr-1.5.5/date-1.1.2/fc-4.0.2/fh-3.2.2/kt-2.6.4/r-2.2.9/rg-1.1.4/rr-1.2.8/sc-2.0.5/sb-1.3.1/sp-1.4.0/sl-1.3.4/datatables.min.css" />

    <style>
        .overlay {
            display: none;
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 999;
            background: rgba(255, 255, 255, 0.8) url({{ asset('images/loader.svg') }}) center no-repeat;
        }

        /* Turn off scrollbar when body element has the loading class */
        body.loading {
            overflow: hidden;
        }

        /* Make spinner image visible when body element has the loading class */
        body.loading .overlay {
            display: block;
        }

        /*.swal-button--confirm {*/
        /*    padding: 7px 19px;*/
        /*    border-radius: 2px;*/
        /*    background-color: #4962B3;*/
        /*    font-size: 12px;*/
        /*    border: 1px solid #3e549a;*/
        /*    text-shadow: 0px -1px 0px rgba(0, 0, 0, 0.3);*/
        /*}*/

        /*.swal-text {*/
        /*    background-color: #FEFAE3;*/
        /*    padding: 17px;*/
        /*    border: 1px solid #F0E1A1;*/
        /*    display: block;*/
        /*    margin: 15px;*/
        /*    text-align: center;*/
        /*    color: #61534e;*/
        /*}*/
        /* #load{
            width:100%;
            height:100%;
            position:fixed;
            z-index:9999;
            background:url("http://code.jquery.com/mobile/1.3.1/images/ajax-loader.gif") no-repeat center center rgba(0,0,0,0.25)
        } */

        #loader {
            display: none;
            /* Hidden by default */
            position: absolute;
            z-index: 9999;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            top: 0;
            left: 0;
            text-align: center;
            padding-top: 100px;
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }
    </style>
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@6.6.6/css/flag-icons.min.css" /> --}}
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    @yield('styles')
</head>

<body class="sidebar-icon-only">
    <div id="app">
           <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <div class="overlay"></div>
        {{-- <div id="load"></div> --}}

        <div class="container-fluid page-body-wrapper ml-1 pl-0">
            @include('includes._navbar')
            @include('includes._sidebar')
            <div class="main-panel">
                <div class="content-wrapper p-2">
                    <main class="">
                        @include('sweetalert::alert')
                        @yield('content')
                    </main>
                </div>
            </div>
        </div>
        @include('includes._footer')
    </div>
    <!-- Include jQuery -->
    {{-- <script src="https://code.jquery.com/jquery-3.5.0.min.js"></script> --}}
    {{-- <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script> --}}
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
   

    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/js/bootstrap.min.js"></script> --}}

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script type="text/javascript"
        src="https://cdn.datatables.net/v/bs4-4.6.0/jszip-2.5.0/dt-1.11.4/af-2.3.7/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/cr-1.5.5/date-1.1.2/fc-4.0.2/fh-3.2.2/kt-2.6.4/r-2.2.9/rg-1.1.4/rr-1.2.8/sc-2.0.5/sb-1.3.1/sp-1.4.0/sl-1.3.4/datatables.min.js">
    </script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js">
    </script>

    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

    <script src="{{ asset('js/template.js') }}"></script>
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('vendors/select2/select2.min.js') }}"></script>

    {{-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script>
        // $(document).ready(function() {
        //     $("body").tooltip({
        //         selector: '[data-toggle=tooltip]'
        //     });

        //     // Fetch offices via AJAX
        //     $.ajax({
        //         url: '/fetch-offices',
        //         method: 'GET',
        //         success: function(response) {
        //             // Append fetched options to the dropdown
        //             const dropdown = $('#SysCountryCode');
        //             dropdown.empty(); // Clear existing options
        //             response.forEach(function(office) {
        //                 dropdown.append(
        //                     `<option value="${office.Code}" id="${office.ID}" label ="${office.Name}">
    //             ${office.Name} : ${office.Code}
    //         </option>`
        //                 );
        //             });

        //             // Select the default value from the session
        //             const defaultOffice = "{{ Session::get('SysCountryCode') }}";
        //             dropdown.val(defaultOffice);
        //         },
        //         error: function(xhr) {
        //             console.error("Error fetching offices:", xhr.responseText);
        //         }
        //     });
        // });

        $(document).ready(function() {
            $("body").tooltip({
                selector: '[data-toggle=tooltip]'
            });

            // Fetch offices via AJAX
            $.ajax({
                url: '/fetch-offices',
                method: 'GET',
                success: function(response) {
                    // Append fetched options to the dropdown
                    const dropdown = $('#SysCountryCode');
                    dropdown.empty(); // Clear existing options

                    // Loop through the response and append options
                    response.forEach(function(office) {
                        dropdown.append(
                            `<option value="${office.Code}" id="${office.ID}" label="${office.Name}">
                        ${office.Name} : ${office.Code}
                    </option>`
                        );
                    });

                    // Get the default values from the session
                    const defaultOfficeCode = "{{ Session::get('SysCountryCode') }}";
                    const defaultCountryId = "{{ Session::get('CountryId') }}";

                    console.log(" Default Country Code:", defaultOfficeCode);

                    console.log("Default Country ID:", defaultCountryId);


                    // Set the default selected option
                    if (defaultOfficeCode && defaultCountryId) {
                        dropdown.find(
                            `option[value="${defaultOfficeCode}"][id="${defaultCountryId}"]`
                            ).prop('selected', true);
                    } else if (defaultOfficeCode) {
                        // Fallback: If only the office code is available
                        dropdown.val(defaultOfficeCode);
                    }
                },
                error: function(xhr) {
                    console.error("Error fetching offices:", xhr.responseText);
                }
            });
        });
    </script>
    <script>
        /**/
        $(document).on({
            ajaxStart: function() {
                /*$("body").addClass("loading");
                $('.overlay').show();*/
            },
            ajaxStop: function() {
                /*$("body").removeClass("loading");
                $('.overlay').hide();*/
            }
        });

        // $('#SysCountryCode').on('change', function() {
        //     $(this).attr('disabled', true);

        //     $.ajax({
        //         url: '/change-country/' + $(this).val(),
        //         type: 'GET',
        //         success: function(response) {
        //             window.location.reload();
        //             console.log("Country Change:-",response);
        //         },
        //         error: function(err) {
        //             console.log(error);
        //         }
        //     })
        // });


        // On SysCountryCode change
        $('#SysCountryCode').on('change', function() {
            const selectedCountryCode = $(this).val();
            const selectedCountryName = $(this).find('option:selected').text();
            const selectedCountryId = $(this).find('option:selected').attr('id');

            $(this).attr('disabled', true); // Disable during the request

            $.ajax({
                // url: '/change-country/' + selectedCountryCode,
                url: `/change-country/${selectedCountryCode}/${selectedCountryId}`,
                type: 'GET',
                success: function(response) {
                    // Assuming response contains the updated country details
                    window.location.reload();

                    console.log("Country Change Successful:", response);
                },
                error: function(error) {
                    console.error("Error changing country:", error.responseText);
                },
                complete: function() {
                    $('#SysCountryCode').attr('disabled', false); // Re-enable dropdown
                }
            });
        });


        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $("#searchShipment").autocomplete({
                source: function(request, response) {
                    return $.get("/search-shipment", {
                        'query': request.term,
                        "_token": "{{ csrf_token() }}",
                    }, function(data) {
                        response(data);
                    });
                },
                select: function(event, ui) {
                    window.location.href = '/shipment/' + ui.item.pin;
                    return false;
                },
                focus: function(event, ui) {
                    console.log(ui.item);
                    return false;
                },
            });
        });
    </script>
    @yield('scripts')
</body>

</html>
