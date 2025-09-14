<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f6f6f6;
            margin: 0;
            padding: 0;
        }
        .email-container {
            background-color: #ffffff;
            max-width: 600px;
            margin: auto;
            padding: 40px 20px;
            border-radius: 8px;
        }
        .logo {
            display: block;
            margin: 20px auto;
            height: 60px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }
        a.button {
            background-color: #F87E0F;
            color: #ffffff !important;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    @component('mail::message')
        {{-- Logo personalizado --}}
        <div class="email-container">
            <img src="{{ asset('images/logo.png') }}" alt="Activit" class="logo" />

            {{-- Contenido original del mensaje --}}
            @yield('content')

            {{-- Footer --}}
            <div class="footer">
                © {{ date('Y') }} Activit. All rights reserved.
            </div>
        </div>
    @endcomponent
</body>
</html>
