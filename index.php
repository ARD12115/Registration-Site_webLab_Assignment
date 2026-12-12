<?php session_start(); if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(16)); include 'includes/header.php'; ?>
<section id="form-area" class="card">
<h1>Registration form</h1><p class="muted">Fields marked * are required.</p>
<form id="reg-form" action="process.php" method="post" novalidate>
 <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
 <div class="row"><div class="f"><label for="full_name">Full name *</label><input id="full_name" name="full_name" autocomplete="name"><span class="err"></span></div>
 <div class="f"><label for="email">Email *</label><input id="email" name="email" type="email" autocomplete="email"><span class="err"></span></div></div>
 <div class="row"><div class="f"><label for="phone">Phone (10 digits) *</label><input id="phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel"><span class="err"></span></div>
 <div class="f"><label for="dob">Date of birth *</label><input id="dob" name="dob" type="date" max="<?= date('Y-m-d') ?>"><span class="err"></span></div></div>
 <div class="f"><span class="lbl">Gender *</span>
  <?php foreach (GENDERS as $g): ?><label class="inline"><input type="radio" name="gender" value="<?= e($g) ?>"> <?= e($g) ?></label><?php endforeach; ?><span class="err"></span></div>
 <div class="f"><label for="course">Course applying for *</label><select id="course" name="course"><option value="">Select a course</option>
  <?php foreach (COURSES as $c): ?><option><?= e($c) ?></option><?php endforeach; ?></select><span class="err"></span></div>
 <div class="f"><span class="lbl">Skills</span>
  <?php foreach (SKILLS as $s): ?><label class="inline"><input type="checkbox" name="skills[]" value="<?= e($s) ?>"> <?= e($s) ?></label><?php endforeach; ?><span class="err"></span></div>
 <div class="f"><label for="address">Address *</label><textarea id="address" name="address" rows="3"></textarea><span class="err"></span></div>
 <div class="f"><label class="inline"><input type="checkbox" name="declaration" value="1"> I declare that the information above is correct. *</label><span class="err"></span></div>
 <div class="actions"><button class="btn" type="submit">Submit application</button><button class="btn ghost" type="reset">Clear form</button></div>
</form></section>
<section id="result" aria-live="polite"></section>
<?php include 'includes/footer.php'; ?>
