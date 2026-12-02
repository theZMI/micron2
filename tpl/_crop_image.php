<!-- Окно обрезки: открывает онлайн-загрузчик _ajax_upload через Lightbox, обрезку ведёт i/webpack/src/ImageCrop.js (Cropper.js) -->
<form action="<?= htmlspecialchars(GetCurUrl()) ?>" method="post" class="image-crop-form" id="<?= $formId ?>"
      data-image-crop
      data-field="<?= $field ?>"
      data-aspect-ratio="<?= $hasDefHW ? $aspectRatio : '' ?>"
      data-previews="<?= htmlspecialchars(json_encode($previews, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>">
    <div class="image-crop-area">
        <img src="<?= htmlspecialchars($url) ?>" alt="Картинка для обрезки" data-crop-image>
    </div>
    <input type="hidden" name="is_set" value="1">
    <div class="image-crop-error alert alert-danger d-none" role="alert"></div>
    <div class="image-crop-actions">
        <button type="button" class="btn btn-link" data-bs-dismiss="modal">Отмена</button>
        <button type="submit" class="btn btn-primary" disabled>Обрезать</button>
    </div>
</form>
<script>
    ImageCrop.init('#<?= $formId ?>');
</script>
