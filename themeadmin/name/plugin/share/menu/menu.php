<?php
$nav = (string) plugsystem\GlobalParams::get("nav");
$subnav = (string) plugsystem\GlobalParams::get("subnav");
?>

<li class="<?php
if ($nav == "share") {
    echo 'active';
}
?>">
    <a href="{pathadmin}share/index"  ><i class="fa fa-building sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Авто-sharing</span></a>
</li>