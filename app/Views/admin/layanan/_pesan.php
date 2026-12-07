<?php foreach (['error'=>'danger','success'=>'success'] as $key=>$color): if ($msg=session()->getFlashdata($key)): ?>
<div class="alert alert-<?= $color ?>" role="alert"><?= esc($msg) ?></div>
<?php endif; endforeach; ?>
