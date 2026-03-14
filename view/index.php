<?php foreach ($livros as $livro): ?>
    <div class="bg-stone-900 p-4 rounded-lg border-stone-800 border hover:border-lime-500/50 transition-all shadow-xl">
        <div class="flex gap-4">
            <div class="w-1/3 h-32 bg-stone-800 rounded overflow-hidden shadow-md flex-shrink-0">
                <?php if (isset($livro['capa']) && $livro['capa']): ?>
                    <img 
                        src="<?= $livro['capa'] ?>" 
                        alt="<?= $livro['titulo'] ?>" 
                        class="w-full h-full object-cover"
                    >
                <?php else: ?>
                    <div class="flex items-center justify-center h-full text-[10px] uppercase text-stone-500 text-center p-2">
                        <?= $livro['titulo'] ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="w-2/3">
                <a href="/livro?id=<?= $livro['id'] ?>" class="font-bold text-lg leading-tight hover:text-lime-500 block">
                    <?= $livro['titulo'] ?>
                </a>
                <div class="text-xs text-stone-500 mt-1"><?= $livro['autor'] ?> • <?= $livro['ano'] ?></div>
            </div>
        </div>
        
        <p class="text-sm mt-4 text-stone-400 line-clamp-2">
            <?= $livro['descricao'] ?>
        </p>
    </div>
<?php endforeach; ?>