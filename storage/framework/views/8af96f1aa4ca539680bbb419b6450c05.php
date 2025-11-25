<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Categorias'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      /* Fonte geral */
      body, html {
        font-family: 'Constantia', serif;
        background-color: #D3C5E5; /* novo background */
      }

      /* Botões: fundo principal e contraste */
      .btn, .btn-primary, .btn-secondary {
        background-color: #735DA5 !important;
        border-color: #735DA5 !important;
        color: #ffffff !important;
      }

      .btn:hover, .btn-primary:hover, .btn-secondary:hover {
        background-color: #5a4583 !important;
        border-color: #5a4583 !important;
        color: #ffffff !important;
      }

      /* Borda fina para botões de ação específicos */
      .btn-edit, .btn-delete {
        border: 1px solid rgba(0,0,0,0.12);
      }

      /* Links dentro de actions (manter acessível) */
      a.btn.btn-link {
        color: #735DA5;
      }

      /* Pequenos ajustes de container para contraste */
      .container {
        background: transparent;
      }
    </style>
  </head>
  <body class="py-4">
    <div class="container">
      <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
      <?php endif; ?>
      <?php echo $__env->yieldContent('content'); ?>
    </div>
  </body>
</html>
<?php /**PATH /var/www/html/resources/views/layouts/app.blade.php ENDPATH**/ ?>