<?php
$links = db()->query('SELECT * FROM links ORDER BY id DESC')->get();

return view('links.template', [
	'links' => $links
]);