

<?php $__env->startSection('title'); ?>
    <h4>List of properties</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subtitle'); ?>
    <p><p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table properties</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-responsive-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Id</th>
                        <th>Owner</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Surface</th>
                        <th>Rooms</th>
                        <th>Salon</th>
                        <th>Bathroom</th>
                        <th>Kitchen</th>
                        <th>Price</th>
                        <th>City</th>
                        <th>Adress</th>
                        <th>Available</th>
                        <th>Adding date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <th></th>
                        <td><?php echo e($property->id_property); ?></td>
                        <td><?php echo e($property->id_owner); ?></td>
                        <td><?php echo e($property->titl_property); ?></td>
                        <td><?php echo e($property->type_property); ?></td>
                        <td><?php echo e($property->surface); ?></td>
                        <td><?php echo e($property->number_rooms); ?></td>
                        <td><?php echo e($property->number_salon); ?></td>
                        <td><?php echo e($property->number_bathroom); ?></td>
                        <td><?php echo e($property->number_kitchen); ?></td>
                        <td><?php echo e($property->price_demande); ?></td>
                        <td><?php echo e($property->city); ?></td>
                        <td><?php echo e($property->adresse); ?></td>
                        <td><?php echo e($property->available); ?></td>
                        <td><?php echo e($property->addind_date); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
                        
        <!--**********************************
            Content body end
        ***********************************-->

        
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Laravel\SoManager\resources\views/properties/read_property.blade.php ENDPATH**/ ?>