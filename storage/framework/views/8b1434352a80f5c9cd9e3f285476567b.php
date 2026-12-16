

<?php $__env->startPush('styles'); ?>
<style>
    .guru-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .guru-header h1 {
        margin: 0 0 4px 0;
        font-size: 22px;
    }

    .guru-header p {
        margin: 0;
        font-size: 13px;
        color: #444444;
    }

    .guru-grid {
        max-width: 640px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 20px;
    }

    .guru-card {
        background-color: #F6F5BD;
        padding: 14px 16px;
        border-radius: 2px;
        text-align: center;
        font-size: 13px;
        font-weight: 500;
        color: #000000;
    }

    @media (max-width: 600px) {
        .guru-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $daftarGuru = (isset($gurus) && $gurus->isNotEmpty())
            ? $gurus->pluck('nama')->all()
            : [
                'Imas Masruroh, S.T.',
                'Deni Maulana, S.T',
                'Bintang Anugrahing Widhi, S.T',
                'Adi Lasan, S.T.',
                'Andi Moh Permado,S.Kom.',
                'Suminar,S.Kom.,M.Kom',
            ];
    ?>

    <div class="guru-header">
        <h1>Data Guru</h1>
        <p>Daftar Guru Pengajar Dijurusan PPLG</p>
    </div>

    <div class="guru-grid">
        <?php $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaGuru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="guru-card">
                <?php echo e($namaGuru); ?>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-devani1-laravel13\resources\views/data-guru.blade.php ENDPATH**/ ?>