<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Course Page</title>
    <?php wp_head(); ?>
</head>
<body>
    <?php
        the_post();
    ?>
    <h1>
       <?php the_title(); ?>
    </h1>
    <p>
      <?php the_excerpt(); ?>
    </p>

     <?php wp_footer(); ?>
</body>
</html>