<?php echo csrf_field(); ?>
<?php
$status="";
$created_by="";
$category_id="";
if($ticket<>"vazio"){
    if($ticket->title){ $ticket->title;}
    if($ticket->description){ $ticket->description;}
    if($ticket->status){$status=$ticket->status;}
    if(empty(old('created_by'))){
        $created_by=$ticket->created_by;
    }else{
        $created_by=old('created_by');
    }
    if(empty(old('category_id'))){
        $category_id=$ticket->category_id;
    }else{
        $category_id=old('category_id');
    }
}
?>
<div class="card card-primary">
    <div class="card-body" style="display: block;">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" value="<?php echo e($ticket->title ?? old('title')); ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3"><?php echo e($ticket->description ?? old('description')); ?></textarea>
        </div>
        <div>
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="form-control custom-select">
                <option  selected="" disabled="">Select one</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category["id"]); ?>" <?php echo e($category_id== $category["id"] ? 'selected' : ''); ?>><?php echo e($category["name"]); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            
        </div>
        <?php 
            if($ticket<>"vazio"){
        ?>
        <div class="form-group">
            <label for="status">Statusss</label>
            <select id="status" name="status" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                <option value="o" <?php if($status == 'o' ?? old('status') == 'o'): ?> selected <?php endif; ?>>Open</option>
                <option value="i" <?php if($status == 'i' ?? old('status') == 'i'): ?> selected <?php endif; ?>>In Progress</option>
                <option value="r" <?php if($status == 'r' ?? old('status') == 'r'): ?> selected <?php endif; ?>>Resolved</option>
            </select>
        </div>
        <div>
            <label for="created_by">User</label>
            <select id="created_by" name="created_by" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user["id"]); ?>" <?php echo e($created_by == $user["id"] ? 'selected' : ''); ?>><?php echo e($user["name"]); ?></option>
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
</div><?php /**PATH /var/www/resources/views/tickets/partials/form.blade.php ENDPATH**/ ?>