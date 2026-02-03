<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Your Items</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        h1 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 8px; border-bottom: 1px solid #e0e0e0; }
        th { text-align: left; background: #f0f0f0; }
        .btn { display: inline-block; padding: 6px 12px; background: #007bff; color: #fff; border-radius: 3px; text-decoration: none; font-size: 14px; margin-right: 5px; }
        .btn-danger { background: #dc3545; }
        .btn-secondary { background: #6c757d; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Hello, <?php echo htmlspecialchars($user_name, ENT_QUOTES, 'UTF-8'); ?></h1>
        <div>
            <a href="<?php echo site_url('items/create'); ?>" class="btn">New Item</a>
            <a href="<?php echo site_url('logout'); ?>" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <p>No items yet. Click "New Item" to create one.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo (int) $item['id']; ?></td>
                    <td><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="<?php echo site_url('items/edit/'.$item['id']); ?>" class="btn">Edit</a>
                        <a href="<?php echo site_url('items/delete/'.$item['id']); ?>" class="btn btn-danger" onclick="return confirm('Delete this item?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>

