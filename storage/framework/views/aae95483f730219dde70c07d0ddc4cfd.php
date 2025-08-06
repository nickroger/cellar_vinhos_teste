<?php echo csrf_field(); ?>
<div class="card card-primary">
    <div class="card-body" style="display: block;">
        <div class="form-group">
            <label for="destiny">Destiny</label>
            <input type="text" id="destiny" name="destiny" class="form-control" value="<?php echo e($order->destiny ?? old('destiny')); ?>">
        </div>
        <div class="form-group">
            <label for="going_date">Going Date</label>
            <?php
            $status="";
            $id_user="";
            if(!empty($order)){
                if($order->going_date){ $datagoing=date('Y-m-d', strtotime($order->going_date));}
                if($order->back_date){ $databack=date('Y-m-d', strtotime($order->back_date));}
                if($order->status){$status=$order->status;}
                if($order->id_user){$id_user=$order->id_user;}
            }
            ?>
            <input type="date" name="going_date" id="going_date" class="form-control datemask" data-inputmask-alias="datetime" data-inputmask-inputformat="mm/dd/yyyy" data-mask="" inputmode="numeric" value="<?php echo e($datagoing ??  old('going_date')); ?>">
        </div>
        <div class="form-group">
            <label for="back_date">Deadline Date</label>
            <input type="date" name="back_date" id="back_date" class="form-control datemask" data-inputmask-alias="datetime" data-inputmask-inputformat="mm/dd/yyyy" data-mask="" inputmode="numeric" value="<?php echo e($databack ??  old('back_date')); ?>">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                <option value="r" <?php if($status == 'r' ?? old('status') == 'r'): ?> selected <?php endif; ?>>Requested</option>
                <option value="a" <?php if($status == 'a' ?? old('status') == 'a'): ?> selected <?php endif; ?>>Aproved</option>
                <option value="c" <?php if($status == 'c' ?? old('status') == 'c'): ?> selected <?php endif; ?>>Canceled</option>
            </select>
        </div>
        <div>
            <label for="id_user">User</label>
            <select id="id_user" name="id_user" class="form-control custom-select">
                <option selected="" disabled="">Select one</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user["id"]); ?>" <?php if($id_user == '<?php echo e($user["id"]); ?>' ?? old('id_user') == '<?php echo e($user["id"]); ?>'): ?> selected <?php endif; ?>><?php echo e($user["name"]); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

</div><?php /**PATH /var/www/resources/views/orders/partials/form.blade.php ENDPATH**/ ?>