<?php if ($ahp && $ahp['cr'] > 0.1): ?><div class="alert error">CR = <?= num($ahp['cr']) ?> (di atas 0,10). Perbaiki perbandingan di menu AHP sebelum memakai hasil ranking.</div><?php endif ?>
<?php if ($missing): ?><div class="alert error"><?= $missing ?> pasangan kriteria belum dibandingkan (sementara dianggap sama penting). Isi di menu AHP.</div><?php endif ?>
<?php if ($incomplete): ?><div class="alert error"><?= count($incomplete) ?> alternatif belum lengkap nilainya dan tidak ikut dihitung: <?= e(implode(', ', array_column($incomplete, 'code'))) ?>.</div><?php endif ?>
