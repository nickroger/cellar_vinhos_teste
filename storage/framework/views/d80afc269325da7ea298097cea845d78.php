<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Category <?php echo e($category->id); ?></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('categories.index')); ?>">Categories</a></li>
                    <li class="breadcrumb-item active">View</li>
                </ol>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <p>
    <div class="card card-primary">
        <div class="card-body" style="display: block;">
            <div class="form-group">
                <label for="name">Name</label>
                <?php echo e($category->name); ?>

            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-12">
            <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-secondary">Back categories</a>
            <form action="<?php echo e(route('categories.delete', $category->id)); ?> " method="POST" >
                <?php echo csrf_field(); ?>
                <?php echo method_field('delete'); ?>
                <input type="submit" value="Delete Category" class="btn btn-danger float-right">
            </form>
            
        </div>
    </div>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/categories/show.blade.php ENDPATH**/ ?>