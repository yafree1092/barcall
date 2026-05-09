<?php

echo '[
	{
		"id": "6bb8a868-dba1-4f1a-93b7-24ebce87e243",
		"name": "Learn app development",
		"notes": "Take Microsoft Learn Courses",
		"done": true,
		"type": false
	},
	{
		"id": "b94afb54-a1cb-4313-8af3-b7511551b33b",
		"name": "Develop apps",
		"notes": "Use Visual Studio and Visual Studio for Mac",
		"done": false,
		"type": true
	},
	{
		"id": "ecfa6f80-3671-4911-aabe-63cc442c1ecf",
		"name": "Publish apps",
		"notes": "All app stores",
		"done": false,
		"type": true
	},
	{
		"id": "123",
		"name": "zz",
		"notes": "tst",
		"done": false,
		"type": true
	}
]';
// The solution:
// $NAME = $_GET['cust'];
// $tbl = $_GET['tb'];
// $type = $_GET['type'];
// parse_str($NAME, $get_array);

// print_r($get_array);
// Bad:
// echo $NAME;
// echo $tbl;
// echo $type;
// that one is vulnerable to XSS
// Good:
//echo htmlspecialchars($NAME);
// $parts = parse_url($url);
// echo $parts
// parse_str($parts['query'], $query);
// echo $query['email'];

 ?>
