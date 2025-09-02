<?php 
?>
<div class="menu-widget">
<ul>
<?php foreach ($site_top_menu_list as $item): ?>		
	<li>
		<a href="<?php print $item['href']?>"><?php print $item['title']?></a>
	</li>	                  			
<?php endforeach; ?>
</ul>
</div>