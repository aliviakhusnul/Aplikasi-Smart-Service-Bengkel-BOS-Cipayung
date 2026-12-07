        </section>
    </main>
</div>
<div class="footerbar">
    <span>BOS Cipayung / Smart Service &bull; Transaksi sumber hanya dibaca</span>
    <span>Smart Service Kelompok 6</span>
</div>
<?php if (!empty($areaCetak)): ?>
    <div class="area-cetak"><?= $areaCetak ?></div>
<?php endif; ?>
<?php foreach (($skrip ?? []) as $src): ?>
    <script src="<?= e($src) ?>"></script>
<?php endforeach; ?>
</body>
</html>
