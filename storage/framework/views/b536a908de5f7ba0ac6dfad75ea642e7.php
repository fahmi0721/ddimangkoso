<?php $__env->startSection("page-title", "IAI DDI MANGKOSO BARRU | VISITASI"); ?>
<?php $__env->startSection("page-header"); ?>
<a href="<?php echo e(route('beranda')); ?>">Home </a>  <span class='fa fa-angle-right'></span> Visitasi
<?php $__env->stopSection(); ?>
<?php $__env->startSection("konten"); ?>
<style>
 .card-header {
    background: #fff;
    border: 2px solid #000;
}

.card-header .btn-link {
    font-weight: 700;
    color: #000;
    text-decoration: none;
}

.card-header .btn-link:hover {
    text-decoration: none;
}

.card-body ol {
    padding-left: 20px;
}

.card-body li {
    margin-bottom: 6px;
}
.visitasi-card .card-header {
    border: 2px solid #000;
    background: #fff;
}

.visitasi-card .accordion-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 10px 14px;   /* ⬅️ ini yang bikin tinggi ideal */
    font-weight: 700;
    color: #000;
    text-decoration: none;
}

/* Icon */
.visitasi-card .accordion-icon {
    transition: transform .25s ease;
    font-size: 14px;
}

/* Saat OPEN → panah ke atas */
.visitasi-card .accordion-toggle:not(.collapsed) .accordion-icon {
    transform: rotate(270deg);
}

</style>
<div id="visitasi" class="content-wrap">
	
    <h1 class="mb-4">Dokumen Akreditasi</h1>
    <?php
    $kategoriLabel = [
        'apt'  => 'A. APT',
        'pai'  => 'B. PENDIDIKAN AGAMA ISLAM',
        'pba'  => 'C. PENDIDIKAN BAHASA ARAB',
        'hki'  => 'D. HUKUM KELUARGA ISLAM',
        'ekos' => 'E. EKONOMI SYARIAH',
    ];
    ?>
    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <h4 class="font-weight-bold mt-4 mb-3">
        <?php echo e($kategoriLabel[$kategori] ?? strtoupper($kategori)); ?>

    </h4>
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_kategori => $files): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php  
        $key = $kategori.$sub_kategori;
        $kriteriaKey = Str::slug($key, '_'); // kriteria_1
    ?>
    <div id="accordion-<?php echo e($kriteriaKey); ?>">
    
        <div class="card visitasi-card">
    
            <div class="card-header p-0">
                <a class="accordion-toggle collapsed"
                   data-toggle="collapse"
                   data-parent="#accordion-<?php echo e($kriteriaKey); ?>"
                   href="#collapse-<?php echo e($kriteriaKey); ?>">
    
                    <?php echo e($sub_kategori ?? strtoupper($sub_kategori)); ?>

    
                    <i class="fa fa-chevron-left accordion-icon"></i>
                </a>
            </div>
    
            <div id="collapse-<?php echo e($kriteriaKey); ?>" class="collapse">
                <div class="card-body">
    
                    <ol style='list-style-type: decimal !important;'>
                        <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(asset('storage/visitasi/'.$row->files)); ?>"
                                   target="_blank">
                                    <?php echo e($row->judul); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
    
                </div>
            </div>
    
        </div>
    
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


	
</div>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
    $(document).ready(function () {
    $('.accordion-title').on('click', function () {
        $(this).toggleClass('active');
        $(this).next('.accordion-content').slideToggle();
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("template.front.index", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lembaga_iaiddimangkoso\resources\views/front/visitasi.blade.php ENDPATH**/ ?>