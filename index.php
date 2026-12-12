<?php include 'includes/header.php'; ?>
<section id="form-area" class="card">
  <h1>Registration form</h1>
  <p class="muted caption">Fields marked <span style="color:var(--error)">*</span> are required.</p>
  <form id="reg-form" action="process.php" method="post" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
    <div class="row">
      <div class="f">
        <label for="full_name">Full name <span style="color:var(--error);font-weight:400">*</span></label>
        <input id="full_name" name="full_name" autocomplete="name" placeholder="Ada Lovelace">
        <span class="err"></span>
      </div>
      <div class="f">
        <label for="email">Email <span style="color:var(--error);font-weight:400">*</span></label>
        <input id="email" name="email" type="email" autocomplete="email" placeholder="ada@example.com">
        <span class="err"></span>
      </div>
    </div>
    <div class="row">
      <div class="f">
        <label for="phone">Phone <span style="color:var(--error);font-weight:400">*</span></label>
        <input id="phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel" placeholder="0123456789">
        <span class="err"></span>
      </div>
      <div class="f">
        <label for="dob">Date of birth <span style="color:var(--error);font-weight:400">*</span></label>
        <input id="dob" name="dob" type="date" max="<?= e(date('Y-m-d')) ?>">
        <span class="err"></span>
      </div>
    </div>
    <div class="f">
      <span class="lbl">Gender <span style="color:var(--error);font-weight:400">*</span></span>
      <label class="inline"><input type="radio" name="gender" value="Male"> Male</label>
      <label class="inline"><input type="radio" name="gender" value="Female"> Female</label>
      <label class="inline"><input type="radio" name="gender" value="Other"> Other</label>
      <label class="inline"><input type="radio" name="gender" value="Prefer not to say"> Prefer not to say</label>
      <span class="err"></span>
    </div>
    <div class="f">
      <label for="course">Course applying for <span style="color:var(--error);font-weight:400">*</span></label>
      <select id="course" name="course">
        <option value="">Select a course</option>
        <?php foreach (COURSES as $c): ?><option><?= e($c) ?></option><?php endforeach; ?>
      </select>
      <span class="err"></span>
    </div>
    <div class="f">
      <span class="lbl">Skills</span>
      <?php foreach (SKILLS as $s): ?><label class="inline"><input type="checkbox" name="skills[]" value="<?= e($s) ?>"> <?= e($s) ?></label><?php endforeach; ?>
      <span class="err"></span>
    </div>
    <div class="f">
      <label for="address">Address <span style="color:var(--error);font-weight:400">*</span></label>
      <textarea id="address" name="address" rows="3" placeholder="123 Long Street, Test City"></textarea>
      <span class="err"></span>
    </div>
    <div class="f">
      <label class="inline"><input type="checkbox" name="declaration" value="1"> I declare that the information above is correct. <span style="color:var(--error);font-weight:400">*</span></label>
      <span class="err"></span>
    </div>
    <div class="form-actions">
      <button class="btn primary" type="submit">Submit application</button>
      <button class="btn ghost" type="reset">Clear form</button>
    </div>
  </form>
</section>
<section id="result" aria-live="polite"></section>
<?php include 'includes/footer.php'; ?>
