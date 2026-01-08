<!-- resources/views/layouts/auth.blade.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'دلتاکنکور')</title>
    @vite('resources/css/app.css')
    <style>
        .snowflake {
            position: fixed;
            top: -10px;
            color: #93C5FD;
            font-size: 1em;
            user-select: none;
            pointer-events: none;
            z-index: 0;
            opacity: 0.8;
        }
        @keyframes fall {
            0% {
                transform: translateY(-10px) rotate(0deg);
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
            }
        }
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #fdf2ff 100%);
            min-height: 100vh;
            font-family: YekanBakh, -apple-system, sans-serif;
        }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen">
<div class="min-h-screen flex items-center justify-center p-4">
    <div id="snow-container"></div>
    {{ $slot }}
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date();
        const currentMonth = today.getMonth() + 1;
        const currentDay = today.getDate();

        const showSnow =
            (currentMonth === 12 && currentDay >= 22) ||
            (currentMonth === 1) ||
            (currentMonth === 2) ||
            (currentMonth === 3 && currentDay <= 20);

        if (showSnow) {
            const snowContainer = document.getElementById('snow-container');
            const snowflakesCount = 40;

            for (let i = 0; i < snowflakesCount; i++) {
                createSnowflake();
            }

            function createSnowflake() {
                const snowflake = document.createElement('div');
                snowflake.className = 'snowflake';
                snowflake.innerHTML = '❄';

                const size = Math.random() * 0.8 + 0.7;
                const startPosition = Math.random() * 100;
                const animationDuration = Math.random() * 15 + 10;
                const opacity = Math.random() * 0.4 + 0.4;

                snowflake.style.left = startPosition + 'vw';
                snowflake.style.fontSize = size + 'em';
                snowflake.style.opacity = opacity;
                snowflake.style.animation = `fall ${animationDuration}s linear infinite`;

                snowContainer.appendChild(snowflake);

                setTimeout(() => {
                    snowflake.remove();
                    createSnowflake();
                }, animationDuration * 1000);
            }
        }
    });
</script>

@livewireScripts
</body>
</html>
