<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Item</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        h1 { margin-bottom: 20px; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        textarea { min-height: 80px; }
        .btn { display: inline-block; padding: 6px 12px; background: #007bff; color: #fff; border-radius: 3px; text-decoration: none; font-size: 14px; border: none; cursor: pointer; }
        .btn-secondary { background: #6c757d; }
        .errors { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 3px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Item</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo site_url('items/edit/'.$item['id']); ?>">
        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        <button type="submit" class="btn">Save</button>
        <a href="<?php echo site_url('items'); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>

