<textarea name="<?= htmlspecialchars($name, ENT_QUOTES) ?>" class="form-control font-monospace" rows="<?= max(4, intdiv($height, 24)) ?>"
          data-html-editor="<?= htmlspecialchars(json_encode($editorOptions, JSON_UNESCAPED_SLASHES), ENT_QUOTES) ?>"><?= htmlspecialchars($value, ENT_QUOTES) ?></textarea>
