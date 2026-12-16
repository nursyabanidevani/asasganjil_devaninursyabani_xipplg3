

<?php $__env->startPush('styles'); ?>
<style>
    .about-container {
        max-width: 650px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .about-card {
        background-color: #F6F5BD;
        width: 100%;
        padding: 55px 80px;
        margin-bottom: 20px;
    }

    .about-card h2 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .about-card p {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 8px;
    }

    .btn-back {
        background-color: #97B082;
        color: #000000;
        text-decoration: none;
        padding: 8px 45px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
        transition: opacity 0.2s;
    }

    .btn-back:hover {
        opacity: 0.85;
    }

    @media (max-width: 600px) {
        .about-card { padding: 30px 25px; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-title">
        <h1>About</h1>
        <p>Tentang Saya</p>
    </div>

    <div class="about-container">
        <div class="about-card">
            <h2>Devani Nursyabani</h2>
            <p>Kelas : XI PPLG 3</p>
            <p>Jurusan : Pengambangan Perangkat<br>Lunak dan Gim (PPLG)</p>
            <p>Kontak Saya :<br>nursyabanidevani@gmail.com</p>
        </div>

        <a href="<?php echo e(route('dashboard')); ?>" class="btn-back">Dashboard</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-devani1-laravel13\resources\views/about.blade.php ENDPATH**/ ?>