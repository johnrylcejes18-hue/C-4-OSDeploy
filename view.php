<?php
require_once 'config.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){header("Location: index.php");exit;}
$s=$pdo->prepare("SELECT * FROM deploy_logs WHERE id=:id");$s->execute([':id'=>$id]);$r=$s->fetch();
if(!$r){die("job not found");}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?=e($r['log_code'])?> // Deploy</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.box{max-width:640px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
h2{margin:0 0 12px;font-size:16px;border-bottom:1px solid #2e3640;padding-bottom:8px}
.ln{padding:7px 0;border-bottom:1px solid #262c36}.k{color:#8b949e;display:inline-block;width:140px}
.btn{display:inline-block;padding:7px 12px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;margin-top:12px;margin-right:6px;font-size:12px}
</style>
</head>
<body>
<div class="box">
<h2><?=e($r['log_code'])?> — <?=e($r['target_unit'])?></h2>
<div class="ln"><span class="k">os / build:</span><?=e($r['os_or_image'])?></div>
<div class="ln"><span class="k">method:</span><?=e($r['install_method'])?></div>
<div class="ln"><span class="k">status:</span><?=e($r['status'])?></div>
<div class="ln"><span class="k">notes:</span><br><?=nl2br(e($r['operator_note']?:'no notes'))?></div>
<div class="ln"><span class="k">logged:</span><?=e($r['created_at'])?></div>
<div class="ln"><span class="k">updated:</span><?=e($r['updated_at'])?></div>
<a class="btn" href="edit.php?id=<?=(int)$r['id']?>">edit</a>
<a class="btn" href="index.php">back to log</a>
</div>
</body>
</html>