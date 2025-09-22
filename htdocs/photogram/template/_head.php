<head>
  <script src="/app/assets/js/color-modes.js"></script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.122.0">
  <title>welcome to photogram</title>
  <link href="/app/assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>photogram by lahtp</title>
  <? if (file_exists($_SERVER['DOCUMENT_ROOT'].'/app/css/'.basename($_SERVER['PHP_SELF'], ".php").".css")) {
     //print "/app/css/".basename($_SERVER['PHP_SELF'], ".php").".css  ";
     //print ($_SERVER['DOCUMENT_ROOT']);
    ?>
    <link 
        href="/app/css/<?=basename($_SERVER['PHP_SELF'], ".php")?>.css"
        rel="stylesheet">
        <?}?>
</head>