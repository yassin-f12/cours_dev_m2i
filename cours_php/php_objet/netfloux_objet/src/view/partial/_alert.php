<?php

if ($this->msgError) { ?>

  <div class="alert alert-danger netfloux-alert netfloux-alert-error" role="alert">
    <?= $this->msgError ?>
  </div>

<?php }

if ($this->msgSuccess) { ?>

  <div class="alert alert-success netfloux-alert netfloux-alert-success" role="alert">
    <?= $this->msgSuccess ?>
  </div>

<?php } ?>