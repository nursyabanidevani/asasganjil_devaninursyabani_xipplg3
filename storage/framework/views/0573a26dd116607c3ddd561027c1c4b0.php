

<?php $__env->startPush('styles'); ?>
<style>
    .admin-header {
        max-width: 760px;
        margin: 0 auto 20px auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-add {
        background-color: #788B68;
        color: #ffffff;
        text-decoration: none;
        padding: 9px 16px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
    }

    .alert-success {
        max-width: 760px;
        margin: 0 auto 18px auto;
        background-color: #e6f4ea;
        color: #137333;
        padding: 12px 16px;
        border-radius: 4px;
        font-size: 13px;
    }

    .guru-list-admin {
        max-width: 760px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .guru-row {
        background-color: #F6F5BD;
        padding: 16px 20px;
        border-radius: 4px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .guru-actions {
        display: flex;
        gap: 8px;
    }

    .btn-edit {
        background-color: #97B082;
        color: #000000;
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-delete {
        background-color: #c0392b;
        color: #ffffff;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-title">
        <h1>Kelola Data Guru</h1>
        <p>Tambah, ubah, atau hapus data guru PPLG</p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="admin-header">
        <strong>Daftar Guru (<?php echo e($gurus->count()); ?>)</strong>
        <a href="<?php echo e(route('guru.create')); ?>" class="btn-add">+ Tambah Guru</a>
    </div>

    <div class="guru-list-admin">
        <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="guru-row">
                <div>
                    <strong><?php echo e($guru->nama_guru); ?></strong>
                </div>
                <div class="guru-actions">
                    <a href="<?php echo e(route('guru.edit', $guru)); ?>" class="btn-edit">Edit</a>
                    <form method="POST" action="<?php echo e(route('guru.destroy', $guru)); ?>" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-delete">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="text-align: center; color: #666;">Belum ada data guru.</p>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-devani1-laravel13\resources\views/admin/guru/index.blade.php ENDPATH**/ ?>