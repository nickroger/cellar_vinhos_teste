<?php echo csrf_field(); ?>
<?php
$created_by="";
if(!empty($category)){
    if($category->name){ $category->name;}
    if($category->created_by){$created_by=$category->created_by;}
}
?>
<div class="card card-primary">
    <div class="card-body" style="display: block;">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control" value="<?php echo e($category->name ?? old('name')); ?>">
        </div>
        <?php 
            if(!empty($category)){
        ?>
        <div>
            <label for="created_by">User</label>
            <select id="created_by" name="created_by" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user["id"]); ?>" <?php echo e(old('created_by', isset($category) ? $category->created_by : auth()->id()) == $user["id"] ? 'selected' : ''); ?>><?php echo e($user["name"]); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            
        </div>
        <?php 
            }else{
        ?>
            <input type="hidden" id="created_by" name="created_by" class="form-control" value="<?php echo e(Auth::id()); ?>">
        <?php
            }
        ?>
    </div>
</div><?php /**PATH /var/www/resources/views/categories/partials/form.blade.php ENDPATH**/ ?>