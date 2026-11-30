<div id="myCarousel" class="carousel slide" data-ride="carousel">

<ol class="carousel-indicators">
<?php if (count($this->rows)) {
    foreach ($this->rows as $row) { ?>
<li data-target="#myCarousel" data-slide-to="<?php echo $row["dataslide_val"];  ?>" class="<?php echo $row["active_val"];  ?>"></li>
<?php } } ?>
</ol>
<div class="carousel-inner">
<?php if (count($this->rows)) {
    foreach ($this->rows as $row) { ?>
<div class="item <?php echo $row["active_val"];  ?>">
<img src="<?php echo $row["imgslider_val"];  ?>" alt="First slide">
<div class="container">
<div class="carousel-caption">
<h1><?php echo $row["slidertitle_val"];  ?></h1>
<p><?php echo $row["sliderpromokontent_val"];  ?></p>
<p><a class="btn btn-lg btn-primary" href="<?php echo $row["sliderlink_val"];  ?>" role="button">Подробнее</a></p>
</div>
</div>
</div>
<?php } } ?>
</div>
<a class="left carousel-control" href="#myCarousel" data-slide="prev"><span class="glyphicon glyphicon-chevron-left"></span></a>
<a class="right carousel-control" href="#myCarousel" data-slide="next"><span class="glyphicon glyphicon-chevron-right"></span></a>
</div>

<div class="container marketing">
	