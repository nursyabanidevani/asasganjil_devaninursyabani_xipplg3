<?php $__env->startPush('styles'); ?>
<style>
    .dash-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .dash-header h1 {
        margin: 0 0 4px 0;
        font-size: 22px;
    }

    .dash-header p {
        margin: 0;
        font-size: 13px;
        color: #444444;
    }

    .dash-section {
        max-width: 720px;
        margin: 0 auto 20px auto;
    }

    .dash-section h2 {
        font-size: 15px;
        margin: 0 0 8px 0;
    }

    .tentang-box {
        display: flex;
        gap: 16px;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .tentang-text {
        flex: 1;
        min-width: 240px;
        font-size: 13px;
        line-height: 1.6;
        color: #222222;
    }

    .fasilitas-list {
        margin: 0;
        padding-left: 18px;
        font-size: 13px;
        line-height: 1.7;
        color: #222222;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="dash-header">
        <h1>Dashboard</h1>
        <p>Selamat Datang Dijurusan PPLGI</p>
    </div>

    <div class="dash-section">
        <h2>Tentang jurusan PPLG</h2>
        <div class="tentang-box">
            <div class="tentang-text">
                PPLG (Pengembangan Perangkat Lunak dan Gim) adalah jurusan yang fokus pada pengembangan perangkat lunak, desain gim, dan teknologi digital untuk masa depan.
            </div>
        </div>
    </div>

    <div class="dash-section">
        <h2>Fasilitas Jurusan</h2>
        <ol class="fasilitas-list">
            <li>Laboratorium Komputer.</li>
            <li>Komputer atau PC.</li>
            <li>Jaringan Internet.</li>
            <li>Proyektor.</li>
            <li>Software Pemrograman.</li>
            <li>Meja dan Kursi Praktik.</li>
        </ol>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-devani1-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>