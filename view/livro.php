<div class="col-span-3 bg-stone-900 p-8 rounded-xl border border-stone-800 shadow-2xl">
    <div class="flex flex-col md:flex-row gap-8">
        <div class="w-full md:w-1/4 flex-shrink-0">
            <img src="<?= $livro['capa'] ?>" 
                 alt="<?= e($livro['titulo']) ?>" 
                 class="w-full rounded-lg shadow-lg border border-stone-700">
        </div>

        <div class="w-full md:w-3/4 space-y-4">
            <h1 class="text-4xl font-bold text-stone-100"><?= e($livro['titulo']) ?></h1>
            
            <div class="flex items-center space-x-4">
                <span class="text-lime-500 font-medium italic"><?= e($livro['autor']) ?></span>
                <span class="text-stone-600">•</span>
                <span class="bg-stone-800 px-3 py-1 rounded-full text-xs text-stone-400">
                    Ano: <?= e($livro['ano']) ?>
                </span>
            </div>

            <div class="pt-6 border-t border-stone-800">
                <h3 class="text-sm uppercase tracking-widest text-stone-500 mb-2 font-bold">Descrição</h3>
                <p class="text-stone-300 leading-relaxed text-lg">
                    <?= e($livro['descricao']) ?>
                </p>
            </div>

            <div class="pt-10">
                <a href="/" class="text-stone-500 hover:text-lime-500 transition-colors flex items-center gap-2">
                    <span>←</span> Voltar para a exploração
                </a>
            </div>
        </div>
    </div>
</div>