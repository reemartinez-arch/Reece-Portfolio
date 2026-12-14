<?php
$postedValues = admin_crud_process($pdo, $config);
$editRow = null;
if ($postedValues !== null) {
    $editRow = $postedValues;
} elseif (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($editId !== false) {
        $editStmt = $pdo->prepare('SELECT * FROM ' . $config['table'] . ' WHERE id = :id');
        $editStmt->execute(['id' => $editId]);
        $editRow = $editStmt->fetch() ?: null;
    }
}
$listStmt = $pdo->query('SELECT * FROM ' . $config['table'] . ' ORDER BY id DESC');
$items = $listStmt->fetchAll();
admin_header($config['title'], $config['self']);
?>
<div class="page-heading">
    <div><p class="eyebrow">Portfolio content / <?= admin_h($config['title']) ?></p><h1><?= admin_h($config['title']) ?></h1><p class="page-subtitle"><?= admin_h($config['description']) ?></p></div>
    <a class="button button-muted" href="dashboard.php">← Dashboard</a>
</div>
<div class="crud-layout">
    <section class="panel form-panel">
        <div class="panel-heading"><div><span class="panel-kicker"><?= $editRow ? 'EDIT ENTRY' : 'NEW ENTRY' ?></span><h2><?= $editRow ? 'Update details' : 'Add to portfolio' ?></h2></div></div>
        <form method="post" enctype="multipart/form-data" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= admin_h(admin_csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= admin_h($editRow['id'] ?? '') ?>">
            <?php foreach ($config['fields'] as $name => $field): ?>
                <?php $value = $editRow[$name] ?? ''; ?>
                <label class="form-field">
                    <span><?= admin_h($field['label']) ?><?= !empty($field['required']) ? ' *' : '' ?></span>
                    <?php if ($field['type'] === 'textarea'): ?>
                        <textarea name="<?= admin_h($name) ?>" rows="<?= (int)($field['rows'] ?? 4) ?>" <?= !empty($field['required']) ? 'required' : '' ?>><?= admin_h($value) ?></textarea>
                    <?php else: ?>
                        <input type="<?= admin_h($field['type']) ?>" name="<?= admin_h($name) ?>" value="<?= admin_h($value) ?>" <?= isset($field['min']) ? 'min="' . (int)$field['min'] . '"' : '' ?> <?= isset($field['max']) ? 'max="' . (int)$field['max'] . '"' : '' ?> <?= !empty($field['required']) ? 'required' : '' ?>>
                    <?php endif; ?>
                    <?php if (!empty($field['help'])): ?><small><?= admin_h($field['help']) ?></small><?php endif; ?>
                </label>
            <?php endforeach; ?>
            <?php if ($config['table'] === 'projects'): ?>
                <label class="form-field"><span>Upload project image (optional)</span><input type="file" name="image_upload" accept="image/jpeg,image/png,image/webp" data-image-preview-input><small>JPG, PNG, or WebP, up to 5 MB. Uploading replaces the filename above.</small><span class="upload-preview" data-image-preview hidden><img src="" alt="Selected project image preview"><span data-preview-name></span></span></label>
            <?php endif; ?>
            <div class="form-actions"><button class="button button-dark" type="submit"><?= $editRow ? 'Save changes' : 'Add item' ?> <span>↗</span></button><?php if ($editRow): ?><a class="button button-muted" href="<?= admin_h($config['self']) ?>">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="panel table-panel">
        <div class="panel-heading"><div><span class="panel-kicker">CONTENT LIBRARY</span><h2>All <?= admin_h(strtolower($config['title'])) ?></h2></div><span class="count-badge"><?= count($items) ?> items</span></div>
        <?php if (!$items): ?>
            <div class="table-empty">Nothing here yet. Use the form to create your first entry.</div>
        <?php else: ?>
            <div class="table-wrap"><table><thead><tr><th>Entry</th><?php foreach ($config['list_columns'] as $column => $label): ?><th><?= admin_h($label) ?></th><?php endforeach; ?><th>Actions</th></tr></thead><tbody>
            <?php foreach ($items as $item): ?>
                <tr><td class="primary-cell"><?= admin_h($item[$config['primary_column']] ?? '') ?></td>
                    <?php foreach ($config['list_columns'] as $column => $label): ?><td><?= admin_h($item[$column] ?? '') ?></td><?php endforeach; ?>
                    <td class="table-actions"><a class="action-link" href="<?= admin_h($config['self']) ?>?edit=<?= (int)$item['id'] ?>">Edit</a><a class="action-link danger" href="<?= admin_h($config['self']) ?>?delete=<?= (int)$item['id'] ?>&amp;token=<?= admin_h(admin_csrf_token()) ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
