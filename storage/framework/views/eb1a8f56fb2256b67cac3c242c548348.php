

<?php $__env->startPush('styles'); ?>
<style>
    .form-card {
        max-width: 480px;
        margin: 0 auto;
        background-color: #F6F5BD;
        padding: 28px;
        border-radius: 6px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #97B082;
        border-radius: 4px;
        background: #ffffff;
    }

    .btn-save {
        background-color: #788B68;
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-cancel {
        margin-left: 10px;
        color: #000000;
        text-decoration: none;
        font-size: 13px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-title">
        <h1>Edit Guru</h1>
        <p>Perbarui data guru</p>
    </div>

    <div class="form-card">
        <form method="POST" action="<?php echo e(route('guru.update', $guru)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="form-group">
                <label for="nama_guru">Nama Guru</label>
                <input id="nama_guru" type="text" name="nama_guru" value="<?php echo e(old('nama_guru', $guru->nama_guru)); ?>" required>
                <?php $__errorArgs = ['nama_guru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div style="color: #c0392b; font-size: 12px; margin-top: 4px;"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="btn-save">Update</button>
            <a href="<?php echo e(route('guru.index')); ?>" class="btn-cancel">Batal</a>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-devani1-laravel13\resources\views/admin/guru/edit.blade.php ENDPATH**/ ?>