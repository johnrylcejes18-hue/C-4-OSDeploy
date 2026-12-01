<?php
require_once 'config.php';
$q=trim($_GET['q']??'');$st=$_GET['status']??'';
$sql="SELECT * FROM deploy_logs WHERE 1=1";$p=[];
if($q!==''){$sql.=" AND (log_code LIKE :q OR target_unit LIKE :q OR os_or_image LIKE :q OR install_method LIKE :q)";$p[':q']="%$q%";}
$sts=['Queued','Flashing','Post-Check','Done'];
if(in_array($st,$sts,true)){$sql.=" AND status=:st";$p[':st']=$st;}
$sql.=" ORDER BY id DESC";
$s=$pdo->prepare($sql);$s->execute($p);$rows=$s->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>OS Image &amp; Deploy Log</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.wrap{max-width:1060px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
.top{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:1px solid #2e3640;padding-bottom:12px;margin-bottom:14px}
h1{margin:0;font-size:18px;letter-spacing:.5px;color:#f3f4f6}
.sub{color:#8b949e;font-size:12px;margin-top:3px}
.btn{display:inline-block;padding:7px 11px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;cursor:pointer;font-family:inherit;font-size:12px}
.btn:hover{background:#2d333b}
.btn-add{background:#1f4e2b;border-color:#2ea043;color:#aff5b4}
.btn-del{background:#4a1c20;border-color:#da3633;color:#ffa198;padding:4px 8px;font-size:11px}
.btn-sm{padding:4px 8px;font-size:11px}
.flt{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
input,select,textarea{background:#0d1117;color:#e6edf3;border:1px solid #30363d;padding:7px 9px;font-family:inherit;font-size:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:8px 9px;border:1px solid #262c36;text-align:left;vertical-align:top}
th{background:#12161b;color:#9da7b3;text-transform:uppercase;font-size:11px}
.tag{display:inline-block;padding:2px 6px;border:1px solid #3b434d;background:#21262d;font-size:11px;white-space:nowrap}
.tag-Queued{border-color:#8b949e;color:#c9d1d9}
.tag-Flashing{border-color:#d29922;color:#f2cc60}
.tag-Post-Check{border-color:#388bfd;color:#79c0ff}
.tag-Done{border-color:#2ea043;color:#7ee787}
</style>
</head>
<body>
<div class="wrap">
<div class="top">
<div>
<h1>[OS IMAGE &amp; DEPLOY LOG]</h1>
<div class="sub">dual-boot flashes, iso setups &amp; post-install checks</div>
</div>
<a class="btn btn-add" href="create.php">+ new job</a>
</div>
<form method="GET" class="flt">
<input type="text" name="q" placeholder="search code, unit, os, usb..." value="<?=e($q)?>">
<select name="status">
<option value="">all status</option>
<?php foreach($sts as $x):?><option value="<?=e($x)?>"<?=$st===$x?' selected':''?>><?=e($x)?></option><?php endforeach;?>
</select>
<button class="btn" type="submit">filter</button>
<a class="btn" href="index.php">reset</a>
</form>
<table>
<thead><tr><th>job</th><th>target unit</th><th>os / build</th><th>method</th><th>status</th><th>act</th></tr></thead>
<tbody>
<?php if(!$rows):?>
<tr><td colspan="6" style="text-align:center;padding:18px;color:#8b949e">no deploy jobs found</td></tr>
<?php else:foreach($rows as $r):?>
<tr>
<td><b><?=e($r['log_code'])?></b></td>
<td><?=e($r['target_unit'])?></td>
<td><?=e($r['os_or_image'])?></td>
<td><?=e($r['install_method'])?></td>
<td><span class="tag tag-<?=e($r['status'])?>"><?=e($r['status'])?></span></td>
<td>
<a class="btn btn-sm" href="view.php?id=<?=(int)$r['id']?>">view</a>
<a class="btn btn-sm" href="edit.php?id=<?=(int)$r['id']?>">edit</a>
<a class="btn btn-del" href="delete.php?id=<?=(int)$r['id']?>" onclick="return confirm('remove this job log?')">del</a>
</td>
</tr>
<?php endforeach;endif;?>
</tbody>
</table>
</div>
</body>
</html>