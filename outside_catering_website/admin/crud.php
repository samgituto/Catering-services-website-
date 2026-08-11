<?php
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();
$configs = require 'crud_config.php';
$entity = $_GET['entity'] ?? '';
if (!isset($configs[$entity])) { http_response_code(404); exit('Unknown CRUD entity.'); }
$config=$configs[$entity]; $table=$config['table']; $action=$_GET['action'] ?? 'list'; $id=(int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf(); $postAction=$_POST['crud_action'] ?? '';
    if ($postAction==='delete') {
        $deleteId=(int)($_POST['id'] ?? 0);
        try { $stmt=$pdo->prepare("DELETE FROM `{$table}` WHERE id=?");$stmt->execute([$deleteId]);audit($pdo,'delete',$table,$deleteId);flash('success','Record deleted.'); }
        catch(Throwable $e){flash('error','This record could not be deleted because it is linked to other records.');}
        redirect('admin/crud.php?entity='.urlencode($entity));
    }
    if ($postAction==='save') {
        $saveId=(int)($_POST['id'] ?? 0); $values=[]; $errors=[];
        foreach($config['fields'] as $name=>$field){
            $type=$field['type'];
            if($type==='checkbox') $value=isset($_POST[$name])?1:0;
            else $value=trim((string)($_POST[$name] ?? ''));
            if($value==='' && isset($field['auto_slug_from'])) $value=slugify((string)($_POST[$field['auto_slug_from']] ?? ''));
            if(($field['required'] ?? false) && $value==='') $errors[]=$field['label'].' is required.';
            if($value==='' && in_array($type,['number','datetime-local'],true)) $value=null;
            if($type==='datetime-local' && $value) $value=str_replace('T',' ',$value).(strlen($value)===16?':00':'');
            $values[$name]=$value;
        }
        if($errors){flash('error',implode(' ',$errors));$target='admin/crud.php?entity='.urlencode($entity).'&action='.($saveId?'edit&id='.$saveId:'create');redirect($target);}
        try {
            if($saveId){$set=implode(', ',array_map(fn($key)=>"`{$key}` = ?",array_keys($values)));$stmt=$pdo->prepare("UPDATE `{$table}` SET {$set} WHERE id=?");$stmt->execute([...array_values($values),$saveId]);audit($pdo,'update',$table,$saveId);}
            else {$cols=implode(', ',array_map(fn($key)=>"`{$key}`",array_keys($values)));$marks=implode(',',array_fill(0,count($values),'?'));$stmt=$pdo->prepare("INSERT INTO `{$table}` ({$cols}) VALUES ({$marks})");$stmt->execute(array_values($values));$saveId=(int)$pdo->lastInsertId();audit($pdo,'create',$table,$saveId);}
            flash('success','Record saved.');redirect('admin/crud.php?entity='.urlencode($entity));
        } catch(Throwable $e){flash('error','Unable to save record: '.$e->getMessage());redirect('admin/crud.php?entity='.urlencode($entity).'&action='.($saveId?'edit&id='.$saveId:'create'));}
    }
}

$record=[];
if(in_array($action,['edit','create'],true)){
    if($action==='edit'){ $stmt=$pdo->prepare("SELECT * FROM `{$table}` WHERE id=?");$stmt->execute([$id]);$record=$stmt->fetch()?:[];if(!$record){http_response_code(404);exit('Record not found.');}}
    else foreach($config['fields'] as $name=>$field)$record[$name]=$field['default'] ?? '';
}
$adminPageTitle=$config['title']; require '_header.php';
if(in_array($action,['edit','create'],true)):
?>
<div class="admin-page-heading"><div><h1><?= $action==='create'?'Add':'Edit' ?> <?= e(rtrim($config['title'],'s')) ?></h1><p>Complete the fields and save the record.</p></div><a class="btn btn-sm" href="crud.php?entity=<?= e($entity) ?>">Back</a></div>
<form class="form-card admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="crud_action" value="save"><input type="hidden" name="id" value="<?= (int)($record['id'] ?? 0) ?>">
<?php foreach($config['fields'] as $name=>$field): $value=$record[$name] ?? ''; $type=$field['type']; ?>
<?php if($type==='checkbox'): ?><label class="check-field"><input type="checkbox" name="<?= e($name) ?>" value="1" <?= $value?'checked':'' ?>> <?= e($field['label']) ?></label>
<?php elseif($type==='textarea'): ?><label><?= e($field['label']) ?><textarea name="<?= e($name) ?>" rows="<?= (int)($field['rows'] ?? 6) ?>" <?= ($field['required']??false)?'required':'' ?>><?= e($value) ?></textarea></label>
<?php elseif($type==='select'): ?><label><?= e($field['label']) ?><select name="<?= e($name) ?>" <?= ($field['required']??false)?'required':'' ?>><?php foreach($field['options'] as $optionValue=>$optionText): ?><option value="<?= e($optionValue) ?>" <?= (string)$value===(string)$optionValue?'selected':'' ?>><?= e($optionText) ?></option><?php endforeach; ?></select></label>
<?php elseif($type==='relation'): $options=$pdo->query("SELECT `{$field['value']}`, `{$field['text']}` FROM `{$field['table']}` ORDER BY `{$field['text']}`")->fetchAll(); ?><label><?= e($field['label']) ?><select name="<?= e($name) ?>" required><option value="">Select</option><?php foreach($options as $option): ?><option value="<?= e($option[$field['value']]) ?>" <?= (string)$value===(string)$option[$field['value']]?'selected':'' ?>><?= e($option[$field['text']]) ?></option><?php endforeach; ?></select></label>
<?php else: ?><label><?= e($field['label']) ?><input type="<?= e($type) ?>" name="<?= e($name) ?>" value="<?= e($type==='datetime-local' && $value ? date('Y-m-d\TH:i',strtotime((string)$value)) : $value) ?>" <?= ($field['required']??false)?'required':'' ?> <?= isset($field['step'])?'step="'.e($field['step']).'"':'' ?> <?= isset($field['min'])?'min="'.e($field['min']).'"':'' ?> <?= isset($field['max'])?'max="'.e($field['max']).'"':'' ?>></label><?php endif; ?>
<?php endforeach; ?><button class="btn" type="submit">Save Record</button></form>
<?php else: $records=$pdo->query("SELECT * FROM `{$table}` ORDER BY id DESC")->fetchAll(); ?>
<div class="admin-page-heading"><div><h1><?= e($config['title']) ?></h1><p>Create, update and remove records.</p></div><a class="btn" href="crud.php?entity=<?= e($entity) ?>&action=create">Add New</a></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>ID</th><?php foreach($config['list'] as $column): ?><th><?= e(ucwords(str_replace('_',' ',$column))) ?></th><?php endforeach; ?><th>Actions</th></tr></thead><tbody><?php if(!$records): ?><tr><td colspan="<?= count($config['list'])+2 ?>">No records found.</td></tr><?php endif; ?><?php foreach($records as $row): ?><tr><td><?= (int)$row['id'] ?></td><?php foreach($config['list'] as $column): ?><td><?= e(mb_strimwidth((string)($row[$column] ?? ''),0,80,'…')) ?></td><?php endforeach; ?><td><div class="row-actions"><a href="crud.php?entity=<?= e($entity) ?>&action=edit&id=<?= (int)$row['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="crud_action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="link-button danger" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php endif; require '_footer.php'; ?>
