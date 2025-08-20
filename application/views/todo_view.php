<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 8px 0; }
        a { margin-left: 10px; text-decoration: none; color: blue; }
        a:hover { text-decoration: underline; }
        s { color: grey; }
    </style>
    
</head>
<body>

<h1>My To-Do List</h1>

<form method="post" action="<?php echo site_url('todo/add'); ?>">
    <input type="text" name="title" placeholder="New Task" required>
    <button type="submit">Add</button>
</form>

<ul>
    <?php foreach ($todos as $todo): ?>
        <li>
            <?php echo $todo->status ? '<s>'.$todo->title.'</s>' : $todo->title; ?>
            <?php if (!$todo->status): ?>
                <a href="<?php echo site_url('todo/complete/'.$todo->id); ?>">[Complete]</a>
            <?php endif; ?>
            <a href="<?php echo site_url('todo/delete/'.$todo->id); ?>">[Delete]</a>
        </li>
    <?php endforeach; ?>
</ul>

</body>
</html>
