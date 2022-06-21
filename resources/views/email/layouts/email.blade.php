<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ env('APP_NAME', "Perpetuity Capital") }}</title>
        <!-- STYLE START -->
        @yield('styles')
        <!-- STYLE END -->
    </head>
    <body style="padding:30px">
        <center> 
            <table width="600px" style="font-family: Arial, Helvetica, sans-serif;">
                <tbody>
                    <tr>
                        <td style="background:#fff; border:5px solid #213b78; padding: 20px;">
                            <table width="100%">
                                <!-- HEADER START -->
                                @include('email.partials.header')
                                <!-- HEADER END -->

                                <!-- BODY START -->
                                @yield('content')
                                <!-- BODY END -->

                                <!-- FOOTER START -->
                                @include('email.partials.footer')
                                <!-- FOOTER END -->
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </center>
    </body>
</html>

