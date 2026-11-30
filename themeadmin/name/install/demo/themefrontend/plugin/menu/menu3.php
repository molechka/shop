

<div class="navbar-wrapper">
<div class="container">
<div class="navbar navbar-inverse navbar-static-top" role="navigation">
<div class="container">
<div class="navbar-header">
<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
<span class="sr-only">Toggle navigation</span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</button>
<a class="navbar-brand" href="/">Демо-тема</a>
</div>
<div class="navbar-collapse collapse">
<ul class="nav navbar-nav">
  <?php
    if (count($this->links)) {
        foreach ($this->links as $link) {
            if (isset($link["childrens"])) {
                ?>
<li class="dropdown <?php
                if ($link["choose"]) {
                    echo "active";
                }
                ?>"><a href="<?php echo $link["link"]; ?>" target="<?php echo $link["target"]; ?>" class="dropdown-toggle" data-toggle="dropdown"><?php echo $link["title"]; ?></a>
				
				
                    <ul class="dropdown-menu">
                        <?php foreach ($link["childrens"] as $sublink) { ?> <?php ?>
                            <li class="<?php
                            if ($sublink["choose"]) {
                                echo "active";
                            }
                            ?>"><a href="<?php echo $sublink["link"]; ?>" target="<?php echo $sublink["target"]; ?>"><?php echo $sublink["title"]; ?></a></li><?php } ?></ul></li> 

        <?php } else {
?>
<li class="<?php
                if ($link["choose"]) {
                    echo "active";
                }
                ?>"><a href="<?php echo $link["link"]; ?>" target="<?php echo $link["target"]; ?>"><?php echo $link["title"]; ?></a></li>
<?php
}
        }
    } ?>

</ul>
</div>
</div>
</div>
</div>
</div>
