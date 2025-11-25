

<?php $__env->startSection('title','Lista de Categorias'); ?>

<?php $__env->startSection('content'); ?>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Categorias</h1>
    <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary">Nova Categoria</a>
  </div>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Nome</th>
        <th>Descrição</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($category->id); ?></td>
          <td><?php echo e($category->nome); ?></td>
          <td><?php echo e(Str::limit($category->descricao, 80)); ?></td>
          <td class="text-end">
            <a href="<?php echo e(route('categories.edit', $category)); ?>" class="btn btn-sm btn-secondary btn-edit">Editar</a>
            <form action="<?php echo e(route('categories.destroy', $category)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Excluir?');">
              <?php echo csrf_field(); ?>
              <?php echo method_field('DELETE'); ?>
              <button class="btn btn-sm btn-danger btn-delete">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="4">Nenhuma categoria encontrada.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <?php echo e($categories->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/categories/index.blade.php ENDPATH**/ ?>