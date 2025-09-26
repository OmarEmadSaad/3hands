<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3hands App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body class="transition-colors duration-500 bg-white text-gray-900 dark:bg-gray-900 dark:text-white min-h-screen flex flex-col">

    <nav id="navbar" class="flex flex-wrap items-center justify-between p-4 bg-white dark:bg-gray-900 dark:text-white shadow-md">
        <div id="app-name" class="font-bold text-xl">3hands App</div>
        <ul class="flex gap-4 flex-wrap">
            <li><a href="/" class="hover:underline" data-translate="home">Home</a></li>
            <li><a href="/users" class="hover:underline" data-translate="usersTitle">Users</a></li>
        </ul>
        <div class="flex gap-2 mt-2 sm:mt-0">
            <button id="lang-btn" class="px-3 py-1 border rounded">EN</button> 
            <button id="theme-btn" class="px-3 py-1 border rounded">🌙</button> 
        </div>
    </nav>

    <main id="main-content" class="flex-1 p-4">
        @yield('content')
    </main>

    <footer id="footer" class="p-4 text-center bg-white dark:bg-gray-900 dark:text-white mt-auto">
        &copy; 2025 3hands App
    </footer>

</body>
</html>
