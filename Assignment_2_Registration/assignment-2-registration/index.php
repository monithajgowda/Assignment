<?php
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$fields=['full_name'=>'','usn'=>'','email'=>'','phone'=>'','dob'=>'','course'=>'','gender'=>'','address'=>''];
$errors=[]; $success=false;
$courses=['Computer Science','Information Science','Electronics','Other']; $genders=['Male','Female','Other'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 foreach($fields as $k=>$v){$fields[$k]=isset($_POST[$k])&&is_string($_POST[$k])?trim($_POST[$k]):'';}
 if($fields['full_name']===''||strlen($fields['full_name'])>100)$errors[]='Enter a name (maximum 100 characters).';
 if($fields['usn']===''||strlen($fields['usn'])>30)$errors[]='Enter a valid USN.';
 if(!filter_var($fields['email'],FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email.';
 if(!preg_match('/^[0-9]{10}$/',$fields['phone']))$errors[]='Enter a valid 10-digit phone number.';
 $d=DateTime::createFromFormat('!Y-m-d',$fields['dob']); if(!$d||$d->format('Y-m-d')!==$fields['dob'])$errors[]='Select a valid date of birth.';
 if(!in_array($fields['course'],$courses,true))$errors[]='Select a course.';
 if(!in_array($fields['gender'],$genders,true))$errors[]='Select a gender.';
 if($fields['address']===''||strlen($fields['address'])>1000)$errors[]='Enter an address (maximum 1000 characters).';
 $success=!$errors;
}
$labels=['full_name'=>'Full Name','usn'=>'USN','email'=>'Email','phone'=>'Phone','dob'=>'Date of Birth','course'=>'Course','gender'=>'Gender','address'=>'Address'];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Student Registration</title><link rel="stylesheet" href="css/style.css"></head><body><main class="container"><h1>Student Registration Form</h1>
<?php if($success): ?><section class="panel"><h2>Registration Successful</h2><p>Thank you, <?=e($fields['full_name'])?>. Your details are shown below.</p><table><?php foreach($labels as $k=>$label):?><tr><th><?=e($label)?></th><td><?= $k==='address'?nl2br(e($fields[$k])):e($fields[$k]) ?></td></tr><?php endforeach;?></table><a href="index.php">Back to Registration Form</a></section>
<?php else: ?><?php if($errors):?><section class="panel error"><b>Please correct these errors:</b><ul><?php foreach($errors as $err):?><li><?=e($err)?></li><?php endforeach;?></ul></section><?php endif;?>
<form class="panel" id="registration-form" method="post"><div class="grid">
<label>Full Name<input name="full_name" maxlength="100" value="<?=e($fields['full_name'])?>" required></label><label>USN<input name="usn" maxlength="30" value="<?=e($fields['usn'])?>" required></label>
<label>Email<input type="email" name="email" value="<?=e($fields['email'])?>" required></label><label>Phone<input id="phone" name="phone" maxlength="10" inputmode="numeric" value="<?=e($fields['phone'])?>" required></label>
<label>Date of Birth<input type="date" name="dob" value="<?=e($fields['dob'])?>" required></label><label>Course<select name="course" required><option value="">Select course</option><?php foreach($courses as $c):?><option <?= $fields['course']===$c?'selected':''?>><?=e($c)?></option><?php endforeach;?></select></label>
<fieldset><legend>Gender</legend><?php foreach($genders as $g):?><label class="choice"><input type="radio" name="gender" value="<?=e($g)?>" <?= $fields['gender']===$g?'checked':''?> required><?=e($g)?></label><?php endforeach;?></fieldset>
<label class="wide">Address<textarea name="address" rows="3" maxlength="1000" required><?=e($fields['address'])?></textarea></label></div><button>Submit Registration</button> <button type="reset" class="secondary">Clear Form</button></form><?php endif;?></main><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="js/registration.js"></script></body></html>