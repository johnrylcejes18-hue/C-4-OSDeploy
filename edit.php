<?php
require_once 'config.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){header("Location: index.php");exit;}
$s=$pdo->prepare("SELECT * FROM deploy_logs WHERE id=:id");$s->execute([':id'=>$id]);$r=$s->fetch();
if(!$r){die("no deploy log here");}
$err=[];$code=$r['log_code'];$unit=$r['target_unit'];$os=$r['os_or_image'];$method=$r['install_method'];$st=$r['status'];$note=$r['operator_note']??'';
$sts=['Queued','Flashing','Post-Check','Done'];
if($_SERVER['REQUEST_METHOD']==='POST'){
$code=trim($_POST['log_code']??'');$unit=trim($_POST['target_unit']??'');$os=trim($_POST['os_or_image']??'');
$method=trim($_POST['install_method']??'');$st=$_POST['status']??'Queued';$note=trim($_POST['operator_note']??'');
if($code==='')$err[]="need job code";
if($unit==='')$err[]="target unit missing";
if($os==='')$err[]="put os or iso name";
if($method==='')$err[]="how u flashing it?";
if(!in_array($st,$sts,true))$err[]="bad status";
if(!$err){
try{
$u=$pdo->prepare("UPDATE deploy_logs SET log_code=:c,target_unit=:u,os_or_image=:o,install_method=:m,status=:s,operator_note=:n WHERE id=:id");
$u->execute([':c'=>$code,':u'=>$unit,':o'=>$os,':m'=>$method,':s'=>$st,':n'=>$note,':id'=>$id]);
header("Location: index.php");exit;
}catch(PDOException $e){$err[]=$e->getCode()==='23000'?"dup job code":"update broke: ".$e->getMessage();}
}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Edit Deploy Job</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.box{max-width:620px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
h2{margin:0 0 14px;font-size:16px;border-bottom:1px solid #2e3640;padding-bottom:8px}
.f{margin-bottom:11px}label{display:block;margin-bottom:4px;color:#9da7b3;font-size:12px}
input,select,textarea{width:100%;background:#0d1117;color:#e6edf3;border:1px solid #30363d;padding:7px 9px;font-family:inherit;font-size:12px}
.btn{display:inline-block;padding:7px 12px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;cursor:pointer;font-family:inherit;font-size:12px}
.btn-ok{background:#1f4e2b;border-color:#2ea043;color:#aff5b4}
.bad{background:#4a1c20;border:1px solid #da3633;color:#ffa198;padding:9px;margin-bottom:12px}
</style>
</head>
<body>
<div class="box">
<h2>[EDIT DEPLOY JOB]</h2>
<?php if($err):?><div class="bad"><?php foreach($err as $x):?><div>- <?=e($x)?></div><?php endforeach;?></div><?php endif;?>
<form method="POST">
<div class="f"><label>job code</label><input name="log_code" value="<?=e($code)?>" required></div>
<div class="f"><label>target unit</label><input name="target_unit" value="<?=e($unit)?>" required></div>
<div class="f"><label>os / image build</label><input name="os_or_image" value="<?=e($os)?>" required></div>
<div class="f"><label>install method</label><input name="install_method" value="<?=e($method)?>" required></div>
<div class="f"><label>status</label><select name="status"><?php foreach($sts as $x):?><option<?=$st===$x?' selected':''?>><?=e($x)?></option><?php endforeach;?></select></div>
<div class="f"><label>operator notes</label><textarea name="operator_note" rows="3"><?=e($note)?></textarea></div>
<button class="btn btn-ok" type="submit">update job</button>
<a class="btn" href="index.php">cancel</a>
</form>
</div>
</body>
</html>