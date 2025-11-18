<div class="container">
<?php foreach ($classes as $id => $name) { ?>
    <div class='card' style='width: 18rem;'>
        <div class='card-body'>
            <h5 class='card-title'><?= $name['nom'] ?></h5>
        </div>
    </div>
<?php } ?>
</div>