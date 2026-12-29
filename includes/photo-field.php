<?php
// Photo chooser used by the Add and Edit forms for employees and admins.
// Set $currentPhoto (file name or '') and $photoFieldError before including.
?>
<div class="field photo-field" style="grid-column:1/-1;">
  <span class="photo-title"><?php echo e($photoTitle ?? 'Employee Photo'); ?></span>
  <div class="photo-box">
    <img id="photo-preview" alt="Photo preview" src="<?php echo $currentPhoto ? 'uploads/' . e($currentPhoto) : 'assets/person.svg'; ?>" />
    <div>
      <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png" class="photo-input" />
      <label for="photo" class="btn btn-primary photo-button">Choose Photo</label>
      <span id="photo-name" class="muted">No photo chosen</span>
      <p class="muted photo-rules">Only JPG or PNG. Size must be under 2 MB. One photo per person.</p>
    </div>
  </div>
  <span id="photo-error" class="field-err" role="alert"><?php echo e($photoFieldError); ?></span>
</div>
<script src="assets/photo.js"></script>
