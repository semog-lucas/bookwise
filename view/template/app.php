<?php require_once 'dados.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bookwise</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-stone-950 text-stone-400">
   <header class="bg-stone-900">
    <nav class="mx-auto max-w-screen-lg flex justify-between px-8 py-4">
        <div class="font-bold text-xl tracking-wide">
            <a href="/">bookwise</a>
        </div>
        <ul class="flex space-x-4 font-bold">
            <li><a href="#" class="text-lime-500">Explorar</a></li>
            <li><a href="/livros" class="hover:text-lime-500 hover:underline">Meus Livros</a></li>
            <li><a href="/login" class="hover:text-lime-500 hover:underline">Login</a></li>
        </ul>
    </nav>
   </header>
<main class="mx-auto max-w-screen-lg space-y-10 mt-10 mb-10">
    <form action="" class="w-full flex space-x-2">
        <input name="pesquisar" type="text" placeholder="Pesquisar" class="border-stone-900 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1 flex-1"/>
        <button type="submit" class="p-2 bg-stone-900 rounded-md hover:bg-stone-800">🔍</button>
    </form>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php require "view/{$view}.php"; ?>
    </section>
</main>
</body>
</html>