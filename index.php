<?php

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

$mp3_list = [
	[
		'url' => '00-eisagogi.mp3',
	],
	[
		'url' => '01-ta-proanakrousmata-mias-eisvolis.mp3',
		'pages' => '11-30',
	],
	[
		'url' => '02a-yper-vomon-kai-estion.mp3',
		'pages' => '31-39',
	],
	[
		'url' => '02b-yper-vomon-kai-estion.mp3',
		'pages' => '39-43',
	],
	[
		'url' => '03a-den-tha-perasoun.mp3',
		'pages' => '44-53',
	],
	[
		'url' => '03b-den-tha-perasoun.mp3',
		'pages' => '53-63',
	],
	[
		'url' => '04a-ta-matomena-chionia.mp3',
		'pages' => '64-76',
	],
	[
		'url' => '04b-ta-matomena-chionia.mp3',
		'pages' => '76-85',
	],
	[
		'url' => '05a-exormisi-pros-to-voria.mp3',
		'pages' => '86-90',
	],
	[
		'url' => '05b-exormisi-pros-to-voria.mp3',
		'pages' => '90-104',
	],
	[
		'url' => '06a-o-sfadasmos-sta-synora.mp3',
		'pages' => '105-114',
	],
	[
		'url' => '06b-o-sfadasmos-sta-synora.mp3',
		'pages' => '115-127',
	],
	[
		'url' => '07-pros-to-tepeleni.mp3',
		'pages' => '128-141',
	],
	[
		'url' => '08-i-ora-tou-martyriou.mp3',
		'pages' => '142-154',
	],
	[
		'url' => '09a-ta-oria-tis-antochis.mp3',
		'pages' => '155-168',
	],
	[
		'url' => '09b-ta-oria-tis-antochis.mp3',
		'pages' => '168-170',
	],
	[
		'url' => '10-oute-spithami.mp3',
		'pages' => '171-186',
	],
	[
		'url' => '11-me-fotia-kai-sidero.mp3',
		'pages' => '187-204',
	],
	[
		'url' => '12-diplonontai-oi-simaies.mp3',
		'pages' => '205-219',
	],
	[
		'url' => '13-kleisimo.mp3',
	],
];

$column_list = [
	'α/α' => NULL,
	'τίτλος' => NULL,
	'σελίδες' => 'pages',
	'σύνδεσμος' => function( array $mp3 ): string {
		if ( !array_key_exists( 'url', $mp3 ) )
			return '';
		return sprintf( '<a href="%s" target="_blank">%s</a>', $mp3['url'], $mp3['url'] );
		//return sprintf( '<audio controls src="%s"></audio>', $mp3['url'] );
	},
	'μέγεθος' => NULL,
	'ρυθμός' => NULL,
	'διάρκεια' => 'playtime_string',
];

?>
<!DOCTYPE html>
<html lang="el">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="author" content="constracti" />
		<meta name="theme-color" content="Khaki" />
		<title>Ελληνική Εποποιία 1940-1941</title>
		<link rel="stylesheet" href="style.css" />
		<link rel="icon" href="cover.jpg" />
	</head>
	<body class="flex-col root">
		<h1 class="leaf">Ελληνική Εποποιία 1940-1941</h1>
		<p class="leaf"><i>Άγγελος Τερζάκης</i></p>
		<p class="leaf">Διαβάζει ο Θάνος Αθανασόπουλος για το νυχτερινό ραδιόφωνο της <a href="https://www.peradio.com/" target="_blank">Πειραϊκής Εκκλησίας</a>.</p>
		<div class="leaf">
			<table>
				<thead>
					<tr>
<?php
foreach ( $column_list as $column_name => $column ) {
	echo sprintf( '<th data-colname="%s">%s</th>', $column_name, $column_name ) . "\n";
}
?>
					</tr>
				</thead>
				<tbody>
<?php
$id3 = new getID3();
foreach ( $mp3_list as $mp3 ) {
	$data = $id3->analyze( __DIR__ . '/' . $mp3['url'] );
	$mp3['μέγεθος'] = sprintf( '%.2f MiB', $data['filesize'] / ( 1 << 20 ) );
	$mp3['ρυθμός'] = sprintf( '%d kbps', $data['bitrate'] / 1000 );
	$mp3['playtime_string'] = $data['playtime_string'];
	$v2 = $data['tags']['id3v2'];
	$mp3['α/α'] = $v2['track_number'][0];
	$mp3['τίτλος'] = $v2['title'][0];
	echo '<tr>' . "\n";
	foreach ( $column_list as $column_name => $column ) {
		if ( is_null( $column ) )
			$column = $column_name;
		if ( is_string( $column ) ) {
			$column_html = array_key_exists( $column, $mp3 ) ? $mp3[$column] : '';
		} else {
			$column_html = $column( $mp3 );
		}
		echo sprintf( '<td data-colname="%s">%s</td>', $column_name, $column_html ) . "\n";
	}
	echo '</tr>' . "\n";
}
?>
				</tbody>
			</table>
		</div>
	</body>
</html>
<?php
